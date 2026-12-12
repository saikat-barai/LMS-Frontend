<?php

use App\Enums\AdminRole;
use App\Enums\AdminStatus;
use App\Models\Admin;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function createSettingsAdmin(): Admin
{
    return Admin::query()->create([
        'name' => 'Super Admin',
        'phone' => '01788888888',
        'email' => 'super@zacademy.edu',
        'role' => AdminRole::SuperAdmin->value,
        'designation' => 'Academic Director',
        'password' => '12345678',
        'status' => AdminStatus::Active->value,
    ]);
}

it('allows admin to view and update basic settings and reflects them on the frontend', function () {
    $admin = createSettingsAdmin();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.settings.index'))
        ->assertOk()
        ->assertSee('General Platform Settings');

    $logoFile = UploadedFile::fake()->image('brand-logo.png', 320, 100);
    $faviconFile = UploadedFile::fake()->image('brand-icon.png', 64, 64);

    $this->actingAs($admin, 'admin')
        ->put(route('admin.settings.update'), [
            'site_name' => 'Zihad Academy Pro',
            'site_tagline' => 'Smart Learning Bangladesh',
            'site_description' => 'Updated platform description for learners.',
            'support_phone' => '+880 1811-223344',
            'support_hours' => '9 AM – 9 PM',
            'support_email' => 'help@zihadacademy.edu',
            'whatsapp_number' => '01811223344',
            'office_address' => 'Banani, Dhaka-1213',
            'facebook_url' => 'https://facebook.com/zihadacademypro',
            'youtube_url' => 'https://youtube.com/@zihadacademypro',
            'instagram_url' => 'https://instagram.com/zihadacademypro',
            'linkedin_url' => 'https://linkedin.com/company/zihadacademypro',
            'footer_copyright' => 'Zihad Academy Pro Ltd.',
            'site_logo' => $logoFile,
            'site_favicon' => $faviconFile,
        ])
        ->assertRedirect(route('admin.settings.index'));

    $settings = Setting::allMap();
    expect($settings['site_name'])->toBe('Zihad Academy Pro');
    expect($settings['support_email'])->toBe('help@zihadacademy.edu');
    expect(File::exists(public_path($settings['site_logo'])))->toBeTrue();
    expect(File::exists(public_path($settings['site_favicon'])))->toBeTrue();

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Zihad Academy Pro - Smart Learning Bangladesh')
        ->assertSee('Updated platform description for learners.')
        ->assertSee('+880 1811-223344 (9 AM – 9 PM)')
        ->assertSee('help@zihadacademy.edu')
        ->assertSee('Banani, Dhaka-1213')
        ->assertSee('https://facebook.com/zihadacademypro')
        ->assertSee('Zihad Academy Pro Ltd.')
        ->assertSee(asset($settings['site_logo']), false)
        ->assertSee(asset($settings['site_favicon']), false);

    File::delete(public_path($settings['site_logo']));
    File::delete(public_path($settings['site_favicon']));
});

it('allows admin to update profile details, avatar, and password securely', function () {
    $admin = createSettingsAdmin();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.profile.edit'))
        ->assertOk()
        ->assertSee('Personal Information')
        ->assertSee('Change Password');

    $avatar = UploadedFile::fake()->image('admin-avatar.jpg', 300, 300);

    $this->actingAs($admin, 'admin')
        ->put(route('admin.profile.update'), [
            'name' => 'Zihad Hasan',
            'phone' => '01799999999',
            'email' => 'zihad@zacademy.edu',
            'whatsapp_number' => '01799999999',
            'designation' => 'Founder & Chief Mentor',
            'address' => 'Dhanmondi, Dhaka',
            'bio' => 'Leading science & admission education.',
            'profile_image' => $avatar,
        ])
        ->assertRedirect(route('admin.profile.edit'));

    $admin->refresh();
    expect($admin->name)->toBe('Zihad Hasan');
    expect($admin->phone)->toBe('01799999999');
    expect($admin->email)->toBe('zihad@zacademy.edu');
    expect($admin->designation)->toBe('Founder & Chief Mentor');
    expect(File::exists(public_path($admin->profile_image)))->toBeTrue();

    // Reject wrong current password
    $this->actingAs($admin, 'admin')
        ->put(route('admin.profile.password'), [
            'current_password' => 'wrongpass',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])
        ->assertSessionHasErrors('current_password');

    expect(Hash::check('12345678', $admin->fresh()->password))->toBeTrue();

    // Update with valid current password
    $this->actingAs($admin, 'admin')
        ->put(route('admin.profile.password'), [
            'current_password' => '12345678',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])
        ->assertRedirect(route('admin.profile.edit'));

    expect(Hash::check('newpass123', $admin->fresh()->password))->toBeTrue();

    File::delete(public_path($admin->profile_image));
});
