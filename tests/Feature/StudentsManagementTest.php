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
use Illuminate\Support\Facades\Hash;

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

it('supports monthly recurring coaching courses and tracks month-by-month payments', function () {
    $admin = createStudentAdmin();
    $data = createStudentAcademicData();

    $monthlyCourse = Course::query()->create([
        'type' => 'single',
        'delivery_mode' => 'offline',
        'billing_type' => 'monthly',
        'duration_label' => '1 Year Coaching',
        'class_id' => $data['academicClass']->id,
        'batch_id' => $data['batch']->id,
        'title' => 'SSC Physics Monthly Batch',
        'slug' => 'ssc-physics-monthly-batch',
        'regular_price' => 1200,
        'sale_price' => 1000,
        'sort_order' => 3,
        'status' => ClassStatus::Active->value,
    ]);

    $student = Student::query()->create([
        'student_code' => 'ZA-26020',
        'name' => 'Tanvir Ahmed',
        'phone' => '01722334455',
        'gender' => 'male',
        'class_id' => $data['academicClass']->id,
        'batch_id' => $data['batch']->id,
        'password' => 'secret123',
        'status' => ClassStatus::Active->value,
    ]);

    $currentMonth = now()->format('Y-m');
    $currentMonthLabel = now()->format('F Y');
    $nextMonth = now()->addMonth()->format('Y-m');
    $nextMonthLabel = now()->addMonth()->format('F Y');

    // Enroll student into monthly course paying current month fee
    $this->actingAs($admin, 'admin')
        ->post(route('admin.students.enroll', $student), [
            'course_ids' => [$monthlyCourse->id],
            'discount_amount' => 0,
            'paid_amount' => 1000,
            'payment_method' => 'cash',
            'payment_month' => $currentMonth,
        ])
        ->assertRedirect();

    $enrollment = Enrollment::query()->where('student_id', $student->id)->first();
    expect($enrollment)->not->toBeNull();
    expect($enrollment->billing_type)->toBe('monthly');
    expect($enrollment->monthly_fee)->toBe(1000);
    expect($enrollment->paid_amount)->toBe(1000);
    expect($enrollment->due_amount)->toBe(0);
    expect($enrollment->payment_status)->toBe('paid');

    // Collect next month tuition as recurring payment
    $this->actingAs($admin, 'admin')
        ->post(route('admin.students.payments.store', $student), [
            'enrollment_id' => $enrollment->id,
            'amount' => 1000,
            'payment_method' => 'bkash',
            'payment_month' => $nextMonth,
        ])
        ->assertRedirect();

    $enrollment->refresh();
    expect($enrollment->paid_amount)->toBe(2000);
    expect($enrollment->due_amount)->toBe(0);
    expect($enrollment->paidMonths())->toContain($currentMonthLabel, $nextMonthLabel);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.students.show', $student))
        ->assertOk()
        ->assertSee('Monthly')
        ->assertSee('1 Year Coaching')
        ->assertSee($currentMonthLabel)
        ->assertSee($nextMonthLabel)
        ->assertSee('Collect Monthly');
});

