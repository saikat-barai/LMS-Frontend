@extends('backend.master')

@section('title', 'Students - Z Academy Admin')
@section('page_title', 'Students')

@section('content')
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
        <!-- Card Header: Title + Status Filter + Real-Time Search + Add Student -->
        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                    <i data-lucide="graduation-cap" class="h-5 w-5"></i>
                </span>
                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 class="font-display text-base font-bold text-slate-900">Students List</h2>
                        <span
                            id="student-count-badge"
                            class="rounded-full bg-[#f4f0ff] px-2.5 py-0.5 text-xs font-bold text-[#3b2670]"
                        >
                            {{ $students->total() }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500">Manage students, course enrollments, and tuition payments</p>
                </div>
            </div>

            <!-- Right Controls -->
            <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center lg:justify-end">
                <div class="inline-flex shrink-0 items-center rounded-xl border border-slate-200 bg-slate-50 p-1">
                    <button
                        type="button"
                        data-student-status-filter="all"
                        class="student-status-tab rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $statusFilter === 'all' ? 'bg-[#3b2670] text-white shadow-sm' : 'text-slate-600 hover:text-[#3b2670]' }}"
                    >
                        All
                    </button>
                    <button
                        type="button"
                        data-student-status-filter="active"
                        class="student-status-tab rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $statusFilter === 'active' ? 'bg-[#3b2670] text-white shadow-sm' : 'text-slate-600 hover:text-[#3b2670]' }}"
                    >
                        Active
                    </button>
                    <button
                        type="button"
                        data-student-status-filter="inactive"
                        class="student-status-tab rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $statusFilter === 'inactive' ? 'bg-[#3b2670] text-white shadow-sm' : 'text-slate-600 hover:text-[#3b2670]' }}"
                    >
                        Inactive
                    </button>
                </div>

                <!-- Real-Time Search -->
                <div class="relative w-full sm:w-64 lg:w-72">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i data-lucide="search" class="h-4 w-4"></i>
                    </span>
                    <input
                        id="student-realtime-search"
                        type="search"
                        value="{{ $search }}"
                        data-search-url="{{ route('admin.students.index') }}"
                        placeholder="Search name, ID, phone, class or course..."
                        autocomplete="off"
                        class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/80 pl-9 pr-8 text-xs font-medium text-slate-800 placeholder:text-slate-400 transition-colors focus:bg-white sm:text-sm"
                    >
                    <span
                        id="student-search-spinner"
                        class="pointer-events-none absolute inset-y-0 right-0 hidden items-center pr-3 text-[#3b2670]"
                    >
                        <svg class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                    </span>
                </div>

                <!-- Add Student Button -->
                <a
                    href="{{ route('admin.students.create') }}"
                    class="inline-flex h-10 shrink-0 items-center justify-center gap-2 rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-[#2d1b57] sm:text-sm"
                >
                    <i data-lucide="user-plus" class="h-4 w-4"></i>
                    <span>Add Student</span>
                </a>
            </div>
        </div>

        @if (! $tableReady)
            <div class="m-5 rounded-xl border border-amber-200 bg-amber-50/70 p-4 text-xs text-amber-800">
                <div class="flex items-start gap-2.5">
                    <i data-lucide="alert-triangle" class="mt-0.5 h-4 w-4 shrink-0 text-amber-600"></i>
                    <div>
                        <p class="font-bold">Migration Pending</p>
                        <p class="mt-0.5 text-amber-700">The <code>students</code> table has not been migrated yet. Please run <code>php artisan migrate</code>.</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Students Data Table Wrapper (NO SL Column) -->
        <div id="student-table-wrapper">
            <!-- Desktop Optimized Row Table -->
            <div class="hidden overflow-x-auto lg:block">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/60 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 pl-5 pr-3">Student &amp; Class</th>
                            <th class="px-3 py-3.5">Contact</th>
                            <th class="px-3 py-3.5">Enrolled Courses</th>
                            <th class="px-3 py-3.5 whitespace-nowrap">Payment &amp; Status</th>
                            <th class="py-3.5 pl-3 pr-5 text-right whitespace-nowrap">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($students as $student)
                            @php
                                $totalPaid = $student->payments->where('status', 'paid')->sum('amount');
                                $totalDue = $student->enrollments->sum('due_amount');
                                $enrolledCourseIds = $student->enrollments->pluck('course_id')->values()->all();
                                $enrollmentOptions = $student->enrollments->map(fn ($enr) => [
                                    'id' => $enr->id,
                                    'title' => $enr->course?->title ?? 'Course',
                                    'billing_type' => $enr->billing_type ?? 'one_time',
                                    'monthly_fee' => $enr->effectiveMonthlyPayable(),
                                    'due' => $enr->due_amount,
                                ])->values()->all();

                                $searchHaystack = strtolower(
                                    $student->name.' '
                                    .$student->student_code.' '
                                    .$student->phone.' '
                                    .$student->guardian_phone.' '
                                    .$student->whatsapp_number.' '
                                    .$student->email.' '
                                    .$student->institution.' '
                                    .($student->academicClass?->name ?? '').' '
                                    .($student->batch?->name ?? '').' '
                                    .$student->enrollments->map(fn ($e) => $e->course?->title ?? '')->implode(' ')
                                );
                                $sameWhatsapp = $student->whatsapp_number && $student->whatsapp_number === $student->phone;
                            @endphp
                            <tr
                                class="admin-table-row transition-colors"
                                data-student-row
                                data-student-status="{{ $student->status?->value ?? 'active' }}"
                                data-search-text="{{ $searchHaystack }}"
                            >
                                <!-- 1. Student Profile + Name + Code + Class & Batch -->
                                <td class="py-4 pl-5 pr-3 align-middle">
                                    <div class="flex items-center gap-3">
                                        <a
                                            href="{{ route('admin.students.show', $student) }}"
                                            class="grid h-11 w-11 shrink-0 place-items-center overflow-hidden rounded-xl border border-slate-200 bg-[#f4f0ff] font-display text-sm font-bold text-[#3b2670]"
                                        >
                                            @if ($student->profileImageUrl())
                                                <img
                                                    src="{{ $student->profileImageUrl() }}"
                                                    alt="{{ $student->name }}"
                                                    class="h-full w-full object-cover"
                                                >
                                            @else
                                                {{ strtoupper(substr($student->name, 0, 2)) }}
                                            @endif
                                        </a>

                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <a
                                                    href="{{ route('admin.students.show', $student) }}"
                                                    class="font-display text-sm font-bold text-slate-900 transition hover:text-[#3b2670]"
                                                >
                                                    {{ $student->name }}
                                                </a>
                                                <span class="whitespace-nowrap rounded-md bg-[#f4f0ff] px-2 py-0.5 text-[11px] font-bold tracking-tight text-[#3b2670]">
                                                    #{{ $student->student_code }}
                                                </span>
                                            </div>

                                            @if ($student->academicClass || $student->batch)
                                                <div class="mt-1.5 flex flex-wrap items-center gap-1.5">
                                                    @if ($student->academicClass)
                                                        <span class="inline-flex items-center gap-1 whitespace-nowrap rounded-md bg-[#f4f0ff] px-2 py-0.5 text-xs font-semibold text-[#3b2670]">
                                                            <i data-lucide="school" class="h-3 w-3 shrink-0"></i>
                                                            <span>{{ $student->academicClass->name }}</span>
                                                        </span>
                                                    @endif
                                                    @if ($student->batch)
                                                        <span class="inline-flex items-center whitespace-nowrap rounded-md bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700">
                                                            {{ $student->batch->name }}
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- 2. Clickable Contacts (Phone, WhatsApp, Guardian, Email) -->
                                <td class="px-3 py-4 align-middle">
                                    <div class="space-y-1 text-xs">
                                        <div class="flex items-center gap-1.5">
                                            <a
                                                href="tel:{{ $student->phone }}"
                                                title="Call {{ $student->phone }}"
                                                class="inline-flex items-center gap-1 whitespace-nowrap text-[13px] font-semibold text-slate-800 transition hover:text-[#3b2670] hover:underline"
                                            >
                                                <i data-lucide="phone" class="h-3.5 w-3.5 shrink-0 text-[#3b2670]"></i>
                                                <span>{{ $student->phone }}</span>
                                            </a>

                                            @if ($student->whatsappUrl() && $sameWhatsapp)
                                                <a
                                                    href="{{ $student->whatsappUrl() }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    title="Chat on WhatsApp ({{ $student->whatsapp_number }})"
                                                    class="inline-flex items-center gap-1 whitespace-nowrap rounded-md bg-emerald-50 px-1.5 py-0.5 text-[11px] font-bold text-emerald-700 ring-1 ring-emerald-200/80 transition hover:bg-emerald-600 hover:text-white"
                                                >
                                                    <svg class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21" />
                                                        <path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1" />
                                                    </svg>
                                                    <span>WA</span>
                                                </a>
                                            @endif
                                        </div>

                                        @if ($student->whatsappUrl() && ! $sameWhatsapp)
                                            <div>
                                                <a
                                                    href="{{ $student->whatsappUrl() }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    title="Chat on WhatsApp"
                                                    class="inline-flex items-center gap-1 whitespace-nowrap font-semibold text-emerald-700 transition hover:text-emerald-800 hover:underline"
                                                >
                                                    <svg class="h-3.5 w-3.5 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21" />
                                                        <path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1" />
                                                    </svg>
                                                    <span>{{ $student->whatsapp_number }}</span>
                                                </a>
                                            </div>
                                        @endif

                                        @if ($student->guardian_phone)
                                            <div class="whitespace-nowrap text-xs text-slate-500">
                                                Guardian:
                                                <a href="tel:{{ $student->guardian_phone }}" class="font-semibold text-slate-700 hover:text-[#3b2670] hover:underline">
                                                    {{ $student->guardian_phone }}
                                                </a>
                                            </div>
                                        @endif

                                        @if ($student->email)
                                            <div>
                                                <a
                                                    href="mailto:{{ $student->email }}"
                                                    title="{{ $student->email }}"
                                                    class="inline-flex max-w-[195px] items-center gap-1 text-xs text-slate-500 transition hover:text-[#3b2670] hover:underline"
                                                >
                                                    <i data-lucide="mail" class="h-3.5 w-3.5 shrink-0 text-slate-400"></i>
                                                    <span class="truncate">{{ $student->email }}</span>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <!-- 3. Enrolled Courses & Combos (Multi-course support) -->
                                <td class="px-3 py-4 align-middle">
                                    @if ($student->enrollments->isNotEmpty())
                                        <div class="flex max-w-[215px] flex-col items-start gap-1.5">
                                            @foreach ($student->enrollments->take(2) as $enr)
                                                @if ($enr->course)
                                                    <span class="inline-flex max-w-full items-center gap-1.5 rounded-lg border border-[#3b2670]/15 bg-[#f9f7ff] px-2.5 py-1 text-xs font-semibold text-[#3b2670]">
                                                        <span class="shrink-0 whitespace-nowrap rounded bg-[#3b2670] px-1.5 py-0.5 text-[10px] font-bold uppercase leading-none text-white">
                                                            {{ $enr->course->isCombo() ? 'Combo' : 'Course' }}
                                                        </span>
                                                        <span class="truncate" title="{{ $enr->course->title }}">
                                                            {{ $enr->course->title }}
                                                        </span>
                                                        @if ($enr->isMonthly())
                                                            <span class="shrink-0 rounded bg-amber-100 px-1 py-0.5 text-[9px] font-bold text-amber-800">
                                                                /mo
                                                            </span>
                                                        @endif
                                                    </span>
                                                @endif
                                            @endforeach
                                            @if ($student->enrollments->count() > 2)
                                                <a
                                                    href="{{ route('admin.students.show', $student) }}"
                                                    class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-bold text-[#3b2670] hover:bg-[#f4f0ff]"
                                                >
                                                    +{{ $student->enrollments->count() - 2 }} more
                                                </a>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">Not enrolled yet</span>
                                    @endif
                                </td>

                                <!-- 4. Payment Summary & Status -->
                                <td class="px-3 py-4 align-middle whitespace-nowrap">
                                    <div class="space-y-1.5">
                                        <div class="text-[13px] font-bold text-emerald-700">
                                            Paid: ৳{{ number_format($totalPaid) }}
                                        </div>

                                        <div class="flex items-center gap-1.5">
                                            @if ($totalDue > 0)
                                                <span class="inline-flex items-center rounded-md bg-rose-50 px-2 py-0.5 text-xs font-bold text-rose-600 ring-1 ring-rose-200/70">
                                                    Due: ৳{{ number_format($totalDue) }}
                                                </span>
                                            @elseif ($student->enrollments->isNotEmpty())
                                                <span class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700">
                                                    Settled
                                                </span>
                                            @endif

                                            @if ($student->status?->value === 'active')
                                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                    Active
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 ring-1 ring-slate-200/80">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                                    Inactive
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- 5. Quick Actions: Details, Enroll, Collect Payment, Edit, Delete -->
                                <td class="py-4 pl-3 pr-5 text-right align-middle whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a
                                            href="{{ route('admin.students.show', $student) }}"
                                            title="Student 360° Details, Enrollments & Payments"
                                            class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-[#3b2670]/30 hover:bg-[#f4f0ff] hover:text-[#3b2670]"
                                        >
                                            <i data-lucide="eye" class="h-4 w-4"></i>
                                        </a>

                                        <button
                                            type="button"
                                            data-open-quick-enroll
                                            data-enroll-url="{{ route('admin.students.enroll', $student) }}"
                                            data-student-name="{{ $student->name }}"
                                            data-enrolled-ids='@json($enrolledCourseIds)'
                                            title="Enroll / Book Course or Combo"
                                            class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-[#3b2670] transition hover:border-[#3b2670]/30 hover:bg-[#f4f0ff]"
                                        >
                                            <i data-lucide="book-plus" class="h-4 w-4"></i>
                                        </button>

                                        <button
                                            type="button"
                                            data-open-quick-payment
                                            data-payment-url="{{ route('admin.students.payments.store', $student) }}"
                                            data-student-name="{{ $student->name }}"
                                            data-enrollments='@json($enrollmentOptions)'
                                            title="Record Payment / Monthly Fee"
                                            class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-emerald-700 transition hover:border-emerald-200 hover:bg-emerald-50"
                                        >
                                            <i data-lucide="banknote" class="h-4 w-4"></i>
                                        </button>

                                        <a
                                            href="{{ route('admin.students.edit', $student) }}"
                                            title="Edit Student"
                                            class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-[#3b2670]/30 hover:bg-[#f4f0ff] hover:text-[#3b2670]"
                                        >
                                            <i data-lucide="pencil" class="h-4 w-4"></i>
                                        </a>

                                        <form
                                            action="{{ route('admin.students.destroy', $student) }}"
                                            method="POST"
                                            class="inline-block"
                                            onsubmit="return confirm('Are you sure you want to delete this student?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                title="Delete Student"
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
                                <td colspan="5" class="px-6 py-14 text-center">
                                    <div class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-[#f4f0ff] text-[#3b2670]">
                                        <i data-lucide="graduation-cap" class="h-6 w-6"></i>
                                    </div>
                                    <h3 class="mt-3 font-display text-sm font-bold text-slate-800">
                                        {{ $search !== '' || $statusFilter !== 'all' ? 'No matching students found' : 'No students added yet' }}
                                    </h3>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $search !== '' || $statusFilter !== 'all' ? 'Try clearing your search or status filter.' : 'Click Add Student to register and enroll your first student.' }}
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile / Tablet Responsive Cards -->
            <div class="space-y-3 p-4 lg:hidden">
                @forelse ($students as $student)
                    @php
                        $totalPaid = $student->payments->where('status', 'paid')->sum('amount');
                        $totalDue = $student->enrollments->sum('due_amount');
                        $enrolledCourseIds = $student->enrollments->pluck('course_id')->values()->all();
                        $enrollmentOptions = $student->enrollments->map(fn ($enr) => [
                            'id' => $enr->id,
                            'title' => $enr->course?->title ?? 'Course',
                            'due' => $enr->due_amount,
                        ])->values()->all();

                        $searchHaystack = strtolower(
                            $student->name.' '
                            .$student->student_code.' '
                            .$student->phone.' '
                            .$student->guardian_phone.' '
                            .$student->whatsapp_number.' '
                            .$student->email.' '
                            .$student->institution.' '
                            .($student->academicClass?->name ?? '').' '
                            .($student->batch?->name ?? '').' '
                            .$student->enrollments->map(fn ($e) => $e->course?->title ?? '')->implode(' ')
                        );
                    @endphp
                    <div
                        class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs"
                        data-student-row
                        data-student-status="{{ $student->status?->value ?? 'active' }}"
                        data-search-text="{{ $searchHaystack }}"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <a
                                    href="{{ route('admin.students.show', $student) }}"
                                    class="grid h-11 w-11 shrink-0 place-items-center overflow-hidden rounded-xl border border-slate-200 bg-[#f4f0ff] font-display text-sm font-bold text-[#3b2670]"
                                >
                                    @if ($student->profileImageUrl())
                                        <img src="{{ $student->profileImageUrl() }}" alt="{{ $student->name }}" class="h-full w-full object-cover">
                                    @else
                                        {{ strtoupper(substr($student->name, 0, 2)) }}
                                    @endif
                                </a>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <a href="{{ route('admin.students.show', $student) }}" class="truncate font-display text-sm font-bold text-slate-900">
                                            {{ $student->name }}
                                        </a>
                                        <span class="rounded-md bg-[#f4f0ff] px-2 py-0.5 text-[11px] font-bold tracking-tight text-[#3b2670]">
                                            #{{ $student->student_code }}
                                        </span>
                                    </div>
                                    @if ($student->academicClass || $student->batch)
                                        <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                            @if ($student->academicClass)
                                                <span class="inline-flex items-center gap-1 rounded-md bg-[#f4f0ff] px-2 py-0.5 text-[11px] font-semibold text-[#3b2670]">
                                                    <i data-lucide="school" class="h-3 w-3"></i>
                                                    <span>{{ $student->academicClass->name }}</span>
                                                </span>
                                            @endif
                                            @if ($student->batch)
                                                <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-700">
                                                    {{ $student->batch->name }}
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>

                            @if ($student->status?->value === 'active')
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700 ring-1 ring-emerald-200/80">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Active
                                </span>
                            @else
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600 ring-1 ring-slate-200/80">
                                    Inactive
                                </span>
                            @endif
                        </div>

                        <div class="mt-3 flex flex-wrap items-center gap-1.5 text-xs">
                            @foreach ($student->enrollments->take(2) as $enr)
                                @if ($enr->course)
                                    <span class="inline-flex items-center gap-1 rounded-md border border-[#3b2670]/15 bg-[#f9f7ff] px-2 py-0.5 text-[11px] font-semibold text-[#3b2670]">
                                        <span class="rounded bg-[#3b2670] px-1 py-0.5 text-[9px] font-bold uppercase leading-none text-white">
                                            {{ $enr->course->isCombo() ? 'Combo' : 'Course' }}
                                        </span>
                                        <span>{{ $enr->course->title }}</span>
                                    </span>
                                @endif
                            @endforeach
                            <span class="ml-auto font-bold text-emerald-700">Paid: ৳{{ number_format($totalPaid) }}</span>
                            @if ($totalDue > 0)
                                <span class="rounded-md bg-rose-50 px-2 py-0.5 text-[11px] font-bold text-rose-600">Due: ৳{{ number_format($totalDue) }}</span>
                            @elseif ($student->enrollments->isNotEmpty())
                                <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">Settled</span>
                            @endif
                        </div>

                        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3">
                            <div class="flex flex-wrap items-center gap-3 text-xs">
                                <a href="tel:{{ $student->phone }}" class="inline-flex items-center gap-1 font-semibold text-slate-700">
                                    <i data-lucide="phone" class="h-3.5 w-3.5 text-[#3b2670]"></i>
                                    <span>{{ $student->phone }}</span>
                                </a>
                                @if ($student->whatsappUrl())
                                    <a href="{{ $student->whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-semibold text-emerald-700">
                                        <span>WhatsApp</span>
                                    </a>
                                @endif
                            </div>

                            <div class="flex items-center gap-1">
                                <a href="{{ route('admin.students.show', $student) }}" class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-slate-600" title="Details">
                                    <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                </a>
                                <button
                                    type="button"
                                    data-open-quick-enroll
                                    data-enroll-url="{{ route('admin.students.enroll', $student) }}"
                                    data-student-name="{{ $student->name }}"
                                    data-enrolled-ids='@json($enrolledCourseIds)'
                                    class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-[#3b2670]"
                                    title="Enroll"
                                >
                                    <i data-lucide="book-plus" class="h-3.5 w-3.5"></i>
                                </button>
                                <button
                                    type="button"
                                    data-open-quick-payment
                                    data-payment-url="{{ route('admin.students.payments.store', $student) }}"
                                    data-student-name="{{ $student->name }}"
                                    data-enrollments='@json($enrollmentOptions)'
                                    class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-emerald-700"
                                    title="Record Payment"
                                >
                                    <i data-lucide="banknote" class="h-3.5 w-3.5"></i>
                                </button>
                                <a href="{{ route('admin.students.edit', $student) }}" class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-slate-600" title="Edit">
                                    <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-200 px-6 py-10 text-center">
                        <p class="text-xs font-semibold text-slate-600">
                            {{ $search !== '' || $statusFilter !== 'all' ? 'No matching students found' : 'No students added yet' }}
                        </p>
                    </div>
                @endforelse
            </div>

            <!-- Reusable System Pagination -->
            {{ $students->links('backend.partials.pagination') }}
        </div>
    </div>

    <!-- Reusable Quick Enroll Course / Combo Modal + Quick Payment Modal -->
    @include('backend.students._modals', ['courses' => $courses])
@endsection
