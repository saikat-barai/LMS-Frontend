<?php

namespace Database\Seeders;

use App\Enums\ClassStatus;
use App\Models\AcademicClass;
use App\Models\Batch;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\StudentPayment;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Seed sample students with multi-course enrollments and payment records
     * linked to existing classes, batches, and courses.
     */
    public function run(): void
    {
        $academicClass = AcademicClass::query()->orderBy('sort_order')->first();
        $batch = Batch::query()->orderBy('sort_order')->first();
        $courses = Course::query()->orderBy('sort_order')->get();

        $students = [
            [
                'student_code' => 'ZA-26001',
                'name' => 'Tasnim Mahi',
                'phone' => '01712345678',
                'guardian_phone' => '01819000001',
                'whatsapp_number' => '01712345678',
                'email' => 'tasnim.mahi@example.com',
                'date_of_birth' => '2009-05-14',
                'gender' => 'male',
                'class_id' => $academicClass?->id,
                'batch_id' => $batch?->id,
                'institution' => 'Notre Dame College, Dhaka',
                'address' => 'House 14, Road 07, Dhanmondi, Dhaka-1205',
                'password' => '12345678',
                'status' => ClassStatus::Active->value,
            ],
            [
                'student_code' => 'ZA-26002',
                'name' => 'Nusrat Jahan Mim',
                'phone' => '01798765432',
                'guardian_phone' => '01911223344',
                'whatsapp_number' => '01798765432',
                'email' => 'nusrat.mim@example.com',
                'date_of_birth' => '2010-08-22',
                'gender' => 'female',
                'class_id' => $academicClass?->id,
                'batch_id' => $batch?->id,
                'institution' => 'Viqarunnisa Noon School & College',
                'address' => 'Bailey Road, Ramna, Dhaka-1000',
                'password' => '12345678',
                'status' => ClassStatus::Active->value,
            ],
        ];

        foreach ($students as $idx => $data) {
            $student = Student::query()->firstOrCreate(
                ['phone' => $data['phone']],
                $data
            );

            $targetCourse = $courses->get($idx) ?? $courses->first();

            if ($targetCourse && ! Enrollment::query()->where('student_id', $student->id)->where('course_id', $targetCourse->id)->exists()) {
                $fee = $targetCourse->effectivePrice();
                $paid = $idx === 0 ? $fee : (int) round($fee * 0.5);
                $due = max(0, $fee - $paid);
                $paymentStatus = $due === 0 ? 'paid' : ($paid > 0 ? 'partial' : 'due');

                $enrollment = Enrollment::query()->create([
                    'enrollment_code' => Enrollment::generateCode(),
                    'student_id' => $student->id,
                    'course_id' => $targetCourse->id,
                    'course_fee' => $fee,
                    'discount_amount' => 0,
                    'payable_amount' => $fee,
                    'paid_amount' => $paid,
                    'due_amount' => $due,
                    'payment_status' => $paymentStatus,
                    'status' => 'active',
                    'enrolled_at' => now()->subDays(5 - $idx),
                ]);

                if ($paid > 0) {
                    StudentPayment::query()->create([
                        'invoice_no' => StudentPayment::generateInvoiceNo(),
                        'student_id' => $student->id,
                        'enrollment_id' => $enrollment->id,
                        'course_id' => $targetCourse->id,
                        'amount' => $paid,
                        'payment_method' => $idx === 0 ? 'bkash' : 'cash',
                        'payment_month' => now()->format('F Y'),
                        'status' => 'paid',
                        'paid_at' => now()->subDays(5 - $idx),
                    ]);
                }
            }
        }
    }
}