it('tracks multi-month due amounts, toggles skipped months, and deletes mistaken payments cleanly', function () {
    $admin = createStudentAdmin();
    $data = createStudentAcademicData();

    $monthlyCourse = Course::query()->create([
        'type' => 'single',
        'delivery_mode' => 'offline',
        'billing_type' => 'monthly',
        'duration_label' => 'Monthly Tuition',
        'class_id' => $data['academicClass']->id,
        'batch_id' => $data['batch']->id,
        'title' => 'Higher Math Coaching',
        'slug' => 'higher-math-coaching',
        'regular_price' => 1000,
        'sale_price' => null,
        'sort_order' => 4,
        'status' => ClassStatus::Active->value,
    ]);

    $student = Student::query()->create([
        'student_code' => 'ZA-26030',
        'name' => 'Mahmud Hasan',
        'phone' => '01733445566',
        'gender' => 'male',
        'class_id' => $data['academicClass']->id,
        'batch_id' => $data['batch']->id,
        'password' => 'secret123',
        'status' => ClassStatus::Active->value,
    ]);

    $twoMonthsAgo = now()->startOfMonth()->subMonths(2);
    $skippedMonthLabel = now()->startOfMonth()->subMonth()->format('F Y');
    $currentMonthLabel = now()->startOfMonth()->format('F Y');

    $enrollment = Enrollment::query()->create([
        'enrollment_code' => Enrollment::generateCode(),
        'student_id' => $student->id,
        'course_id' => $monthlyCourse->id,
        'billing_type' => 'monthly',
        'course_fee' => 1000,
        'monthly_fee' => 1000,
        'discount_amount' => 0,
        'payable_amount' => 1000,
        'paid_amount' => 0,
        'due_amount' => 1000,
        'payment_status' => 'due',
        'status' => 'active',
        'enrolled_at' => $twoMonthsAgo,
    ]);

    // Pay only the earliest month -> 2 remaining months due (2000)
    $this->actingAs($admin, 'admin')
        ->post(route('admin.students.payments.store', $student), [
            'enrollment_id' => $enrollment->id,
            'amount' => 1000,
            'payment_method' => 'cash',
            'payment_month' => $twoMonthsAgo->format('Y-m'),
        ])
        ->assertRedirect();

    $enrollment->refresh();
    expect($enrollment->paid_amount)->toBe(1000);
    expect($enrollment->due_amount)->toBe(2000);
    expect($enrollment->payment_status)->toBe('partial');

    // Mark middle month as Skipped / Not Attended -> due drops from 2000 to 1000
    $this->actingAs($admin, 'admin')
        ->post(route('admin.students.enrollments.toggle-skip-month', [$student, $enrollment]), [
            'month' => $skippedMonthLabel,
        ])
        ->assertRedirect();

    $enrollment->refresh();
    expect($enrollment->skippedMonths())->toContain($skippedMonthLabel);
    expect($enrollment->due_amount)->toBe(1000);

    // Record mistaken payment for current month (fully paid -> due drops to 0)
    $this->actingAs($admin, 'admin')
        ->post(route('admin.students.payments.store', $student), [
            'enrollment_id' => $enrollment->id,
            'amount' => 1000,
            'payment_method' => 'bkash',
            'payment_month' => $currentMonthLabel,
        ])
        ->assertRedirect();

    $enrollment->refresh();
    expect($enrollment->paid_amount)->toBe(2000);
    expect($enrollment->due_amount)->toBe(0);
    expect($enrollment->payment_status)->toBe('paid');

    // Delete the mistaken payment -> balances recalculate back cleanly
    $mistakenPayment = StudentPayment::query()
        ->where('enrollment_id', $enrollment->id)
        ->where('payment_month', $currentMonthLabel)
        ->firstOrFail();

    $this->actingAs($admin, 'admin')
        ->delete(route('admin.students.payments.destroy', [$student, $mistakenPayment]))
        ->assertRedirect();

    $enrollment->refresh();
    expect(StudentPayment::query()->find($mistakenPayment->id))->toBeNull();
    expect($enrollment->paid_amount)->toBe(1000);
    expect($enrollment->due_amount)->toBe(1000);
    expect($enrollment->payment_status)->toBe('partial');

    // Show page displays clean monthly summary and monthly ledger modal data
    $this->actingAs($admin, 'admin')
        ->get(route('admin.students.show', $student))
        ->assertOk()
        ->assertSee('1 Paid')
        ->assertSee('1 Due')
        ->assertSee('1 Off')
        ->assertSee('Collect Monthly')
        ->assertSee('Monthly Tuition Calendar')
        ->assertSee('Month-by-Month Ledger List');
});

