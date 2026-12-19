<?php

namespace App\Traits;

use App\Models\Approval;
use App\Models\ApprovalStep;

/**
 * Trait Approvable
 * ----------------
 * Memberi dokumen transaksi (PR, PO, GR, GI, SA, SO) kemampuan
 * workflow persetujuan bertingkat yang konsisten.
 *
 * Definisikan property $approvalFlow pada model pemakai:
 *   protected array $approvalFlow = [
 *       ['role' => 'supervisor', 'label' => 'Supervisor Gudang'],
 *       ['role' => 'manager',    'label' => 'Manager Gudang'],
 *       ['role' => 'direktur',   'label' => 'Direktur Operasional'],
 *   ];
 */
trait Approvable
{
    public function approval()
    {
        return $this->morphOne(Approval::class, 'approvable');
    }

    /** Inisialisasi workflow approval ketika dokumen dikirim/submit */
    public function startApproval(): Approval
    {
        $flow = $this->getApprovalFlow();

        $approval = $this->approval()->create([
            'document_no' => $this->getDocumentNumber(),
            'title' => $this->getApprovalTitle(),
            'priority' => $this->priority ?? 'sedang',
            'requested_by' => $this->getRequesterId(),
            'current_step' => 0,
            'total_steps' => count($flow),
            'status' => 'pending',
        ]);

        foreach ($flow as $i => $step) {
            $approval->steps()->create([
                'step' => $i,
                'role_name' => $step['role'],
                'label' => $step['label'] ?? $step['role'],
                'action' => 'pending',
            ]);
        }

        return $approval;
    }

    public function getApprovalFlow(): array
    {
        return $this->approvalFlow ?? [
            ['role' => 'supervisor', 'label' => 'Supervisor Gudang'],
            ['role' => 'manager',    'label' => 'Manager Gudang'],
            ['role' => 'direktur',   'label' => 'Direktur Operasional'],
        ];
    }

    public function getDocumentNumber(): string
    {
        $field = $this->documentNumberField ?? 'id';
        return (string) ($this->{$field} ?? $this->id);
    }

    public function getApprovalTitle(): string
    {
        return ($this->approvalTitle ?? static::class) . ' #' . $this->getDocumentNumber();
    }

    public function getRequesterId(): ?int
    {
        $field = $this->requesterField ?? null;
        return $field ? ($this->{$field}?->id ?? $this->{$field}) : null;
    }
}
