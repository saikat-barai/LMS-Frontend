@extends('backend.master')

@section('title', 'Enrollments - Z Academy Admin')
@section('page_title', 'Course Enrollments')

@section('content')
    <div class="space-y-6">
        <!-- KPI Summary Strip -->
        <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Enrollments</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                        <i data-lucide="user-check" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-slate-900">{{ number_format($totalEnrollments) }}</div>
                <div class="mt-1 text-xs text-slate-500">Assigned student seats</div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Active Courses</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-sky-50 text-sky-600">
                        <i data-lucide="book-open" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-slate-900">{{ number_format($coursesWithEnrollments) }}</div>
                <div class="mt-1 text-xs text-slate-500">With enrolled students</div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Collected</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i data-lucide="wallet" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-emerald-600">৳{{ number_format($totalCollected) }}</div>
                <div class="mt-1 text-xs text-slate-500">Paid toward enrollments</div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Outstanding Due</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-rose-50 text-rose-600">
                        <i data-lucide="alert-circle" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-rose-600">৳{{ number_format($totalDue) }}</div>
                <div class="mt-1 text-xs text-slate-500">Across all enrollments</div>
            </div>
        </div>

        <!-- Course-wise Enrollment Summary Table -->
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <!-- Card Title Bar -->
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                        <i data-lucide="clipboard-list" class="h-5 w-5"></i>
                    </span>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="font-display text-base font-bold text-slate-900">Course-Wise Enrollments</h2>
                            <span class="rounded-full bg-[#f4f0ff] px-2.5 py-0.5 text-xs font-bold text-[#3b2670]">
                                {{ $courses->total() }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Click View Students on any course to inspect enrolled student details &amp; dues</p>
                    </div>
                </div>

                <a href="{{ route('admin.due-payments.index') }}" class="inline-flex h-9 shrink-0 items-center gap-1.5 whitespace-nowrap rounded-xl border border-rose-200 bg-rose-50 px-3.5 text-xs font-bold text-rose-600 transition hover:bg-rose-600 hover:text-white">
                    <i data-lucide="alert-circle" class="h-3.5 w-3.5"></i>
                    <span>Due Payments</span>
                </a>
            </div>

            <!-- Clean Single-Row Filter Toolbar -->
            <form method="GET" action="{{ route('admin.enrollments.index') }}" class="border-b border-slate-100 bg-slate-50/50 px-5 py-3 sm:px-6">
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative min-w-[210px] flex-1">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <i data-lucide="search" class="h-4 w-4"></i>
                        </span>
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Search course, class, or batch..."
                            class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-white pl-9 pr-3.5 text-xs font-medium text-slate-800 placeholder:text-slate-400"
                        >
                    </div>

                    <select name="scope" class="admin-input h-10 w-auto min-w-[140px] shrink-0 rounded-xl border border-slate-200 bg-white pl-3.5 pr-9 text-xs font-semibold text-slate-700">
                        <option value="all" {{ $scopeFilter === 'all' ? 'selected' : '' }}>All Courses</option>
                        <option value="enrolled" {{ $scopeFilter === 'enrolled' ? 'selected' : '' }}>Enrolled Only</option>
                    </select>

                    <select name="type" class="admin-input h-10 w-auto min-w-[155px] shrink-0 rounded-xl border border-slate-200 bg-white pl-3.5 pr-9 text-xs font-semibold text-slate-700">
                        <option value="all" {{ $typeFilter === 'all' ? 'selected' : '' }}>Single &amp; Combo</option>
                        <option value="single" {{ $typeFilter === 'single' ? 'selected' : '' }}>Single Course</option>
                        <option value="combo" {{ $typeFilter === 'combo' ? 'selected' : '' }}>Combo Pack</option>
                    </select>

                    <select name="batch_id" class="admin-input h-10 w-auto min-w-[140px] shrink-0 rounded-xl border border-slate-200 bg-white pl-3.5 pr-9 text-xs font-semibold text-slate-700">
                        <option value="">All Batches</option>
                        @foreach ($batches as $batch)
                            <option value="{{ $batch->id }}" {{ (string) $batchFilter === (string) $batch->id ? 'selected' : '' }}>
                                {{ $batch->name }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="inline-flex h-10 shrink-0 cursor-pointer items-center gap-1.5 whitespace-nowrap rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-[#2a1a54]">
                        <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                        <span>Filter</span>
                    </button>

                    @if ($search !== '' || $typeFilter !== 'all' || ! empty($batchFilter) || $scopeFilter !== 'all')
                        <a href="{{ route('admin.enrollments.index') }}" class="inline-flex h-10 shrink-0 items-center whitespace-nowrap rounded-xl border border-slate-200 bg-white px-3.5 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">#</th>
                            <th class="px-4 py-3.5">Course / Combo</th>
                            <th class="px-4 py-3.5">Class &amp; Batch</th>
                            <th class="px-4 py-3.5">Enrolled Students</th>
                            <th class="px-4 py-3.5">Payment Status</th>
                            <th class="px-4 py-3.5">Collected / Due</th>
                            <th class="px-5 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($courses as $index => $course)
                            @php
                                $rowNumber = ($courses->firstItem() ?? 1) + $index;
                                $paidTotal = (int) ($course->total_paid_sum ?? 0);
                                $dueTotal = (int) ($course->total_due_sum ?? 0);
                            @endphp
                            <tr class="transition-colors hover:bg-slate-50/70">
                                <td class="px-5 py-4 text-xs font-bold text-slate-400">
                                    {{ str_pad((string) $rowNumber, 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($course->thumbnailUrl())
                                            <img src="{{ $course->thumbnailUrl() }}" alt="{{ $course->title }}" class="h-11 w-16 shrink-0 rounded-lg border border-slate-200 object-cover">
                                        @else
                                            <div class="grid h-11 w-16 shrink-0 place-items-center rounded-lg bg-[#f4f0ff] text-[#3b2670]">
                                                <i data-lucide="book-open" class="h-5 w-5"></i>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <span class="rounded bg-[#f4f0ff] px-1.5 py-0.5 text-[10px] font-bold uppercase text-[#3b2670]">
                                                    {{ $course->isCombo() ? 'Combo' : 'Course' }}
                                                </span>
                                                <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">
                                                    {{ $course->isMonthly() ? 'Monthly' : 'One-Time' }}
                                                </span>
                                            </div>
                                            <div class="mt-0.5 font-bold text-slate-900">{{ $course->title }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-xs whitespace-nowrap">
                                    <div class="font-semibold text-slate-800">{{ $course->academicClass?->name ?? 'All Classes' }}</div>
                                    <div class="text-slate-500">{{ $course->batch?->name ?? 'General Batch' }}</div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg bg-[#f4f0ff] px-3 py-1.5 text-xs font-bold text-[#3b2670]">
                                        <i data-lucide="users" class="h-3.5 w-3.5"></i>
                                        <span>{{ $course->enrollments_count }} {{ Str::plural('Student', $course->enrollments_count) }}</span>
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-xs">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="whitespace-nowrap rounded-md bg-emerald-50 px-2 py-0.5 font-bold text-emerald-700">
                                            Paid: {{ $course->paid_enrollments_count }}
                                        </span>
                                        @if ($course->partial_enrollments_count > 0)
                                            <span class="whitespace-nowrap rounded-md bg-amber-50 px-2 py-0.5 font-bold text-amber-700">
                                                Partial: {{ $course->partial_enrollments_count }}
                                            </span>
                                        @endif
                                        @if ($course->due_enrollments_count > 0)
                                            <span class="whitespace-nowrap rounded-md bg-rose-50 px-2 py-0.5 font-bold text-rose-600">
                                                Due: {{ $course->due_enrollments_count }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-xs whitespace-nowrap">
                                    <div class="font-bold text-emerald-700">Paid: ৳{{ number_format($paidTotal) }}</div>
                                    <div class="font-semibold {{ $dueTotal > 0 ? 'text-rose-600' : 'text-slate-400' }}">
                                        Due: ৳{{ number_format($dueTotal) }}
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.enrollments.show', $course) }}"
                                       class="inline-flex h-9 shrink-0 items-center gap-1.5 whitespace-nowrap rounded-xl bg-[#3b2670] px-3.5 text-xs font-semibold text-white shadow-xs transition hover:bg-[#2a1a54]">
                                        <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                        <span>View Students</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-500">
                                    No courses matched your filter criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $courses->links('backend.partials.pagination') }}
        </div>
    </div>
@endsection
