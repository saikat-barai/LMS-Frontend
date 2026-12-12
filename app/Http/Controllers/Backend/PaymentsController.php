<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\StudentPayment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentsController extends Controller
{
    /**
     * Display complete student payment transaction history.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $methodFilter = (string) $request->query('method', 'all');
        $statusFilter = (string) $request->query('status', 'all');
        $monthFilter = trim((string) $request->query('month', ''));

        $paymentsQuery = StudentPayment::query()
            ->with(['student', 'course', 'enrollment']);

        if ($search !== '') {
            $paymentsQuery->where(function ($query) use ($search): void {
                $query->where('invoice_no', 'like', "%{$search}%")
                    ->orWhere('transaction_id', 'like', "%{$search}%")
                    ->orWhere('payment_month', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($studentQuery) use ($search): void {
                        $studentQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('student_code', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('course', function ($courseQuery) use ($search): void {
                        $courseQuery->where('title', 'like', "%{$search}%");
                    });
            });
        }

        if (in_array($methodFilter, ['cash', 'bkash', 'nagad', 'rocket', 'bank', 'online'], true)) {
            $paymentsQuery->where('payment_method', $methodFilter);
        }

        if (in_array($statusFilter, ['paid', 'due', 'refunded'], true)) {
            $paymentsQuery->where('status', $statusFilter);
        }

        if ($monthFilter !== '') {
            $paymentsQuery->where('payment_month', 'like', "%{$monthFilter}%");
        }

        $payments = $paymentsQuery
            ->latest('paid_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $totalCollected = (int) StudentPayment::query()
            ->where('status', 'paid')
            ->sum('amount');

        $thisMonthCollected = (int) StudentPayment::query()
            ->where('status', 'paid')
            ->whereYear('paid_at', now()->year)
            ->whereMonth('paid_at', now()->month)
            ->sum('amount');

        $todayCollected = (int) StudentPayment::query()
            ->where('status', 'paid')
            ->whereDate('paid_at', now()->toDateString())
            ->sum('amount');

        $totalTransactions = StudentPayment::query()->count();

        return view('backend.payments.index', [
            'payments' => $payments,
            'search' => $search,
            'methodFilter' => $methodFilter,
            'statusFilter' => $statusFilter,
            'monthFilter' => $monthFilter,
            'totalCollected' => $totalCollected,
            'thisMonthCollected' => $thisMonthCollected,
            'todayCollected' => $todayCollected,
            'totalTransactions' => $totalTransactions,
        ]);
    }

    /**
     * Display all outstanding due and partial course/monthly tuition balances.
     */
    public function duePayments(Request $request): View
    {
        Enrollment::syncActiveMonthlyTotals();

        $search = trim((string) $request->query('search', ''));
        $billingFilter = (string) $request->query('billing_type', 'all');
        $statusFilter = (string) $request->query('payment_status', 'all');

        $dueQuery = Enrollment::query()
            ->with(['student.academicClass', 'student.batch', 'course.batch', 'payments'])
            ->where('status', '!=', 'cancelled')
            ->where('due_amount', '>', 0);

        if ($search !== '') {
            $dueQuery->where(function ($query) use ($search): void {
                $query->where('enrollment_code', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($studentQuery) use ($search): void {
                        $studentQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('student_code', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('course', function ($courseQuery) use ($search): void {
                        $courseQuery->where('title', 'like', "%{$search}%");
                    });
            });
        }

        if (in_array($billingFilter, ['monthly', 'one_time'], true)) {
            $dueQuery->where('billing_type', $billingFilter);
        }

        if (in_array($statusFilter, ['due', 'partial'], true)) {
            $dueQuery->where('payment_status', $statusFilter);
        }

        $dueEnrollments = $dueQuery
            ->orderByDesc('due_amount')
            ->latest('enrolled_at')
            ->paginate(15)
            ->withQueryString();

        $allDue = Enrollment::query()
            ->where('status', '!=', 'cancelled')
            ->where('due_amount', '>', 0)
            ->get(['billing_type', 'due_amount', 'student_id']);

        return view('backend.payments.due', [
            'dueEnrollments' => $dueEnrollments,
            'search' => $search,
            'billingFilter' => $billingFilter,
            'statusFilter' => $statusFilter,
            'totalOutstandingDue' => (int) $allDue->sum('due_amount'),
            'totalDueEnrollments' => $allDue->count(),
            'monthlyDueAmount' => (int) $allDue->where('billing_type', 'monthly')->sum('due_amount'),
            'oneTimeDueAmount' => (int) $allDue->where('billing_type', '!=', 'monthly')->sum('due_amount'),
        ]);
    }
}
