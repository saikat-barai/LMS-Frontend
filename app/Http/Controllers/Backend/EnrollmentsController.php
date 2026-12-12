<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentsController extends Controller
{
    /**
     * Display course-wise enrollment summary and history overview.
     */
    public function index(Request $request): View
    {
        Enrollment::syncActiveMonthlyTotals();

        $search = trim((string) $request->query('search', ''));
        $typeFilter = (string) $request->query('type', 'all');
        $batchFilter = $request->query('batch_id');
        $scopeFilter = (string) $request->query('scope', 'all');

        $coursesQuery = Course::query()
            ->with(['academicClass', 'batch'])
            ->withCount([
                'enrollments',
                'enrollments as paid_enrollments_count' => fn ($q) => $q->where('payment_status', 'paid'),
                'enrollments as partial_enrollments_count' => fn ($q) => $q->where('payment_status', 'partial'),
                'enrollments as due_enrollments_count' => fn ($q) => $q->where('payment_status', 'due'),
            ])
            ->withSum('enrollments as total_paid_sum', 'paid_amount')
            ->withSum('enrollments as total_due_sum', 'due_amount');

        if ($search !== '') {
            $coursesQuery->where(function ($query) use ($search): void {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhereHas('academicClass', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('batch', fn ($q) => $q->where('name', 'like', "%{$search}%"));
            });
        }

        if (in_array($typeFilter, ['single', 'combo'], true)) {
            $coursesQuery->where('type', $typeFilter);
        }

        if (! empty($batchFilter) && is_numeric($batchFilter)) {
            $coursesQuery->where('batch_id', (int) $batchFilter);
        }

        if ($scopeFilter === 'enrolled') {
            $coursesQuery->has('enrollments');
        }

        $courses = $coursesQuery
            ->orderByDesc('enrollments_count')
            ->orderBy('sort_order', 'asc')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $totalEnrollments = Enrollment::query()->count();
        $coursesWithEnrollments = Course::query()->has('enrollments')->count();
        $totalCollected = (int) Enrollment::query()->sum('paid_amount');
        $totalDue = (int) Enrollment::query()->sum('due_amount');

        $batches = Batch::query()
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        return view('backend.enrollments.index', [
            'courses' => $courses,
            'batches' => $batches,
            'search' => $search,
            'typeFilter' => $typeFilter,
            'batchFilter' => $batchFilter,
            'scopeFilter' => $scopeFilter,
            'totalEnrollments' => $totalEnrollments,
            'coursesWithEnrollments' => $coursesWithEnrollments,
            'totalCollected' => $totalCollected,
            'totalDue' => $totalDue,
        ]);
    }

    /**
     * Display detailed enrolled students list for a specific course or combo.
     */
    public function show(Request $request, Course $course): View
    {
        Enrollment::syncActiveMonthlyTotals($course->id);

        $course->load(['academicClass', 'batch', 'instructors', 'subjects']);

        $search = trim((string) $request->query('search', ''));
        $paymentStatus = (string) $request->query('payment_status', 'all');

        $enrollmentsQuery = $course->enrollments()
            ->with(['student.academicClass', 'student.batch', 'payments']);

        if ($search !== '') {
            $enrollmentsQuery->where(function ($query) use ($search): void {
                $query->where('enrollment_code', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($studentQuery) use ($search): void {
                        $studentQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('student_code', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        if (in_array($paymentStatus, ['paid', 'partial', 'due'], true)) {
            $enrollmentsQuery->where('payment_status', $paymentStatus);
        }

        $enrollments = $enrollmentsQuery
            ->latest('enrolled_at')
            ->paginate(15)
            ->withQueryString();

        $allForCourse = $course->enrollments()->get(['paid_amount', 'due_amount', 'payment_status']);

        return view('backend.enrollments.show', [
            'course' => $course,
            'enrollments' => $enrollments,
            'search' => $search,
            'paymentStatus' => $paymentStatus,
            'courseTotalEnrollments' => $allForCourse->count(),
            'coursePaidCount' => $allForCourse->where('payment_status', 'paid')->count(),
            'courseDueOrPartialCount' => $allForCourse->whereIn('payment_status', ['due', 'partial'])->count(),
            'courseTotalCollected' => (int) $allForCourse->sum('paid_amount'),
            'courseTotalDue' => (int) $allForCourse->sum('due_amount'),
        ]);
    }
}
