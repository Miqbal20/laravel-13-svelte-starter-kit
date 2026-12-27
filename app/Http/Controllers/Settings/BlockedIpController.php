<?php

namespace App\Http\Controllers\Settings;

use App\Enums\ActivityEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\BlockIpRequest;
use App\Models\ActivityLog;
use App\Models\BlockedIp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BlockedIpController extends Controller
{
    public function store(BlockIpRequest $request): RedirectResponse
    {
        $blocked = BlockedIp::firstOrCreate([
            'user_id' => $request->user()->id,
            'ip_address' => BlockedIp::normalize($request->string('ip_address')->toString()),
        ]);

        if ($blocked->wasRecentlyCreated) {
            ActivityLog::record($request->user(), ActivityEvent::IpBlocked);
        }

        return back();
    }

    public function destroy(Request $request, BlockedIp $blockedIp): RedirectResponse
    {
        // Someone else's entry looks the same as one that does not exist.
        abort_unless($blockedIp->user_id === $request->user()->id, 404);

        $blockedIp->delete();

        ActivityLog::record($request->user(), ActivityEvent::IpUnblocked);

        return back();
    }
}
