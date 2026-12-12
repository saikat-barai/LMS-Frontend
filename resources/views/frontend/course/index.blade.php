@extends('frontend.master')

@section('content')
    <!-- ==================== ALL COURSES PAGE ==================== -->
    <section class="relative min-h-screen overflow-hidden bg-soft-gradient pb-14 pt-24 sm:pb-16 sm:pt-28 lg:pb-20 lg:pt-32">
        <!-- Subtle Ambient Glows -->
        <div class="pointer-events-none absolute -left-24 top-20 h-72 w-72 rounded-full bg-[#3b2670]/8 blur-[95px]"></div>
        <div class="pointer-events-none absolute -right-24 top-1/3 h-80 w-80 rounded-full bg-primary/10 blur-[100px]"></div>

        <div class="container-lms relative z-10">
            @php
                $activeMode = $mode ?? 'all';
            @endphp

            <!-- Page Title Header -->
            <div class="text-center">
                <h1 class="font-display text-2xl font-bold tracking-tight text-foreground sm:text-3xl lg:text-4xl">
                    @if ($activeMode === 'online')
                        Online <span class="bg-[linear-gradient(90deg,#3b2670_0%,#8b5cf6_100%)] bg-clip-text text-transparent">Courses</span>
                    @elseif ($activeMode === 'offline')
                        Offline <span class="bg-[linear-gradient(90deg,#3b2670_0%,#8b5cf6_100%)] bg-clip-text text-transparent">Courses</span>
                    @else
                        All <span class="bg-[linear-gradient(90deg,#3b2670_0%,#8b5cf6_100%)] bg-clip-text text-transparent">Courses</span>
                    @endif
                </h1>
            </div>

            <!-- Dynamic Batch Filter Tabs -->
            <div class="mt-6 flex flex-wrap items-center justify-center gap-2 sm:mt-8 sm:gap-3" role="tablist" aria-label="Course Batches">
                <button
                    type="button"
                    data-course-filter="all"
                    class="course-filter-pill is-active inline-flex shrink-0 items-center gap-2 rounded-lg border border-[#3b2670] bg-[#3b2670] px-4 py-2 text-xs font-semibold text-white hover:text-white shadow-[0_8px_20px_-6px_rgba(59,38,112,0.45)] transition-all duration-200 sm:px-5 sm:py-2.5 sm:text-sm"
                >
                    <span>All Courses</span>
                    <span class="filter-count rounded-md bg-white/20 px-2 py-0.5 text-[11px] font-semibold text-white">{{ $courses->count() }}</span>
                </button>

                @foreach ($batches as $batch)
                    <button
                        type="button"
                        data-course-filter="{{ $batch->id }}"
                        class="course-filter-pill inline-flex shrink-0 items-center gap-2 rounded-lg border border-[#3b2670]/12 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm transition-all duration-200 hover:border-[#3b2670]/35 hover:text-[#3b2670] sm:px-5 sm:py-2.5 sm:text-sm"
                    >
                        <span>{{ $batch->name }}</span>
                        <span class="filter-count rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">{{ $batch->courses_count }}</span>
                    </button>
                @endforeach
            </div>

            <!-- ==================== DYNAMIC COURSES & COMBOS GRID ==================== -->
            <div class="mt-8 grid grid-cols-1 gap-6 sm:mt-10 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($courses as $course)
                    @php
                        $comboItems = is_array($course->combo_items) ? $course->combo_items : [];
                        $regular = (int) $course->regular_price;
                        $effective = $course->effectivePrice();
                        $savings = $course->savingsAmount();
                    @endphp

                    <article
                        data-course-batch="{{ $course->batch_id }}"
                        class="course-card-item group flex flex-col overflow-hidden rounded-2xl border border-[#3b2670]/12 bg-white shadow-[0_8px_26px_-10px_rgba(26,19,64,0.1)] transition-all duration-300 ease-out hover:-translate-y-1.5 hover:border-[#3b2670]/35 hover:shadow-[0_22px_44px_-14px_rgba(59,38,112,0.22)]"
                    >
                        <a href="{{ route('courses.show', $course->slug) }}" class="flex h-full flex-col">
                            <!-- Thumbnail -->
                            <div class="relative aspect-[16/9] w-full overflow-hidden bg-slate-100">
                                @if ($course->thumbnailUrl())
                                    <img
                                        src="{{ $course->thumbnailUrl() }}"
                                        alt="{{ $course->title }}"
                                        class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                                    >
                                @else
                                    <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-[#231447] via-[#3b2670] to-[#5b21b6] text-white/90">
                                        <i data-lucide="{{ $course->isCombo() ? 'layers' : 'book-open' }}" class="h-10 w-10"></i>
                                        <span class="mt-2 text-xs font-semibold text-purple-200">{{ $course->academicClass?->name ?? 'Zihad Academy' }}</span>
                                    </div>
                                @endif

                                <!-- Type Badge (Left) -->
                                <span class="absolute left-3 top-3 inline-flex items-center rounded-full bg-[#3b2670] px-3 py-1 text-xs font-semibold text-white shadow-sm">
                                    {{ $course->isCombo() ? 'Combo' : 'Course' }}
                                </span>

                                <!-- Delivery Mode Badge (Right) -->
                                <span class="absolute right-3 top-3 inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wide shadow-sm backdrop-blur-sm {{ ($course->delivery_mode ?? 'online') === 'offline' ? 'bg-amber-50/95 text-amber-800' : 'bg-white/95 text-[#3b2670]' }}">
                                    {{ ucfirst($course->delivery_mode ?? 'online') }}
                                </span>
                            </div>

                            <!-- Card Body -->
                            <div class="flex flex-1 flex-col p-5 sm:p-6">
                                <!-- Meta Pills (Count / Class / Batch / Billing) -->
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @if ($course->isCombo())
                                        <span class="inline-flex items-center rounded-md bg-[#f4f0ff] px-2.5 py-1 text-xs font-semibold text-[#3b2670]">
                                            {{ count($comboItems) }} {{ count($comboItems) === 1 ? 'course' : 'courses' }}
                                        </span>
                                    @endif

                                    @if ($course->academicClass)
                                        <span class="inline-flex items-center gap-1 rounded-md bg-[#f4f0ff] px-2.5 py-1 text-xs font-semibold text-[#3b2670]">
                                            <i data-lucide="school" class="h-3 w-3"></i>
                                            <span>{{ $course->academicClass->name }}</span>
                                        </span>
                                    @endif

                                    @if ($course->batch)
                                        <span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                            {{ $course->batch->name }}
                                        </span>
                                    @endif

                                    <span class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-semibold {{ $course->isMonthly() ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                                        {{ $course->isMonthly() ? 'Monthly' : 'Full Package' }}
                                    </span>
                                </div>

                                <!-- Title -->
                                <h3 class="mt-3 line-clamp-2 font-display text-base font-semibold leading-snug tracking-tight text-slate-900 transition-colors group-hover:text-[#3b2670] sm:text-lg">
                                    {{ $course->title }}
                                </h3>

                                @if ($course->short_description)
                                    <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-500">
                                        {{ $course->short_description }}
                                    </p>
                                @endif

                                <!-- Included Courses Box (Combo) OR Subjects Box (Single) -->
                                @if ($course->isCombo())
                                    @if (count($comboItems) > 0)
                                        <div class="mt-4 rounded-xl border border-[#3b2670]/10 bg-[#f9f7ff] p-3.5">
                                            <div class="text-center text-xs font-semibold text-slate-700">Courses:</div>
                                            <div class="mt-2.5 {{ count($comboItems) >= 4 ? 'grid grid-cols-1 gap-2 sm:grid-cols-2' : 'flex flex-col gap-2' }}">
                                                @foreach ($comboItems as $comboTitle)
                                                    <div class="rounded-lg border border-[#3b2670]/12 bg-white px-3 py-2 text-center text-xs font-medium leading-snug text-[#3b2670] shadow-sm">
                                                        {{ $comboTitle }}
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                @elseif ($course->subjects->isNotEmpty())
                                    <div class="mt-4 rounded-xl border border-[#3b2670]/10 bg-[#f9f7ff] p-3.5">
                                        <div class="text-center text-xs font-semibold text-slate-700">Subjects:</div>
                                        <div class="mt-2 flex flex-wrap items-center justify-center gap-1.5">
                                            @foreach ($course->subjects as $subject)
                                                <span class="rounded-lg border border-[#3b2670]/12 bg-white px-3 py-1.5 text-xs font-medium text-[#3b2670] shadow-sm">
                                                    {{ $subject->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <!-- Price & CTA Row -->
                                <div class="mt-auto pt-5">
                                    <div class="flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                        <div class="flex items-baseline gap-1.5">
                                            <span class="font-display text-lg font-bold text-[#3b2670] sm:text-xl">
                                                ৳{{ number_format($effective) }}
                                            </span>
                                            @if ($course->isMonthly())
                                                <span class="text-xs font-bold text-slate-500">/mo</span>
                                            @endif
                                            @if ($savings > 0)
                                                <span class="text-xs text-slate-400 line-through sm:text-sm">
                                                    ৳{{ number_format($regular) }}
                                                </span>
                                            @endif
                                        </div>

                                        @if ($savings > 0)
                                            <span class="text-sm font-bold text-emerald-600 sm:text-[15px]">
                                                Save ৳{{ number_format($savings) }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-xs font-bold text-[#3b2670] transition-transform group-hover:translate-x-0.5">
                                                <span>View Details</span>
                                                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-[#3b2670]/12 bg-white px-6 py-16 text-center shadow-sm">
                        <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-[#f4f0ff] text-[#3b2670]">
                            <i data-lucide="book-open" class="h-7 w-7"></i>
                        </div>
                        <h3 class="mt-4 font-display text-lg font-bold text-slate-900">No Active Courses Found</h3>
                        <p class="mt-1 text-sm text-slate-500">Courses and combo bundles will appear here once published from the admin panel.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const filterButtons = document.querySelectorAll('[data-course-filter]');
            const courseCards = document.querySelectorAll('.course-card-item');

            filterButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const selected = btn.getAttribute('data-course-filter');

                    filterButtons.forEach((item) => {
                        const isActive = item === btn;
                        const badge = item.querySelector('.filter-count');

                        item.classList.toggle('is-active', isActive);
                        item.classList.toggle('bg-[#3b2670]', isActive);
                        item.classList.toggle('border-[#3b2670]', isActive);
                        item.classList.toggle('text-white', isActive);
                        item.classList.toggle('hover:text-white', isActive);
                        item.classList.toggle('shadow-[0_8px_20px_-6px_rgba(59,38,112,0.45)]', isActive);

                        item.classList.toggle('bg-white', !isActive);
                        item.classList.toggle('border-[#3b2670]/12', !isActive);
                        item.classList.toggle('text-slate-700', !isActive);
                        item.classList.toggle('hover:border-[#3b2670]/35', !isActive);
                        item.classList.toggle('hover:text-[#3b2670]', !isActive);
                        item.classList.toggle('shadow-sm', !isActive);

                        if (badge) {
                            badge.classList.toggle('bg-white/20', isActive);
                            badge.classList.toggle('text-white', isActive);
                            badge.classList.toggle('bg-slate-100', !isActive);
                            badge.classList.toggle('text-slate-600', !isActive);
                        }
                    });

                    courseCards.forEach((card) => {
                        const batchId = card.getAttribute('data-course-batch') || '';
                        const shouldShow = selected === 'all' || batchId === selected;
                        card.classList.toggle('hidden', !shouldShow);
                        card.classList.toggle('flex', shouldShow);
                    });
                });
            });
        });
    </script>
@endsection
