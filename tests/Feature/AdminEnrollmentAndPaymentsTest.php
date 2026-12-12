<?php

use App\Enums\AdminRole;
use App\Enums\AdminStatus;
use App\Enums\ClassStatus;
use App\Models\AcademicClass;
use App\Models\Admin;
use App\Models\Batch;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Product;
use App\Models\ProductPurchase;
use App\Models\Student;
use App\Models\StudentPayment;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createAdminPaymentsTestUser(): Admin
{
    return Admin::query()->create([
        'name' => 'Accounts Admin',
        'phone' => '01777777777',
        'email' => 'accountsadmin@zacademy.edu',
        'role' => AdminRole::SuperAdmin->value,
        'password' => '12345678',
        'status' => AdminStatus::Active->value,
    ]);
}

function seedEnrollmentAccountingFixture(): array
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

    $courseA = Course::query()->create([
        'type' => 'single',
        'delivery_mode' => 'online',
        'billing_type' => 'one_time',
        'class_id' => $class10->id,
        'batch_id' => $batch->id,
        'title' => 'SSC Math Master Batch',
        'slug' => 'ssc-math-master-batch',
        'regular_price' => 2500,
        'sale_price' => 2000,
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $courseB = Course::query()->create([
        'type' => 'single',
        'delivery_mode' => 'offline',
        'billing_type' => 'monthly',
        'class_id' => $class10->id,
        'batch_id' => $batch->id,
        'title' => 'SSC Chemistry Monthly',
        'slug' => 'ssc-chemistry-monthly',
        'regular_price' => 1500,
        'sort_order' => 2,
        'status' => ClassStatus::Active->value,
    ]);

    $paidStudent = Student::query()->create([
        'student_code' => 'ZA-26201',
        'name' => 'Tariqul Islam',
        'phone' => '01711000201',
        'password' => 'secret123',
        'class_id' => $class10->id,
        'batch_id' => $batch->id,
        'status' => ClassStatus::Active->value,
    ]);

    $dueStudent = Student::query()->create([
        'student_code' => 'ZA-26202',
        'name' => 'Farhana Yasmin',
        'phone' => '01711000202',
        'password' => 'secret123',
        'class_id' => $class10->id,
        'batch_id' => $batch->id,
        'status' => ClassStatus::Active->value,
    ]);

    $paidEnrollment = Enrollment::query()->create([
        'enrollment_code' => 'ENR-26201',
        'student_id' => $paidStudent->id,
        'course_id' => $courseA->id,
        'billing_type' => 'one_time',
        'course_fee' => 2000,
        'monthly_fee' => 0,
        'discount_amount' => 0,
        'payable_amount' => 2000,
        'paid_amount' => 2000,
        'due_amount' => 0,
        'payment_status' => 'paid',
        'status' => 'active',
        'enrolled_at' => now(),
    ]);

    $payment = StudentPayment::query()->create([
        'invoice_no' => 'INV-2026-2001',
        'student_id' => $paidStudent->id,
        'enrollment_id' => $paidEnrollment->id,
        'course_id' => $courseA->id,
        'amount' => 2000,
        'payment_method' => 'bkash',
        'payment_month' => now()->format('F Y'),
        'transaction_id' => 'TRX998877',
        'status' => 'paid',
        'paid_at' => now(),
    ]);

    $dueEnrollment = Enrollment::query()->create([
        'enrollment_code' => 'ENR-26202',
        'student_id' => $dueStudent->id,
        'course_id' => $courseA->id,
        'billing_type' => 'one_time',
        'course_fee' => 2000,
        'monthly_fee' => 0,
        'discount_amount' => 0,
        'payable_amount' => 2000,
        'paid_amount' => 500,
        'due_amount' => 1500,
        'payment_status' => 'partial',
        'status' => 'active',
        'enrolled_at' => now(),
    ]);

    $monthlyDueEnrollment = Enrollment::query()->create([
        'enrollment_code' => 'ENR-26203',
        'student_id' => $dueStudent->id,
        'course_id' => $courseB->id,
        'billing_type' => 'monthly',
        'course_fee' => 1500,
        'monthly_fee' => 1500,
        'discount_amount' => 0,
        'payable_amount' => 1500,
        'paid_amount' => 0,
        'due_amount' => 1500,
        'payment_status' => 'due',
        'status' => 'active',
        'enrolled_at' => now(),
    ]);

    return compact(
        'courseA',
        'courseB',
        'paidStudent',
        'dueStudent',
        'paidEnrollment',
        'dueEnrollment',
        'monthlyDueEnrollment',
        'payment'
    );
}

it('uses Asia/Dhaka as the application timezone', function () {
    expect(config('app.timezone'))->toBe('Asia/Dhaka');
});

it('displays course-wise enrollment counts and per-course student details in admin', function () {
    $admin = createAdminPaymentsTestUser();
    $data = seedEnrollmentAccountingFixture();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.enrollments.index'))
        ->assertOk()
        ->assertSee('SSC Math Master Batch')
        ->assertSee('2 Students')
        ->assertSee('SSC Chemistry Monthly')
        ->assertSee('1 Student')
        ->assertSee(route('admin.enrollments.show', $data['courseA']));

    $this->actingAs($admin, 'admin')
        ->get(route('admin.enrollments.show', $data['courseA']))
        ->assertOk()
        ->assertSee('Tariqul Islam')
        ->assertSee('#ENR-26201')
        ->assertSee('Farhana Yasmin')
        ->assertSee('#ENR-26202')
        ->assertSee('৳1,500');

    // Filter by payment_status=due/partial excludes paid student
    $this->actingAs($admin, 'admin')
        ->get(route('admin.enrollments.show', ['course' => $data['courseA'], 'payment_status' => 'partial']))
        ->assertOk()
        ->assertSee('Farhana Yasmin')
        ->assertDontSee('Tariqul Islam');
});

it('displays payment history and due payments accurately and updates dashboard KPIs', function () {
    $admin = createAdminPaymentsTestUser();
    $data = seedEnrollmentAccountingFixture();

    // Payment History page
    $this->actingAs($admin, 'admin')
        ->get(route('admin.payments.index'))
        ->assertOk()
        ->assertSee('#INV-2026-2001')
        ->assertSee('TRX998877')
        ->assertSee('Tariqul Islam')
        ->assertSee('৳2,000');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.payments.index', ['method' => 'nagad']))
        ->assertOk()
        ->assertDontSee('#INV-2026-2001');

    // Due Payments page shows partial/due enrollments and hides paid enrollments, with Student 360 monthly calendar modal
    $this->actingAs($admin, 'admin')
        ->get(route('admin.due-payments.index'))
        ->assertOk()
        ->assertSee('Farhana Yasmin')
        ->assertSee('#ENR-26202')
        ->assertSee('#ENR-26203')
        ->assertSee('data-open-monthly-ledger', false)
        ->assertSee('student-monthly-ledger-modal', false)
        ->assertSee('ml-calendar-grid', false)
        ->assertSee('data-pay-enrollment', false)
        ->assertDontSee('#ENR-26201');

    $dashProduct = Product::query()->create([
        'title' => 'Z Academy Batch Hoodie',
        'slug' => 'z-academy-batch-hoodie',
        'regular_price' => 950,
        'sale_price' => 750,
        'stock' => 14,
        'status' => ClassStatus::Active->value,
    ]);

    ProductPurchase::query()->create([
        'order_code' => 'PRD-26901',
        'product_id' => $dashProduct->id,
        'student_id' => $data['paidStudent']->id,
        'quantity' => 1,
        'unit_price' => 750,
        'discount_amount' => 0,
        'total_amount' => 750,
        'paid_amount' => 750,
        'due_amount' => 0,
        'payment_method' => 'cash',
        'payment_status' => 'paid',
        'purchased_at' => now(),
    ]);

    // Admin Dashboard Overview renders live counts & recent records across all modules
    $this->actingAs($admin, 'admin')
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('#INV-2026-2001')
        ->assertSee('Tariqul Islam')
        ->assertSee('Farhana Yasmin')
        ->assertSee('SSC Math Master Batch')
        ->assertSee('Z Academy Batch Hoodie')
        ->assertSee('#PRD-26901')
        ->assertSee('14 pcs');
});
