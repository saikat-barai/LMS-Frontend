<?php

use App\Enums\AdminRole;
use App\Enums\AdminStatus;
use App\Enums\ClassStatus;
use App\Models\Admin;
use App\Models\Subject;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders active instructors ordered by sort_order with assigned subjects ordered by sort_order, bio, designation, and social links', function () {
    $physics = Subject::query()->create([
        'name' => 'Physics',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $math = Subject::query()->create([
        'name' => 'Mathematics',
        'sort_order' => 2,
        'status' => ClassStatus::Active->value,
    ]);

    $unusedSubject = Subject::query()->create([
        'name' => 'Unused Subject',
        'sort_order' => 3,
        'status' => ClassStatus::Active->value,
    ]);

    // SuperAdmin should NOT show up on public instructors page
    Admin::query()->create([
        'name' => 'Hidden Super Admin',
        'phone' => '01700000001',
        'role' => AdminRole::SuperAdmin->value,
        'password' => '12345678',
        'status' => AdminStatus::Active->value,
        'sort_order' => 0,
    ]);

    // Inactive teacher should NOT show up
    $inactiveTeacher = Admin::query()->create([
        'name' => 'Inactive Teacher',
        'phone' => '01700000002',
        'role' => AdminRole::Teacher->value,
        'password' => '12345678',
        'status' => AdminStatus::Inactive->value,
        'sort_order' => 1,
    ]);
    $inactiveTeacher->subjects()->attach($physics->id);

    // Active teachers ordered by sort_order
    $secondTeacher = Admin::query()->create([
        'name' => 'Dr. Rafiul Alam',
        'phone' => '01700000004',
        'role' => AdminRole::Teacher->value,
        'designation' => 'Applied Chemistry, University of Dhaka',
        'bio' => 'Founder, Alam Chemistry Academy',
        'social_links' => [
            ['icon' => 'facebook', 'title' => 'Facebook', 'url' => 'https://facebook.com/rafiul'],
        ],
        'password' => '12345678',
        'status' => AdminStatus::Active->value,
        'sort_order' => 2,
    ]);
    $secondTeacher->subjects()->attach([$math->id]);

    $firstTeacher = Admin::query()->create([
        'name' => 'Niaz Morshed Faysal',
        'phone' => '01700000003',
        'role' => AdminRole::Teacher->value,
        'designation' => 'B.Sc. in CSE, AUST',
        'bio' => 'Founder & Lead Instructor, Physics Wing',
        'social_links' => [
            ['icon' => 'youtube', 'title' => 'YouTube', 'url' => 'https://youtube.com/@niaz'],
            ['icon' => 'facebook', 'title' => 'Facebook', 'url' => 'https://facebook.com/niaz'],
        ],
        'password' => '12345678',
        'status' => AdminStatus::Active->value,
        'sort_order' => 1,
    ]);
    $firstTeacher->subjects()->attach([$math->id, $physics->id]);

    $response = $this->get(route('instructors'));

    $response->assertOk()
        ->assertSee('All Teachers')
        ->assertSee('Niaz Morshed Faysal')
        ->assertSee('Dr. Rafiul Alam')
        ->assertSee('Founder &amp; Lead Instructor, Physics Wing', false)
        ->assertSee('B.Sc. in CSE, AUST')
        ->assertSee('https://youtube.com/@niaz')
        ->assertDontSee('Hidden Super Admin')
        ->assertDontSee('Inactive Teacher')
        ->assertDontSee('Unused Subject');

    $html = $response->getContent();
    expect(strpos($html, 'Physics'))->toBeLessThan(strpos($html, 'Mathematics'));
    expect(strpos($html, 'Niaz Morshed Faysal'))->toBeLessThan(strpos($html, 'Dr. Rafiul Alam'));
    expect(strpos($html, 'Founder &amp; Lead Instructor, Physics Wing'))->toBeLessThan(strpos($html, 'B.Sc. in CSE, AUST'));

    $homeResponse = $this->get(route('home'));
    $homeResponse->assertOk()
        ->assertSeeInOrder(['Niaz Morshed Faysal', 'Dr. Rafiul Alam'])
        ->assertSee('Physics')
        ->assertSee('https://youtube.com/@niaz')
        ->assertDontSee('Hidden Super Admin')
        ->assertDontSee('Inactive Teacher');
});
