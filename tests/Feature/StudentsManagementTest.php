<?php

use App\Enums\AdminRole;
use App\Enums\AdminStatus;
use App\Enums\ClassStatus;
use App\Models\AcademicClass;
use App\Models\Admin;
use App\Models\Batch;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\StudentPayment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

uses(RefreshDatabase::class);

function createStudentAdmin(): Admin
{
    return Admin::query()->create([
        'name' => 'Student Module Admin',
        'phone' => '01788888888',
        'email' => 'studentadmin@zacademy.edu',
        'role' => AdminRole::SuperAdmin->value,
        'password' => '12345678',
        'status' => AdminStatus::Active->value,
    ]);
}

function createStudentAcademicData(): array
{
    $academicClass = AcademicClass::query()->create([
        'name' => 'Class 10',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $batch = Batch::query()->create([
        'class_id' => $academicClass->id,
        'name' => 'Batch 26',
        'is_featured' => true,
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $singleCourse = Course::query()->create([
        'type' => 'single',
        'class_id' => $academicClass->id,
        'batch_id' => $batch->id,
        'title' => 'SSC Math Pro',
        'slug' => 'ssc-math-pro',
        'regular_price' => 2000,
        'sale_price' => 1500,
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $comboCourse = Course::query()->create([
        'type' => 'combo',
        'class_id' => $academicClass->id,
        'batch_id' => $batch->id,
        'title' => 'SSC Science Combo',
        'slug' => 'ssc-science-combo',
        'regular_price' => 5000,
        'sale_price' => 3500,
        'sort_order' => 2,
        'status' => ClassStatus::Active->value,
    ]);

    return compact('academicClass', 'batch', 'singleCourse', 'comboCourse');
}

it('renders students index with real-time search and status filtering', function () {
    $admin = createStudentAdmin();
    $data = createStudentAcademicData();

    Student::query()->create([
        'student_code' => 'ZA-26001',
        'name' => 'Tasnim Mahi',
        'phone' => '01711000001',
        'class_id' => $data['academicClass']->id,
        'batch_id' => $data['batch']->id,
        'institution' => 'Notre Dame College',
        'password' => '12345678',
        'status' => ClassStatus::Active->value,
    ]);

    Student::query()->create([
        'student_code' => 'ZA-26002',
        'name' => 'Nusrat Jahan Mim',
        'phone' => '01711000002',
        'class_id' => $data['academicClass']->id,
        'password' => '12345678',
        'status' => ClassStatus::Inactive->value,
    ]);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.students.index'))
        ->assertOk()
        ->assertSee('Tasnim Mahi')
        ->assertSee('Nusrat Jahan Mim');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.students.index', ['search' => 'Tasnim', 'status' => 'active']))
        ->assertOk()
        ->assertSee('Tasnim Mahi')
        ->assertDontSee('Nusrat Jahan Mim');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.students.index', ['status' => 'inactive']))
        ->assertOk()
        ->assertSee('Nusrat Jahan Mim')
        ->assertDontSee('Tasnim Mahi');
});

it('creates a student with multi-course enrollment and initial payment', function () {
    $admin = createStudentAdmin();
    $data = createStudentAcademicData();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.students.create'))
        ->assertOk()
        ->assertSee('Register New Student')
        ->assertSee('SSC Math Pro')
        ->assertSee('SSC Science Combo');

    $response = $this->actingAs($admin, 'admin')
        ->post(route('admin.students.store'), [
            'name' => 'Rafiqul Islam',
            'phone' => '01712345678',
            'guardian_phone' => '01812345678',
            'whatsapp_number' => '01712345678',
            'email' => 'rafiq@example.com',
            'date_of_birth' => '2008-05-15',
            'gender' => 'male',
            'class_id' => $data['academicClass']->id,
            'batch_id' => $data['batch']->id,
            'institution' => 'Dhaka College',
            'address' => 'Dhanmondi, Dhaka',
            'password' => 'secret123',
            'status' => ClassStatus::Active->value,
            'profile_image' => UploadedFile::fake()->image('avatar.jpg', 300, 300),
            'courses' => [$data['singleCourse']->id, $data['comboCourse']->id],
            'initial_paid' => 2000,
            'payment_method' => 'bkash',
            'payment_month' => 'December 2026',
        ]);

    $student = Student::query()->where('phone', '01712345678')->first();
    expect($student)->not->toBeNull();
    expect($student->student_code)->toStartWith('ZA-');
    expect($student->profile_image)->toEndWith('.webp');

    $response->assertRedirect(route('admin.students.show', $student));

    if ($student->profile_image && file_exists(public_path($student->profile_image))) {
        @unlink(public_path($student->profile_image));
    }

    expect($student->enrollments()->count())->toBe(2);
    expect((int) $student->enrollments()->sum('payable_amount'))->toBe(5000);
    expect((int) $student->enrollments()->sum('paid_amount'))->toBe(2000);
    expect((int) $student->enrollments()->sum('due_amount'))->toBe(3000);
    expect((int) $student->payments()->sum('amount'))->toBe(2000);
});

it('displays student 360 profile, updates details, enrolls extra courses, collects due payments, and deletes records', function () {
    $admin = createStudentAdmin();
    $data = createStudentAcademicData();

    $student = Student::query()->create([
        'student_code' => 'ZA-26010',
        'name' => 'Farhana Yasmin',
        'phone' => '01719998888',
        'gender' => 'female',
        'class_id' => $data['academicClass']->id,
        'batch_id' => $data['batch']->id,
        'password' => 'secret123',
        'status' => ClassStatus::Active->value,
    ]);

    // Edit & update student
    $this->actingAs($admin, 'admin')
        ->get(route('admin.students.edit', $student))
        ->assertOk()
        ->assertSee('Farhana Yasmin');

    $this->actingAs($admin, 'admin')
        ->put(route('admin.students.update', $student), [
            'name' => 'Farhana Akter',
            'phone' => '01719998888',
            'guardian_phone' => '01911223344',
            'whatsapp_number' => '01719998888',
            'email' => 'farhana@example.com',
            'gender' => 'female',
            'class_id' => $data['academicClass']->id,
            'batch_id' => $data['batch']->id,
            'institution' => 'Viqarunnisa Noon College',
            'address' => 'Bailey Road, Dhaka',
            'status' => ClassStatus::Active->value,
        ])
        ->assertRedirect(route('admin.students.show', $student));

    expect($student->fresh()->name)->toBe('Farhana Akter');

    // Enroll course with discount and partial payment
    $this->actingAs($admin, 'admin')
        ->post(route('admin.students.enroll', $student), [
            'course_ids' => [$data['singleCourse']->id],
            'discount_amount' => 300,
            'paid_amount' => 500,
            'payment_method' => 'cash',
            'payment_month' => 'December 2026',
            'notes' => 'Admission fee collected',
        ])
        ->assertRedirect();

    $enrollment = Enrollment::query()->where('student_id', $student->id)->first();
    expect($enrollment)->not->toBeNull();
    expect($enrollment->payable_amount)->toBe(1200);
    expect($enrollment->paid_amount)->toBe(500);
    expect($enrollment->due_amount)->toBe(700);
    expect($enrollment->payment_status)->toBe('partial');

    // Duplicate enrollment should be skipped
    $this->actingAs($admin, 'admin')
        ->post(route('admin.students.enroll', $student), [
            'course_ids' => [$data['singleCourse']->id],
        ])
        ->assertSessionHas('warning');

    // Record remaining due payment
    $this->actingAs($admin, 'admin')
        ->post(route('admin.students.payments.store', $student), [
            'enrollment_id' => $enrollment->id,
            'amount' => 700,
            'payment_method' => 'nagad',
            'payment_month' => '2027-01',
            'transaction_id' => 'NGD998877',
            'notes' => 'Final settlement',
        ])
        ->assertRedirect();

    $enrollment->refresh();
    expect($enrollment->paid_amount)->toBe(1200);
    expect($enrollment->due_amount)->toBe(0);
    expect($enrollment->payment_status)->toBe('paid');
    expect(StudentPayment::query()->where('student_id', $student->id)->count())->toBe(2);

    // Show 360 profile reflects paid data and lists active courses in enroll dropdown
    $this->actingAs($admin, 'admin')
        ->get(route('admin.students.show', $student))
        ->assertOk()
        ->assertSee('Farhana Akter')
        ->assertSee('SSC Math Pro')
        ->assertSee('SSC Science Combo')
        ->assertSee('January 2027')
        ->assertSee('NGD998877');

    // Remove enrollment
    $this->actingAs($admin, 'admin')
        ->delete(route('admin.students.enrollments.destroy', [$student, $enrollment]))
        ->assertRedirect();

    expect(Enrollment::query()->find($enrollment->id))->toBeNull();

    // Delete student
    $this->actingAs($admin, 'admin')
        ->delete(route('admin.students.destroy', $student))
        ->assertRedirect(route('admin.students.index'));

    expect(Student::query()->find($student->id))->toBeNull();
});
