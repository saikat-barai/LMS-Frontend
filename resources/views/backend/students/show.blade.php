@extends('backend.master')

@section('title', $student->name . ' - Student 360° - Z Academy Admin')
@section('page_title', 'Student 360° Details')

@section('content')
    @php
        $enrolledCourseIds = $student->enrollments->pluck('course_id')->values()->all();
        $enrollmentOptions = $student->enrollments->map(fn ($enr) => [
            'id' => $enr->id,
            'title' => $enr->course?->title ?? 'Course',
            'billing_type' => $enr->billing_type ?? 'one_time',
            'monthly_fee' => $enr->effectiveMonthlyPayable(),
            'due' => $enr->due_amount,
        ])->values()->all();
        $paidCount = $student->payments->where('status', 'paid')->count();
        $collectionPct = $totalPayable > 0 ? min(100, (int) round(($totalPaid / $totalPayable) * 100)) : 0;
    @endphp

    <div class="space-y-6">
        <!-- Top Action Bar -->
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <a
                href="{{ route('admin.students.index') }}"
                class="inline-flex h-10 w-fit items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 shadow-xs transition hover:border-[#3b2670]/30 hover:text-[#3b2670] sm:text-sm"
            >
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                <span>Back to Students</span>
            </a>

            <div class="flex flex-wrap items-center gap-2.5">
                <button
                    type="button"
                    data-open-quick-enroll
                    data-enroll-url="{{ route('admin.students.enroll', $student) }}"
                    data-student-name="{{ $student->name }}"
                    data-enrolled-ids='@json($enrolledCourseIds)'
                    class="inline-flex h-10 items-center gap-2 rounded-xl border border-[#3b2670]/25 bg-[#f4f0ff] px-4 text-xs font-semibold text-[#3b2670] transition hover:bg-[#3b2670] hover:text-white sm:text-sm"
                >
                    <i data-lucide="book-plus" class="h-4 w-4"></i>
                    <span>Enroll Course / Combo</span>
                </button>

                <button
                    type="button"
                    data-open-quick-payment
                    data-payment-url="{{ route('admin.students.payments.store', $student) }}"
                    data-student-name="{{ $student->name }}"
                    data-enrollments='@json($enrollmentOptions)'
                    class="inline-flex h-10 items-center gap-2 rounded-xl bg-emerald-600 px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700 sm:text-sm"
                >
                    <i data-lucide="banknote" class="h-4 w-4"></i>
                    <span>Record Payment</span>
                </button>

                <a
                    href="{{ route('admin.students.edit', $student) }}"
                    class="inline-flex h-10 items-center gap-2 rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-[#2d1b57] sm:text-sm"
                >
                    <i data-lucide="pencil" class="h-4 w-4"></i>
                    <span>Edit Student</span>
                </a>
            </div>
        </div>

        <!-- Student Profile Hero Card -->
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="relative bg-gradient-to-br from-[#231447] via-[#3b2670] to-[#56389c] px-5 py-6 text-white sm:px-7 sm:py-7">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                    <!-- Left: Avatar + Name + Academic Badges -->
                    <div class="flex items-start gap-4 sm:items-center">
                        <div class="grid h-16 w-16 shrink-0 place-items-center overflow-hidden rounded-2xl border-2 border-white/30 bg-white/15 font-display text-xl font-bold text-white shadow-md sm:h-20 sm:w-20">
                            @if ($student->profileImageUrl())
                                <img
                                    src="{{ $student->profileImageUrl() }}"
                                    alt="{{ $student->name }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                {{ strtoupper(substr($student->name, 0, 2)) }}
                            @endif
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="font-display text-xl font-bold tracking-tight text-white sm:text-2xl">
                                    {{ $student->name }}
                                </h2>
                                <span class="rounded-lg bg-white/15 px-2.5 py-0.5 text-xs font-bold tracking-wide text-white ring-1 ring-white/25">
                                    #{{ $student->student_code }}
                                </span>
                                @if ($student->status?->value === 'active')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-400/20 px-2.5 py-0.5 text-xs font-semibold text-emerald-100 ring-1 ring-emerald-300/35">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-2.5 py-0.5 text-xs font-semibold text-slate-200 ring-1 ring-white/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-slate-300"></span>
                                        Inactive
                                    </span>
                                @endif
                            </div>

                            <div class="mt-2.5 flex flex-wrap items-center gap-2 text-xs text-white/90">
                                @if ($student->academicClass)
                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-white/15 px-2.5 py-1 font-semibold ring-1 ring-white/15">
                                        <i data-lucide="school" class="h-3.5 w-3.5"></i>
                                        <span>{{ $student->academicClass->name }}</span>
                                    </span>
                                @endif
                                @if ($student->batch)
                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-white/15 px-2.5 py-1 font-semibold ring-1 ring-white/15">
                                        <i data-lucide="layers" class="h-3.5 w-3.5"></i>
                                        <span>{{ $student->batch->name }}</span>
                                    </span>
                                @endif
                                @if ($student->institution)
                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-white/10 px-2.5 py-1 ring-1 ring-white/15">
                                        <i data-lucide="building-2" class="h-3.5 w-3.5"></i>
                                        <span>{{ $student->institution }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Right: Frosted Profile Meta Chips -->
                    <div class="grid grid-cols-3 gap-2 sm:flex sm:flex-wrap sm:items-center lg:justify-end">
                        <div class="rounded-xl bg-white/10 px-3 py-2 ring-1 ring-white/15">
                            <div class="text-[10px] font-semibold uppercase tracking-wider text-white/70">Joined</div>
                            <div class="mt-0.5 text-xs font-bold text-white">{{ $student->created_at?->format('d M Y') ?? '—' }}</div>
                        </div>
                        <div class="rounded-xl bg-white/10 px-3 py-2 ring-1 ring-white/15">
                            <div class="text-[10px] font-semibold uppercase tracking-wider text-white/70">Gender</div>
                            <div class="mt-0.5 text-xs font-bold capitalize text-white">{{ $student->gender ?? '—' }}</div>
                        </div>
                        <div class="rounded-xl bg-white/10 px-3 py-2 ring-1 ring-white/15">
                            <div class="text-[10px] font-semibold uppercase tracking-wider text-white/70">Date of Birth</div>
                            <div class="mt-0.5 text-xs font-bold text-white">{{ $student->date_of_birth?->format('d M Y') ?? '—' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Clickable Contact Cards Strip -->
            <div class="grid grid-cols-1 gap-3 border-t border-slate-100 bg-slate-50/70 p-4 sm:grid-cols-2 sm:px-7 sm:py-5 xl:grid-cols-4">
                <a
                    href="tel:{{ $student->phone }}"
                    class="group flex items-center justify-between gap-2.5 rounded-xl border border-slate-200/80 bg-white px-3.5 py-3 shadow-xs transition hover:border-[#3b2670]/40 hover:shadow-sm"
                >
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670] transition group-hover:bg-[#3b2670] group-hover:text-white">
                            <i data-lucide="phone" class="h-4 w-4"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Student Phone</div>
                            <div class="truncate text-xs font-bold text-slate-800 sm:text-[13px]">{{ $student->phone }}</div>
                        </div>
                    </div>
                    <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 shrink-0 text-slate-300 transition group-hover:text-[#3b2670]"></i>
                </a>

                @if ($student->whatsappUrl())
                    <a
                        href="{{ $student->whatsappUrl() }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group flex items-center justify-between gap-2.5 rounded-xl border border-slate-200/80 bg-white px-3.5 py-3 shadow-xs transition hover:border-emerald-300 hover:shadow-sm"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-600 group-hover:text-white">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21" />
                                    <path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">WhatsApp</div>
                                <div class="truncate text-xs font-bold text-emerald-700 sm:text-[13px]">{{ $student->whatsapp_number }}</div>
                            </div>
                        </div>
                        <i data-lucide="external-link" class="h-3.5 w-3.5 shrink-0 text-slate-300 transition group-hover:text-emerald-600"></i>
                    </a>
                @else
                    <div class="flex items-center gap-3 rounded-xl border border-slate-200/60 bg-white/70 px-3.5 py-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-slate-100 text-slate-400">
                            <i data-lucide="message-circle" class="h-4 w-4"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">WhatsApp</div>
                            <div class="text-xs font-medium text-slate-400">Not provided</div>
                        </div>
                    </div>
                @endif

                @if ($student->guardian_phone)
                    <a
                        href="tel:{{ $student->guardian_phone }}"
                        class="group flex items-center justify-between gap-2.5 rounded-xl border border-slate-200/80 bg-white px-3.5 py-3 shadow-xs transition hover:border-amber-300 hover:shadow-sm"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-amber-50 text-amber-700 transition group-hover:bg-amber-600 group-hover:text-white">
                                <i data-lucide="shield-check" class="h-4 w-4"></i>
                            </span>
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Guardian Phone</div>
                                <div class="truncate text-xs font-bold text-slate-800 sm:text-[13px]">{{ $student->guardian_phone }}</div>
                            </div>
                        </div>
                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 shrink-0 text-slate-300 transition group-hover:text-amber-700"></i>
                    </a>
                @else
                    <div class="flex items-center gap-3 rounded-xl border border-slate-200/60 bg-white/70 px-3.5 py-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-slate-100 text-slate-400">
                            <i data-lucide="shield-check" class="h-4 w-4"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Guardian Phone</div>
                            <div class="text-xs font-medium text-slate-400">Not provided</div>
                        </div>
                    </div>
                @endif

                @if ($student->email)
                    <a
                        href="mailto:{{ $student->email }}"
                        title="{{ $student->email }}"
                        class="group flex items-center justify-between gap-2.5 rounded-xl border border-slate-200/80 bg-white px-3.5 py-3 shadow-xs transition hover:border-[#3b2670]/40 hover:shadow-sm"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-slate-100 text-[#3b2670] transition group-hover:bg-[#3b2670] group-hover:text-white">
                                <i data-lucide="mail" class="h-4 w-4"></i>
                            </span>
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Email</div>
                                <div class="truncate text-xs font-bold text-slate-800 sm:text-[13px]">{{ $student->email }}</div>
                            </div>
                        </div>
                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 shrink-0 text-slate-300 transition group-hover:text-[#3b2670]"></i>
                    </a>
                @else
                    <div class="flex items-center gap-3 rounded-xl border border-slate-200/60 bg-white/70 px-3.5 py-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-slate-100 text-slate-400">
                            <i data-lucide="mail" class="h-4 w-4"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Email</div>
                            <div class="text-xs font-medium text-slate-400">Not provided</div>
                        </div>
                    </div>
                @endif
            </div>

            @if ($student->address)
                <div class="flex items-center gap-2.5 border-t border-slate-100 bg-white px-5 py-3 text-xs text-slate-600 sm:px-7">
                    <span class="grid h-6 w-6 shrink-0 place-items-center rounded-lg bg-[#f4f0ff] text-[#3b2670]">
                        <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                    </span>
                    <span class="font-semibold text-slate-700">Address:</span>
                    <span>{{ $student->address }}</span>
                </div>
            @endif
        </div>

        <!-- 4 Financial & Enrollment KPI Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:border-[#3b2670]/25">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Enrolled Items</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                        <i data-lucide="book-open" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2 font-display text-2xl font-bold tabular-nums text-slate-900">
                    {{ str_pad((string) $student->enrollments->count(), 2, '0', STR_PAD_LEFT) }}
                </div>
                <p class="mt-1 text-[11px] font-medium text-slate-500">Active courses &amp; combo packs</p>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:border-slate-300">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Payable Fee</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-slate-100 text-slate-700">
                        <i data-lucide="receipt" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2 font-display text-2xl font-bold tabular-nums text-slate-900">
                    ৳{{ number_format($totalPayable) }}
                </div>
                <p class="mt-1 text-[11px] font-medium text-slate-500">After applied discounts</p>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:border-emerald-200">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Paid</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i data-lucide="check-circle-2" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2 flex items-baseline justify-between gap-2">
                    <div class="font-display text-2xl font-bold tabular-nums text-emerald-700">
                        ৳{{ number_format($totalPaid) }}
                    </div>
                    @if ($totalPayable > 0)
                        <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-emerald-700">
                            {{ $collectionPct }}%
                        </span>
                    @endif
                </div>
                <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-emerald-500 transition-all" style="width: {{ $collectionPct }}%;"></div>
                </div>
                <p class="mt-1.5 text-[11px] font-medium text-emerald-600">
                    {{ $paidCount }} recorded payment(s)
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition {{ $totalDue > 0 ? 'hover:border-rose-200' : 'hover:border-emerald-200' }}">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Outstanding Due</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl {{ $totalDue > 0 ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }}">
                        <i data-lucide="wallet" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2 font-display text-2xl font-bold tabular-nums {{ $totalDue > 0 ? 'text-rose-600' : 'text-emerald-700' }}">
                    ৳{{ number_format($totalDue) }}
                </div>
                <p class="mt-1 text-[11px] font-medium {{ $totalDue > 0 ? 'text-rose-500' : 'text-emerald-600' }}">
                    {{ $totalDue > 0 ? 'Pending tuition balance' : 'All dues settled' }}
                </p>
            </div>
        </div>

        <!-- Enrolled Courses & Combos Section -->
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                        <i data-lucide="layers" class="h-4 w-4"></i>
                    </span>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-display text-sm font-bold text-slate-900 sm:text-base">Enrolled Courses &amp; Combos</h3>
                            <span class="rounded-full bg-[#f4f0ff] px-2.5 py-0.5 text-xs font-bold text-[#3b2670]">
                                {{ $student->enrollments->count() }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Manage course enrollments, due payments, and combo bundles</p>
                    </div>
                </div>

                <button
                    type="button"
                    data-open-quick-enroll
                    data-enroll-url="{{ route('admin.students.enroll', $student) }}"
                    data-student-name="{{ $student->name }}"
                    data-enrolled-ids='@json($enrolledCourseIds)'
                    class="inline-flex h-9 items-center gap-1.5 rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-[#2d1b57]"
                >
                    <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                    <span>Add Enrollment</span>
                </button>
            </div>

            <!-- Desktop Table -->
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 pl-6 pr-3">Course / Combo</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Fee &amp; Discount</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Paid / Due</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Status</th>
                            <th class="py-3.5 pl-3 pr-6 text-right whitespace-nowrap">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($student->enrollments as $enrollment)
                            @php
                                $monthlyLedger = $enrollment->isMonthly() ? $enrollment->monthlyLedger() : [];
                                $dueMonths = collect($monthlyLedger)->whereIn('status', ['due', 'partial'])->values();
                                $paidMonthsCount = collect($monthlyLedger)->where('status', 'paid')->count();
                                $skippedMonthsCount = collect($monthlyLedger)->where('status', 'skipped')->count();
                            @endphp
                            <tr class="admin-table-row transition-colors">
                                <td class="py-4 pl-6 pr-3 align-middle">
                                    <div class="flex items-center gap-3.5">
                                        @if ($enrollment->course?->thumbnailUrl())
                                            <img
                                                src="{{ $enrollment->course->thumbnailUrl() }}"
                                                alt="{{ $enrollment->course->title }}"
                                                class="h-11 w-16 shrink-0 rounded-xl border border-slate-200 object-cover"
                                            >
                                        @else
                                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                                                <i data-lucide="{{ $enrollment->course?->isCombo() ? 'layers' : 'book-open' }}" class="h-4 w-4"></i>
                                            </span>
                                        @endif

                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <span class="rounded bg-[#3b2670] px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-white">
                                                    {{ $enrollment->course?->isCombo() ? 'Combo' : 'Course' }}
                                                </span>
                                                <span class="rounded px-1.5 py-0.5 text-[10px] font-bold {{ $enrollment->isMonthly() ? 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/70' : 'bg-emerald-50 text-emerald-700' }}">
                                                    {{ $enrollment->isMonthly() ? 'Monthly' : 'Full Package' }}
                                                </span>
                                                @if ($enrollment->course?->duration_label)
                                                    <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">
                                                        {{ $enrollment->course->duration_label }}
                                                    </span>
                                                @endif
                                                <span class="rounded bg-slate-100 px-2 py-0.5 text-[11px] font-bold tracking-wide text-slate-600">
                                                    #{{ $enrollment->enrollment_code }}
                                                </span>
                                            </div>
                                            <div class="mt-1 font-display text-sm font-bold text-slate-900">
                                                {{ $enrollment->course?->title ?? 'Deleted Course' }}
                                            </div>
                                            <div class="mt-0.5 text-xs text-slate-500">
                                                {{ $enrollment->course?->academicClass?->name }}
                                                @if ($enrollment->course?->batch)
                                                    • {{ $enrollment->course->batch->name }}
                                                @endif
                                                • Enrolled {{ $enrollment->enrolled_at?->format('d M Y') }}
                                            </div>
                                            @if ($enrollment->isMonthly())
                                                <div class="mt-1 text-[11px] font-semibold text-slate-600">
                                                    <span class="text-emerald-700">{{ $paidMonthsCount }} Paid</span>
                                                    •
                                                    <span class="{{ $dueMonths->isNotEmpty() ? 'text-rose-600' : 'text-emerald-700' }}">
                                                        {{ $dueMonths->count() }} Due
                                                    </span>
                                                    @if ($skippedMonthsCount > 0)
                                                        • <span class="text-slate-500">{{ $skippedMonthsCount }} Off</span>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-4 align-middle whitespace-nowrap">
                                    <div class="text-sm font-bold tabular-nums text-slate-900">
                                        ৳{{ number_format($enrollment->isMonthly() ? $enrollment->effectiveMonthlyPayable() : $enrollment->payable_amount) }}
                                        @if ($enrollment->isMonthly())
                                            <span class="text-xs font-semibold text-slate-500">/mo</span>
                                        @endif
                                    </div>
                                    @if ($enrollment->discount_amount > 0)
                                        <div class="mt-0.5 text-[11px] font-medium text-emerald-600">
                                            Fee ৳{{ number_format($enrollment->course_fee) }} - ৳{{ number_format($enrollment->discount_amount) }} disc.
                                        </div>
                                    @else
                                        <div class="mt-0.5 text-[11px] text-slate-400">
                                            {{ $enrollment->isMonthly() ? 'Monthly Tuition' : 'Net Payable' }}
                                        </div>
                                    @endif
                                </td>

                                <td class="px-4 py-4 align-middle whitespace-nowrap">
                                    <div class="space-y-1 text-xs">
                                        <div class="font-bold tabular-nums text-emerald-700">
                                            {{ $enrollment->isMonthly() ? 'Total Paid:' : 'Paid:' }} ৳{{ number_format($enrollment->paid_amount) }}
                                        </div>
                                        @if ($enrollment->due_amount > 0)
                                            <span class="inline-flex items-center rounded-md bg-rose-50 px-2 py-0.5 text-[11px] font-bold text-rose-600 ring-1 ring-rose-200/70">
                                                @if ($enrollment->isMonthly() && isset($dueMonths) && $dueMonths->isNotEmpty())
                                                    Due ({{ $dueMonths->count() }}m): ৳{{ number_format($enrollment->due_amount) }}
                                                @else
                                                    Due: ৳{{ number_format($enrollment->due_amount) }}
                                                @endif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">
                                                {{ $enrollment->isMonthly() ? 'All Active Months Paid' : 'Fully Settled' }}
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-4 py-4 align-middle whitespace-nowrap">
                                    @if ($enrollment->payment_status === 'paid')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Paid
                                        </span>
                                    @elseif ($enrollment->payment_status === 'partial')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 ring-1 ring-amber-200/80">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Partial
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-600 ring-1 ring-rose-200/80">
                                            <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                            Due
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 pl-3 pr-6 text-right align-middle whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        @if ($enrollment->isMonthly())
                                            <button
                                                type="button"
                                                data-open-monthly-ledger
                                                data-student-name="{{ $student->name }}"
                                                data-course-title="{{ $enrollment->course?->title ?? 'Monthly Course' }}"
                                                data-enrollment-id="{{ $enrollment->id }}"
                                                data-monthly-fee="{{ $enrollment->effectiveMonthlyPayable() }}"
                                                data-enrolled-ym="{{ ($enrollment->enrolled_at ?? now())->format('Y-m') }}"
                                                data-current-ym="{{ now()->format('Y-m') }}"
                                                data-payment-url="{{ route('admin.students.payments.store', $student) }}"
                                                data-skip-url="{{ route('admin.students.enrollments.toggle-skip-month', [$student, $enrollment]) }}"
                                                data-ledger='@json($monthlyLedger)'
                                                class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-emerald-50 px-3 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200 transition hover:bg-emerald-600 hover:text-white"
                                            >
                                                <i data-lucide="calendar-days" class="h-3.5 w-3.5"></i>
                                                <span>Collect Monthly</span>
                                            </button>
                                        @elseif ($enrollment->due_amount > 0)
                                            <button
                                                type="button"
                                                data-pay-enrollment
                                                data-payment-url="{{ route('admin.students.payments.store', $student) }}"
                                                data-student-name="{{ $student->name }}"
                                                data-enrollments='@json($enrollmentOptions)'
                                                data-selected-enrollment="{{ $enrollment->id }}"
                                                data-suggested-amount="{{ $enrollment->due_amount }}"
                                                data-suggested-month="{{ now()->format('F Y') }}"
                                                class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-emerald-50 px-3 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200 transition hover:bg-emerald-600 hover:text-white"
                                            >
                                                <i data-lucide="banknote" class="h-3.5 w-3.5"></i>
                                                <span>Pay Due</span>
                                            </button>
                                        @endif

                                        <form
                                            action="{{ route('admin.students.enrollments.destroy', [$student, $enrollment]) }}"
                                            method="POST"
                                            class="inline-block"
                                            onsubmit="return confirm('Remove this enrollment record?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                title="Remove Enrollment"
                                                class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600"
                                            >
                                                <i data-lucide="trash-2" class="h-4 w-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-xs text-slate-500">
                                    This student has not been enrolled in any course or combo yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Enrolled Cards -->
            <div class="space-y-3 p-4 md:hidden">
                @forelse ($student->enrollments as $enrollment)
                    @php
                        $mobileLedger = $enrollment->isMonthly() ? $enrollment->monthlyLedger() : [];
                    @endphp
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="rounded bg-[#3b2670] px-1.5 py-0.5 text-[10px] font-bold uppercase text-white">
                                        {{ $enrollment->course?->isCombo() ? 'Combo' : 'Course' }}
                                    </span>
                                    <span class="rounded px-1.5 py-0.5 text-[10px] font-bold {{ $enrollment->isMonthly() ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                                        {{ $enrollment->isMonthly() ? 'Monthly' : 'Full Package' }}
                                    </span>
                                    <span class="text-[11px] font-bold text-slate-500">#{{ $enrollment->enrollment_code }}</span>
                                </div>
                                <div class="mt-1 font-display text-sm font-bold text-slate-900">
                                    {{ $enrollment->course?->title ?? 'Deleted Course' }}
                                </div>
                            </div>
                            <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $enrollment->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : ($enrollment->payment_status === 'partial' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-600') }}">
                                {{ ucfirst($enrollment->payment_status) }}
                            </span>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-slate-200/70 pt-3 text-xs">
                            <div class="space-x-2">
                                <span class="font-bold text-slate-800">Fee: ৳{{ number_format($enrollment->isMonthly() ? $enrollment->effectiveMonthlyPayable() : $enrollment->payable_amount) }}{{ $enrollment->isMonthly() ? '/mo' : '' }}</span>
                                <span class="font-bold text-emerald-700">Paid: ৳{{ number_format($enrollment->paid_amount) }}</span>
                                @if ($enrollment->due_amount > 0)
                                    <span class="font-bold text-rose-600">Due: ৳{{ number_format($enrollment->due_amount) }}</span>
                                @endif
                            </div>

                            <div class="flex items-center gap-1.5">
                                @if ($enrollment->isMonthly())
                                    <button
                                        type="button"
                                        data-open-monthly-ledger
                                        data-student-name="{{ $student->name }}"
                                        data-course-title="{{ $enrollment->course?->title ?? 'Monthly Course' }}"
                                        data-enrollment-id="{{ $enrollment->id }}"
                                        data-monthly-fee="{{ $enrollment->effectiveMonthlyPayable() }}"
                                        data-enrolled-ym="{{ ($enrollment->enrolled_at ?? now())->format('Y-m') }}"
                                        data-current-ym="{{ now()->format('Y-m') }}"
                                        data-payment-url="{{ route('admin.students.payments.store', $student) }}"
                                        data-skip-url="{{ route('admin.students.enrollments.toggle-skip-month', [$student, $enrollment]) }}"
                                        data-ledger='@json($mobileLedger)'
                                        class="inline-flex h-8 items-center gap-1 rounded-lg bg-emerald-600 px-2.5 text-xs font-semibold text-white"
                                    >
                                        Collect Monthly
                                    </button>
                                @elseif ($enrollment->due_amount > 0)
                                    <button
                                        type="button"
                                        data-pay-enrollment
                                        data-payment-url="{{ route('admin.students.payments.store', $student) }}"
                                        data-student-name="{{ $student->name }}"
                                        data-enrollments='@json($enrollmentOptions)'
                                        data-selected-enrollment="{{ $enrollment->id }}"
                                        data-suggested-amount="{{ $enrollment->due_amount }}"
                                        class="inline-flex h-8 items-center gap-1 rounded-lg bg-emerald-600 px-2.5 text-xs font-semibold text-white"
                                    >
                                        Pay Due
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-slate-500">This student has not been enrolled in any course or combo yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Purchased Products Section -->
        @php
            $studentProducts = $student->productPurchases ?? collect();
        @endphp
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-50 text-amber-600">
                        <i data-lucide="shopping-bag" class="h-4 w-4"></i>
                    </span>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-display text-sm font-bold text-slate-900 sm:text-base">Purchased Products</h3>
                            <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-bold text-amber-700">
                                {{ $studentProducts->count() }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Academy merchandise, books, and kits assigned to this student</p>
                    </div>
                </div>

                <a href="{{ route('admin.products.index') }}" class="inline-flex h-9 items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 text-xs font-semibold text-slate-700 transition hover:border-[#3b2670]/40 hover:text-[#3b2670]">
                    <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                    <span>Assign Product</span>
                </a>
            </div>

            @if ($studentProducts->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[740px] text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="px-5 py-3">Order &amp; Date</th>
                                <th class="px-4 py-3">Product</th>
                                <th class="px-4 py-3">Qty &amp; Method</th>
                                <th class="px-4 py-3">Total / Paid / Due</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($studentProducts as $prodPurchase)
                                @php
                                    $prod = $prodPurchase->product;
                                    $pBadge = match ($prodPurchase->payment_status) {
                                        'paid' => 'bg-emerald-50 text-emerald-700',
                                        'partial' => 'bg-amber-50 text-amber-700',
                                        default => 'bg-rose-50 text-rose-600',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <span class="rounded bg-purple-50 px-2 py-0.5 font-bold text-[#3b2670]">#{{ $prodPurchase->order_code }}</span>
                                        <div class="mt-1 text-slate-400">{{ $prodPurchase->purchased_at?->format('d M Y, h:i A') }}</div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-2.5">
                                            @if ($prod && $prod->primaryImageUrl())
                                                <img src="{{ $prod->primaryImageUrl() }}" alt="{{ $prod->title }}" class="h-9 w-9 shrink-0 rounded-lg border border-slate-200 object-cover">
                                            @endif
                                            <div>
                                                <div class="font-bold text-slate-900">{{ $prod?->title ?? 'Deleted Product' }}</div>
                                                <div class="text-slate-500">{{ $prod?->category?->name ?? 'Product' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <span class="font-bold text-slate-800">{{ $prodPurchase->quantity }} pcs</span>
                                        <span class="ml-1 uppercase text-slate-500">• {{ $prodPurchase->payment_method }}</span>
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <span class="font-bold text-slate-900">৳{{ number_format($prodPurchase->total_amount) }}</span>
                                        <span class="text-emerald-700"> (Paid: ৳{{ number_format($prodPurchase->paid_amount) }})</span>
                                        @if ($prodPurchase->due_amount > 0)
                                            <div class="font-bold text-rose-600">Due: ৳{{ number_format($prodPurchase->due_amount) }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <span class="inline-flex rounded px-2 py-0.5 font-bold {{ $pBadge }}">
                                            {{ ucfirst($prodPurchase->payment_status) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        @if ($prod)
                                            <a href="{{ route('admin.products.show', $prod) }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1 font-semibold text-slate-700 hover:border-[#3b2670]/40 hover:text-[#3b2670]">
                                                <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                                <span>Product</span>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="px-6 py-6 text-center text-xs text-slate-500">No products purchased by this student yet.</p>
            @endif
        </div>

        <!-- Payment & Tuition History Section -->
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i data-lucide="credit-card" class="h-4 w-4"></i>
                    </span>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-display text-sm font-bold text-slate-900 sm:text-base">Payment &amp; Tuition History</h3>
                            <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-700">
                                {{ $student->payments->count() }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Complete invoice ledger for course bookings and monthly tuition</p>
                    </div>
                </div>

                <button
                    type="button"
                    data-open-quick-payment
                    data-payment-url="{{ route('admin.students.payments.store', $student) }}"
                    data-student-name="{{ $student->name }}"
                    data-enrollments='@json($enrollmentOptions)'
                    class="inline-flex h-9 items-center gap-1.5 rounded-xl bg-emerald-600 px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700"
                >
                    <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                    <span>Collect Fee</span>
                </button>
            </div>

            <!-- Desktop Table -->
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 pl-6 pr-3 whitespace-nowrap">Invoice No</th>
                            <th class="px-4 py-3.5">Course / Purpose</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Month / Label</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Method &amp; Date</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Amount</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Status</th>
                            <th class="py-3.5 pl-3 pr-6 text-right whitespace-nowrap">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($student->payments as $payment)
                            <tr class="admin-table-row transition-colors">
                                <td class="py-4 pl-6 pr-3 align-middle whitespace-nowrap">
                                    <span class="rounded-md bg-[#f4f0ff] px-2.5 py-1 text-xs font-bold tracking-wide text-[#3b2670]">
                                        #{{ $payment->invoice_no }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 align-middle text-xs font-semibold text-slate-800">
                                    <div class="text-sm font-bold text-slate-900">
                                        {{ $payment->course?->title ?? 'General Tuition Payment' }}
                                    </div>
                                    @if ($payment->notes)
                                        <div class="mt-0.5 text-xs font-normal text-slate-500">{{ $payment->notes }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-4 align-middle whitespace-nowrap text-xs font-semibold text-slate-700">
                                    {{ $payment->payment_month ?: '—' }}
                                </td>
                                <td class="px-4 py-4 align-middle whitespace-nowrap text-xs text-slate-600">
                                    <div class="flex items-center gap-1.5">
                                        <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-bold uppercase text-slate-700">
                                            {{ $payment->payment_method }}
                                        </span>
                                        @if ($payment->transaction_id)
                                            <span class="text-[11px] font-semibold text-slate-500">({{ $payment->transaction_id }})</span>
                                        @endif
                                    </div>
                                    <div class="mt-1 text-[11px] text-slate-400">
                                        {{ $payment->paid_at?->format('d M Y, h:i A') }}
                                    </div>
                                </td>
                                <td class="px-4 py-4 align-middle whitespace-nowrap font-display text-sm font-bold tabular-nums text-emerald-700">
                                    ৳{{ number_format($payment->amount) }}
                                </td>
                                <td class="px-4 py-4 align-middle whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                                <td class="py-4 pl-3 pr-6 text-right align-middle whitespace-nowrap">
                                    <form
                                        action="{{ route('admin.students.payments.destroy', [$student, $payment]) }}"
                                        method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Delete payment #{{ $payment->invoice_no }}? Student balances will be recalculated automatically.');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            title="Delete Mistaken Payment"
                                            class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600"
                                        >
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-xs text-slate-500">
                                    No payment transactions recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Payment Cards -->
            <div class="space-y-3 p-4 md:hidden">
                @forelse ($student->payments as $payment)
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-md bg-[#f4f0ff] px-2 py-0.5 text-xs font-bold text-[#3b2670]">
                                #{{ $payment->invoice_no }}
                            </span>
                            <span class="font-display text-sm font-bold text-emerald-700">
                                ৳{{ number_format($payment->amount) }}
                            </span>
                        </div>
                        <div class="mt-2 text-sm font-bold text-slate-900">
                            {{ $payment->course?->title ?? 'General Tuition Payment' }}
                        </div>
                        <div class="mt-1 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                            <span>{{ $payment->payment_month ?: 'General' }} • {{ strtoupper($payment->payment_method) }} • {{ $payment->paid_at?->format('d M Y') }}</span>
                            <form
                                action="{{ route('admin.students.payments.destroy', [$student, $payment]) }}"
                                method="POST"
                                class="inline-block"
                                onsubmit="return confirm('Delete payment #{{ $payment->invoice_no }}?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-semibold text-rose-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-slate-500">No payment transactions recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    @include('backend.students._modals', ['courses' => $courses])
@endsection
