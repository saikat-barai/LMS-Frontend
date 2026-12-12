<?php

namespace App\Http\Controllers\Backend;

use App\Enums\AdminRole;
use App\Enums\AdminStatus;
use App\Enums\ClassStatus;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Batch;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Product;
use App\Models\ProductPurchase;
use App\Models\Student;
use App\Models\StudentPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function login(): View|RedirectResponse
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('backend.auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'phone' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $admin = Admin::query()
            ->where('phone', trim($credentials['phone']))
            ->first();

        if (! $admin || ! Hash::check($credentials['password'], $admin->password)) {
            return back()
                ->withInput($request->only('phone'))
                ->with('error', 'Invalid phone number or password.');
        }

        if ($admin->status !== AdminStatus::Active) {
            return back()
                ->withInput($request->only('phone'))
                ->with('error', 'Your account is inactive. Please contact Super Admin.');
        }

        Auth::guard('admin')->login($admin);
        $request->session()->regenerate();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Welcome back, '.$admin->name.'! Logged in successfully.');
    }

    public function index(): View
    {
        if (Schema::hasTable('enrollments')) {
            Enrollment::syncActiveMonthlyTotals();
        }

        $totalStudents = Schema::hasTable('students') ? Student::query()->count() : 0;
        $newStudentsThisMonth = Schema::hasTable('students')
            ? Student::query()
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count()
            : 0;

        $activeBatches = Schema::hasTable('batches')
            ? Batch::query()
                ->where('status', ClassStatus::Active)
                ->withCount('students')
                ->orderBy('sort_order', 'asc')
                ->limit(6)
                ->get()
            : collect();

        $totalCollectedThisMonth = Schema::hasTable('student_payments')
            ? (int) StudentPayment::query()
                ->where('status', 'paid')
                ->whereYear('paid_at', now()->year)
                ->whereMonth('paid_at', now()->month)
                ->sum('amount')
            : 0;

        $totalCollectedAllTime = Schema::hasTable('student_payments')
            ? (int) StudentPayment::query()
                ->where('status', 'paid')
                ->sum('amount')
            : 0;

        $paidInvoicesCount = Schema::hasTable('student_payments')
            ? StudentPayment::query()->where('status', 'paid')->count()
            : 0;

        $totalDueAmount = Schema::hasTable('enrollments')
            ? (int) Enrollment::query()
                ->where('status', '!=', 'cancelled')
                ->where('due_amount', '>', 0)
                ->sum('due_amount')
            : 0;

        $dueEnrollmentsCount = Schema::hasTable('enrollments')
            ? Enrollment::query()
                ->where('status', '!=', 'cancelled')
                ->where('due_amount', '>', 0)
                ->count()
            : 0;

        $activeCoursesCount = Schema::hasTable('courses')
            ? Course::query()->where('status', ClassStatus::Active)->count()
            : 0;

        $totalEnrollmentsCount = Schema::hasTable('enrollments')
            ? Enrollment::query()->count()
            : 0;

        $activeInstructorsCount = Schema::hasTable('admins')
            ? Admin::query()
                ->where('role', AdminRole::Teacher)
                ->where('status', AdminStatus::Active)
                ->count()
            : 0;

        $activeProductsCount = Schema::hasTable('products')
            ? Product::query()->where('status', ClassStatus::Active)->count()
            : 0;

        $totalProductStock = Schema::hasTable('products')
            ? (int) Product::query()->sum('stock')
            : 0;

        $productSalesCount = Schema::hasTable('product_purchases')
            ? (int) ProductPurchase::query()->sum('quantity')
            : 0;

        $productSalesCollected = Schema::hasTable('product_purchases')
            ? (int) ProductPurchase::query()->sum('paid_amount')
            : 0;

        $inventoryProducts = Schema::hasTable('products')
            ? Product::query()
                ->with('category')
                ->orderBy('stock', 'asc')
                ->orderBy('sort_order', 'asc')
                ->limit(5)
                ->get()
            : collect();

        $recentPayments = Schema::hasTable('student_payments')
            ? StudentPayment::query()
                ->with(['student', 'course'])
                ->latest('paid_at')
                ->latest('id')
                ->limit(6)
                ->get()
            : collect();

        $topEnrolledCourses = Schema::hasTable('courses')
            ? Course::query()
                ->with(['academicClass', 'batch'])
                ->withCount('enrollments')
                ->orderByDesc('enrollments_count')
                ->orderBy('sort_order', 'asc')
                ->limit(5)
                ->get()
            : collect();

        $recentStudents = Schema::hasTable('students')
            ? Student::query()
                ->with(['academicClass', 'batch'])
                ->latest()
                ->limit(5)
                ->get()
            : collect();

        $recentProductSales = Schema::hasTable('product_purchases')
            ? ProductPurchase::query()
                ->with(['product', 'student'])
                ->latest('purchased_at')
                ->limit(5)
                ->get()
            : collect();

        return view('backend.dashboard.index', [
            'totalStudents' => $totalStudents,
            'newStudentsThisMonth' => $newStudentsThisMonth,
            'activeBatches' => $activeBatches,
            'totalCollectedThisMonth' => $totalCollectedThisMonth,
            'totalCollectedAllTime' => $totalCollectedAllTime,
            'paidInvoicesCount' => $paidInvoicesCount,
            'totalDueAmount' => $totalDueAmount,
            'dueEnrollmentsCount' => $dueEnrollmentsCount,
            'activeCoursesCount' => $activeCoursesCount,
            'totalEnrollmentsCount' => $totalEnrollmentsCount,
            'activeInstructorsCount' => $activeInstructorsCount,
            'activeProductsCount' => $activeProductsCount,
            'totalProductStock' => $totalProductStock,
            'productSalesCount' => $productSalesCount,
            'productSalesCollected' => $productSalesCollected,
            'inventoryProducts' => $inventoryProducts,
            'recentPayments' => $recentPayments,
            'topEnrolledCourses' => $topEnrolledCourses,
            'recentStudents' => $recentStudents,
            'recentProductSales' => $recentProductSales,
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'You have been logged out successfully.');
    }
}
