@extends('backend.master')

@section('title', 'Due Payments - Z Academy Admin')
@section('page_title', 'Due Payments')

@section('content')
    <div class="space-y-6">
        <!-- KPI Cards -->
        <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Outstanding Due</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-rose-50 text-rose-600">
                        <i data-lucide="alert-circle" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-rose-600">৳{{ number_format($totalOutstandingDue) }}</div>
                <div class="mt-1 text-xs text-slate-500">Across active enrollments</div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Due Enrollments</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-50 text-amber-600">
                        <i data-lucide="users" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-slate-900">{{ number_format($totalDueEnrollments) }}</div>
                <div class="mt-1 text-xs text-slate-500">Pending &amp; partial accounts</div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Monthly Tuition Due</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                        <i data-lucide="calendar-clock" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-slate-900">৳{{ number_format($monthlyDueAmount) }}</div>
                <div class="mt-1 text-xs text-slate-500">Synced up to {{ now()->format('M Y') }}</div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">One-Time Package Due</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-sky-50 text-sky-600">
                        <i data-lucide="package" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-slate-900">৳{{ number_format($oneTimeDueAmount) }}</div>
                <div class="mt-1 text-xs text-slate-500">Unpaid course fees</div>
            </div>
        </div>

        <!-- Due Payments Table -->
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-rose-50 text-rose-600">
                        <i data-lucide="banknote" class="h-5 w-5"></i>
                    </span>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="font-display text-base font-bold text-slate-900">Due &amp; Partial Balances</h2>
                            <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-bold text-rose-600">
                                {{ $dueEnrollments->total() }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Click Collect Monthly for the interactive 12-month calendar or Pay Due for one-time fees</p>
                    </div>
                </div>

                <a href="{{ route('admin.payments.index') }}" class="inline-flex h-9 shrink-0 items-center gap-1.5 whitespace-nowrap rounded-xl border border-slate-200 bg-white px-3.5 text-xs font-semibold text-slate-700 transition hover:border-[#3b2670]/30 hover:text-[#3b2670]">
                    <i data-lucide="credit-card" class="h-3.5 w-3.5"></i>
                    <span>Payment History</span>
                </a>
            </div>

            <!-- Clean Single-Row Filter Toolbar -->
            <form method="GET" action="{{ route('admin.due-payments.index') }}" class="border-b border-slate-100 bg-slate-50/50 px-5 py-3 sm:px-6">
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative min-w-[220px] flex-1">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <i data-lucide="search" class="h-4 w-4"></i>
                        </span>
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Search student, phone, #ENR, or course..."
                            class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-white pl-9 pr-3.5 text-xs font-medium text-slate-800 placeholder:text-slate-400"
                        >
                    </div>

                    <select name="billing_type" class="admin-input h-10 w-auto min-w-[165px] shrink-0 rounded-xl border border-slate-200 bg-white pl-3.5 pr-9 text-xs font-semibold text-slate-700">
                        <option value="all" {{ $billingFilter === 'all' ? 'selected' : '' }}>All Billing Types</option>
                        <option value="monthly" {{ $billingFilter === 'monthly' ? 'selected' : '' }}>Monthly Recurring</option>
                        <option value="one_time" {{ $billingFilter === 'one_time' ? 'selected' : '' }}>One-Time Package</option>
                    </select>

                    <select name="payment_status" class="admin-input h-10 w-auto min-w-[145px] shrink-0 rounded-xl border border-slate-200 bg-white pl-3.5 pr-9 text-xs font-semibold text-slate-700">
                        <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Due &amp; Partial</option>
                        <option value="due" {{ $statusFilter === 'due' ? 'selected' : '' }}>Due Only</option>
                        <option value="partial" {{ $statusFilter === 'partial' ? 'selected' : '' }}>Partial Only</option>
                    </select>

                    <button type="submit" class="inline-flex h-10 shrink-0 cursor-pointer items-center gap-1.5 whitespace-nowrap rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white transition hover:bg-[#2a1a54]">
                        <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                        <span>Filter</span>
                    </button>

                    @if ($search !== '' || $billingFilter !== 'all' || $statusFilter !== 'all')
                        <a href="{{ route('admin.due-payments.index') }}" class="inline-flex h-10 shrink-0 items-center whitespace-nowrap rounded-xl border border-slate-200 bg-white px-3.5 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[980px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">Student</th>
                            <th class="px-4 py-3.5">Course / Enrollment</th>
                            <th class="px-4 py-3.5">Billing / Due Months</th>
                            <th class="px-4 py-3.5">Paid</th>
                            <th class="px-4 py-3.5">Due Balance</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($dueEnrollments as $enrollment)
                            @php
                                $student = $enrollment->student;
                                $course = $enrollment->course;
                                $monthlyLedger = $enrollment->isMonthly() ? $enrollment->monthlyLedger() : [];
                                $payEnrollmentPayload = [[
                                    'id' => $enrollment->id,
                                    'title' => $course?->title ?? 'Course',
                                    'billing_type' => $enrollment->billing_type,
                                    'monthly_fee' => $enrollment->monthly_fee,
                                    'due' => $enrollment->due_amount,
                                ]];
                                $dueMonths = $enrollment->isMonthly() ? $enrollment->dueMonths() : [];
                                $suggestedMonth = ! empty($dueMonths) ? $dueMonths[0]['month'] : now()->format('F Y');
                                $suggestedAmount = ! empty($dueMonths) ? $dueMonths[0]['due'] : (int) $enrollment->due_amount;
                                $statusClasses = $enrollment->payment_status === 'partial'
                                    ? 'bg-amber-50 text-amber-700 ring-amber-200/70'
                                    : 'bg-rose-50 text-rose-600 ring-rose-200/70';
                            @endphp
                            <tr class="transition-colors hover:bg-slate-50/70">
                                <td class="px-5 py-4 text-xs">
                                    @if ($student)
                                        <a href="{{ route('admin.students.show', $student) }}" class="font-bold text-slate-900 hover:text-[#3b2670]">
                                            {{ $student->name }}
                                        </a>
                                        <div class="text-slate-500">#{{ $student->student_code }} • {{ $student->phone }}</div>
                                    @else
                                        <span class="text-slate-400">Deleted Student</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-xs">
                                    <div class="font-semibold text-slate-900">{{ $course?->title ?? 'Course' }}</div>
                                    <div class="text-slate-500">#{{ $enrollment->enrollment_code }} • Enrolled {{ $enrollment->enrolled_at?->format('d M Y') }}</div>
                                </td>
                                <td class="px-4 py-4 text-xs">
                                    <span class="inline-flex whitespace-nowrap rounded-md px-2 py-0.5 text-[11px] font-bold {{ $enrollment->isMonthly() ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $enrollment->isMonthly() ? 'Monthly (৳' . number_format($enrollment->effectiveMonthlyPayable()) . '/mo)' : 'One-Time' }}
                                    </span>
                                    @if (! empty($dueMonths))
                                        <div class="mt-1 flex flex-wrap gap-1">
                                            @foreach (array_slice($dueMonths, 0, 3) as $dm)
                                                <span class="whitespace-nowrap rounded bg-rose-50 px-1.5 py-0.5 text-[10px] font-semibold text-rose-600">
                                                    {{ $dm['short_month'] }}
                                                </span>
                                            @endforeach
                                            @if (count($dueMonths) > 3)
                                                <span class="text-[10px] font-semibold text-slate-400">+{{ count($dueMonths) - 3 }} more</span>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-xs font-bold text-emerald-700 whitespace-nowrap">
                                    ৳{{ number_format($enrollment->paid_amount) }}
                                </td>
                                <td class="px-4 py-4 font-display text-sm font-bold text-rose-600 whitespace-nowrap">
                                    ৳{{ number_format($enrollment->due_amount) }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex rounded-md px-2.5 py-1 text-xs font-bold ring-1 {{ $statusClasses }}">
                                        {{ ucfirst($enrollment->payment_status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    @if ($student)
                                        <div class="inline-flex items-center gap-2">
                                            @if ($enrollment->isMonthly())
                                                <button
                                                    type="button"
                                                    data-open-monthly-ledger
                                                    data-student-name="{{ $student->name }} (#{{ $student->student_code }})"
                                                    data-course-title="{{ $course?->title ?? 'Monthly Course' }}"
                                                    data-enrollment-id="{{ $enrollment->id }}"
                                                    data-monthly-fee="{{ $enrollment->effectiveMonthlyPayable() }}"
                                                    data-enrolled-ym="{{ ($enrollment->enrolled_at ?? now())->format('Y-m') }}"
                                                    data-current-ym="{{ now()->format('Y-m') }}"
                                                    data-payment-url="{{ route('admin.students.payments.store', $student) }}"
                                                    data-skip-url="{{ route('admin.students.enrollments.toggle-skip-month', [$student, $enrollment]) }}"
                                                    data-ledger='@json($monthlyLedger)'
                                                    class="inline-flex h-8 shrink-0 cursor-pointer items-center gap-1.5 whitespace-nowrap rounded-xl bg-emerald-600 px-3 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700"
                                                >
                                                    <i data-lucide="calendar-days" class="h-3.5 w-3.5"></i>
                                                    <span>Collect Monthly</span>
                                                </button>
                                            @else
                                                <button
                                                    type="button"
                                                    data-pay-enrollment
                                                    data-payment-url="{{ route('admin.students.payments.store', $student) }}"
                                                    data-student-name="{{ $student->name }} (#{{ $student->student_code }})"
                                                    data-selected-enrollment="{{ $enrollment->id }}"
                                                    data-suggested-amount="{{ $suggestedAmount }}"
                                                    data-suggested-month="{{ $suggestedMonth }}"
                                                    data-enrollments='@json($payEnrollmentPayload)'
                                                    class="inline-flex h-8 shrink-0 cursor-pointer items-center gap-1.5 whitespace-nowrap rounded-xl bg-emerald-600 px-3 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700"
                                                >
                                                    <i data-lucide="banknote" class="h-3.5 w-3.5"></i>
                                                    <span>Collect Fee</span>
                                                </button>
                                            @endif

                                            <a href="{{ route('admin.students.show', $student) }}"
                                               class="inline-flex h-8 shrink-0 items-center gap-1 whitespace-nowrap rounded-xl border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 transition hover:border-[#3b2670]/40 hover:text-[#3b2670]">
                                                <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                                <span>360°</span>
                                            </a>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-500">
                                    Great news — there are no outstanding due balances matching your filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $dueEnrollments->links('backend.partials.pagination') }}
        </div>
    </div>

    @include('backend.students._modals', ['courses' => collect()])
@endsection
