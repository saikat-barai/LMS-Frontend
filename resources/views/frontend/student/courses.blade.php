@extends('frontend.student.layout')

@section('student_content')
@php
    $isAuthenticatedStudent = isset($student) && $student !== null;
    $realEnrollments = $enrollments ?? collect();
    $displayCount = $isAuthenticatedStudent ? $realEnrollments->count() : 4;
@endphp
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col justify-between gap-4 rounded-2xl border border-[#3b2670]/12 bg-white p-5 shadow-[0_8px_26px_-10px_rgba(26,19,64,0.08)] sm:flex-row sm:items-center sm:p-6">
        <div>
            <h2 class="font-display text-lg font-bold tracking-tight text-slate-900 sm:text-xl">
                My Enrolled Courses
            </h2>
            <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">
                All your enrolled courses, classes, and attached lecture notes in one place
            </p>
        </div>

        <div class="inline-flex w-fit items-center gap-2 rounded-lg border border-[#3b2670]/15 bg-[#f4f0ff] px-3.5 py-2 text-xs font-bold text-[#3b2670]">
            <i data-lucide="book-open" class="h-4 w-4"></i>
            <span>{{ str_pad((string) $displayCount, 2, '0', STR_PAD_LEFT) }} Enrolled {{ Str::plural('Course', $displayCount) }}</span>
        </div>
    </div>

    @if ($isAuthenticatedStudent)
        @if ($realEnrollments->isEmpty())
            <div class="rounded-2xl border border-dashed border-[#3b2670]/25 bg-white p-8 sm:p-12 text-center shadow-[0_8px_26px_-10px_rgba(26,19,64,0.06)]">
                <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-[#f4f0ff] text-[#3b2670]">
                    <i data-lucide="book-open" class="h-7 w-7"></i>
                </div>
                <h3 class="mt-4 font-display text-lg font-bold text-slate-900">
                    No Enrolled Courses Yet
                </h3>
                <p class="mx-auto mt-1.5 max-w-md text-xs text-slate-500 sm:text-sm">
                    Browse our active batches and enroll in any course or combo pack to start learning right away.
                </p>
                <a href="{{ route('courses') }}" class="btn-primary mt-5 inline-flex px-5 py-2.5 text-xs sm:text-sm">
                    <i data-lucide="compass" class="h-4 w-4"></i>
                    <span>Explore Courses</span>
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                @foreach ($realEnrollments as $enrollment)
                    @php
                        $course = $enrollment->course;
                        if (! $course) {
                            continue;
                        }
                        $statusBadge = match ($enrollment->payment_status) {
                            'paid' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'partial' => 'bg-amber-50 text-amber-700 border-amber-200',
                            default => 'bg-rose-50 text-rose-600 border-rose-200',
                        };
                        $instructorNames = $course->instructors->pluck('name')->filter()->take(2)->implode(', ');
                    @endphp
                    <article class="group flex flex-col overflow-hidden rounded-2xl border border-[#3b2670]/12 bg-white shadow-[0_8px_26px_-10px_rgba(26,19,64,0.09)] transition-all duration-300 hover:-translate-y-0.5 hover:border-[#3b2670]/35">
                        <a href="{{ route('courses.show', $course->slug) }}" class="relative aspect-[16/9] w-full overflow-hidden bg-gradient-to-br from-[#3b2670] to-[#6d28d9]">
                            @if ($course->thumbnailUrl())
                                <img src="{{ $course->thumbnailUrl() }}" alt="{{ $course->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @else
                                <div class="flex h-full w-full items-center justify-center text-white/90">
                                    <i data-lucide="graduation-cap" class="h-10 w-10"></i>
                                </div>
                            @endif
                            <span class="absolute left-3 top-3 rounded-md bg-[#3b2670] px-2.5 py-1 text-xs font-semibold text-white shadow-sm">
                                {{ $course->batch?->name ?? ($course->isCombo() ? 'Combo Pack' : 'Course') }}
                            </span>
                            <span class="absolute right-3 top-3 rounded-md bg-white/95 px-2 py-0.5 text-[11px] font-bold text-[#3b2670] shadow-sm">
                                #{{ $enrollment->enrollment_code }}
                            </span>
                        </a>

                        <div class="flex flex-1 flex-col p-5">
                            <a href="{{ route('courses.show', $course->slug) }}">
                                <h3 class="font-display text-base font-bold leading-snug text-slate-900 transition-colors group-hover:text-[#3b2670] sm:text-lg">
                                    {{ $course->title }}
                                </h3>
                            </a>

                            <p class="mt-1.5 text-xs text-slate-500 sm:text-sm line-clamp-2">
                                @if ($instructorNames !== '')
                                    Instructor: {{ $instructorNames }} •
                                @endif
                                {{ $course->short_description ?: ($course->academicClass?->name ?? 'Zihad Academy Program') }}
                            </p>

                            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-600">
                                <span class="inline-flex items-center gap-1 rounded-md border px-2.5 py-1 font-semibold {{ $statusBadge }}">
                                    <span>{{ ucfirst($enrollment->payment_status) }}</span>
                                    @if ((int) $enrollment->due_amount > 0)
                                        <span>• Due ৳{{ number_format($enrollment->due_amount) }}</span>
                                    @endif
                                </span>

                                <span class="inline-flex items-center gap-1.5 rounded-md bg-[#f4f0ff] px-2.5 py-1 text-[#3b2670]">
                                    <i data-lucide="credit-card" class="h-3.5 w-3.5"></i>
                                    <span>{{ $enrollment->isMonthly() ? 'Monthly (৳' . number_format($enrollment->effectiveMonthlyPayable()) . '/mo)' : 'Fee ৳' . number_format($enrollment->payable_amount) }}</span>
                                </span>
                            </div>

                            <div class="mt-auto flex flex-wrap items-center gap-2.5 pt-5">
                                <a href="{{ route('courses.show', $course->slug) }}" class="btn-primary flex-1 py-2.5 text-xs sm:text-sm">
                                    <i data-lucide="book-open" class="h-4 w-4"></i>
                                    <span>Course Details</span>
                                </a>
                                <a href="{{ route('student.classroom') }}" class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-[#3b2670]/20 bg-[#f4f0ff] px-3.5 py-2.5 text-xs font-semibold text-[#3b2670] transition-colors hover:bg-[#3b2670] hover:text-white sm:text-sm">
                                    <i data-lucide="play-circle" class="h-4 w-4"></i>
                                    <span>Classroom</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    @else
        <!-- Preview Mode Cards (Unauthenticated) -->
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <!-- Enrolled Course 1 -->
            <article class="group flex flex-col overflow-hidden rounded-2xl border border-[#3b2670]/12 bg-white shadow-[0_8px_26px_-10px_rgba(26,19,64,0.09)] transition-all duration-300 hover:-translate-y-0.5 hover:border-[#3b2670]/35">
                <a href="{{ route('student.classroom') }}" class="relative aspect-[16/9] w-full overflow-hidden bg-slate-100">
                    <img src="{{ asset('assets/frontend/images/hero_banner_1.jpg') }}" alt="PCMB 1st Paper Combo Course HSC-28" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <span class="absolute left-3 top-3 rounded-md bg-[#3b2670] px-2.5 py-1 text-xs font-semibold text-white shadow-sm">
                        HSC ’28 Combo
                    </span>
                </a>

                <div class="flex flex-1 flex-col p-5">
                    <a href="{{ route('student.classroom') }}">
                        <h3 class="font-display text-base font-bold leading-snug text-slate-900 transition-colors group-hover:text-[#3b2670] sm:text-lg">
                            PCMB 1st Paper Combo Course HSC-28
                        </h3>
                    </a>
                    <p class="mt-1.5 text-xs text-slate-500 sm:text-sm">
                        Physics, Chemistry, Higher Math &amp; Biology 1st Paper
                    </p>
                    <div class="mt-auto flex items-center gap-2.5 pt-5">
                        <a href="{{ route('student.classroom') }}" class="btn-primary flex-1 py-2.5 text-xs sm:text-sm">
                            <i data-lucide="book-open" class="h-4 w-4"></i>
                            <span>Course Details</span>
                        </a>
                        <a href="{{ route('student.resources') }}" class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-[#3b2670]/20 bg-[#f4f0ff] px-4 py-2.5 text-xs font-semibold text-[#3b2670] transition-colors hover:bg-[#3b2670] hover:text-white sm:text-sm">
                            <i data-lucide="file-text" class="h-4 w-4"></i>
                            <span>Notes</span>
                        </a>
                    </div>
                </div>
            </article>
        </div>
    @endif
</div>
@endsection
