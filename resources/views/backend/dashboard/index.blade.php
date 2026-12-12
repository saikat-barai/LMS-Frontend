@extends('backend.master')

@section('title', 'Admin Dashboard - Z Academy')
@section('page_title', 'Dashboard Overview')

@section('content')
    <div class="space-y-6">
        <!-- 4 Live KPI Summary Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <!-- KPI 1: Total Students -->
            <a href="{{ route('admin.students.index') }}" class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:border-[#3b2670]/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Students</span>
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                        <i data-lucide="graduation-cap" class="h-5 w-5"></i>
                    </span>
                </div>
                <div class="mt-3 font-display text-2xl font-bold text-slate-900 sm:text-3xl">{{ number_format($totalStudents) }}</div>
                <div class="mt-1 flex items-center justify-between text-xs">
                    <span class="font-semibold text-emerald-600">+{{ number_format($newStudentsThisMonth) }} this month</span>
                    <span class="text-slate-400">{{ str_pad((string) $activeBatches->count(), 2, '0', STR_PAD_LEFT) }} Batches</span>
                </div>
            </a>

            <!-- KPI 2: Total Tuition Collected -->
            <a href="{{ route('admin.payments.index') }}" class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:border-emerald-300">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Collected ({{ now()->format('M Y') }})</span>
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i data-lucide="wallet" class="h-5 w-5"></i>
                    </span>
                </div>
                <div class="mt-3 font-display text-2xl font-bold text-slate-900 sm:text-3xl">৳{{ number_format($totalCollectedThisMonth) }}</div>
                <div class="mt-1 flex items-center justify-between text-xs">
                    <span class="font-semibold text-emerald-600">Total: ৳{{ number_format($totalCollectedAllTime) }}</span>
                    <span class="text-slate-400">{{ number_format($paidInvoicesCount) }} Invoices</span>
                </div>
            </a>

            <!-- KPI 3: Due Payments -->
            <a href="{{ route('admin.due-payments.index') }}" class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:border-rose-300">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Due Payments</span>
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-rose-50 text-rose-600">
                        <i data-lucide="alert-circle" class="h-5 w-5"></i>
                    </span>
                </div>
                <div class="mt-3 font-display text-2xl font-bold text-rose-600 sm:text-3xl">৳{{ number_format($totalDueAmount) }}</div>
                <div class="mt-1 flex items-center justify-between text-xs">
                    <span class="font-semibold text-rose-600">{{ number_format($dueEnrollmentsCount) }} Due Enrollments</span>
                    <span class="text-slate-400">{{ now()->format('M Y') }}</span>
                </div>
            </a>

            <!-- KPI 4: Courses & Products -->
            <a href="{{ route('admin.products.index') }}" class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:border-amber-300">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Courses &amp; Products</span>
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-50 text-amber-600">
                        <i data-lucide="shopping-bag" class="h-5 w-5"></i>
                    </span>
                </div>
                <div class="mt-3 font-display text-2xl font-bold text-slate-900 sm:text-3xl">
                    {{ str_pad((string) $activeCoursesCount, 2, '0', STR_PAD_LEFT) }} / {{ str_pad((string) $activeProductsCount, 2, '0', STR_PAD_LEFT) }}
                </div>
                <div class="mt-1 flex items-center justify-between text-xs">
                    <span class="font-semibold text-slate-600">{{ $totalEnrollmentsCount }} Enrollments</span>
                    <span class="font-semibold text-[#3b2670]">{{ number_format($totalProductStock) }} Stock pcs</span>
                </div>
            </a>
        </div>

        <!-- Main Grid: Recent Tuition & Product Sales (8 Cols) + Courses, Product Stock & Active Batches (4 Cols) -->
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
            <!-- Left 8 Cols -->
            <div class="space-y-6 xl:col-span-8">
                <!-- Recent Tuition & Course Payments -->
                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="font-display text-base font-bold text-slate-900 sm:text-lg">
                                Recent Tuition Payments
                            </h2>
                            <p class="text-xs text-slate-500">
                                Latest student fee collections (Asia/Dhaka timezone)
                            </p>
                        </div>
                        <a href="{{ route('admin.payments.index') }}" class="text-xs font-semibold text-[#3b2670] hover:underline">
                            View All →
                        </a>
                    </div>

                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full min-w-[640px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    <th class="pb-3 pr-3">Invoice</th>
                                    <th class="px-3 pb-3">Student</th>
                                    <th class="px-3 pb-3">Course / Purpose</th>
                                    <th class="px-3 pb-3">Month</th>
                                    <th class="px-3 pb-3">Method</th>
                                    <th class="px-3 pb-3">Amount</th>
                                    <th class="pb-3 pl-3 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($recentPayments as $payment)
                                    <tr>
                                        <td class="py-3.5 pr-3 text-xs font-bold text-[#3b2670] whitespace-nowrap">
                                            #{{ $payment->invoice_no }}
                                        </td>
                                        <td class="px-3 py-3.5 text-xs">
                                            @if ($payment->student)
                                                <a href="{{ route('admin.students.show', $payment->student) }}" class="font-bold text-slate-900 hover:text-[#3b2670]">
                                                    {{ $payment->student->name }}
                                                </a>
                                                <div class="text-slate-400">#{{ $payment->student->student_code }}</div>
                                            @else
                                                <span class="text-slate-400">Deleted Student</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-3.5 text-xs font-medium text-slate-700">
                                            {{ $payment->course?->title ?? 'General Tuition' }}
                                        </td>
                                        <td class="px-3 py-3.5 text-xs text-slate-600 whitespace-nowrap">
                                            {{ $payment->payment_month ?: 'One-Time' }}
                                        </td>
                                        <td class="px-3 py-3.5 whitespace-nowrap">
                                            <span class="rounded bg-slate-100 px-2 py-0.5 text-[11px] font-bold uppercase text-slate-700">
                                                {{ $payment->payment_method }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-3.5 font-display text-xs font-bold text-emerald-700 whitespace-nowrap">
                                            ৳{{ number_format($payment->amount) }}
                                        </td>
                                        <td class="py-3.5 pl-3 text-right whitespace-nowrap">
                                            <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-emerald-700">
                                                {{ ucfirst($payment->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-8 text-center text-xs text-slate-400">
                                            No recent payment transactions recorded yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Product Sales -->
                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="font-display text-base font-bold text-slate-900 sm:text-lg">
                                Recent Product Sales
                            </h2>
                            <p class="text-xs text-slate-500">
                                {{ number_format($productSalesCount) }} units sold • ৳{{ number_format($productSalesCollected) }} collected
                            </p>
                        </div>
                        <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-[#3b2670] hover:underline">
                            Manage Products →
                        </a>
                    </div>

                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full min-w-[600px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    <th class="pb-3 pr-3">Order</th>
                                    <th class="px-3 pb-3">Student</th>
                                    <th class="px-3 pb-3">Product</th>
                                    <th class="px-3 pb-3">Qty</th>
                                    <th class="px-3 pb-3">Paid</th>
                                    <th class="pb-3 pl-3 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($recentProductSales as $sale)
                                    @php
                                        $saleStatusClass = match ($sale->payment_status) {
                                            'paid' => 'bg-emerald-50 text-emerald-700',
                                            'partial' => 'bg-amber-50 text-amber-700',
                                            default => 'bg-rose-50 text-rose-600',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="py-3 pr-3 text-xs font-bold text-[#3b2670] whitespace-nowrap">
                                            #{{ $sale->order_code }}
                                        </td>
                                        <td class="px-3 py-3 text-xs">
                                            @if ($sale->student)
                                                <a href="{{ route('admin.students.show', $sale->student) }}" class="font-bold text-slate-900 hover:text-[#3b2670]">
                                                    {{ $sale->student->name }}
                                                </a>
                                                <div class="text-slate-400">#{{ $sale->student->student_code }}</div>
                                            @else
                                                <span class="text-slate-400">Deleted Student</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-3 text-xs font-medium text-slate-700">
                                            @if ($sale->product)
                                                <a href="{{ route('admin.products.show', $sale->product) }}" class="hover:text-[#3b2670]">
                                                    {{ $sale->product->title }}
                                                </a>
                                            @else
                                                Product
                                            @endif
                                        </td>
                                        <td class="px-3 py-3 text-xs font-semibold text-slate-700 whitespace-nowrap">
                                            {{ $sale->quantity }} pcs
                                        </td>
                                        <td class="px-3 py-3 font-display text-xs font-bold text-emerald-700 whitespace-nowrap">
                                            ৳{{ number_format($sale->paid_amount) }}
                                        </td>
                                        <td class="py-3 pl-3 text-right whitespace-nowrap">
                                            <span class="rounded-md px-2 py-0.5 text-[11px] font-bold {{ $saleStatusClass }}">
                                                {{ ucfirst($sale->payment_status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-xs text-slate-400">
                                            No product sales assigned to students yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right 4 Cols: Course Enrollments, Product Stock & Active Batches -->
            <div class="space-y-6 xl:col-span-4">
                <!-- Course-Wise Top Enrollments -->
                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display text-base font-bold text-slate-900">
                            Course Enrollments
                        </h3>
                        <a href="{{ route('admin.enrollments.index') }}" class="text-xs font-semibold text-[#3b2670] hover:underline">
                            All Courses →
                        </a>
                    </div>

                    <div class="mt-3.5 space-y-2.5">
                        @forelse ($topEnrolledCourses as $course)
                            <a href="{{ route('admin.enrollments.show', $course) }}" class="flex items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50/70 px-3.5 py-2.5 transition hover:border-[#3b2670]/30 hover:bg-white">
                                <div class="min-w-0">
                                    <div class="truncate text-xs font-bold text-slate-800 sm:text-sm">{{ $course->title }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $course->batch?->name ?? ($course->isCombo() ? 'Combo' : 'Course') }}</div>
                                </div>
                                <span class="shrink-0 rounded-md bg-[#f4f0ff] px-2.5 py-1 text-xs font-bold text-[#3b2670]">
                                    {{ $course->enrollments_count }} {{ Str::plural('Std', $course->enrollments_count) }}
                                </span>
                            </a>
                        @empty
                            <p class="py-4 text-center text-xs text-slate-400">No courses created yet.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Product Stock & Inventory -->
                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display text-base font-bold text-slate-900">
                            Product Stock Overview
                        </h3>
                        <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-[#3b2670] hover:underline">
                            All Products →
                        </a>
                    </div>

                    <div class="mt-3.5 space-y-2.5">
                        @forelse ($inventoryProducts as $invProd)
                            <a href="{{ route('admin.products.show', $invProd) }}" class="flex items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50/70 px-3.5 py-2.5 transition hover:border-[#3b2670]/30 hover:bg-white">
                                <div class="min-w-0">
                                    <div class="truncate text-xs font-bold text-slate-800 sm:text-sm">{{ $invProd->title }}</div>
                                    <div class="text-[11px] text-slate-500">
                                        ৳{{ number_format($invProd->effectivePrice()) }}
                                        @if ($invProd->savingsAmount() > 0)
                                            (Reg. ৳{{ number_format($invProd->regular_price) }})
                                        @endif
                                    </div>
                                </div>
                                @if ($invProd->stock > 0)
                                    <span class="shrink-0 rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700">
                                        {{ $invProd->stock }} pcs
                                    </span>
                                @else
                                    <span class="shrink-0 rounded-md bg-rose-50 px-2.5 py-1 text-xs font-bold text-rose-600">
                                        0 pcs (Out)
                                    </span>
                                @endif
                            </a>
                        @empty
                            <p class="py-4 text-center text-xs text-slate-400">No products added yet.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Batch-wise Active Students -->
                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display text-base font-bold text-slate-900">
                            Active Batches
                        </h3>
                        <span class="text-xs font-semibold text-slate-400">{{ $activeBatches->count() }} Batches</span>
                    </div>

                    <div class="mt-3.5 grid grid-cols-2 gap-2.5 text-xs">
                        @forelse ($activeBatches as $batch)
                            <div class="flex items-center justify-between rounded-lg border border-slate-100 bg-slate-50/70 px-3 py-2">
                                <span class="truncate font-semibold text-slate-700">{{ $batch->name }}</span>
                                <span class="font-bold text-[#3b2670]">{{ $batch->students_count }}</span>
                            </div>
                        @empty
                            <div class="col-span-2 py-4 text-center text-xs text-slate-400">No active batches found.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Section: Recent Student Admissions & Quick Management Links -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Recent Student Admissions -->
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
                <div class="flex items-center justify-between">
                    <h3 class="font-display text-base font-bold text-slate-900">
                        Recent Student Admissions
                    </h3>
                    <a href="{{ route('admin.students.index') }}" class="text-xs font-semibold text-[#3b2670] hover:underline">
                        All Students →
                    </a>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse ($recentStudents as $recentStudent)
                        @php
                            $initials = strtoupper(mb_substr(trim((string) $recentStudent->name), 0, 2));
                        @endphp
                        <a href="{{ route('admin.students.show', $recentStudent) }}" class="flex items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50/70 p-3 transition hover:border-[#3b2670]/30 hover:bg-white">
                            <div class="flex min-w-0 items-center gap-3">
                                @if ($recentStudent->profileImageUrl())
                                    <img src="{{ $recentStudent->profileImageUrl() }}" alt="{{ $recentStudent->name }}" class="h-10 w-10 shrink-0 rounded-full object-cover">
                                @else
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#3b2670] font-display text-xs font-bold text-white">
                                        {{ $initials }}
                                    </span>
                                @endif
                                <div class="min-w-0">
                                    <div class="truncate text-sm font-bold text-slate-900">{{ $recentStudent->name }}</div>
                                    <div class="truncate text-xs text-slate-500">{{ $recentStudent->phone }} • #{{ $recentStudent->student_code }}</div>
                                </div>
                            </div>
                            <span class="shrink-0 rounded-md bg-[#f4f0ff] px-2.5 py-1 text-xs font-bold text-[#3b2670]">
                                {{ $recentStudent->batch?->name ?? ($recentStudent->academicClass?->name ?? 'Active') }}
                            </span>
                        </a>
                    @empty
                        <p class="py-6 text-center text-xs text-slate-400">No student admissions yet.</p>
                    @endforelse
                </div>
            </div>

            <!-- Quick Accounts & Modules Summary -->
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
                <div class="flex items-center justify-between">
                    <h3 class="font-display text-base font-bold text-slate-900">
                        Quick Management Links
                    </h3>
                    <span class="rounded-md bg-[#f4f0ff] px-2.5 py-1 text-xs font-semibold text-[#3b2670]">
                        {{ now()->format('d M Y, h:i A') }}
                    </span>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <a href="{{ route('admin.enrollments.index') }}" class="flex items-center gap-3 rounded-xl border border-slate-100 bg-slate-50/70 p-3.5 transition hover:border-[#3b2670]/30 hover:bg-white">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#f4f0ff] text-[#3b2670]">
                            <i data-lucide="clipboard-list" class="h-4 w-4"></i>
                        </span>
                        <div>
                            <div class="text-xs font-bold text-slate-900">Enrollments ({{ $totalEnrollmentsCount }})</div>
                            <div class="text-[11px] text-slate-500">Course-wise seats &amp; dues</div>
                        </div>
                    </a>

                    <a href="{{ route('admin.due-payments.index') }}" class="flex items-center gap-3 rounded-xl border border-slate-100 bg-slate-50/70 p-3.5 transition hover:border-rose-300 hover:bg-white">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-rose-50 text-rose-600">
                            <i data-lucide="alert-circle" class="h-4 w-4"></i>
                        </span>
                        <div>
                            <div class="text-xs font-bold text-slate-900">Due Payments ({{ $dueEnrollmentsCount }})</div>
                            <div class="text-[11px] text-slate-500">Collect pending balances</div>
                        </div>
                    </a>

                    <a href="{{ route('admin.payments.index') }}" class="flex items-center gap-3 rounded-xl border border-slate-100 bg-slate-50/70 p-3.5 transition hover:border-emerald-300 hover:bg-white">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-emerald-50 text-emerald-600">
                            <i data-lucide="credit-card" class="h-4 w-4"></i>
                        </span>
                        <div>
                            <div class="text-xs font-bold text-slate-900">Payment History ({{ $paidInvoicesCount }})</div>
                            <div class="text-[11px] text-slate-500">All receipts &amp; TrxIDs</div>
                        </div>
                    </a>

                    <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 rounded-xl border border-slate-100 bg-slate-50/70 p-3.5 transition hover:border-amber-300 hover:bg-white">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-amber-50 text-amber-600">
                            <i data-lucide="shopping-bag" class="h-4 w-4"></i>
                        </span>
                        <div>
                            <div class="text-xs font-bold text-slate-900">Products ({{ $activeProductsCount }})</div>
                            <div class="text-[11px] text-slate-500">{{ number_format($totalProductStock) }} pcs • {{ $productSalesCount }} sold</div>
                        </div>
                    </a>

                    <a href="{{ route('admin.instructors.index') }}" class="flex items-center gap-3 rounded-xl border border-slate-100 bg-slate-50/70 p-3.5 transition hover:border-[#3b2670]/30 hover:bg-white">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-purple-50 text-[#3b2670]">
                            <i data-lucide="users" class="h-4 w-4"></i>
                        </span>
                        <div>
                            <div class="text-xs font-bold text-slate-900">Instructors ({{ $activeInstructorsCount }})</div>
                            <div class="text-[11px] text-slate-500">Active faculty mentors</div>
                        </div>
                    </a>

                    <a href="{{ route('admin.students.create') }}" class="flex items-center gap-3 rounded-xl border border-slate-100 bg-slate-50/70 p-3.5 transition hover:border-sky-300 hover:bg-white">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-sky-50 text-sky-600">
                            <i data-lucide="user-plus" class="h-4 w-4"></i>
                        </span>
                        <div>
                            <div class="text-xs font-bold text-slate-900">Admit Student</div>
                            <div class="text-[11px] text-slate-500">Register &amp; enroll courses</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
