<?php

use App\Enums\AdminRole;
use App\Enums\AdminStatus;
use App\Enums\ClassStatus;
use App\Models\AcademicClass;
use App\Models\Admin;
use App\Models\Batch;
use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function setupCourseInstructorsContext(): array
{
    $admin = Admin::query()->create([
        'name' => 'Super Admin',
        'phone' => '01700000010',
        'email' => 'admin@zacademy.edu',
        'role' => AdminRole::SuperAdmin->value,
        'password' => '12345678',
        'status' => AdminStatus::Active->value,
    ]);

    $teacherOne = Admin::query()->create([
        'name' => 'Niaz Morshed Faysal',
        'phone' => '01700000011',
        'email' => 'niaz@zacademy.edu',
        'role' => AdminRole::Teacher->value,
        'designation' => 'Senior Physics Instructor',
        'password' => '12345678',
        'status' => AdminStatus::Active->value,
    ]);

    $teacherTwo = Admin::query()->create([
        'name' => 'Rafiul Islam',
        'phone' => '01700000012',
        'email' => 'rafiul@zacademy.edu',
        'role' => AdminRole::Teacher->value,
        'designation' => 'Chemistry Instructor',
        'password' => '12345678',
        'status' => AdminStatus::Active->value,
    ]);

    $academicClass = AcademicClass::query()->create([
        'name' => 'Class 10',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $batch = Batch::query()->create([
        'class_id' => $academicClass->id,
        'name' => 'Batch 26',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $singleCourse = Course::query()->create([
        'type' => 'single',
        'delivery_mode' => 'online',
        'class_id' => $academicClass->id,
        'batch_id' => $batch->id,
        'title' => 'SSC Exam 2027',
        'slug' => 'ssc-exam-2027',
        'regular_price' => 2000,
        'sale_price' => 1500,
        'status' => ClassStatus::Active->value,
    ]);

    $comboCourse = Course::query()->create([
        'type' => 'combo',
        'delivery_mode' => 'offline',
        'class_id' => $academicClass->id,
        'batch_id' => $batch->id,
        'title' => 'HSC 28 All-in-One Combo',
        'slug' => 'hsc-28-all-in-one-combo',
        'regular_price' => 6000,
        'sale_price' => 2990,
        'combo_items' => ['Bangla Basic To Pro', 'English Basic To Pro'],
        'status' => ClassStatus::Active->value,
    ]);

    return compact('admin', 'teacherOne', 'teacherTwo', 'singleCourse', 'comboCourse');
}

it('renders the assign instructors page for authenticated admin', function () {
    ['admin' => $admin] = setupCourseInstructorsContext();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.course-instructors.index'))
        ->assertOk()
        ->assertSee('Assign Instructors', false)
        ->assertSee('Select Course / Combo', false);
});

it('assigns multiple instructors to a course and updates or removes them cleanly', function () {
    ['admin' => $admin, 'teacherOne' => $teacherOne, 'teacherTwo' => $teacherTwo, 'singleCourse' => $singleCourse, 'comboCourse' => $comboCourse] = setupCourseInstructorsContext();

    // Assign both instructors to the single course
    $this->actingAs($admin, 'admin')
        ->post(route('admin.course-instructors.store'), [
            'course_id' => $singleCourse->id,
            'instructors' => [$teacherOne->id, $teacherTwo->id],
        ])
        ->assertRedirect(route('admin.course-instructors.index'));

    $singleCourse->refresh();
    expect($singleCourse->instructors->pluck('id')->all())
        ->toEqualCanonicalizing([$teacherOne->id, $teacherTwo->id]);

    // Assign one instructor to the combo pack
    $this->actingAs($admin, 'admin')
        ->post(route('admin.course-instructors.store'), [
            'course_id' => $comboCourse->id,
            'instructors' => [$teacherTwo->id],
        ])
        ->assertRedirect(route('admin.course-instructors.index'));

    // Filter by type & search (check paginated assignedCourses dataset)
    $comboFilterResponse = $this->actingAs($admin, 'admin')
        ->get(route('admin.course-instructors.index', ['type' => 'combo']))
        ->assertOk()
        ->assertSee('HSC 28 All-in-One Combo');

    expect($comboFilterResponse->viewData('assignedCourses')->pluck('id')->all())
        ->toBe([$comboCourse->id]);

    $searchFilterResponse = $this->actingAs($admin, 'admin')
        ->get(route('admin.course-instructors.index', ['search' => 'Niaz']))
        ->assertOk()
        ->assertSee('SSC Exam 2027');

    expect($searchFilterResponse->viewData('assignedCourses')->pluck('id')->all())
        ->toBe([$singleCourse->id]);

    // Update assignment on single course to only teacherTwo
    $this->actingAs($admin, 'admin')
        ->put(route('admin.course-instructors.update', $singleCourse), [
            'instructors' => [$teacherTwo->id],
        ])
        ->assertRedirect(route('admin.course-instructors.index'));

    $singleCourse->refresh();
    expect($singleCourse->instructors->pluck('id')->all())->toBe([$teacherTwo->id]);

    // Detach instructors without deleting the course
    $this->actingAs($admin, 'admin')
        ->delete(route('admin.course-instructors.destroy', $singleCourse))
        ->assertRedirect(route('admin.course-instructors.index'));

    $singleCourse->refresh();
    expect($singleCourse->instructors)->toHaveCount(0)
        ->and(Course::query()->whereKey($singleCourse->id)->exists())->toBeTrue();
});

it('rejects assigning non teacher admins as course instructors', function () {
    ['admin' => $admin, 'singleCourse' => $singleCourse] = setupCourseInstructorsContext();

    $this->actingAs($admin, 'admin')
        ->post(route('admin.course-instructors.store'), [
            'course_id' => $singleCourse->id,
            'instructors' => [$admin->id],
        ])
        ->assertSessionHasErrors('instructors.0');
});
