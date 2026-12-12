<?php

use App\Enums\ClassStatus;
use App\Models\AcademicClass;
use App\Models\Batch;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createSampleCourseAndStudent(): array
{
    $class10 = AcademicClass::query()->create([
        'name' => 'Class 10',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $batch27 = Batch::query()->create([
        'class_id' => $class10->id,
        'name' => 'SSC 27',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $course = Course::query()->create([
        'type' => 'single',
        'delivery_mode' => 'online',
        'billing_type' => 'monthly',
        'duration_label' => '8 Months Program',
        'class_id' => $class10->id,
        'batch_id' => $batch27->id,
        'title' => 'SSC Physics Basic To Pro',
        'slug' => 'ssc-physics-basic-to-pro',
        'short_description' => 'Complete physics course with weekly model tests.',
        'regular_price' => 2000,
        'sale_price' => 1500,
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $student = Student::query()->create([
        'student_code' => 'ZA-26101',
        'name' => 'Nusrat Jahan Mim',
        'phone' => '01798765432',
        'password' => 'secret123',
        'class_id' => $class10->id,
        'batch_id' => $batch27->id,
        'status' => ClassStatus::Active->value,
    ]);

    return [$course, $student];
}

it('requires student login before enrolling and redirects back to the course page after authentication', function () {
    [$course, $student] = createSampleCourseAndStudent();

    $this->get(route('courses.show', $course->slug))
        ->assertOk()
        ->assertSee('Enroll Now')
        ->assertSee('openEnrollLoginModal()');

    $intendedUrl = route('courses.show', ['course' => $course->slug, 'enroll' => 1]);

    $this->post(route('courses.enroll', $course->slug), [
        'agree_terms' => '1',
        'agree_privacy' => '1',
    ])->assertRedirect(route('student.login', ['redirect' => $intendedUrl]));

    expect(Enrollment::query()->count())->toBe(0);

    $this->post(route('student.login.submit'), [
        'identity' => $student->phone,
        'password' => 'secret123',
        'redirect' => $intendedUrl,
    ])->assertRedirect($intendedUrl);

    $this->assertAuthenticatedAs($student, 'student');

    // Reject external open redirects and fall back to student dashboard
    $this->post(route('student.logout'));
    $this->post(route('student.login.submit'), [
        'identity' => $student->phone,
        'password' => 'secret123',
        'redirect' => 'https://evil.example.com/phish',
    ])->assertRedirect(route('student.dashboard'));
});

it('requires policy checkboxes when an authenticated student confirms enrollment', function () {
    [$course, $student] = createSampleCourseAndStudent();

    $this->actingAs($student, 'student')
        ->get(route('courses.show', $course->slug))
        ->assertOk()
        ->assertSee(route('policies.terms'))
        ->assertSee(route('policies.refund'))
        ->assertDontSee('name="agree_privacy"', false);

    $this->actingAs($student, 'student')
        ->post(route('courses.enroll', $course->slug), [
            'notes' => 'Evening batch preferred',
        ])
        ->assertSessionHasErrors(['agree_terms', 'agree_refund']);

    expect(Enrollment::query()->count())->toBe(0);
});

it('enrolls an authenticated student, assigns the course to student portal, and blocks duplicates', function () {
    [$course, $student] = createSampleCourseAndStudent();

    $this->actingAs($student, 'student')
        ->post(route('courses.enroll', $course->slug), [
            'agree_terms' => '1',
            'agree_refund' => '1',
            'notes' => 'Evening batch preferred',
        ])
        ->assertRedirect(route('student.courses'))
        ->assertSessionHas('success');

    $enrollment = Enrollment::query()
        ->where('student_id', $student->id)
        ->where('course_id', $course->id)
        ->first();

    expect($enrollment)->not->toBeNull()
        ->and($enrollment->billing_type)->toBe('monthly')
        ->and($enrollment->course_fee)->toBe(1500)
        ->and($enrollment->monthly_fee)->toBe(1500)
        ->and($enrollment->payable_amount)->toBe(1500)
        ->and($enrollment->due_amount)->toBe(1500)
        ->and($enrollment->payment_status)->toBe('due')
        ->and($enrollment->status)->toBe('active')
        ->and($enrollment->notes)->toBe('Evening batch preferred');

    // Student portal views show the newly assigned enrollment dynamically
    $this->actingAs($student, 'student')
        ->get(route('student.courses'))
        ->assertOk()
        ->assertSee('SSC Physics Basic To Pro')
        ->assertSee('#'.$enrollment->enrollment_code)
        ->assertSee('01 Enrolled Course');

    $this->actingAs($student, 'student')
        ->get(route('student.dashboard'))
        ->assertOk()
        ->assertSee('SSC Physics Basic To Pro')
        ->assertSee('৳1,500');

    $this->actingAs($student, 'student')
        ->get(route('student.orders'))
        ->assertOk()
        ->assertSee('SSC Physics Basic To Pro')
        ->assertSee('#'.$enrollment->enrollment_code);

    // Course details now shows Already Enrolled for this student
    $this->actingAs($student, 'student')
        ->get(route('courses.show', $course->slug))
        ->assertOk()
        ->assertSee('Already Enrolled')
        ->assertSee('Go to My Courses');

    // Duplicate POST does not create a second enrollment
    $this->actingAs($student, 'student')
        ->post(route('courses.enroll', $course->slug), [
            'agree_terms' => '1',
            'agree_refund' => '1',
        ])
        ->assertRedirect(route('student.courses'))
        ->assertSessionHas('info');

    expect(Enrollment::query()->where('student_id', $student->id)->count())->toBe(1);
});
