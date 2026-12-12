<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploadService) {}

    /**
     * Display the authenticated admin profile and password management page.
     */
    public function edit(): View
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        return view('backend.profile.index', [
            'admin' => $admin,
        ]);
    }

    /**
     * Update personal profile details and avatar for the signed-in admin.
     */
    public function update(Request $request): RedirectResponse
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', Rule::unique('admins', 'phone')->ignore($admin->id)],
            'email' => ['nullable', 'email', 'max:120', Rule::unique('admins', 'email')->ignore($admin->id)],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'designation' => ['nullable', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:500'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $profileImagePath = $admin->profile_image;
        if ($request->hasFile('profile_image')) {
            $newImage = $this->imageUploadService->uploadWebp($request->file('profile_image'), 'admins');
            $this->imageUploadService->delete($admin->profile_image);
            $profileImagePath = $newImage;
        }

        $admin->update([
            'name' => trim($validated['name']),
            'phone' => trim($validated['phone']),
            'email' => isset($validated['email']) && trim($validated['email']) !== '' ? trim($validated['email']) : null,
            'whatsapp_number' => isset($validated['whatsapp_number']) && trim($validated['whatsapp_number']) !== '' ? trim($validated['whatsapp_number']) : null,
            'designation' => isset($validated['designation']) && trim($validated['designation']) !== '' ? trim($validated['designation']) : null,
            'address' => isset($validated['address']) && trim($validated['address']) !== '' ? trim($validated['address']) : null,
            'bio' => isset($validated['bio']) && trim($validated['bio']) !== '' ? trim($validated['bio']) : null,
            'profile_image' => $profileImagePath,
        ]);

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Admin profile updated successfully.');
    }

    /**
     * Update the signed-in admin password after verifying the current password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        if (! Hash::check($validated['current_password'], $admin->password)) {
            return back()
                ->withErrors(['current_password' => 'The current password is incorrect.'])
                ->with('error', 'Current password does not match.');
        }

        $admin->update([
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Password changed successfully.');
    }
}
