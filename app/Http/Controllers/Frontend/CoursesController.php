<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\AdminStatus;
use App\Enums\ClassStatus;
use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CoursesController extends Controller
{
    public function index(Request $request): View
    {
        $requestedMode = strtolower((string) $request->query('mode', 'all'));
        $mode = in_array($requestedMode, ['online', 'offline'], true) ? $requestedMode : 'all';

        if (! Schema::hasTable('courses')) {
            return view('frontend.course.index', [
                'courses' => collect(),
                'batches' => collect(),
                'mode' => $mode,
            ]);
        }

        $coursesQuery = Course::query()
            ->where('status', ClassStatus::Active);

        if ($mode !== 'all') {
            $coursesQuery->where('delivery_mode', $mode);
        }

        $courses = $coursesQuery
            ->with([
                'academicClass',
                'batch',
                'subjects' => function ($query): void {
                    $query->where('status', ClassStatus::Active)
                        ->orderBy('sort_order', 'asc')
                        ->orderBy('name', 'asc');
                },
                'instructors' => function ($query): void {
                    $query->where('status', AdminStatus::Active)
                        ->orderBy('sort_order', 'asc')
                        ->orderBy('name', 'asc');
                },
            ])
            ->orderBy('sort_order', 'asc')
            ->latest()
            ->get();

        $batches = Schema::hasTable('batches')
            ? Batch::query()
                ->where('status', ClassStatus::Active)
                ->whereHas('courses', function ($query) use ($mode): void {
                    $query->where('status', ClassStatus::Active);
                    if ($mode !== 'all') {
                        $query->where('delivery_mode', $mode);
                    }
                })
                ->withCount([
                    'courses' => function ($query) use ($mode): void {
                        $query->where('status', ClassStatus::Active);
                        if ($mode !== 'all') {
                            $query->where('delivery_mode', $mode);
                        }
                    },
                ])
                ->orderBy('sort_order', 'asc')
                ->orderBy('name', 'asc')
                ->get()
            : collect();

        return view('frontend.course.index', [
            'courses' => $courses,
            'batches' => $batches,
            'mode' => $mode,
        ]);
    }

    public function show(Course $course): View
    {
        if ($course->status !== ClassStatus::Active) {
            abort(404);
        }

        $course->load([
            'academicClass',
            'batch',
            'subjects' => function ($query): void {
                $query->where('status', ClassStatus::Active)
                    ->orderBy('sort_order', 'asc')
                    ->orderBy('name', 'asc');
            },
            'instructors' => function ($query): void {
                $query->where('status', AdminStatus::Active)
                    ->orderBy('sort_order', 'asc')
                    ->orderBy('name', 'asc')
                    ->with([
                        'subjects' => fn ($sq) => $sq->where('status', ClassStatus::Active)->orderBy('sort_order', 'asc'),
                    ]);
            },
        ]);

        $relatedCourses = Course::query()
            ->where('status', ClassStatus::Active)
            ->where('id', '!=', $course->id)
            ->where(function ($query) use ($course): void {
                $query->where('batch_id', $course->batch_id)
                    ->orWhere('class_id', $course->class_id);
            })
            ->with(['academicClass', 'batch'])
            ->orderBy('sort_order', 'asc')
            ->latest()
            ->limit(3)
            ->get();

        $student = Auth::guard('student')->user();
        $isEnrolled = $student && Schema::hasTable('enrollments')
            ? Enrollment::query()
                ->where('student_id', $student->id)
                ->where('course_id', $course->id)
                ->exists()
            : false;

        $enrolledCount = Schema::hasTable('enrollments')
            ? Enrollment::query()
                ->where('course_id', $course->id)
                ->count()
            : 0;

        return view('frontend.course.show', [
            'course' => $course,
            'relatedCourses' => $relatedCourses,
            'isEnrolled' => $isEnrolled,
            'enrolledCount' => $enrolledCount,
        ]);
    }

    /**
     * Confirm and assign a course/combo enrollment to the authenticated student.
     */
    public function enroll(Request $request, Course $course): RedirectResponse
    {
        if ($course->status !== ClassStatus::Active) {
            abort(404);
        }

        /** @var Student|null $student */
        $student = Auth::guard('student')->user();

        if (! $student) {
            return redirect()
                ->route('student.login', [
                    'redirect' => route('courses.show', ['course' => $course->slug, 'enroll' => 1]),
                ])
                ->with('info', 'Please sign in to your student account to complete enrollment.');
        }

        if ($student->status !== ClassStatus::Active) {
            return back()->with('error', 'Your student account is currently inactive. Please contact support.');
        }

        if (! Schema::hasTable('enrollments')) {
            return back()->with('error', 'Enrollment system is currently unavailable. Please try again shortly.');
        }

        $validated = $request->validate([
            'agree_terms' => ['accepted'],
            'agree_refund' => ['accepted'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'agree_terms.accepted' => 'Please accept the Terms & Conditions to enroll.',
            'agree_refund.accepted' => 'Please accept the Refund Policy to continue.',
        ]);

        $cleanedNotes = isset($validated['notes']) && trim((string) $validated['notes']) !== ''
            ? trim((string) $validated['notes'])
            : null;

        $result = DB::transaction(function () use ($student, $course, $cleanedNotes): array {
            $alreadyEnrolled = Enrollment::query()
                ->where('student_id', $student->id)
                ->where('course_id', $course->id)
                ->lockForUpdate()
                ->exists();

            if ($alreadyEnrolled) {
                return ['duplicate' => true, 'enrollment' => null];
            }

            $fee = $course->effectivePrice();
            $isMonthly = $course->isMonthly();

            $enrollment = Enrollment::query()->create([
                'enrollment_code' => Enrollment::generateCode(),
                'student_id' => $student->id,
                'course_id' => $course->id,
                'billing_type' => $course->billing_type ?? 'one_time',
                'course_fee' => $fee,
                'monthly_fee' => $isMonthly ? $fee : 0,
                'discount_amount' => 0,
                'payable_amount' => $fee,
                'paid_amount' => 0,
                'due_amount' => $fee,
                'payment_status' => $fee === 0 ? 'paid' : 'due',
                'status' => 'active',
                'notes' => $cleanedNotes,
                'enrolled_at' => now(),
            ]);

            if ($isMonthly) {
                $enrollment->syncPaymentTotals();
            }

            return ['duplicate' => false, 'enrollment' => $enrollment];
        });

        if ($result['duplicate']) {
            return redirect()
                ->route('student.courses')
                ->with('info', 'You are already enrolled in '.$course->title.'.');
        }

        /** @var Enrollment $enrollment */
        $enrollment = $result['enrollment'];

        return redirect()
            ->route('student.courses')
            ->with('success', 'Successfully enrolled in '.$course->title.'! Enrollment ID: #'.$enrollment->enrollment_code);
    }
}
