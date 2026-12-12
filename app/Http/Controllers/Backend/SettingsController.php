<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploadService) {}

    /**
     * Display the basic platform settings management page.
     */
    public function index(): View
    {
        return view('backend.settings.index', [
            'settings' => Setting::allMap(),
        ]);
    }

    /**
     * Persist updated platform settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:120'],
            'site_tagline' => ['nullable', 'string', 'max:180'],
            'site_description' => ['nullable', 'string', 'max:500'],
            'support_phone' => ['nullable', 'string', 'max:40'],
            'support_hours' => ['nullable', 'string', 'max:80'],
            'support_email' => ['nullable', 'email', 'max:120'],
            'whatsapp_number' => ['nullable', 'string', 'max:40'],
            'office_address' => ['nullable', 'string', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:300'],
            'youtube_url' => ['nullable', 'url', 'max:300'],
            'instagram_url' => ['nullable', 'url', 'max:300'],
            'linkedin_url' => ['nullable', 'url', 'max:300'],
            'footer_copyright' => ['nullable', 'string', 'max:180'],
            'site_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'site_favicon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
        ]);

        $current = Setting::allMap();

        $logoPath = $current['site_logo'];
        if ($request->hasFile('site_logo')) {
            $newLogo = $this->imageUploadService->uploadWebp($request->file('site_logo'), 'settings');
            if (Str::startsWith($logoPath, 'assets/backend/images/settings/')) {
                $this->imageUploadService->delete($logoPath);
            }
            $logoPath = $newLogo;
        }

        $faviconPath = $current['site_favicon'];
        if ($request->boolean('remove_favicon')) {
            if (Str::startsWith($faviconPath, 'assets/backend/images/settings/')) {
                $this->imageUploadService->delete($faviconPath);
            }
            $faviconPath = '';
        } elseif ($request->hasFile('site_favicon')) {
            $newFavicon = $this->imageUploadService->uploadWebp($request->file('site_favicon'), 'settings');
            if (Str::startsWith($faviconPath, 'assets/backend/images/settings/')) {
                $this->imageUploadService->delete($faviconPath);
            }
            $faviconPath = $newFavicon;
        }

        Setting::setMany([
            'site_name' => $validated['site_name'],
            'site_tagline' => $validated['site_tagline'] ?? '',
            'site_description' => $validated['site_description'] ?? '',
            'support_phone' => $validated['support_phone'] ?? '',
            'support_hours' => $validated['support_hours'] ?? '',
            'support_email' => $validated['support_email'] ?? '',
            'whatsapp_number' => $validated['whatsapp_number'] ?? '',
            'office_address' => $validated['office_address'] ?? '',
            'facebook_url' => $validated['facebook_url'] ?? '',
            'youtube_url' => $validated['youtube_url'] ?? '',
            'instagram_url' => $validated['instagram_url'] ?? '',
            'linkedin_url' => $validated['linkedin_url'] ?? '',
            'footer_copyright' => $validated['footer_copyright'] ?? '',
            'site_logo' => $logoPath,
            'site_favicon' => $faviconPath,
        ]);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Settings updated successfully.');
    }
}
