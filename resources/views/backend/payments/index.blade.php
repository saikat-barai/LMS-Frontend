@extends('backend.master')

@section('title', 'Payment History - Z Academy Admin')
@section('page_title', 'Payment History')

@section('content')
    <div class="space-y-6">
        <!-- KPI Cards -->
        <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Collected</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i data-lucide="wallet" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-emerald-600">৳{{ number_format($totalCollected) }}</div>
                <div class="mt-1 text-xs text-slate-500">All settled payments</div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">This Month ({{ now()->format('M Y') }})</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                        <i data-lucide="calendar" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-slate-900">৳{{ number_format($thisMonthCollected) }}</div>
                <div class="mt-1 text-xs text-slate-500">Asia/Dhaka billing cycle</div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Today’s Collection</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-sky-50 text-sky-600">
                        <i data-lucide="trending-up" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-slate-900">৳{{ number_format($todayCollected) }}</div>
                <div class="mt-1 text-xs text-slate-500">{{ now()->format('d M Y') }}</div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Transactions</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-50 text-amber-600">
                        <i data-lucide="receipt" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-slate-900">{{ number_format($totalTransactions) }}</div>
                <div class="mt-1 text-xs text-slate-500">Recorded invoices</div>
            </div>
        </div>

        <!-- Payment History Table -->
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i data-lucide="credit-card" class="h-5 w-5"></i>
                    </span>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="font-display text-base font-bold text-slate-900">Transaction Ledger</h2>
                            <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-700">
                                {{ $payments->total() }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Complete payment invoice history (Asia/Dhaka timezone)</p>
                    </div>
                </div>

                <a href="{{ route('admin.due-payments.index') }}" class="inline-flex h-9 shrink-0 items-center gap-1.5 whitespace-nowrap rounded-xl border border-rose-200 bg-rose-50 px-3.5 text-xs font-bold text-rose-600 transition hover:bg-rose-600 hover:text-white">
                    <i data-lucide="alert-circle" class="h-3.5 w-3.5"></i>
                    <span>View Due Balances</span>
                </a>
            </div>

            <!-- Clean Single-Row Filter Toolbar -->
            <form method="GET" action="{{ route('admin.payments.index') }}" class="border-b border-slate-100 bg-slate-50/50 px-5 py-3 sm:px-6">
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative min-w-[220px] flex-1">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <i data-lucide="search" class="h-4 w-4"></i>
                        </span>
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Invoice #INV, TrxID, student, or course..."
                            class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-white pl-9 pr-3.5 text-xs font-medium text-slate-800 placeholder:text-slate-400"
                        >
                    </div>

                    <select name="method" class="admin-input h-10 w-auto min-w-[140px] shrink-0 rounded-xl border border-slate-200 bg-white pl-3.5 pr-9 text-xs font-semibold text-slate-700">
                        <option value="all" {{ $methodFilter === 'all' ? 'selected' : '' }}>All Methods</option>
                        @foreach (['cash' => 'Cash', 'bkash' => 'bKash', 'nagad' => 'Nagad', 'rocket' => 'Rocket', 'bank' => 'Bank', 'online' => 'Online'] as $key => $label)
                            <option value="{{ $key }}" {{ $methodFilter === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>

                    <select name="status" class="admin-input h-10 w-auto min-w-[135px] shrink-0 rounded-xl border border-slate-200 bg-white pl-3.5 pr-9 text-xs font-semibold text-slate-700">
                        <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>All Statuses</option>
                        <option value="paid" {{ $statusFilter === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="due" {{ $statusFilter === 'due' ? 'selected' : '' }}>Due</option>
                        <option value="refunded" {{ $statusFilter === 'refunded' ? 'selected' : '' }}>Refunded</option>
                    </select>

                    <div class="relative w-44 shrink-0">
                        <input
                            type="text"
                            name="month"
                            value="{{ $monthFilter }}"
                            data-flatpickr="month"
                            data-allow-empty="true"
                            placeholder="Filter by month"
                            class="admin-input h-10 w-full cursor-pointer rounded-xl border border-slate-200 bg-white pl-3.5 pr-9 text-xs font-semibold text-slate-700"
                        >
                        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-[#3b2670]">
                            <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                        </span>
                    </div>

                    <button type="submit" class="inline-flex h-10 shrink-0 cursor-pointer items-center gap-1.5 whitespace-nowrap rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white transition hover:bg-[#2a1a54]">
                        <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                        <span>Filter</span>
                    </button>

                    @if ($search !== '' || $methodFilter !== 'all' || $statusFilter !== 'all' || $monthFilter !== '')
                        <a href="{{ route('admin.payments.index') }}" class="inline-flex h-10 shrink-0 items-center whitespace-nowrap rounded-xl border border-slate-200 bg-white px-3.5 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[920px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">Invoice &amp; Time</th>
                            <th class="px-4 py-3.5">Student</th>
                            <th class="px-4 py-3.5">Course / Purpose</th>
                            <th class="px-4 py-3.5">Month / Label</th>
                            <th class="px-4 py-3.5">Method &amp; TrxID</th>
                            <th class="px-4 py-3.5">Amount</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($payments as $payment)
                            @php
                                $student = $payment->student;
                                $methodStyle = match ($payment->payment_method) {
                                    'cash' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                    'bkash' => 'border-pink-200 bg-pink-50 text-pink-700',
                                    'nagad' => 'border-orange-200 bg-orange-50 text-orange-700',
                                    'rocket' => 'border-purple-200 bg-purple-50 text-purple-700',
                                    default => 'border-sky-200 bg-sky-50 text-sky-700',
                                };
                                $statusStyle = match ($payment->status) {
                                    'paid' => 'bg-emerald-50 text-emerald-700',
                                    'refunded' => 'bg-amber-50 text-amber-700',
                                    default => 'bg-rose-50 text-rose-600',
                                };
                            @endphp
                            <tr class="transition-colors hover:bg-slate-50/70">
                                <td class="px-5 py-4 text-xs whitespace-nowrap">
                                    <span class="inline-flex rounded-md bg-purple-50 px-2.5 py-0.5 font-bold text-[#3b2670]">
                                        #{{ $payment->invoice_no }}
                                    </span>
                                    <div class="mt-1 text-slate-500">
                                        {{ $payment->paid_at?->format('d M Y, h:i A') }}
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-xs">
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
                                    <div class="font-semibold text-slate-900">{{ $payment->course?->title ?? 'General Tuition' }}</div>
                                    @if ($payment->enrollment)
                                        <div class="text-slate-500">#{{ $payment->enrollment->enrollment_code }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-xs whitespace-nowrap">
                                    <span class="rounded-md bg-slate-100 px-2.5 py-1 font-semibold text-slate-700">
                                        {{ $payment->payment_month ?: 'One-Time' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-xs whitespace-nowrap">
                                    <span class="inline-flex rounded-md border px-2 py-0.5 font-bold uppercase {{ $methodStyle }}">
                                        {{ $payment->payment_method }}
                                    </span>
                                    @if ($payment->transaction_id)
                                        <div class="mt-1 font-mono text-[11px] text-slate-500">
                                            {{ $payment->transaction_id }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-4 font-display text-sm font-bold text-emerald-700 whitespace-nowrap">
                                    ৳{{ number_format($payment->amount) }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 rounded-md px-2.5 py-1 text-xs font-bold {{ $statusStyle }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    @if ($student)
                                        <a href="{{ route('admin.students.show', $student) }}"
                                           class="inline-flex h-8 shrink-0 items-center gap-1.5 whitespace-nowrap rounded-xl border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 transition hover:border-[#3b2670]/40 hover:text-[#3b2670]">
                                            <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                            <span>Student 360°</span>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-sm text-slate-500">
                                    No payment transactions found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $payments->links('backend.partials.pagination') }}
        </div>
    </div>
@endsection
