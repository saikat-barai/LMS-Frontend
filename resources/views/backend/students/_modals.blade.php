<!-- Quick Course / Combo Enrollment Modal -->
<div id="student-enroll-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">
    <div class="relative flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <div class="flex shrink-0 items-center justify-between border-b border-slate-100 px-5 py-4 sm:px-6">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#3b2670] text-white shadow-xs">
                    <i data-lucide="book-plus" class="h-4 w-4"></i>
                </span>
                <div>
                    <h3 class="font-display text-base font-bold text-slate-900">Enroll Course &amp; Combo</h3>
                    <p id="enroll-modal-student-name" class="text-xs font-semibold text-[#3b2670]">Student Name</p>
                </div>
            </div>
            <button type="button" data-close-student-modals class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-100">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        <form id="student-enroll-form" action="#" method="POST" class="flex flex-1 flex-col overflow-hidden">
            @csrf
            <div class="flex-1 space-y-4 overflow-y-auto p-5 sm:p-6">
                <!-- Searchable Custom Dropdown for Active Courses & Combos with Thumbnails -->
                <div>
                    <div class="mb-1.5 flex items-center justify-between">
                        <label class="text-xs font-bold text-slate-700">
                            Select Active Course / Combo <span class="text-rose-500">*</span>
                        </label>
                        <span id="enroll-modal-total-fee" class="rounded-full bg-[#f4f0ff] px-3 py-0.5 text-xs font-bold text-[#3b2670]">
                            Selected Fee: ৳0
                        </span>
                    </div>

                    <!-- Custom Dropdown Trigger -->
                    <button
                        type="button"
                        id="enroll-dropdown-trigger"
                        aria-expanded="true"
                        class="flex h-11 w-full items-center justify-between gap-2 rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 text-left text-xs font-semibold text-slate-800 transition hover:border-[#3b2670]/40 focus:border-[#3b2670] focus:bg-white sm:text-sm"
                    >
                        <span class="flex min-w-0 items-center gap-2.5">
                            <i data-lucide="layers" class="h-4 w-4 shrink-0 text-[#3b2670]"></i>
                            <span id="enroll-selected-summary" class="truncate text-slate-600">Choose active courses or combos...</span>
                        </span>
                        <i id="enroll-dropdown-chevron" data-lucide="chevron-down" class="h-4 w-4 shrink-0 rotate-180 text-slate-400 transition-transform"></i>
                    </button>

                    <!-- Selected Chips -->
                    <div id="enroll-selected-chips" class="mt-2 hidden flex-wrap gap-1.5"></div>

                    <!-- Dropdown Panel -->
                    <div id="enroll-dropdown-menu" class="mt-2 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-100 bg-slate-50/60 p-2.5">
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <i data-lucide="search" class="h-3.5 w-3.5"></i>
                                </span>
                                <input
                                    id="enroll-dropdown-search"
                                    type="search"
                                    placeholder="Search active course or combo by title, class, batch..."
                                    autocomplete="off"
                                    class="h-9 w-full rounded-lg border border-slate-200 bg-white pl-8 pr-3 text-xs text-slate-800 placeholder:text-slate-400 focus:border-[#3b2670] focus:outline-none"
                                >
                            </div>
                        </div>

                        <div class="max-h-56 space-y-1.5 overflow-y-auto p-2.5">
                            @forelse ($courses as $courseItem)
                                <label
                                    data-enroll-course-item
                                    data-course-id="{{ $courseItem->id }}"
                                    data-course-search="{{ strtolower(trim($courseItem->title.' '.($courseItem->academicClass?->name ?? '').' '.($courseItem->batch?->name ?? '').' '.($courseItem->isCombo() ? 'combo' : 'course'))) }}"
                                    class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-slate-50/40 p-2.5 transition hover:border-[#3b2670]/40 hover:bg-[#f4f0ff]/40 has-[:checked]:border-[#3b2670]/50 has-[:checked]:bg-[#f4f0ff]/60"
                                >
                                    <span class="flex min-w-0 items-center gap-3">
                                        <input
                                            type="checkbox"
                                            name="course_ids[]"
                                            value="{{ $courseItem->id }}"
                                            data-enroll-course-checkbox
                                            data-price="{{ $courseItem->effectivePrice() }}"
                                            data-course-title="{{ $courseItem->title }}"
                                            class="h-4 w-4 shrink-0 rounded border-slate-300 text-[#3b2670] focus:ring-[#3b2670]"
                                        >

                                        @if ($courseItem->thumbnailUrl())
                                            <img
                                                src="{{ $courseItem->thumbnailUrl() }}"
                                                alt="{{ $courseItem->title }}"
                                                class="h-11 w-16 shrink-0 rounded-lg border border-slate-200 object-cover"
                                            >
                                        @else
                                            <span class="grid h-11 w-14 shrink-0 place-items-center rounded-lg bg-[#f4f0ff] text-[#3b2670]">
                                                <i data-lucide="{{ $courseItem->isCombo() ? 'layers' : 'book-open' }}" class="h-4 w-4"></i>
                                            </span>
                                        @endif

                                        <span class="min-w-0">
                                            <span class="flex flex-wrap items-center gap-1.5">
                                                <span class="rounded bg-[#3b2670] px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wide text-white">
                                                    {{ $courseItem->isCombo() ? 'Combo' : 'Course' }}
                                                </span>
                                                <span class="rounded px-1.5 py-0.5 text-[9px] font-bold {{ $courseItem->isMonthly() ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                                                    {{ $courseItem->isMonthly() ? 'Monthly' : 'Full Package' }}
                                                </span>
                                                <span class="text-[11px] font-semibold text-slate-500">
                                                    {{ $courseItem->academicClass?->name }}@if ($courseItem->batch) • {{ $courseItem->batch->name }}@endif
                                                </span>
                                                <span data-already-enrolled-badge class="hidden rounded-md bg-emerald-50 px-1.5 py-0.5 text-[10px] font-bold text-emerald-700 ring-1 ring-emerald-200/80">
                                                    Already Enrolled
                                                </span>
                                            </span>
                                            <span class="mt-0.5 block truncate text-xs font-bold text-slate-900 sm:text-[13px]">
                                                {{ $courseItem->title }}
                                            </span>
                                        </span>
                                    </span>

                                    <span class="shrink-0 font-display text-xs font-bold tabular-nums text-[#3b2670] sm:text-sm">
                                        ৳{{ number_format($courseItem->effectivePrice()) }}@if ($courseItem->isMonthly())<span class="text-[10px] font-semibold text-slate-500">/mo</span>@endif
                                    </span>
                                </label>
                            @empty
                                <p class="rounded-xl border border-dashed border-slate-200 p-4 text-center text-xs text-slate-500">
                                    No active courses or combos available.
                                </p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                    <div>
                        <label for="enroll_discount_amount" class="mb-1 block text-xs font-bold text-slate-700">Discount Amount (৳)</label>
                        <input id="enroll_discount_amount" type="number" name="discount_amount" min="0" value="0" class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 text-sm font-semibold text-slate-900">
                    </div>

                    <div>
                        <label for="enroll-modal-paid-input" class="mb-1 block text-xs font-bold text-slate-700">Initial Paid Amount (৳)</label>
                        <input type="number" name="paid_amount" id="enroll-modal-paid-input" min="0" value="0" class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 text-sm font-bold text-emerald-700">
                    </div>

                    <div>
                        <label for="enroll_payment_method" class="mb-1 block text-xs font-bold text-slate-700">Payment Method</label>
                        <select id="enroll_payment_method" name="payment_method" class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 text-sm font-medium text-slate-800">
                            <option value="cash">Cash</option>
                            <option value="bkash">bKash</option>
                            <option value="nagad">Nagad</option>
                            <option value="rocket">Rocket</option>
                            <option value="bank">Bank Transfer</option>
                            <option value="online">Online Gateway</option>
                        </select>
                    </div>

                    <div>
                        <label for="enroll_payment_month" class="mb-1 block text-xs font-bold text-slate-700">Payment Month</label>
                        <div class="relative">
                            <input
                                id="enroll_payment_month"
                                type="text"
                                name="payment_month"
                                data-flatpickr="month"
                                value="{{ now()->format('F Y') }}"
                                placeholder="Select month &amp; year"
                                readonly
                                class="admin-input h-10 w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50/60 pl-3 pr-9 text-sm font-semibold text-slate-800"
                            >
                            <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-[#3b2670]">
                                <i data-lucide="calendar" class="h-4 w-4"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="enroll_notes" class="mb-1 block text-xs font-bold text-slate-700">Notes</label>
                    <input id="enroll_notes" type="text" name="notes" placeholder="Optional enrollment note..." class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 text-sm text-slate-800">
                </div>
            </div>

            <div class="flex shrink-0 items-center justify-end gap-2.5 border-t border-slate-100 bg-slate-50/50 px-5 py-3.5 sm:px-6">
                <button type="button" data-close-student-modals class="inline-flex h-10 items-center rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Cancel
                </button>
                <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-xl bg-[#3b2670] px-5 text-xs font-semibold text-white shadow-xs hover:bg-[#2d1b57] sm:text-sm">
                    <i data-lucide="check" class="h-4 w-4"></i>
                    <span>Confirm Enrollment</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Quick Payment / Monthly Tuition Modal -->
<div id="student-payment-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">
    <div class="relative w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 sm:px-6">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-600 text-white shadow-xs">
                    <i data-lucide="banknote" class="h-4 w-4"></i>
                </span>
                <div>
                    <h3 class="font-display text-base font-bold text-slate-900">Record Payment / Tuition</h3>
                    <p id="payment-modal-student-name" class="text-xs font-semibold text-emerald-700">Student Name</p>
                </div>
            </div>
            <button type="button" data-close-student-modals class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-100">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        <form id="student-payment-form" action="#" method="POST" class="space-y-4 p-5 sm:p-6">
            @csrf

            <div>
                <label for="payment-modal-enrollment-select" class="mb-1 block text-xs font-bold text-slate-700">
                    Enrolled Course / Purpose
                </label>
                <select id="payment-modal-enrollment-select" name="enrollment_id" class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 text-sm font-medium text-slate-800">
                    <option value="">General Tuition / Account Payment</option>
                </select>
            </div>

            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                <div>
                    <label for="payment-modal-amount-input" class="mb-1 block text-xs font-bold text-slate-700">
                        Amount (৳) <span class="text-rose-500">*</span>
                    </label>
                    <input id="payment-modal-amount-input" type="number" name="amount" min="1" required placeholder="e.g., 1500" class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 text-sm font-bold text-emerald-700">
                </div>

                <div>
                    <label for="payment-modal-method" class="mb-1 block text-xs font-bold text-slate-700">
                        Payment Method <span class="text-rose-500">*</span>
                    </label>
                    <select id="payment-modal-method" name="payment_method" required class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 text-sm font-medium text-slate-800">
                        <option value="cash">Cash</option>
                        <option value="bkash">bKash</option>
                        <option value="nagad">Nagad</option>
                        <option value="rocket">Rocket</option>
                        <option value="bank">Bank Transfer</option>
                        <option value="online">Online Gateway</option>
                    </select>
                </div>

                <div>
                    <label for="payment-modal-month" class="mb-1 block text-xs font-bold text-slate-700">Payment Month</label>
                    <div class="relative">
                        <input
                            id="payment-modal-month"
                            type="text"
                            name="payment_month"
                            data-flatpickr="month"
                            value="{{ now()->format('F Y') }}"
                            placeholder="Select month &amp; year"
                            readonly
                            class="admin-input h-10 w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50/60 pl-3 pr-9 text-sm font-semibold text-slate-800"
                        >
                        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-[#3b2670]">
                            <i data-lucide="calendar" class="h-4 w-4"></i>
                        </span>
                    </div>
                </div>

                <div>
                    <label for="payment-modal-trx" class="mb-1 block text-xs font-bold text-slate-700">Transaction ID</label>
                    <input id="payment-modal-trx" type="text" name="transaction_id" placeholder="Optional TrxID" class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 text-sm text-slate-800">
                </div>
            </div>

            <div>
                <label for="payment-modal-notes" class="mb-1 block text-xs font-bold text-slate-700">Notes</label>
                <input id="payment-modal-notes" type="text" name="notes" placeholder="Optional payment note..." class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 text-sm text-slate-800">
            </div>

            <div class="flex items-center justify-end gap-2.5 border-t border-slate-100 pt-4">
                <button type="button" data-close-student-modals class="inline-flex h-10 items-center rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Cancel
                </button>
                <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-xl bg-emerald-600 px-5 text-xs font-semibold text-white shadow-xs hover:bg-emerald-700 sm:text-sm">
                    <i data-lucide="check" class="h-4 w-4"></i>
                    <span>Save Payment</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Monthly Recurring Ledger & Calendar Modal -->
<div id="student-monthly-ledger-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">
    <div class="relative flex max-h-[92vh] w-full max-w-4xl flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <!-- Modal Header -->
        <div class="flex shrink-0 items-center justify-between border-b border-slate-100 px-5 py-4 sm:px-6">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#3b2670] text-white shadow-xs">
                    <i data-lucide="calendar-days" class="h-4 w-4"></i>
                </span>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 id="ml-course-title" class="font-display text-base font-bold text-slate-900">Monthly Tuition Schedule</h3>
                        <span id="ml-monthly-fee" class="rounded-full bg-[#f4f0ff] px-2.5 py-0.5 text-xs font-bold text-[#3b2670]">৳0/mo</span>
                    </div>
                    <p id="ml-student-name" class="text-xs font-semibold text-slate-500">Student Name</p>
                </div>
            </div>
            <button type="button" data-close-student-modals class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-100">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        <!-- Summary Strip -->
        <div class="flex shrink-0 flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-slate-50/70 px-5 py-2.5 sm:px-6">
            <div id="ml-summary-pills" class="flex flex-wrap items-center gap-2 text-xs font-bold"></div>
            <div class="flex flex-wrap items-center gap-3 text-[11px] font-semibold text-slate-500">
                <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>Paid</span>
                <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>Due</span>
                <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>Partial</span>
                <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full bg-slate-400"></span>Off / Skipped</span>
            </div>
        </div>

        <!-- Scrollable Modal Body -->
        <div class="flex-1 space-y-5 overflow-y-auto p-5 sm:p-6">
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
                <!-- Left: Interactive 12-Month Visual Calendar -->
                <div class="rounded-2xl border border-slate-200/80 bg-slate-50/50 p-4 lg:col-span-7">
                    <div class="mb-3 flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Monthly Tuition Calendar</span>
                        <div class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-white p-1 shadow-xs">
                            <button type="button" id="ml-prev-year" class="grid h-7 w-7 place-items-center rounded-lg text-slate-600 hover:bg-[#f4f0ff] hover:text-[#3b2670]">
                                <i data-lucide="chevron-left" class="h-4 w-4"></i>
                            </button>
                            <span id="ml-calendar-year" class="min-w-[3.5rem] text-center font-display text-sm font-bold text-[#3b2670]">{{ now()->format('Y') }}</span>
                            <button type="button" id="ml-next-year" class="grid h-7 w-7 place-items-center rounded-lg text-slate-600 hover:bg-[#f4f0ff] hover:text-[#3b2670]">
                                <i data-lucide="chevron-right" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </div>

                    <div id="ml-calendar-grid" class="grid grid-cols-3 gap-2 sm:grid-cols-4"></div>
                </div>

                <!-- Right: Selected Month Payment & Skip Action Panel -->
                <div class="rounded-2xl border border-[#3b2670]/15 bg-white p-4 shadow-xs lg:col-span-5">
                    <div class="mb-3 flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Selected Month</div>
                            <div id="ml-selected-month-label" class="font-display text-base font-bold text-slate-900">{{ now()->format('F Y') }}</div>
                        </div>
                        <span id="ml-selected-month-status" class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-600">Due</span>
                    </div>

                    <!-- Payment Form for Selected Month -->
                    <form id="ml-payment-form" action="#" method="POST" class="space-y-3">
                        @csrf
                        <input type="hidden" name="enrollment_id" id="ml-form-enrollment-id" value="">
                        <input type="hidden" name="payment_month" id="ml-form-payment-month" value="{{ now()->format('F Y') }}">

                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label for="ml-form-amount" class="mb-1 block text-xs font-bold text-slate-700">Amount (৳) <span class="text-rose-500">*</span></label>
                                <input id="ml-form-amount" type="number" name="amount" min="1" required class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 text-sm font-bold text-emerald-700">
                            </div>

                            <div>
                                <label for="ml-form-method" class="mb-1 block text-xs font-bold text-slate-700">Method <span class="text-rose-500">*</span></label>
                                <select id="ml-form-method" name="payment_method" required class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-2.5 text-xs font-semibold text-slate-800">
                                    <option value="cash">Cash</option>
                                    <option value="bkash">bKash</option>
                                    <option value="nagad">Nagad</option>
                                    <option value="rocket">Rocket</option>
                                    <option value="bank">Bank Transfer</option>
                                    <option value="online">Online Gateway</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label for="ml-form-trx" class="mb-1 block text-xs font-bold text-slate-700">Transaction ID</label>
                                <input id="ml-form-trx" type="text" name="transaction_id" placeholder="Optional TrxID" class="admin-input h-9 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-2.5 text-xs text-slate-800">
                            </div>

                            <div>
                                <label for="ml-form-notes" class="mb-1 block text-xs font-bold text-slate-700">Notes</label>
                                <input id="ml-form-notes" type="text" name="notes" placeholder="Optional note" class="admin-input h-9 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-2.5 text-xs text-slate-800">
                            </div>
                        </div>

                        <button type="submit" class="inline-flex h-10 w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 text-xs font-bold text-white shadow-xs transition hover:bg-emerald-700">
                            <i data-lucide="check" class="h-4 w-4"></i>
                            <span id="ml-pay-btn-text">Collect Fee for {{ now()->format('F Y') }}</span>
                        </button>
                    </form>

                    <!-- Skip / Restore Month Form -->
                    <form id="ml-skip-form" action="#" method="POST" class="mt-3 border-t border-slate-100 pt-3">
                        @csrf
                        <input type="hidden" name="month" id="ml-skip-month-input" value="{{ now()->format('F Y') }}">
                        <button type="submit" id="ml-skip-btn" class="inline-flex h-9 w-full items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs font-semibold text-slate-700 transition hover:border-[#3b2670]/30 hover:bg-[#f4f0ff] hover:text-[#3b2670]">
                            <i data-lucide="calendar-off" class="h-3.5 w-3.5"></i>
                            <span id="ml-skip-btn-text">Mark Month as Off / Skipped</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Listed Month-by-Month Ledger -->
            <div class="overflow-hidden rounded-2xl border border-slate-200/80">
                <div class="border-b border-slate-100 bg-slate-50/80 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-slate-500">
                    Month-by-Month Ledger List
                </div>
                <div class="max-h-52 overflow-y-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 bg-white text-[11px] font-bold uppercase text-slate-400">
                                <th class="px-4 py-2.5">Month</th>
                                <th class="px-4 py-2.5">Fee</th>
                                <th class="px-4 py-2.5">Paid</th>
                                <th class="px-4 py-2.5">Due</th>
                                <th class="px-4 py-2.5">Status</th>
                                <th class="px-4 py-2.5 text-right">Select</th>
                            </tr>
                        </thead>
                        <tbody id="ml-ledger-list" class="divide-y divide-slate-100 bg-white"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
