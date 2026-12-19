<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Approval;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $userRole = $user->roles->first()?->name;

        $query = Approval::with(['approvable', 'requestedBy', 'steps'])
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->priority, fn ($q, $v) => $q->where('priority', $v));

        // Jika user punya role approval, tampilkan yang perlu dia approve
        if ($request->tab === 'mine' && $userRole) {
            $query->where('status', 'pending')
                ->whereHas('steps', fn ($q) => $q->where('role_name', $userRole)->where('action', 'pending'));
        }

        $approvals = $query->latest()->paginate(15)->withQueryString();

        $summary = [
            'pending' => Approval::where('status', 'pending')->count(),
            'approved' => Approval::where('status', 'approved')->count(),
            'rejected' => Approval::where('status', 'rejected')->count(),
            'urgent' => Approval::where('status', 'pending')->where('priority', 'urgent')->count(),
        ];

        return view('approvals.index', compact('approvals', 'summary'));
    }

    public function approve(Approval $approval, Request $request)
    {
        return $this->actOnApproval($approval, $request, 'approved');
    }

    public function reject(Approval $approval, Request $request)
    {
        return $this->actOnApproval($approval, $request, 'rejected');
    }

    private function actOnApproval(Approval $approval, Request $request, string $action)
    {
        $request->validate(['comment' => ['nullable', 'string', 'max:500']]);

        $user = $request->user();
        $userRole = $user->roles->first()?->name;

        // Cari step yang harus diapprove oleh user ini
        $step = $approval->steps()
            ->where('role_name', $userRole)
            ->where('action', 'pending')
            ->orderBy('step')->first();

        if (!$step) {
            return back()->with('error', 'Tidak ada langkah persetujuan yang menunggu Anda.');
        }

        // Update step
        $step->update([
            'action' => $action,
            'approver_id' => $user->id,
            'comment' => $request->comment,
            'ip_address' => $request->ip(),
            'user_agent' => substr($request->userAgent() ?? '', 0, 255),
            'acted_at' => now(),
        ]);

        // Tentukan status approval & step selanjutnya
        if ($action === 'rejected') {
            $approval->update(['status' => 'rejected', 'finalized_at' => now()]);
            $this->finalizeDocument($approval, 'rejected');
        } else {
            // approved → cek apakah masih ada step pending berikutnya
            $nextPending = $approval->steps()->where('action', 'pending')->exists();
            if (!$nextPending) {
                $approval->update(['status' => 'approved', 'finalized_at' => now(), 'current_step' => $approval->total_steps]);
                $this->finalizeDocument($approval, 'approved');
            } else {
                $approval->increment('current_step');
            }
        }

        $verb = $action === 'approved' ? 'menyetujui' : 'menolak';
        ActivityLog::create([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'action' => $action === 'approved' ? 'approve' : 'reject',
            'subject_type' => Approval::class,
            'subject_id' => $approval->id,
            'description' => "{$user->name} {$verb} {$approval->title}",
            'ip_address' => $request->ip(),
            'user_agent' => substr($request->userAgent() ?? '', 0, 255),
        ]);

        $statusWord = $action === 'approved' ? 'disetujui' : 'ditolak';
        AppNotification::create([
            'user_id' => $approval->requested_by,
            'type' => $action === 'approved' ? 'success' : 'danger',
            'category' => 'approval',
            'title' => $action === 'approved' ? 'Dokumen Disetujui' : 'Dokumen Ditolak',
            'message' => "{$approval->title} telah {$statusWord} oleh {$user->name}.",
            'link' => route('approvals.index'),
        ]);

        $msg = $action === 'approved' ? 'Dokumen berhasil disetujui.' : 'Dokumen telah ditolak.';
        return back()->with('success', $msg);
    }

    private function finalizeDocument(Approval $approval, string $status): void
    {
        $doc = $approval->approvable;
        if (!$doc) return;
        $doc->update([
            'status' => $status === 'approved' ? 'approved' : 'rejected',
            'approved_at' => $status === 'approved' ? now() : null,
        ]);
    }
}
