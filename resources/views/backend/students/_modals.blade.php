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
                                        ৳{{ number_format($courseItem->effectivePrice()) }}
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
                        <input
                            id="enroll_payment_month"
                            type="month"
                            name="payment_month"
                            value="{{ now()->format('Y-m') }}"
                            class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 text-sm font-medium text-slate-800"
                        >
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
                    <input
                        id="payment-modal-month"
                        type="month"
                        name="payment_month"
                        value="{{ now()->format('Y-m') }}"
                        class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 text-sm font-medium text-slate-800"
                    >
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
