<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = ActivityLog::with('user')
            ->when($request->search, fn ($q, $v) => $q->where('description', 'like', "%{$v}%")->orWhere('user_name', 'like', "%{$v}%"))
            ->when($request->action, fn ($q, $v) => $q->where('action', $v))
            ->latest()->paginate(25)->withQueryString();

        return view('activity-logs.index', compact('logs'));
    }
}
