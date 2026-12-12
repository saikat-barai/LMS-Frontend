@extends('backend.master')

@section('title', $course->title . ' Enrollments - Z Academy Admin')
@section('page_title', 'Course Enrollment Details')

@section('content')
    <div class="space-y-6">
        <!-- Back & Header Card -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.enrollments.index') }}"
               class="inline-flex h-10 items-center gap-2 whitespace-nowrap rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 shadow-xs transition hover:border-[#3b2670]/30 hover:text-[#3b2670] sm:text-sm">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                <span>Back to All Enrollments</span>
            </a>

            <a href="{{ route('courses.show', $course->slug) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex h-10 items-center gap-2 whitespace-nowrap rounded-xl border border-[#3b2670]/20 bg-[#f4f0ff] px-4 text-xs font-semibold text-[#3b2670] transition hover:bg-[#3b2670] hover:text-white sm:text-sm">
                <i data-lucide="external-link" class="h-4 w-4"></i>
                <span>View Public Course Page</span>
            </a>
        </div>

        <!-- Course Summary Banner -->
        <div class="rounded-2xl border border-[#3b2670]/15 bg-gradient-to-r from-[#1a1340] via-[#2a1c58] to-[#3b2670] p-5 text-white shadow-sm sm:p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="rounded-full bg-white/15 px-2.5 py-0.5 font-bold uppercase tracking-wide text-purple-100">
                            {{ $course->isCombo() ? 'Combo Pack' : 'Single Course' }}
                        </span>
                        @if ($course->academicClass)
                            <span class="rounded-full bg-white/10 px-2.5 py-0.5 font-semibold text-purple-100">
                                {{ $course->academicClass->name }}
                            </span>
                        @endif
                        @if ($course->batch)
                            <span class="rounded-full bg-white/10 px-2.5 py-0.5 font-semibold text-purple-100">
                                {{ $course->batch->name }}
                            </span>
                        @endif
                        <span class="rounded-full bg-emerald-400/20 px-2.5 py-0.5 font-semibold text-emerald-200">
                            {{ $course->billingLabel() }} • ৳{{ number_format($course->effectivePrice()) }}{{ $course->billingSuffix() }}
                        </span>
                    </div>

                    <h2 class="mt-2 font-display text-xl font-bold tracking-tight sm:text-2xl">{{ $course->title }}</h2>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:shrink-0">
                    <div class="rounded-xl bg-white/10 px-3.5 py-2.5 backdrop-blur-xs">
                        <div class="text-[11px] font-semibold text-purple-200">Enrolled</div>
                        <div class="mt-0.5 font-display text-lg font-bold">{{ $courseTotalEnrollments }}</div>
                    </div>
                    <div class="rounded-xl bg-white/10 px-3.5 py-2.5 backdrop-blur-xs">
                        <div class="text-[11px] font-semibold text-emerald-200">Fully Paid</div>
                        <div class="mt-0.5 font-display text-lg font-bold text-emerald-300">{{ $coursePaidCount }}</div>
                    </div>
                    <div class="rounded-xl bg-white/10 px-3.5 py-2.5 backdrop-blur-xs">
                        <div class="text-[11px] font-semibold text-rose-200">Due / Partial</div>
                        <div class="mt-0.5 font-display text-lg font-bold text-rose-300">{{ $courseDueOrPartialCount }}</div>
                    </div>
                    <div class="rounded-xl bg-white/10 px-3.5 py-2.5 backdrop-blur-xs">
                        <div class="text-[11px] font-semibold text-purple-200">Collected / Due</div>
                        <div class="mt-0.5 text-xs font-bold">
                            <span class="text-emerald-300">৳{{ number_format($courseTotalCollected) }}</span>
                            <span class="text-white/40">/</span>
                            <span class="text-rose-300">৳{{ number_format($courseTotalDue) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enrolled Students List -->
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div>
                    <h3 class="font-display text-base font-bold text-slate-900">Enrolled Students</h3>
                    <p class="text-xs text-slate-500">All students currently enrolled in this program with fee &amp; timestamp history (Asia/Dhaka)</p>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.enrollments.show', $course) }}" class="border-b border-slate-100 bg-slate-50/50 px-5 py-3 sm:px-6">
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative min-w-[220px] flex-1">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <i data-lucide="search" class="h-4 w-4"></i>
                        </span>
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Search student name, #ID, phone, or #ENR..."
                            class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-white pl-9 pr-3.5 text-xs font-medium text-slate-800 placeholder:text-slate-400"
                        >
                    </div>

                    <select name="payment_status" class="admin-input h-10 w-auto min-w-[155px] shrink-0 rounded-xl border border-slate-200 bg-white pl-3.5 pr-9 text-xs font-semibold text-slate-700">
                        <option value="all" {{ $paymentStatus === 'all' ? 'selected' : '' }}>All Statuses</option>
                        <option value="paid" {{ $paymentStatus === 'paid' ? 'selected' : '' }}>Paid Only</option>
                        <option value="partial" {{ $paymentStatus === 'partial' ? 'selected' : '' }}>Partial Only</option>
                        <option value="due" {{ $paymentStatus === 'due' ? 'selected' : '' }}>Due Only</option>
                    </select>

                    <button type="submit" class="inline-flex h-10 shrink-0 cursor-pointer items-center gap-1.5 whitespace-nowrap rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white transition hover:bg-[#2a1a54]">
                        <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                        <span>Filter</span>
                    </button>

                    @if ($search !== '' || $paymentStatus !== 'all')
                        <a href="{{ route('admin.enrollments.show', $course) }}" class="inline-flex h-10 shrink-0 items-center whitespace-nowrap rounded-xl border border-slate-200 bg-white px-3.5 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[940px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">Student</th>
                            <th class="px-4 py-3.5">Enrollment ID</th>
                            <th class="px-4 py-3.5">Enrolled Time (Dhaka)</th>
                            <th class="px-4 py-3.5">Fee Summary</th>
                            <th class="px-4 py-3.5">Paid / Due</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($enrollments as $enrollment)
                            @php
                                $student = $enrollment->student;
                                $monthlyLedger = $enrollment->isMonthly() ? $enrollment->monthlyLedger() : [];
                                $payEnrollmentPayload = [[
                                    'id' => $enrollment->id,
                                    'title' => $course->title,
                                    'billing_type' => $enrollment->billing_type,
                                    'monthly_fee' => $enrollment->monthly_fee,
                                    'due' => $enrollment->due_amount,
                                ]];
                                $statusClasses = match ($enrollment->payment_status) {
                                    'paid' => 'bg-emerald-50 text-emerald-700 ring-emerald-200/70',
                                    'partial' => 'bg-amber-50 text-amber-700 ring-amber-200/70',
                                    default => 'bg-rose-50 text-rose-600 ring-rose-200/70',
                                };
                                $initials = $student ? strtoupper(mb_substr(trim((string) $student->name), 0, 2)) : 'ST';
                            @endphp
                            <tr class="transition-colors hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    @if ($student)
                                        <div class="flex items-center gap-3">
                                            @if ($student->profileImageUrl())
                                                <img src="{{ $student->profileImageUrl() }}" alt="{{ $student->name }}" class="h-10 w-10 shrink-0 rounded-full border border-slate-200 object-cover">
                                            @else
                                                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#f4f0ff] font-display text-xs font-bold text-[#3b2670]">
                                                    {{ $initials }}
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <a href="{{ route('admin.students.show', $student) }}" class="font-bold text-slate-900 hover:text-[#3b2670]">
                                                    {{ $student->name }}
                                                </a>
                                                <div class="text-xs text-slate-500">
                                                    #{{ $student->student_code }} • {{ $student->phone }}
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">Deleted Student</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex whitespace-nowrap rounded-md bg-purple-50 px-2.5 py-1 text-xs font-bold text-[#3b2670]">
                                        #{{ $enrollment->enrollment_code }}
                                    </span>
                                    @if ($enrollment->notes)
                                        <p class="mt-1 max-w-[190px] truncate text-[11px] text-slate-400" title="{{ $enrollment->notes }}">
                                            Note: {{ $enrollment->notes }}
                                        </p>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-xs whitespace-nowrap">
                                    <div class="font-semibold text-slate-800">{{ $enrollment->enrolled_at?->format('d M Y') }}</div>
                                    <div class="text-slate-500">{{ $enrollment->enrolled_at?->format('h:i A') }}</div>
                                </td>
                                <td class="px-4 py-4 text-xs whitespace-nowrap">
                                    @if ($enrollment->isMonthly())
                                        <div class="font-bold text-slate-900">৳{{ number_format($enrollment->effectiveMonthlyPayable()) }}/mo</div>
                                        <div class="text-slate-500">Monthly Tuition</div>
                                    @else
                                        <div class="font-bold text-slate-900">৳{{ number_format($enrollment->payable_amount) }}</div>
                                        <div class="text-slate-500">Net Payable</div>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-xs whitespace-nowrap">
                                    <div class="font-bold text-emerald-700">Paid: ৳{{ number_format($enrollment->paid_amount) }}</div>
                                    <div class="font-semibold {{ $enrollment->due_amount > 0 ? 'text-rose-600' : 'text-slate-400' }}">
                                        Due: ৳{{ number_format($enrollment->due_amount) }}
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1 text-xs font-bold ring-1 {{ $statusClasses }}">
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
                                                    data-course-title="{{ $course->title }}"
                                                    data-enrollment-id="{{ $enrollment->id }}"
                                                    data-monthly-fee="{{ $enrollment->effectiveMonthlyPayable() }}"
                                                    data-enrolled-ym="{{ ($enrollment->enrolled_at ?? now())->format('Y-m') }}"
                                                    data-current-ym="{{ now()->format('Y-m') }}"
                                                    data-payment-url="{{ route('admin.students.payments.store', $student) }}"
                                                    data-skip-url="{{ route('admin.students.enrollments.toggle-skip-month', [$student, $enrollment]) }}"
                                                    data-ledger='@json($monthlyLedger)'
                                                    class="inline-flex h-8 shrink-0 cursor-pointer items-center gap-1 whitespace-nowrap rounded-lg bg-emerald-600 px-3 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700"
                                                >
                                                    <i data-lucide="calendar-days" class="h-3.5 w-3.5"></i>
                                                    <span>Calendar / Collect</span>
                                                </button>
                                            @elseif ($enrollment->due_amount > 0)
                                                <button
                                                    type="button"
                                                    data-pay-enrollment
                                                    data-payment-url="{{ route('admin.students.payments.store', $student) }}"
                                                    data-student-name="{{ $student->name }} (#{{ $student->student_code }})"
                                                    data-selected-enrollment="{{ $enrollment->id }}"
                                                    data-suggested-amount="{{ $enrollment->due_amount }}"
                                                    data-suggested-month="{{ now()->format('F Y') }}"
                                                    data-enrollments='@json($payEnrollmentPayload)'
                                                    class="inline-flex h-8 shrink-0 cursor-pointer items-center gap-1 whitespace-nowrap rounded-lg bg-emerald-600 px-3 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700"
                                                >
                                                    <i data-lucide="banknote" class="h-3.5 w-3.5"></i>
                                                    <span>Pay Due</span>
                                                </button>
                                            @endif

                                            <a href="{{ route('admin.students.show', $student) }}"
                                               class="inline-flex h-8 shrink-0 items-center gap-1.5 whitespace-nowrap rounded-lg border border-[#3b2670]/20 bg-[#f4f0ff] px-3 text-xs font-semibold text-[#3b2670] transition hover:bg-[#3b2670] hover:text-white">
                                                <i data-lucide="user" class="h-3.5 w-3.5"></i>
                                                <span>Student 360°</span>
                                            </a>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-500">
                                    No enrolled students found for this course.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $enrollments->links('backend.partials.pagination') }}
        </div>
    </div>

    @include('backend.students._modals', ['courses' => collect()])
@endsection
