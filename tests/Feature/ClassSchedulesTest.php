<?php

use App\Enums\AdminRole;
use App\Enums\AdminStatus;
use App\Enums\ClassStatus;
use App\Models\AcademicClass;
use App\Models\Admin;
use App\Models\Batch;
use App\Models\ClassSchedule;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createScheduleAdmin(): Admin
{
    return Admin::query()->create([
        'name' => 'Schedule Admin',
        'phone' => '01755555555',
        'email' => 'scheduleadmin@zacademy.edu',
        'role' => AdminRole::SuperAdmin->value,
        'password' => '12345678',
        'status' => AdminStatus::Active->value,
    ]);
}

function seedScheduleFixture(): array
{
    $class10 = AcademicClass::query()->create([
        'name' => 'Class 10',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $batch = Batch::query()->create([
        'class_id' => $class10->id,
        'name' => 'SSC 27',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $teacher = Admin::query()->create([
        'name' => 'Niaz Morshed Faysal',
        'phone' => '01700000111',
        'role' => AdminRole::Teacher->value,
        'designation' => 'Lead Physics Instructor',
        'password' => '12345678',
        'status' => AdminStatus::Active->value,
        'sort_order' => 1,
    ]);

    $onlineCourse = Course::query()->create([
        'type' => 'single',
        'delivery_mode' => 'online',
        'billing_type' => 'one_time',
        'class_id' => $class10->id,
        'batch_id' => $batch->id,
        'title' => 'SSC Physics Online Live Batch',
        'slug' => 'ssc-physics-online-live-batch',
        'regular_price' => 2000,
        'status' => ClassStatus::Active->value,
    ]);

    $offlineCourse = Course::query()->create([
        'type' => 'single',
        'delivery_mode' => 'offline',
        'billing_type' => 'monthly',
        'class_id' => $class10->id,
        'batch_id' => $batch->id,
        'title' => 'SSC Chemistry Campus Batch',
        'slug' => 'ssc-chemistry-campus-batch',
        'regular_price' => 1500,
        'status' => ClassStatus::Active->value,
    ]);

    $enrolledStudent = Student::query()->create([
        'student_code' => 'ZA-26401',
        'name' => 'Sadia Afrin',
        'phone' => '01711000401',
        'password' => 'secret123',
        'class_id' => $class10->id,
        'batch_id' => $batch->id,
        'status' => ClassStatus::Active->value,
    ]);

    $otherStudent = Student::query()->create([
        'student_code' => 'ZA-26402',
        'name' => 'Tanvir Ahmed',
        'phone' => '01711000402',
        'password' => 'secret123',
        'class_id' => $class10->id,
        'batch_id' => $batch->id,
        'status' => ClassStatus::Active->value,
    ]);

    Enrollment::query()->create([
        'enrollment_code' => 'ENR-26401',
        'student_id' => $enrolledStudent->id,
        'course_id' => $onlineCourse->id,
        'billing_type' => 'one_time',
        'course_fee' => 2000,
        'payable_amount' => 2000,
        'paid_amount' => 2000,
        'due_amount' => 0,
        'payment_status' => 'paid',
        'status' => 'active',
        'enrolled_at' => now(),
    ]);

    return compact('teacher', 'onlineCourse', 'offlineCourse', 'enrolledStudent', 'otherStudent');
}

it('validates and manages online and offline class schedules in admin', function () {
    $admin = createScheduleAdmin();
    $data = seedScheduleFixture();

    // Online schedule requires a valid meeting_link
    $this->actingAs($admin, 'admin')
        ->post(route('admin.schedules.store'), [
            'course_id' => $data['onlineCourse']->id,
            'title' => 'Vector Lecture 01',
            'mode' => 'online',
            'scheduled_date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '20:30',
            'status' => 'scheduled',
        ])
        ->assertSessionHasErrors('meeting_link');

    // Create online schedule with Google Meet link
    $this->actingAs($admin, 'admin')
        ->post(route('admin.schedules.store'), [
            'course_id' => $data['onlineCourse']->id,
            'admin_id' => $data['teacher']->id,
            'title' => 'Vector Lecture 01 (Meet)',
            'mode' => 'online',
            'scheduled_date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '20:30',
            'end_time' => '22:00',
            'meeting_link' => 'https://meet.google.com/zihad-phys-01',
            'status' => 'scheduled',
        ])
        ->assertRedirect();

    // Create offline schedule without meeting_link
    $this->actingAs($admin, 'admin')
        ->post(route('admin.schedules.store'), [
            'course_id' => $data['offlineCourse']->id,
            'admin_id' => $data['teacher']->id,
            'title' => 'Periodic Table Offline',
            'mode' => 'offline',
            'scheduled_date' => now()->addDays(2)->format('Y-m-d'),
            'start_time' => '16:00',
            'location' => 'Dhanmondi Campus Room 302',
            'status' => 'scheduled',
        ])
        ->assertRedirect();

    $onlineSchedule = ClassSchedule::query()->where('title', 'Vector Lecture 01 (Meet)')->first();
    $offlineSchedule = ClassSchedule::query()->where('title', 'Periodic Table Offline')->first();

    expect($onlineSchedule)->not->toBeNull()
        ->and($onlineSchedule->meeting_link)->toBe('https://meet.google.com/zihad-phys-01')
        ->and($offlineSchedule)->not->toBeNull()
        ->and($offlineSchedule->meeting_link)->toBeNull()
        ->and($offlineSchedule->location)->toBe('Dhanmondi Campus Room 302');

    // Transition status to live
    $this->actingAs($admin, 'admin')
        ->patch(route('admin.schedules.status', $onlineSchedule), ['status' => 'live'])
        ->assertRedirect();

    expect($onlineSchedule->fresh()->isLiveNow())->toBeTrue();

    // Admin index renders both schedules cleanly
    $this->actingAs($admin, 'admin')
        ->get(route('admin.schedules.index'))
        ->assertOk()
        ->assertSee('Vector Lecture 01 (Meet)')
        ->assertSee('Periodic Table Offline')
        ->assertSee('LIVE NOW');

    // Delete offline schedule
    $this->actingAs($admin, 'admin')
        ->delete(route('admin.schedules.destroy', $offlineSchedule))
        ->assertRedirect();

    expect(ClassSchedule::query()->count())->toBe(1);
});

it('shows live Google Meet class alerts and schedules only to enrolled students across portal pages', function () {
    $data = seedScheduleFixture();

    ClassSchedule::query()->create([
        'course_id' => $data['onlineCourse']->id,
        'admin_id' => $data['teacher']->id,
        'title' => '3D Vector Resolution Live',
        'mode' => 'online',
        'scheduled_date' => now()->format('Y-m-d'),
        'start_time' => now()->subMinutes(10)->format('H:i'),
        'end_time' => now()->addMinutes(50)->format('H:i'),
        'meeting_link' => 'https://meet.google.com/live-vector-class',
        'status' => 'live',
    ]);

    ClassSchedule::query()->create([
        'course_id' => $data['onlineCourse']->id,
        'admin_id' => $data['teacher']->id,
        'title' => 'Torque & Momentum Upcoming',
        'mode' => 'online',
        'scheduled_date' => now()->addDays(2)->format('Y-m-d'),
        'start_time' => '21:00',
        'meeting_link' => 'https://meet.google.com/upcoming-torque',
        'status' => 'scheduled',
    ]);

    ClassSchedule::query()->create([
        'course_id' => $data['offlineCourse']->id,
        'title' => 'Unenrolled Chemistry Offline',
        'mode' => 'offline',
        'scheduled_date' => now()->addDay()->format('Y-m-d'),
        'start_time' => '15:00',
        'location' => 'Campus Room 204',
        'status' => 'scheduled',
    ]);

    // Enrolled student sees live Google Meet banner, upcoming class, classroom & notifications
    $this->actingAs($data['enrolledStudent'], 'student')
        ->get(route('student.dashboard'))
        ->assertOk()
        ->assertSee('LIVE NOW')
        ->assertSee('3D Vector Resolution Live')
        ->assertSee('https://meet.google.com/live-vector-class')
        ->assertSee('Torque &amp; Momentum Upcoming', false)
        ->assertDontSee('Unenrolled Chemistry Offline');

    $this->actingAs($data['enrolledStudent'], 'student')
        ->get(route('student.classroom'))
        ->assertOk()
        ->assertSee('3D Vector Resolution Live')
        ->assertSee('https://meet.google.com/live-vector-class')
        ->assertSee('https://meet.google.com/upcoming-torque')
        ->assertDontSee('Unenrolled Chemistry Offline');

    $this->actingAs($data['enrolledStudent'], 'student')
        ->get(route('student.notifications'))
        ->assertOk()
        ->assertSee('3D Vector Resolution Live')
        ->assertSee('Join Google Meet')
        ->assertDontSee('Unenrolled Chemistry Offline');

    // Unenrolled student sees none of those schedules
    $this->actingAs($data['otherStudent'], 'student')
        ->get(route('student.dashboard'))
        ->assertOk()
        ->assertDontSee('3D Vector Resolution Live')
        ->assertDontSee('https://meet.google.com/live-vector-class');
});