it('registers a student from frontend and lists them in backend students module', function () {
    $admin = createStudentAdmin();
    $data = createStudentAcademicData();

    $this->get(route('student.register'))
        ->assertOk()
        ->assertSee('Class 10')
        ->assertSee('Batch 26');

    $response = $this->post(route('student.register.store'), [
        'name' => 'Sadia Rahman',
        'phone' => '01755667788',
        'guardian_phone' => '01855667788',
        'whatsapp_number' => '01755667788',
        'email' => 'sadia@example.com',
        'date_of_birth' => '2009-03-10',
        'gender' => 'female',
        'class_id' => $data['academicClass']->id,
        'batch_id' => $data['batch']->id,
        'institution' => 'Holy Cross College',
        'address' => 'Tejgaon, Dhaka',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
        'profile_image' => UploadedFile::fake()->image('sadia.jpg', 250, 250),
    ]);

    $response->assertRedirect(route('student.dashboard'));

    $student = Student::query()->where('phone', '01755667788')->first();
    expect($student)->not->toBeNull();
    expect($student->student_code)->toStartWith('ZA-');
    expect($student->profile_image)->toEndWith('.webp');
    expect(auth('student')->id())->toBe($student->id);

    if ($student->profile_image && file_exists(public_path($student->profile_image))) {
        @unlink(public_path($student->profile_image));
    }

    // Frontend dashboard displays registered student
    $this->get(route('student.dashboard'))
        ->assertOk()
        ->assertSee('Sadia Rahman')
        ->assertSee('#'.$student->student_code);

    // Backend Admin Students list immediately displays newly registered student
    $this->actingAs($admin, 'admin')
        ->get(route('admin.students.index'))
        ->assertOk()
        ->assertSee('Sadia Rahman')
        ->assertSee('01755667788')
        ->assertSee('#'.$student->student_code);

    // Logout and log back in via phone
    $this->post(route('student.logout'))
        ->assertRedirect(route('student.login'));

    expect(auth('student')->check())->toBeFalse();

    $this->post(route('student.login.submit'), [
        'identity' => '01755667788',
        'password' => 'secret123',
    ])->assertRedirect(route('student.dashboard'));

    expect(auth('student')->id())->toBe($student->id);

    // Student without profile photo shows 2-letter initials instead of dummy photo
    $noPhotoStudent = Student::query()->create([
        'student_code' => 'ZA-26099',
        'name' => 'Md Ataur',
        'phone' => '01766554433',
        'guardian_phone' => '01866554433',
        'whatsapp_number' => '01766554433',
        'gender' => 'male',
        'class_id' => $data['academicClass']->id,
        'batch_id' => $data['batch']->id,
        'institution' => 'Dhaka College',
        'address' => 'Dhaka',
        'profile_image' => null,
        'password' => 'secret123',
        'status' => ClassStatus::Active->value,
    ]);

    $this->actingAs($noPhotoStudent, 'student')
        ->get(route('student.profile'))
        ->assertOk()
        ->assertSee('Md Ataur')
        ->assertSee('MD')
        ->assertDontSee('instructor-niaz.jpg');

    // Update student profile photo & info from frontend portal
    $this->actingAs($noPhotoStudent, 'student')
        ->put(route('student.profile.update'), [
            'name' => 'Md Ataur Rahman',
            'phone' => '01766554433',
            'guardian_phone' => '01866554433',
            'whatsapp_number' => '01766554433',
            'email' => 'ataur@example.com',
            'date_of_birth' => '2009-05-14',
            'gender' => 'male',
            'class_id' => $data['academicClass']->id,
            'batch_id' => $data['batch']->id,
            'institution' => 'Notre Dame College',
            'address' => 'Dhanmondi, Dhaka',
            'profile_image' => UploadedFile::fake()->image('ataur.jpg', 250, 250),
        ])
        ->assertRedirect();

    $noPhotoStudent->refresh();
    expect($noPhotoStudent->name)->toBe('Md Ataur Rahman');
    expect($noPhotoStudent->institution)->toBe('Notre Dame College');
    expect($noPhotoStudent->profile_image)->toEndWith('.webp');

    if ($noPhotoStudent->profile_image && file_exists(public_path($noPhotoStudent->profile_image))) {
        @unlink(public_path($noPhotoStudent->profile_image));
    }

    // Password change from frontend profile
    $this->actingAs($noPhotoStudent, 'student')
        ->put(route('student.profile.password'), [
            'current_password' => 'secret123',
            'password' => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    expect(Hash::check('newsecret123', $noPhotoStudent->fresh()->password))->toBeTrue();
});
