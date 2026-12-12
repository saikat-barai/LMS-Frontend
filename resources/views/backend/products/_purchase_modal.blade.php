<div id="product-purchase-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">
    <div class="relative flex max-h-[92vh] w-full max-w-lg flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <div class="flex shrink-0 items-center justify-between border-b border-slate-100 bg-gradient-to-r from-[#3b2670] to-[#5b3ea6] px-5 py-4 text-white">
            <div class="min-w-0">
                <p class="text-[11px] font-bold uppercase tracking-wider text-purple-200">Assign Product Sale</p>
                <h3 id="purchase-modal-title" class="truncate font-display text-base font-bold">Sell Product to Student</h3>
            </div>
            <button type="button" onclick="closePurchaseModal()" class="grid h-8 w-8 shrink-0 cursor-pointer place-items-center rounded-full bg-white/15 hover:bg-white/25">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        <form id="product-purchase-form" action="#" method="POST" class="flex flex-1 flex-col overflow-hidden">
            @csrf

            <div class="flex-1 space-y-4 overflow-y-auto p-5 sm:p-6">
                <div class="flex items-center justify-between rounded-xl border border-purple-100 bg-purple-50/60 px-3.5 py-2.5 text-xs">
                    <span>Unit Price: <strong id="purchase-modal-unit-price" class="text-[#3b2670]">৳0</strong></span>
                    <span>Available Stock: <strong id="purchase-modal-stock" class="text-emerald-700">0 pcs</strong></span>
                </div>

                <!-- Custom Searchable Student Selector with Profile Images -->
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-700">
                        Select Student <span class="text-rose-500">*</span>
                    </label>
                    <input type="hidden" name="student_id" id="purchase-student-id" value="">

                    <button
                        type="button"
                        id="purchase-student-trigger"
                        aria-expanded="false"
                        onclick="togglePurchaseStudentDropdown()"
                        class="flex h-12 w-full cursor-pointer items-center justify-between gap-2.5 rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 text-left text-xs font-semibold text-slate-800 transition hover:border-[#3b2670]/40 focus:border-[#3b2670] focus:bg-white sm:text-sm"
                    >
                        <span id="purchase-selected-preview" class="flex min-w-0 items-center gap-2.5">
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-[#f4f0ff] text-[#3b2670]">
                                <i data-lucide="user" class="h-3.5 w-3.5"></i>
                            </span>
                            <span class="truncate text-slate-500">Choose an active student...</span>
                        </span>
                        <i id="purchase-student-chevron" data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-slate-400 transition-transform"></i>
                    </button>

                    <p id="purchase-student-error" class="mt-1 hidden text-xs font-semibold text-rose-600">
                        Please select a student before confirming the sale.
                    </p>

                    <!-- Searchable Dropdown Menu Panel -->
                    <div id="purchase-student-menu" class="mt-2 hidden overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg">
                        <div class="border-b border-slate-100 bg-slate-50/70 p-2.5">
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <i data-lucide="search" class="h-3.5 w-3.5"></i>
                                </span>
                                <input
                                    id="purchase-student-search"
                                    type="search"
                                    placeholder="Search student by name, #ID, phone, or batch..."
                                    autocomplete="off"
                                    oninput="filterPurchaseStudents()"
                                    class="h-9 w-full rounded-lg border border-slate-200 bg-white pl-8 pr-3 text-xs text-slate-800 placeholder:text-slate-400 focus:border-[#3b2670] focus:outline-none"
                                >
                            </div>
                        </div>

                        <div id="purchase-student-list" class="max-h-52 space-y-1.5 overflow-y-auto p-2">
                            @forelse ($students as $studentItem)
                                @php
                                    $avatarUrl = $studentItem->profileImageUrl();
                                    $initials = strtoupper(mb_substr(trim((string) $studentItem->name), 0, 2)) ?: 'ST';
                                    $metaText = trim(
                                        ($studentItem->academicClass?->name ?? '')
                                        . ($studentItem->batch ? ' • ' . $studentItem->batch->name : '')
                                    );
                                    $searchHaystack = strtolower(trim(
                                        $studentItem->name . ' '
                                        . $studentItem->student_code . ' '
                                        . $studentItem->phone . ' '
                                        . $metaText
                                    ));
                                    $studentSelectPayload = [
                                        'id' => $studentItem->id,
                                        'name' => $studentItem->name,
                                        'code' => $studentItem->student_code,
                                        'phone' => $studentItem->phone,
                                        'avatar' => $avatarUrl,
                                        'initials' => $initials,
                                    ];
                                @endphp
                                <button
                                    type="button"
                                    data-purchase-student-option
                                    data-student-id="{{ $studentItem->id }}"
                                    data-student-search="{{ $searchHaystack }}"
                                    onclick='selectPurchaseStudent(@json($studentSelectPayload))'
                                    class="flex w-full cursor-pointer items-center justify-between gap-3 rounded-xl border border-slate-200/70 bg-slate-50/40 p-2.5 text-left transition hover:border-[#3b2670]/40 hover:bg-[#f4f0ff]/60"
                                >
                                    <span class="flex min-w-0 items-center gap-3">
                                        @if ($avatarUrl)
                                            <img
                                                src="{{ $avatarUrl }}"
                                                alt="{{ $studentItem->name }}"
                                                class="h-10 w-10 shrink-0 rounded-full border border-slate-200 object-cover bg-white"
                                            >
                                        @else
                                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-gradient-to-br from-[#3b2670] to-[#5b3ea6] font-display text-xs font-bold text-white shadow-xs">
                                                {{ $initials }}
                                            </span>
                                        @endif

                                        <span class="min-w-0">
                                            <span class="flex flex-wrap items-center gap-1.5">
                                                <span class="truncate text-xs font-bold text-slate-900 sm:text-[13px]">
                                                    {{ $studentItem->name }}
                                                </span>
                                                <span class="rounded bg-[#f4f0ff] px-1.5 py-0.5 text-[10px] font-bold text-[#3b2670]">
                                                    #{{ $studentItem->student_code }}
                                                </span>
                                            </span>
                                            <span class="mt-0.5 block truncate text-[11px] font-medium text-slate-500">
                                                {{ $studentItem->phone }}@if ($metaText !== '') • {{ $metaText }}@endif
                                            </span>
                                        </span>
                                    </span>

                                    <span data-selected-check class="hidden h-6 w-6 shrink-0 place-items-center rounded-full bg-[#3b2670] text-white">
                                        <i data-lucide="check" class="h-3.5 w-3.5"></i>
                                    </span>
                                </button>
                            @empty
                                <p class="rounded-xl border border-dashed border-slate-200 p-4 text-center text-xs text-slate-500">
                                    No active students available.
                                </p>
                            @endforelse

                            <p id="purchase-student-empty" class="hidden rounded-xl border border-dashed border-slate-200 p-4 text-center text-xs text-slate-500">
                                No students matched your search.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-3">
                    <div>
                        <label for="purchase-qty" class="mb-1 block text-xs font-bold text-slate-700">Quantity <span class="text-rose-500">*</span></label>
                        <input id="purchase-qty" name="quantity" type="number" min="1" value="1" required oninput="recalcPurchaseTotals()" class="admin-input h-10 w-full rounded-xl border border-slate-200 px-3 text-sm font-bold text-slate-900">
                    </div>

                    <div>
                        <label for="purchase-discount" class="mb-1 block text-xs font-bold text-slate-700">Extra Discount (৳)</label>
                        <input id="purchase-discount" name="discount_amount" type="number" min="0" value="0" oninput="recalcPurchaseTotals()" class="admin-input h-10 w-full rounded-xl border border-slate-200 px-3 text-sm font-semibold text-slate-900">
                    </div>

                    <div>
                        <label for="purchase-paid" class="mb-1 block text-xs font-bold text-slate-700">Paid Amount (৳) <span class="text-rose-500">*</span></label>
                        <input id="purchase-paid" name="paid_amount" type="number" min="0" value="0" required class="admin-input h-10 w-full rounded-xl border border-slate-200 px-3 text-sm font-bold text-emerald-700">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                    <div>
                        <label for="purchase-method" class="mb-1 block text-xs font-bold text-slate-700">Payment Method <span class="text-rose-500">*</span></label>
                        <select id="purchase-method" name="payment_method" required class="admin-input h-10 w-full rounded-xl border border-slate-200 pl-3.5 pr-9 text-xs font-semibold text-slate-800">
                            <option value="cash">Cash</option>
                            <option value="bkash">bKash</option>
                            <option value="nagad">Nagad</option>
                            <option value="rocket">Rocket</option>
                            <option value="bank">Bank Transfer</option>
                            <option value="online">Online</option>
                        </select>
                    </div>

                    <div>
                        <label for="purchase-notes" class="mb-1 block text-xs font-bold text-slate-700">Note</label>
                        <input id="purchase-notes" name="notes" type="text" placeholder="Optional note (e.g., Size L)" class="admin-input h-10 w-full rounded-xl border border-slate-200 px-3 text-xs text-slate-800">
                    </div>
                </div>
            </div>

            <div class="flex shrink-0 items-center justify-between border-t border-slate-100 bg-slate-50/50 px-5 py-3.5 sm:px-6">
                <div class="text-xs font-bold text-slate-700">
                    Total Payable: <span id="purchase-net-total" class="font-display text-base text-[#3b2670]">৳0</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <button type="button" onclick="closePurchaseModal()" class="cursor-pointer rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        Cancel
                    </button>
                    <button type="submit" class="cursor-pointer rounded-xl bg-emerald-600 px-5 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-emerald-700">
                        Confirm Sale
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    let purchaseUnitPrice = 0;

    function escapePurchaseHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function setPurchaseStudentDropdownOpen(isOpen) {
        const menu = document.getElementById('purchase-student-menu');
        const trigger = document.getElementById('purchase-student-trigger');
        const chevron = document.getElementById('purchase-student-chevron');
        const searchInput = document.getElementById('purchase-student-search');

        if (!menu) return;
        menu.classList.toggle('hidden', !isOpen);
        if (trigger) trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        if (chevron) chevron.classList.toggle('rotate-180', isOpen);
        if (isOpen && searchInput) {
            setTimeout(() => searchInput.focus(), 40);
        }
    }

    function togglePurchaseStudentDropdown() {
        const menu = document.getElementById('purchase-student-menu');
        if (!menu) return;
        setPurchaseStudentDropdownOpen(menu.classList.contains('hidden'));
    }

    function filterPurchaseStudents() {
        const searchInput = document.getElementById('purchase-student-search');
        const emptyEl = document.getElementById('purchase-student-empty');
        const q = (searchInput?.value || '').trim().toLowerCase();
        let visibleCount = 0;

        document.querySelectorAll('[data-purchase-student-option]').forEach((item) => {
            const hay = item.getAttribute('data-student-search') || '';
            const match = q === '' || hay.includes(q);
            item.classList.toggle('hidden', !match);
            if (match) visibleCount++;
        });

        if (emptyEl) {
            emptyEl.classList.toggle('hidden', visibleCount > 0);
        }
    }

    function selectPurchaseStudent(student) {
        const hiddenInput = document.getElementById('purchase-student-id');
        const previewEl = document.getElementById('purchase-selected-preview');
        const errorEl = document.getElementById('purchase-student-error');

        if (hiddenInput) {
            hiddenInput.value = student.id || '';
        }
        if (errorEl) {
            errorEl.classList.add('hidden');
        }

        if (previewEl) {
            const safeName = escapePurchaseHtml(student.name);
            const safeCode = escapePurchaseHtml(student.code);
            const safePhone = escapePurchaseHtml(student.phone);
            const safeInitials = escapePurchaseHtml(student.initials || 'ST');

            const avatarHtml = student.avatar
                ? `<img src="${escapePurchaseHtml(student.avatar)}" alt="${safeName}" class="h-8 w-8 shrink-0 rounded-full border border-slate-200 object-cover">`
                : `<span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-gradient-to-br from-[#3b2670] to-[#5b3ea6] font-display text-[11px] font-bold text-white">${safeInitials}</span>`;

            previewEl.innerHTML = `
                ${avatarHtml}
                <span class="min-w-0">
                    <span class="flex items-center gap-1.5">
                        <span class="truncate font-bold text-slate-900">${safeName}</span>
                        <span class="rounded bg-[#f4f0ff] px-1.5 py-0.5 text-[10px] font-bold text-[#3b2670]">#${safeCode}</span>
                    </span>
                    <span class="block truncate text-[11px] font-normal text-slate-500">${safePhone}</span>
                </span>
            `;
        }

        document.querySelectorAll('[data-purchase-student-option]').forEach((item) => {
            const isSelected = String(item.getAttribute('data-student-id')) === String(student.id);
            item.classList.toggle('border-[#3b2670]/50', isSelected);
            item.classList.toggle('bg-[#f4f0ff]/70', isSelected);
            const checkEl = item.querySelector('[data-selected-check]');
            if (checkEl) {
                checkEl.classList.toggle('hidden', !isSelected);
                checkEl.classList.toggle('grid', isSelected);
            }
        });

        setPurchaseStudentDropdownOpen(false);
    }

    function resetPurchaseStudentSelector() {
        const hiddenInput = document.getElementById('purchase-student-id');
        const previewEl = document.getElementById('purchase-selected-preview');
        const searchInput = document.getElementById('purchase-student-search');
        const errorEl = document.getElementById('purchase-student-error');

        if (hiddenInput) hiddenInput.value = '';
        if (searchInput) searchInput.value = '';
        if (errorEl) errorEl.classList.add('hidden');

        if (previewEl) {
            previewEl.innerHTML = `
                <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-[#f4f0ff] text-[#3b2670]">
                    <i data-lucide="user" class="h-3.5 w-3.5"></i>
                </span>
                <span class="truncate text-slate-500">Choose an active student...</span>
            `;
        }

        document.querySelectorAll('[data-purchase-student-option]').forEach((item) => {
            item.classList.remove('hidden', 'border-[#3b2670]/50', 'bg-[#f4f0ff]/70');
            const checkEl = item.querySelector('[data-selected-check]');
            if (checkEl) {
                checkEl.classList.add('hidden');
                checkEl.classList.remove('grid');
            }
        });

        filterPurchaseStudents();
        setPurchaseStudentDropdownOpen(false);
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function recalcPurchaseTotals() {
        const qtyInput = document.getElementById('purchase-qty');
        const discountInput = document.getElementById('purchase-discount');
        const paidInput = document.getElementById('purchase-paid');
        const netEl = document.getElementById('purchase-net-total');

        const qty = Math.max(1, parseInt(qtyInput?.value || '1', 10) || 1);
        const discount = Math.max(0, parseInt(discountInput?.value || '0', 10) || 0);
        const net = Math.max(0, (purchaseUnitPrice * qty) - discount);

        if (netEl) netEl.textContent = '৳' + net.toLocaleString();
        if (paidInput) paidInput.value = net;
    }

    function openPurchaseModal(payload) {
        const modal = document.getElementById('product-purchase-modal');
        const form = document.getElementById('product-purchase-form');
        if (!modal || !form) return;

        purchaseUnitPrice = Number(payload.price || 0);
        form.reset();
        resetPurchaseStudentSelector();
        form.action = payload.action;

        document.getElementById('purchase-modal-title').textContent = payload.title || 'Sell Product to Student';
        document.getElementById('purchase-modal-unit-price').textContent = '৳' + purchaseUnitPrice.toLocaleString();
        document.getElementById('purchase-modal-stock').textContent = (payload.stock || 0) + ' pcs';
        const qtyInput = document.getElementById('purchase-qty');
        if (qtyInput) {
            qtyInput.value = 1;
            qtyInput.max = payload.stock || 1;
        }

        recalcPurchaseTotals();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function closePurchaseModal() {
        const modal = document.getElementById('product-purchase-modal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('product-purchase-form');
        if (form) {
            form.addEventListener('submit', function (event) {
                const studentInput = document.getElementById('purchase-student-id');
                const errorEl = document.getElementById('purchase-student-error');
                if (!studentInput || !studentInput.value) {
                    event.preventDefault();
                    if (errorEl) errorEl.classList.remove('hidden');
                    setPurchaseStudentDropdownOpen(true);
                }
            });
        }
    });
</script>
