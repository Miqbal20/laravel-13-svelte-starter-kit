<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\BlockedIp;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ActivityController extends Controller
{
    /**
     * Show what has happened on the user's own account, newest first.
     */
    public function index(Request $request): Response
    {
        $logs = ActivityLog::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->latest('id')
            ->simplePaginate(10)
            ->through(fn (ActivityLog $log): array => [
                'id' => $log->id,
                'event' => $log->event->value,
                'ipAddress' => $log->ip_address,
                'userAgent' => $log->user_agent,
                'createdAt' => $log->created_at->toIso8601String(),
            ]);

        return Inertia::render('settings/Activity', [
            'logs' => $logs,
            'currentIp' => BlockedIp::normalize((string) $request->ip()),
            'blockedIps' => BlockedIp::query()
                ->where('user_id', $request->user()->id)
                ->latest('id')
                ->get(['id', 'ip_address']),
        ]);
    }
}
