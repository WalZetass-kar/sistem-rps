<?php

namespace App\Http\Controllers;

use App\Models\SecurityLog;
use Illuminate\Http\Request;

class SecurityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = SecurityLog::with('user')->latest();
        if ($request->filled('event')) $query->where('event', 'like', '%' . $request->event . '%');
        if ($request->filled('user_id')) $query->where('user_id', $request->user_id);
        $logs = $query->paginate(30)->withQueryString();
        $events = SecurityLog::distinct()->pluck('event');
        return view('security-logs.index', compact('logs', 'events'));
    }

    public function timeline()
    {
        $logs = \App\Models\ActivityLog::with('user')->latest()->paginate(30);
        return view('activity-timeline.index', compact('logs'));
    }
}
