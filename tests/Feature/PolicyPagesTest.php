<?php

use App\Enums\AdminRole;
use App\Enums\AdminStatus;
use App\Enums\ClassStatus;
use App\Models\Admin;
use App\Models\PolicyPage;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createPolicyTestAdmin(): Admin
{
    return Admin::query()->create([
        'name' => 'Policy Admin',
        'phone' => '01788888888',
        'email' => 'policyadmin@zacademy.edu',
        'role' => AdminRole::SuperAdmin->value,
        'password' => '12345678',
        'status' => AdminStatus::Active->value,
    ]);
}

it('renders active terms and refund policy pages publicly and links them in footer', function () {
    $this->get(route('policies.terms'))
        ->assertOk()
        ->assertSee('Terms &amp; Conditions', false)
        ->assertSee('Enrollment &amp; Student Account', false);

    $this->get(route('policies.refund'))
        ->assertOk()
        ->assertSee('Refund Policy')
        ->assertSee('Eligibility for Refund');

    $this->get(route('courses'))
        ->assertOk()
        ->assertSee(route('policies.terms'))
        ->assertSee(route('policies.refund'));
});

it('allows admin to edit terms and refund policy with rich content and toggle status', function () {
    $admin = createPolicyTestAdmin();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.pages.terms'))
        ->assertOk()
        ->assertSee('Terms &amp; Conditions', false);

    $this->actingAs($admin, 'admin')
        ->put(route('admin.pages.terms.update'), [
            'title' => 'Academy Terms of Service 2027',
            'description' => '<p>Updated terms for all academic batches.</p>',
            'status' => ClassStatus::Active->value,
        ])
        ->assertRedirect();

    $this->get(route('policies.terms'))
        ->assertOk()
        ->assertSee('Academy Terms of Service 2027')
        ->assertSee('<p>Updated terms for all academic batches.</p>', false);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.pages.refund'))
        ->assertOk()
        ->assertSee('Refund Policy');

    // Setting Refund Policy to inactive returns 404 publicly and hides it from footer
    $this->actingAs($admin, 'admin')
        ->put(route('admin.pages.refund.update'), [
            'title' => 'Updated Refund Guidelines',
            'description' => '<p>Draft refund guidelines.</p>',
            'status' => ClassStatus::Inactive->value,
        ])
        ->assertRedirect();

    expect(PolicyPage::query()->where('slug', PolicyPage::SLUG_REFUND)->value('status'))
        ->toBe(ClassStatus::Inactive);

    $this->get(route('policies.refund'))->assertNotFound();

    $this->get(route('courses'))
        ->assertOk()
        ->assertSee(route('policies.terms'))
        ->assertDontSee(route('policies.refund'));
});
