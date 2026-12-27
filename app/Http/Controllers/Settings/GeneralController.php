<?php

namespace App\Http\Controllers\Settings;

use App\Enums\ActivityEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\GeneralSettingsRequest;
use App\Models\ActivityLog;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class GeneralController extends Controller
{
    public function edit(): Response
    {
        $settings = SiteSetting::current();

        return Inertia::render('settings/General', [
            'settings' => [
                'title' => $settings->title,
                'metaDescription' => $settings->meta_description ?? '',
                'metaKeywords' => $settings->meta_keywords ?? '',
                'logoUrl' => $settings->logoUrl(),
            ],
        ]);
    }

    public function update(GeneralSettingsRequest $request): RedirectResponse
    {
        $settings = SiteSetting::current();
        $settings->fill($request->safe()->only(['title', 'meta_description', 'meta_keywords']));
        $oldLogo = $settings->logo_path;

        if ($request->hasFile('logo')) {
            $settings->logo_path = (string) $request->file('logo')?->store('logos', 'public');
        } elseif ($request->boolean('remove_logo')) {
            $settings->logo_path = null;
        }

        $changed = $settings->isDirty();
        $settings->save();

        if ($oldLogo !== null && $oldLogo !== $settings->logo_path) {
            Storage::disk('public')->delete($oldLogo);
        }

        if ($changed) {
            ActivityLog::record($request->user(), ActivityEvent::SiteUpdated);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Settings saved.')]);

        return back();
    }
}
