<?php

namespace App\Http\Controllers\Backend;

use App\Enums\ClassStatus;
use App\Http\Controllers\Controller;
use App\Models\AcademicClass;
use App\Models\Batch;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\StudentPayment;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentsController extends Controller
{
    public function __construct(public ImageUploadService $imageUploadService) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $statusFilter = (string) $request->query('status', 'all');
        $tableReady = Schema::hasTable('students');

        if ($tableReady) {
            $students = Student::query()
                ->with(['academicClass', 'batch', 'enrollments.course', 'payments'])
                ->when(in_array($statusFilter, ClassStatus::values(), true), function ($query) use ($statusFilter): void {
                    $query->where('status', $statusFilter);
                })
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where(function ($q) use ($search): void {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('student_code', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhere('guardian_phone', 'like', "%{$search}%")
                            ->orWhere('whatsapp_number', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('institution', 'like', "%{$search}%")
                            ->orWhereHas('academicClass', function ($cq) use ($search): void {
                                $cq->where('name', 'like', "%{$search}%");
                            })
                            ->orWhereHas('batch', function ($bq) use ($search): void {
                                $bq->where('name', 'like', "%{$search}%");
                            })
                            ->orWhereHas('enrollments.course', function ($crq) use ($search): void {
                                $crq->where('title', 'like', "%{$search}%");
                            });
                    });
                })
                ->latest()
                ->paginate(10)
                ->withQueryString();
        } else {
            $students = new LengthAwarePaginator([], 0, 10, 1, [
                'path' => $request->url(),
                'query' => $request->query(),
            ]);
        }

        return view('backend.students.index', [
            'students' => $students,
            'courses' => $this->loadActiveCourses(),
            'search' => $search,
            'statusFilter' => $statusFilter,
            'tableReady' => $tableReady,
        ]);
    }

    public function create(): View
    {
        return view('backend.students.create', [
            'classes' => $this->loadAcademicClasses(),
            'batches' => $this->loadBatches(),
            'courses' => $this->loadActiveCourses(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'unique:students,phone'],
            'guardian_phone' => ['nullable', 'string', 'max:20'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255', 'unique:students,email'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'batch_id' => ['nullable', 'integer', 'exists:batches,id'],
            'institution' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'string', 'min:6'],
            'status' => ['required', Rule::in(ClassStatus::values())],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'courses' => ['nullable', 'array'],
            'courses.*' => ['integer', 'exists:courses,id'],
            'initial_paid' => ['nullable', 'integer', 'min:0'],
            'payment_method' => ['nullable', Rule::in(['cash', 'bkash', 'nagad', 'rocket', 'bank', 'online'])],
            'payment_month' => ['nullable', 'string', 'max:60'],
        ]);

        $imagePath = null;
        if ($request->hasFile('profile_image')) {
            $imagePath = $this->imageUploadService->uploadWebp($request->file('profile_image'), 'students');
        }

        $student = DB::transaction(function () use ($validated, $imagePath): Student {
            $student = Student::query()->create([
                'student_code' => Student::generateStudentCode(),
                'name' => trim((string) $validated['name']),
                'phone' => trim((string) $validated['phone']),
                'guardian_phone' => $this->cleanNullable($validated['guardian_phone'] ?? null),
                'whatsapp_number' => $this->cleanNullable($validated['whatsapp_number'] ?? null),
                'email' => $this->cleanNullable($validated['email'] ?? null),
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'],
                'class_id' => (int) $validated['class_id'],
                'batch_id' => ! empty($validated['batch_id']) ? (int) $validated['batch_id'] : null,
                'institution' => $this->cleanNullable($validated['institution'] ?? null),
                'address' => $this->cleanNullable($validated['address'] ?? null),
                'profile_image' => $imagePath,
                'password' => $validated['password'],
                'status' => $validated['status'],
            ]);

            $courseIds = $validated['courses'] ?? [];
            if (count($courseIds) > 0) {
                $selectedCourses = Course::query()->whereIn('id', $courseIds)->get();
                $remainingPaid = (int) ($validated['initial_paid'] ?? 0);
                $method = $validated['payment_method'] ?? 'cash';
                $month = $this->formatPaymentMonth($validated['payment_month'] ?? null);

                foreach ($selectedCourses as $course) {
                    $fee = $course->effectivePrice();
                    $allocate = min($remainingPaid, $fee);
                    $remainingPaid = max(0, $remainingPaid - $allocate);

                    $enrollment = Enrollment::query()->create([
                        'enrollment_code' => Enrollment::generateCode(),
                        'student_id' => $student->id,
                        'course_id' => $course->id,
                        'billing_type' => $course->billing_type ?? 'one_time',
                        'course_fee' => $fee,
                        'monthly_fee' => $course->isMonthly() ? $fee : 0,
                        'discount_amount' => 0,
                        'payable_amount' => $fee,
                        'paid_amount' => $allocate,
                        'due_amount' => max(0, $fee - $allocate),
                        'payment_status' => $allocate >= $fee ? 'paid' : ($allocate > 0 ? 'partial' : 'due'),
                        'status' => 'active',
                        'enrolled_at' => now(),
                    ]);

                    if ($allocate > 0) {
                        StudentPayment::query()->create([
                            'invoice_no' => StudentPayment::generateInvoiceNo(),
                            'student_id' => $student->id,
                            'enrollment_id' => $enrollment->id,
                            'course_id' => $course->id,
                            'amount' => $allocate,
                            'payment_method' => $method,
                            'payment_month' => $month,
                            'status' => 'paid',
                            'paid_at' => now(),
                        ]);

                        $enrollment->syncPaymentTotals();
                    }
                }
            }

            return $student;
        });

        return redirect()
            ->route('admin.students.show', $student)
            ->with('success', 'Student created successfully.');
    }

    public function show(Student $student): View
    {
        $student->load([
            'academicClass',
            'batch',
            'enrollments.course.academicClass',
            'enrollments.course.batch',
            'enrollments.payments',
            'payments' => fn ($q) => $q->latest('paid_at'),
            'payments.course',
            'productPurchases' => fn ($q) => $q->with('product.category')->latest('purchased_at'),
        ]);

        foreach ($student->enrollments as $enrollment) {
            if ($enrollment->isMonthly()) {
                $enrollment->syncPaymentTotals();
            }
        }

        $enrolledCourseIds = $student->enrollments->pluck('course_id')->all();

        $activeCourses = $this->loadActiveCourses();
        $availableCourses = $activeCourses
            ->reject(fn (Course $course): bool => in_array($course->id, $enrolledCourseIds, true))
            ->values();

        $totalPayable = $student->enrollments->sum(function (Enrollment $enrollment): int {
            if ($enrollment->isMonthly()) {
                return (int) $enrollment->paid_amount + (int) $enrollment->due_amount;
            }

            return (int) $enrollment->payable_amount;
        });

        return view('backend.students.show', [
            'student' => $student,
            'courses' => $activeCourses,
            'availableCourses' => $availableCourses,
            'totalPayable' => $totalPayable,
            'totalPaid' => $student->payments->where('status', 'paid')->sum('amount'),
            'totalDue' => $student->enrollments->sum('due_amount'),
        ]);
    }

    public function edit(Student $student): View
    {
        return view('backend.students.edit', [
            'student' => $student,
            'classes' => $this->loadAcademicClasses(),
            'batches' => $this->loadBatches(),
            'courses' => collect(),
        ]);
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('students', 'phone')->ignore($student->id),
            ],
            'guardian_phone' => ['nullable', 'string', 'max:20'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student->id),
            ],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'batch_id' => ['nullable', 'integer', 'exists:batches,id'],
            'institution' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['nullable', 'string', 'min:6'],
            'status' => ['required', Rule::in(ClassStatus::values())],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagePath = $student->profile_image;
        if ($request->hasFile('profile_image')) {
            $this->imageUploadService->delete($student->profile_image);
            $imagePath = $this->imageUploadService->uploadWebp($request->file('profile_image'), 'students');
        }

        $updateData = [
            'name' => trim((string) $validated['name']),
            'phone' => trim((string) $validated['phone']),
            'guardian_phone' => $this->cleanNullable($validated['guardian_phone'] ?? null),
            'whatsapp_number' => $this->cleanNullable($validated['whatsapp_number'] ?? null),
            'email' => $this->cleanNullable($validated['email'] ?? null),
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'gender' => $validated['gender'],
            'class_id' => (int) $validated['class_id'],
            'batch_id' => ! empty($validated['batch_id']) ? (int) $validated['batch_id'] : null,
            'institution' => $this->cleanNullable($validated['institution'] ?? null),
            'address' => $this->cleanNullable($validated['address'] ?? null),
            'profile_image' => $imagePath,
            'status' => $validated['status'],
        ];

        if (! empty($validated['password'])) {
            $updateData['password'] = $validated['password'];
        }

        $student->update($updateData);

        return redirect()
            ->route('admin.students.show', $student)
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $this->imageUploadService->delete($student->profile_image);
        $student->delete();

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student deleted successfully.');
    }

    public function enroll(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'course_ids' => ['required', 'array', 'min:1'],
            'course_ids.*' => ['integer', 'exists:courses,id'],
            'discount_amount' => ['nullable', 'integer', 'min:0'],
            'paid_amount' => ['nullable', 'integer', 'min:0'],
            'payment_method' => ['nullable', Rule::in(['cash', 'bkash', 'nagad', 'rocket', 'bank', 'online'])],
            'payment_month' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $selectedCourses = Course::query()
            ->whereIn('id', $validated['course_ids'])
            ->get();

        $totalDiscount = (int) ($validated['discount_amount'] ?? 0);
        $remainingPaid = (int) ($validated['paid_amount'] ?? 0);
        $method = $validated['payment_method'] ?? 'cash';
        $month = $this->formatPaymentMonth($validated['payment_month'] ?? null);
        $enrolledCount = 0;

        DB::transaction(function () use (
            $student,
            $selectedCourses,
            &$totalDiscount,
            &$remainingPaid,
            $method,
            $month,
            $validated,
            &$enrolledCount
        ): void {
            foreach ($selectedCourses as $course) {
                if (Enrollment::query()->where('student_id', $student->id)->where('course_id', $course->id)->exists()) {
                    continue;
                }

                $fee = $course->effectivePrice();
                $discountForCourse = min($totalDiscount, $fee);
                $totalDiscount = max(0, $totalDiscount - $discountForCourse);

                $payable = max(0, $fee - $discountForCourse);
                $paidForCourse = min($remainingPaid, $payable);
                $remainingPaid = max(0, $remainingPaid - $paidForCourse);
                $dueForCourse = max(0, $payable - $paidForCourse);

                $enrollment = Enrollment::query()->create([
                    'enrollment_code' => Enrollment::generateCode(),
                    'student_id' => $student->id,
                    'course_id' => $course->id,
                    'billing_type' => $course->billing_type ?? 'one_time',
                    'course_fee' => $fee,
                    'monthly_fee' => $course->isMonthly() ? $fee : 0,
                    'discount_amount' => $discountForCourse,
                    'payable_amount' => $payable,
                    'paid_amount' => $paidForCourse,
                    'due_amount' => $dueForCourse,
                    'payment_status' => $dueForCourse === 0 ? 'paid' : ($paidForCourse > 0 ? 'partial' : 'due'),
                    'status' => 'active',
                    'notes' => $this->cleanNullable($validated['notes'] ?? null),
                    'enrolled_at' => now(),
                ]);

                if ($paidForCourse > 0) {
                    StudentPayment::query()->create([
                        'invoice_no' => StudentPayment::generateInvoiceNo(),
                        'student_id' => $student->id,
                        'enrollment_id' => $enrollment->id,
                        'course_id' => $course->id,
                        'amount' => $paidForCourse,
                        'payment_method' => $method,
                        'payment_month' => $month,
                        'status' => 'paid',
                        'notes' => $this->cleanNullable($validated['notes'] ?? null),
                        'paid_at' => now(),
                    ]);

                    $enrollment->syncPaymentTotals();
                }

                $enrolledCount++;
            }
        });

        if ($enrolledCount === 0) {
            return back()->with('warning', 'Selected courses are already enrolled for this student.');
        }

        return back()->with('success', "{$enrolledCount} course(s) enrolled for {$student->name}.");
    }

    public function removeEnrollment(Student $student, Enrollment $enrollment): RedirectResponse
    {
        abort_unless($enrollment->student_id === $student->id, 404);

        $enrollment->delete();

        return back()->with('success', 'Course enrollment removed.');
    }

    public function toggleSkipMonth(Request $request, Student $student, Enrollment $enrollment): RedirectResponse
    {
        abort_unless($enrollment->student_id === $student->id, 404);

        if (! $enrollment->isMonthly()) {
            return back()->with('warning', 'Month skip is only applicable to recurring monthly courses.');
        }

        $validated = $request->validate([
            'month' => ['required', 'string', 'max:60'],
        ]);

        $monthLabel = $this->formatPaymentMonth($validated['month']);
        $skipped = $enrollment->skippedMonths();

        if (in_array($monthLabel, $skipped, true)) {
            $skipped = array_values(array_filter(
                $skipped,
                fn (string $item): bool => $item !== $monthLabel
            ));
            $message = "{$monthLabel} restored to active monthly billing.";
        } else {
            $skipped[] = $monthLabel;
            $skipped = array_values(array_unique($skipped));
            $message = "{$monthLabel} marked as Off / Skipped (No fee charged).";
        }

        DB::transaction(function () use ($enrollment, $skipped): void {
            $enrollment->update(['skipped_months' => $skipped]);
            $enrollment->syncPaymentTotals();
        });

        return back()->with('success', $message);
    }

    public function destroyPayment(Student $student, StudentPayment $payment): RedirectResponse
    {
        abort_unless($payment->student_id === $student->id, 404);

        $invoiceNo = $payment->invoice_no;

        DB::transaction(function () use ($payment): void {
            $enrollment = $payment->enrollment;
            $payment->delete();
            $enrollment?->syncPaymentTotals();
        });

        return back()->with('success', "Payment #{$invoiceNo} deleted and balances updated.");
    }

    public function recordPayment(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'enrollment_id' => [
                'nullable',
                'integer',
                Rule::exists('enrollments', 'id')->where('student_id', $student->id),
            ],
            'amount' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', Rule::in(['cash', 'bkash', 'nagad', 'rocket', 'bank', 'online'])],
            'payment_month' => ['nullable', 'string', 'max:60'],
            'transaction_id' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($student, $validated): void {
            $enrollment = ! empty($validated['enrollment_id'])
                ? Enrollment::query()->find($validated['enrollment_id'])
                : null;

            StudentPayment::query()->create([
                'invoice_no' => StudentPayment::generateInvoiceNo(),
                'student_id' => $student->id,
                'enrollment_id' => $enrollment?->id,
                'course_id' => $enrollment?->course_id,
                'amount' => (int) $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'payment_month' => $this->formatPaymentMonth($validated['payment_month'] ?? null),
                'transaction_id' => $this->cleanNullable($validated['transaction_id'] ?? null),
                'status' => 'paid',
                'notes' => $this->cleanNullable($validated['notes'] ?? null),
                'paid_at' => now(),
            ]);

            $enrollment?->syncPaymentTotals();
        });

        return back()->with('success', 'Payment recorded successfully.');
    }

    /**
     * Format month picker value (YYYY-MM) or fallback string into readable month label.
     */
    private function formatPaymentMonth(?string $value): string
    {
        $cleaned = $this->cleanNullable($value);
        if ($cleaned === null) {
            return now()->format('F Y');
        }

        if (preg_match('/^\d{4}-\d{2}$/', $cleaned) === 1) {
            return Carbon::createFromFormat('Y-m', $cleaned)->format('F Y');
        }

        return $cleaned;
    }

    /**
     * Clean nullable string inputs.
     */
    private function cleanNullable(?string $value): ?string
    {
        $trimmed = trim((string) $value);

        return $trimmed !== '' ? $trimmed : null;
    }

    /**
     * Load active Academic Classes.
     *
     * @return Collection<int, AcademicClass>
     */
    private function loadAcademicClasses(): Collection
    {
        return AcademicClass::query()
            ->where('status', ClassStatus::Active)
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get();
    }

    /**
     * Load active Batches with parent Class.
     *
     * @return Collection<int, Batch>
     */
    private function loadBatches(): Collection
    {
        if (! Schema::hasTable('batches')) {
            return collect();
        }

        return Batch::query()
            ->with('academicClass')
            ->where('status', ClassStatus::Active)
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get();
    }

    /**
     * Load active Courses and Combo Packs.
     *
     * @return Collection<int, Course>
     */
    private function loadActiveCourses(): Collection
    {
        if (! Schema::hasTable('courses')) {
            return collect();
        }

        return Course::query()
            ->with(['academicClass', 'batch'])
            ->where('status', ClassStatus::Active)
            ->orderBy('sort_order', 'asc')
            ->orderBy('title', 'asc')
            ->get();
    }
}
