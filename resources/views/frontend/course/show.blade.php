@extends('frontend.master')

@section('title', $course->title . ' — Zihad Academy')

@section('content')
    @php
        $effectivePrice = $course->effectivePrice();
        $regularPrice = (int) ($course->regular_price ?? 0);
        $savings = $course->savingsAmount();
        $hasDiscount = $savings > 0;
        $discountPercent = ($hasDiscount && $regularPrice > 0) ? (int) round(($savings / $regularPrice) * 100) : 0;
        $isCombo = $course->isCombo();
        $comboItems = is_array($course->combo_items) ? array_values(array_filter($course->combo_items)) : [];

        $socialStyles = [
            'youtube' => ['icon' => 'ph-fill ph-youtube-logo', 'bg' => 'bg-[#ef4444] hover:bg-[#dc2626]'],
            'facebook' => ['icon' => 'ph-fill ph-facebook-logo', 'bg' => 'bg-[#2563eb] hover:bg-[#1d4ed8]'],
            'linkedin' => ['icon' => 'ph-fill ph-linkedin-logo', 'bg' => 'bg-[#0a66c2] hover:bg-[#004182]'],
            'instagram' => ['icon' => 'ph-fill ph-instagram-logo', 'bg' => 'bg-[#e1306c] hover:bg-[#c13584]'],
            'twitter' => ['icon' => 'ph-fill ph-x-logo', 'bg' => 'bg-[#0f172a] hover:bg-[#1e293b]'],
            'message-circle' => ['icon' => 'ph-fill ph-whatsapp-logo', 'bg' => 'bg-[#16a34a] hover:bg-[#15803d]'],
            'send' => ['icon' => 'ph-fill ph-telegram-logo', 'bg' => 'bg-[#0ea5e9] hover:bg-[#0284c7]'],
            'globe' => ['icon' => 'ph-fill ph-globe', 'bg' => 'bg-[#3b2670] hover:bg-[#2a1a54]'],
        ];

        $demoGroups = [];
        if ($isCombo && count($comboItems) > 0) {
            foreach ($comboItems as $idx => $itemTitle) {
                $demoGroups[] = [
                    'title' => $itemTitle,
                    'lectures' => $idx === count($comboItems) - 1 && count($comboItems) > 1
                        ? []
                        : [
                            ['number' => '01', 'title' => 'Lecture 01 — Orientation & Core Foundation', 'duration' => '24 min'],
                            ['number' => '02', 'title' => 'Lecture 02 — Key Concepts & Formula Breakdown', 'duration' => '32 min'],
                            ['number' => '03', 'title' => 'Lecture 03 — Board CQ & MCQ Solving Strategy', 'duration' => '28 min'],
                        ],
                ];
            }
        } elseif ($course->subjects->isNotEmpty()) {
            $subjectsList = $course->subjects->values();
            foreach ($subjectsList as $idx => $subject) {
                $demoGroups[] = [
                    'title' => $subject->name,
                    'lectures' => $idx === $subjectsList->count() - 1 && $subjectsList->count() > 2
                        ? []
                        : [
                            ['number' => '01', 'title' => $subject->name . ' — Lecture 01: Core Fundamentals', 'duration' => '26 min'],
                            ['number' => '02', 'title' => $subject->name . ' — Lecture 02: Worked Examples & Practice', 'duration' => '34 min'],
                            ['number' => '03', 'title' => $subject->name . ' — Lecture 03: Exam Shortcuts & Model Q&A', 'duration' => '29 min'],
                        ],
                ];
            }
        } else {
            $demoGroups[] = [
                'title' => $course->title,
                'lectures' => [
                    ['number' => '01', 'title' => 'Lecture 01 — Course Overview & Study Plan', 'duration' => '22 min'],
                    ['number' => '02', 'title' => 'Lecture 02 — Core Topic Deep Dive', 'duration' => '35 min'],
                    ['number' => '03', 'title' => 'Lecture 03 — Practice Problems & Solutions', 'duration' => '30 min'],
                ],
            ];
        }
    @endphp

    <div class="relative bg-gradient-to-b from-purple-50/70 via-slate-50 to-slate-50/40 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-12 sm:pt-28 lg:pt-32 lg:pb-16">
            {{-- Flash Messages --}}
            @if (session('error'))
                <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs sm:text-sm font-semibold text-rose-700">
                    {{ session('error') }}
                </div>
            @endif
            @if (session('info'))
                <div class="mb-5 rounded-2xl border border-purple-200 bg-purple-50 px-4 py-3 text-xs sm:text-sm font-semibold text-[#3b2670]">
                    {{ session('info') }}
                </div>
            @endif

            {{-- Breadcrumb & Back --}}
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5 sm:mb-6">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-slate-500">
                    <a href="{{ route('home') }}" class="hover:text-[#3b2670] transition-colors">Home</a>
                    <span>/</span>
                    <a href="{{ route('courses') }}" class="hover:text-[#3b2670] transition-colors">Courses</a>
                    <span>/</span>
                    <span class="font-semibold text-slate-800 truncate max-w-[200px] sm:max-w-sm">{{ $course->title }}</span>
                </nav>

                <a href="{{ route('courses') }}"
                   class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-[#3b2670] hover:text-[#2a1a54] bg-white border border-slate-200 px-3 py-1.5 rounded-xl shadow-xs transition-colors">
                    <i class="ph ph-arrow-left text-sm"></i>
                    All Courses
                </a>
            </div>

            {{-- Compact Hero Header --}}
            <div class="rounded-2xl sm:rounded-3xl bg-white border border-slate-200/80 shadow-sm p-5 sm:p-7 mb-6 sm:mb-8">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold {{ $isCombo ? 'bg-purple-100 text-[#3b2670]' : 'bg-indigo-50 text-indigo-700' }}">
                        <i class="ph-fill {{ $isCombo ? 'ph-stack' : 'ph-book-open' }}"></i>
                        {{ $isCombo ? 'Combo Package' : 'Single Course' }}
                    </span>

                    @if ($course->academicClass)
                        <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                            {{ $course->academicClass->name }}
                        </span>
                    @endif

                    @if ($course->batch)
                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800 border border-amber-200/60">
                            {{ $course->batch->name }}
                        </span>
                    @endif

                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 border border-emerald-200/60">
                        <i class="ph ph-broadcast"></i>
                        {{ $course->delivery_mode_label ?? ucfirst($course->delivery_mode ?? 'Online') }}
                    </span>

                    <span class="inline-flex items-center gap-1 rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-700 border border-sky-200/60">
                        <i class="ph ph-credit-card"></i>
                        {{ $course->billingLabel() }}
                    </span>

                    @if ($course->duration_label)
                        <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                            <i class="ph ph-clock"></i>
                            {{ $course->duration_label }}
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight leading-snug">
                    {{ $course->title }}
                </h1>

                @if ($course->short_description)
                    <p class="mt-2.5 text-sm sm:text-base text-slate-600 leading-relaxed max-w-4xl">
                        {{ $course->short_description }}
                    </p>
                @endif
            </div>

            {{-- Main 12-Col Layout (Mobile shows pricing card first, Desktop keeps 8/4 split) --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                {{-- Left Column: Tabbed Overview & Demo Class --}}
                <div class="lg:col-span-8 min-w-0 order-2 lg:order-1">
                    <div class="rounded-2xl sm:rounded-3xl bg-white border border-slate-200/80 shadow-sm overflow-hidden">
                        {{-- 2-Tab Navigation --}}
                        <div class="grid grid-cols-2 border-b border-slate-200 bg-slate-50/60" role="tablist" aria-label="Course Sections">
                            <button type="button"
                                    id="tab-btn-overview"
                                    role="tab"
                                    aria-selected="true"
                                    aria-controls="tab-panel-overview"
                                    onclick="switchCourseTab('overview')"
                                    class="course-tab-btn flex items-center justify-center gap-2 px-4 py-3.5 sm:py-4 text-sm sm:text-base font-bold text-[#3b2670] border-b-2 border-[#3b2670] bg-white transition-colors">
                                <i class="ph ph-book-open text-lg"></i>
                                <span>Overview</span>
                            </button>

                            <button type="button"
                                    id="tab-btn-demo"
                                    role="tab"
                                    aria-selected="false"
                                    aria-controls="tab-panel-demo"
                                    onclick="switchCourseTab('demo')"
                                    class="course-tab-btn flex items-center justify-center gap-2 px-4 py-3.5 sm:py-4 text-sm sm:text-base font-semibold text-slate-600 border-b-2 border-transparent hover:text-slate-900 hover:bg-white/60 transition-colors">
                                <i class="ph ph-play text-lg"></i>
                                <span>Demo Class</span>
                            </button>
                        </div>

                        {{-- Tab Panel 1: Overview --}}
                        <div id="tab-panel-overview" role="tabpanel" aria-labelledby="tab-btn-overview" class="p-5 sm:p-7 space-y-7 sm:space-y-8">
                            {{-- Instructors Section --}}
                            @if ($course->instructors->isNotEmpty())
                                <section>
                                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                                        <h2 class="text-lg sm:text-xl font-bold text-slate-900">
                                            {{ $isCombo ? 'Combo Instructors' : 'Course Instructors' }}
                                        </h2>
                                        <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full">
                                            {{ $course->instructors->count() }} {{ Str::plural('Mentor', $course->instructors->count()) }}
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        @foreach ($course->instructors as $instructor)
                                            @php
                                                $nameParts = preg_split('/\s+/', trim((string) $instructor->name));
                                                $initials = '';
                                                if (! empty($nameParts[0])) {
                                                    $initials .= mb_strtoupper(mb_substr($nameParts[0], 0, 1));
                                                }
                                                if (! empty($nameParts[1])) {
                                                    $initials .= mb_strtoupper(mb_substr($nameParts[1], 0, 1));
                                                }
                                                if ($initials === '') {
                                                    $initials = 'ZA';
                                                }
                                                $avatarUrl = method_exists($instructor, 'profileImageUrl') ? $instructor->profileImageUrl() : null;
                                                $socialLinks = is_array($instructor->social_links) ? $instructor->social_links : [];
                                            @endphp

                                            <div class="rounded-2xl border border-slate-200/80 bg-slate-50/50 hover:bg-white hover:shadow-md hover:border-purple-200 transition-all p-4 sm:p-5 flex flex-col justify-between gap-4">
                                                <div class="flex items-start gap-3.5 sm:gap-4">
                                                    @if ($avatarUrl)
                                                        <img src="{{ $avatarUrl }}"
                                                             alt="{{ $instructor->name }}"
                                                             class="h-16 w-16 sm:h-20 sm:w-20 rounded-full object-cover ring-2 ring-purple-100 shrink-0 shadow-xs bg-white">
                                                    @else
                                                        <div class="h-16 w-16 sm:h-20 sm:w-20 rounded-full bg-gradient-to-br from-[#3b2670] to-[#5b3ea6] text-white font-bold text-lg sm:text-xl flex items-center justify-center ring-2 ring-purple-100 shrink-0 shadow-xs">
                                                            {{ $initials }}
                                                        </div>
                                                    @endif

                                                    <div class="min-w-0 flex-1">
                                                        <h3 class="text-base font-bold text-slate-900 leading-snug break-words">
                                                            {{ $instructor->name }}
                                                        </h3>

                                                        @if ($instructor->designation)
                                                            <p class="text-xs sm:text-sm font-semibold text-[#3b2670] mt-0.5 break-words">
                                                                {{ $instructor->designation }}
                                                            </p>
                                                        @endif

                                                        @if ($instructor->experience)
                                                            <div class="mt-2">
                                                                <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 border border-amber-200/80 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">
                                                                    <i class="ph-fill ph-briefcase text-xs"></i>
                                                                    {{ $instructor->experience }}
                                                                </span>
                                                            </div>
                                                        @endif

                                                        @if ($instructor->bio)
                                                            <p class="mt-2 text-xs text-slate-600 leading-relaxed break-words">
                                                                {{ $instructor->bio }}
                                                            </p>
                                                        @endif
                                                    </div>
                                                </div>

                                                @if ($instructor->subjects->isNotEmpty() || count($socialLinks) > 0)
                                                    <div class="pt-3 border-t border-slate-200/70 flex flex-wrap items-center justify-between gap-2.5">
                                                        @if ($instructor->subjects->isNotEmpty())
                                                            <div class="flex flex-wrap items-center gap-1.5">
                                                                @foreach ($instructor->subjects->take(3) as $sub)
                                                                    <span class="rounded-md bg-purple-50 border border-purple-100 px-2 py-0.5 text-[11px] font-semibold text-[#3b2670]">
                                                                        {{ $sub->name }}
                                                                    </span>
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <span></span>
                                                        @endif

                                                        @if (count($socialLinks) > 0)
                                                            <div class="flex flex-wrap items-center gap-2">
                                                                @foreach ($socialLinks as $platform => $url)
                                                                    @if (! empty($url) && isset($socialStyles[$platform]))
                                                                        <a href="{{ $url }}"
                                                                           target="_blank"
                                                                           rel="noopener noreferrer"
                                                                           aria-label="{{ $instructor->name }} {{ ucfirst($platform) }}"
                                                                           class="w-8 h-8 rounded-full inline-flex items-center justify-center text-white shadow-xs transition-transform hover:-translate-y-0.5 {{ $socialStyles[$platform]['bg'] }}">
                                                                            <i class="{{ $socialStyles[$platform]['icon'] }} text-base leading-none"></i>
                                                                        </a>
                                                                    @endif
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </section>
                            @endif

                            {{-- Included Combo Courses / Subjects Covered --}}
                            @if (($isCombo && count($comboItems) > 0) || $course->subjects->isNotEmpty())
                                <section class="pt-2 border-t border-slate-100">
                                    @if ($isCombo && count($comboItems) > 0)
                                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-3.5">
                                            Courses Included in This Combo
                                        </h2>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 mb-5">
                                            @foreach ($comboItems as $item)
                                                <div class="flex items-center gap-2.5 rounded-xl bg-purple-50/70 border border-purple-100 px-3.5 py-2.5">
                                                    <i class="ph-fill ph-check-circle text-[#3b2670] text-lg shrink-0"></i>
                                                    <span class="text-sm font-semibold text-slate-800">{{ $item }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    @if ($course->subjects->isNotEmpty())
                                        <h3 class="text-base sm:text-lg font-bold text-slate-900 mb-3">
                                            Subjects Covered
                                        </h3>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($course->subjects as $subject)
                                                <span class="inline-flex items-center gap-1.5 rounded-xl bg-slate-100 border border-slate-200/80 px-3 py-1.5 text-xs sm:text-sm font-semibold text-slate-800">
                                                    <i class="ph-fill ph-bookmark-simple text-[#3b2670]"></i>
                                                    {{ $subject->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </section>
                            @endif

                            {{-- Course / Combo Description with See more / See less --}}
                            @if ($course->description)
                                <section class="pt-4 border-t border-slate-100">
                                    <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-3">
                                        {{ $isCombo ? 'Combo Description' : 'Course Description' }}
                                    </h2>

                                    <div class="relative">
                                        <div id="course-description-box"
                                             class="prose prose-sm sm:prose-base prose-slate max-w-none text-slate-700 leading-relaxed max-h-40 overflow-hidden transition-all duration-300">
                                            {!! $course->description !!}
                                        </div>

                                        <div id="course-description-fade"
                                             class="pointer-events-none absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-white via-white/85 to-transparent"></div>
                                    </div>

                                    <button type="button"
                                            id="course-description-toggle"
                                            onclick="toggleCourseDescription()"
                                            class="mt-3 inline-flex items-center gap-1.5 text-sm font-bold text-[#3b2670] hover:text-[#2a1a54] transition-colors cursor-pointer">
                                        <span id="course-description-toggle-label">See more</span>
                                        <i id="course-description-toggle-icon" class="ph ph-caret-down text-base"></i>
                                    </button>
                                </section>
                            @endif
                        </div>

                        {{-- Tab Panel 2: Demo Class --}}
                        <div id="tab-panel-demo" role="tabpanel" aria-labelledby="tab-btn-demo" class="hidden p-5 sm:p-7 space-y-6">
                            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                                <div>
                                    <h2 class="text-lg sm:text-xl font-bold text-slate-900">Free Demo Classes</h2>
                                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Preview sample lecture sessions before enrolling in this program.</p>
                                </div>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-purple-50 text-[#3b2670] px-3 py-1 text-xs font-bold">
                                    <i class="ph-fill ph-play-circle text-sm"></i>
                                    Sample Preview
                                </span>
                            </div>

                            <div class="space-y-6">
                                @foreach ($demoGroups as $group)
                                    <div>
                                        <h3 class="text-sm sm:text-base font-bold text-slate-900 mb-2.5">
                                            {{ $group['title'] }}
                                        </h3>

                                        @if (count($group['lectures']) === 0)
                                            <p class="text-xs sm:text-sm text-slate-500 italic py-2">
                                                No demo videos for this course yet.
                                            </p>
                                        @else
                                            <div class="space-y-2.5">
                                                @foreach ($group['lectures'] as $lecture)
                                                    <button type="button"
                                                            onclick="openDemoModal(@js($group['title']), @js($lecture['title']), @js($lecture['duration']))"
                                                            class="w-full text-left flex items-center justify-between gap-3 rounded-xl border border-slate-200/90 bg-white hover:border-[#3b2670]/40 hover:bg-purple-50/30 px-3.5 sm:px-4 py-3 transition-all group cursor-pointer">
                                                        <div class="flex items-center gap-3 min-w-0">
                                                            <span class="h-8 w-8 rounded-full bg-purple-100 text-[#3b2670] text-xs font-bold flex items-center justify-center shrink-0 group-hover:bg-[#3b2670] group-hover:text-white transition-colors">
                                                                {{ $lecture['number'] }}
                                                            </span>
                                                            <div class="min-w-0">
                                                                <p class="text-sm font-semibold text-slate-800 group-hover:text-[#3b2670] truncate">
                                                                    {{ $lecture['title'] }}
                                                                </p>
                                                                <p class="text-[11px] text-slate-500">
                                                                    {{ $lecture['duration'] }} • Free Preview
                                                                </p>
                                                            </div>
                                                        </div>

                                                        <span class="h-8 w-8 rounded-lg bg-slate-50 border border-slate-200 text-[#3b2670] flex items-center justify-center shrink-0 group-hover:bg-[#3b2670] group-hover:text-white group-hover:border-[#3b2670] transition-colors">
                                                            <i class="ph-fill ph-play text-sm"></i>
                                                        </span>
                                                    </button>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Sticky Pricing & Specs Card --}}
                <aside class="lg:col-span-4 min-w-0 order-1 lg:order-2 lg:sticky lg:top-24">
                    <div class="rounded-2xl sm:rounded-3xl bg-white border border-slate-200/80 shadow-lg shadow-purple-900/5 overflow-hidden">
                        {{-- 16:9 Thumbnail --}}
                        <div class="aspect-video w-full bg-gradient-to-br from-[#3b2670] to-[#6d28d9] relative overflow-hidden">
                            @if ($course->thumbnailUrl())
                                <img src="{{ $course->thumbnailUrl() }}"
                                     alt="{{ $course->title }}"
                                     class="h-full w-full object-cover">
                            @else
                                <div class="h-full w-full flex flex-col items-center justify-center text-white/90 p-6 text-center">
                                    <i class="ph-fill ph-graduation-cap text-4xl mb-2 opacity-90"></i>
                                    <span class="text-sm font-bold line-clamp-2">{{ $course->title }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-5 sm:p-6">
                            {{-- Price Display --}}
                            <div class="text-center mb-5">
                                <div class="flex flex-wrap items-baseline justify-center gap-2.5">
                                    <span class="text-3xl sm:text-4xl font-extrabold text-[#3b2670]">
                                        ৳{{ number_format($effectivePrice) }}{{ $course->billingSuffix() }}
                                    </span>

                                    @if ($hasDiscount)
                                        <span class="text-base sm:text-lg font-medium text-slate-400 line-through">
                                            ৳{{ number_format($regularPrice) }}
                                        </span>
                                    @endif
                                </div>

                                @if ($hasDiscount)
                                    <div class="mt-2">
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200/70 px-3 py-1 text-xs font-bold text-emerald-700">
                                            Save ৳{{ number_format($savings) }} ({{ $discountPercent }}% OFF)
                                        </span>
                                    </div>
                                @endif
                            </div>

                            {{-- Course Highlights Table --}}
                            <div class="border-t border-slate-100 pt-4 divide-y divide-slate-100 text-xs sm:text-sm">
                                <div class="py-2.5 flex items-center justify-between gap-3">
                                    <span class="flex items-center gap-2 text-slate-500 font-medium">
                                        <i class="ph ph-users text-base text-[#3b2670]"></i>
                                        Students
                                    </span>
                                    <span class="font-bold text-slate-900">{{ number_format($enrolledCount ?? 0) }}</span>
                                </div>

                                @if ($course->academicClass)
                                    <div class="py-2.5 flex items-center justify-between gap-3">
                                        <span class="flex items-center gap-2 text-slate-500 font-medium">
                                            <i class="ph ph-graduation-cap text-base text-[#3b2670]"></i>
                                            Class
                                        </span>
                                        <span class="font-bold text-slate-900 text-right">{{ $course->academicClass->name }}</span>
                                    </div>
                                @endif

                                @if ($course->batch)
                                    <div class="py-2.5 flex items-center justify-between gap-3">
                                        <span class="flex items-center gap-2 text-slate-500 font-medium">
                                            <i class="ph ph-calendar-blank text-base text-[#3b2670]"></i>
                                            Batch
                                        </span>
                                        <span class="font-bold text-slate-900 text-right">{{ $course->batch->name }}</span>
                                    </div>
                                @endif

                                <div class="py-2.5 flex items-center justify-between gap-3">
                                    <span class="flex items-center gap-2 text-slate-500 font-medium">
                                        <i class="ph ph-broadcast text-base text-[#3b2670]"></i>
                                        Class Mode
                                    </span>
                                    <span class="font-bold text-slate-900 text-right">{{ $course->delivery_mode_label ?? ucfirst($course->delivery_mode ?? 'Online') }}</span>
                                </div>

                                <div class="py-2.5 flex items-center justify-between gap-3">
                                    <span class="flex items-center gap-2 text-slate-500 font-medium">
                                        <i class="ph ph-credit-card text-base text-[#3b2670]"></i>
                                        Billing
                                    </span>
                                    <span class="font-bold text-slate-900 text-right">{{ $course->billingLabel() }}</span>
                                </div>

                                @if ($course->duration_label)
                                    <div class="py-2.5 flex items-center justify-between gap-3">
                                        <span class="flex items-center gap-2 text-slate-500 font-medium">
                                            <i class="ph ph-clock text-base text-[#3b2670]"></i>
                                            Duration
                                        </span>
                                        <span class="font-bold text-slate-900 text-right">{{ $course->duration_label }}</span>
                                    </div>
                                @endif

                                @if ($course->instructors->isNotEmpty())
                                    <div class="py-2.5 flex items-center justify-between gap-3">
                                        <span class="flex items-center gap-2 text-slate-500 font-medium">
                                            <i class="ph ph-chalkboard-teacher text-base text-[#3b2670]"></i>
                                            Instructors
                                        </span>
                                        <span class="font-bold text-slate-900 text-right">{{ $course->instructors->count() }}</span>
                                    </div>
                                @endif
                            </div>

                            {{-- Primary Enrollment CTA (Positioned at Bottom of Card) --}}
                            <div class="mt-5 pt-4 border-t border-slate-100">
                                @if ($isEnrolled)
                                    <div class="space-y-2.5">
                                        <div class="flex items-center justify-center gap-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 py-2.5 px-4 text-sm font-bold">
                                            <i class="ph-fill ph-check-circle text-lg"></i>
                                            Already Enrolled
                                        </div>
                                        <a href="{{ route('student.courses') }}"
                                           class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#3b2670] hover:bg-[#2a1a54] text-white font-bold py-3 px-5 text-sm sm:text-base shadow-md shadow-purple-900/15 transition-all">
                                            <span>Go to My Courses</span>
                                            <i class="ph ph-arrow-right"></i>
                                        </a>
                                    </div>
                                @elseif (Auth::guard('student')->check())
                                    <div class="space-y-2">
                                        <button type="button"
                                                onclick="openEnrollConfirmModal()"
                                                class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#3b2670] to-[#5b3ea6] hover:from-[#2a1a54] hover:to-[#3b2670] text-white font-bold py-3.5 px-5 text-sm sm:text-base shadow-md shadow-purple-900/20 transition-all cursor-pointer">
                                            <span>Enroll Now</span>
                                            <i class="ph ph-arrow-right"></i>
                                        </button>
                                        <p class="text-[11px] text-center text-slate-500">
                                            Instant enrollment assignment to your student portal.
                                        </p>
                                    </div>
                                @else
                                    <div class="space-y-2.5">
                                        <button type="button"
                                                onclick="openEnrollLoginModal()"
                                                class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#3b2670] to-[#5b3ea6] hover:from-[#2a1a54] hover:to-[#3b2670] text-white font-bold py-3.5 px-5 text-sm sm:text-base shadow-md shadow-purple-900/20 transition-all cursor-pointer">
                                            <span>Enroll Now</span>
                                            <i class="ph ph-arrow-right"></i>
                                        </button>
                                        <p class="text-xs text-center text-slate-500">
                                            Student login required to enroll.
                                            <a href="{{ route('student.login', ['redirect' => route('courses.show', ['course' => $course->slug, 'enroll' => 1])]) }}" class="font-bold text-[#3b2670] hover:underline">Sign In</a>
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </aside>
            </div>

            {{-- Related Courses --}}
            @if ($relatedCourses->isNotEmpty())
                <section class="mt-12 sm:mt-14 pt-8 border-t border-slate-200/80">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                        <div>
                            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Related Courses</h2>
                            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Explore other programs curated for your academic track.</p>
                        </div>
                        <a href="{{ route('courses') }}" class="text-sm font-bold text-[#3b2670] hover:underline">
                            View all courses →
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                        @foreach ($relatedCourses as $related)
                            @php
                                $relPrice = $related->effectivePrice();
                                $relRegular = (int) ($related->regular_price ?? 0);
                            @endphp
                            <a href="{{ route('courses.show', $related->slug) }}"
                               class="group rounded-2xl bg-white border border-slate-200/80 shadow-sm hover:shadow-lg hover:border-purple-200 transition-all overflow-hidden flex flex-col">
                                <div class="aspect-video w-full bg-gradient-to-br from-[#3b2670] to-[#6d28d9] relative overflow-hidden">
                                    @if ($related->thumbnailUrl())
                                        <img src="{{ $related->thumbnailUrl() }}"
                                             alt="{{ $related->title }}"
                                             class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="h-full w-full flex items-center justify-center text-white/85">
                                            <i class="ph-fill ph-book-open text-3xl"></i>
                                        </div>
                                    @endif
                                </div>

                                <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between gap-3">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-1.5 mb-2">
                                            <span class="rounded-full bg-purple-50 px-2.5 py-0.5 text-[11px] font-bold text-[#3b2670]">
                                                {{ $related->isCombo() ? 'Combo' : 'Course' }}
                                            </span>
                                            @if ($related->batch)
                                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600">
                                                    {{ $related->batch->name }}
                                                </span>
                                            @endif
                                        </div>

                                        <h3 class="text-base font-bold text-slate-900 group-hover:text-[#3b2670] transition-colors line-clamp-2">
                                            {{ $related->title }}
                                        </h3>
                                    </div>

                                    <div class="flex items-baseline justify-between pt-3 border-t border-slate-100">
                                        <div class="flex items-baseline gap-1.5">
                                            <span class="text-lg font-extrabold text-[#3b2670]">
                                                ৳{{ number_format($relPrice) }}{{ $related->billingSuffix() }}
                                            </span>
                                            @if ($related->savingsAmount() > 0)
                                                <span class="text-xs text-slate-400 line-through">৳{{ number_format($relRegular) }}</span>
                                            @endif
                                        </div>
                                        <span class="text-xs font-bold text-[#3b2670] group-hover:translate-x-0.5 transition-transform">
                                            Details →
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>

    {{-- Demo Video Preview Modal --}}
    <div id="demo-preview-modal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 backdrop-blur-xs p-4"
         role="dialog"
         aria-modal="true"
         aria-labelledby="demo-modal-title">
        <div class="w-full max-w-2xl rounded-2xl bg-white shadow-2xl overflow-hidden border border-slate-200">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-slate-100">
                <div class="min-w-0">
                    <p id="demo-modal-group" class="text-xs font-bold uppercase tracking-wider text-[#3b2670] truncate"></p>
                    <h3 id="demo-modal-title" class="text-sm sm:text-base font-bold text-slate-900 truncate"></h3>
                </div>
                <button type="button"
                        onclick="closeDemoModal()"
                        aria-label="Close demo preview"
                        class="h-8 w-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center shrink-0 cursor-pointer">
                    <i class="ph ph-x text-base"></i>
                </button>
            </div>

            <div class="aspect-video w-full bg-gradient-to-br from-slate-900 via-[#2a1a54] to-[#3b2670] flex flex-col items-center justify-center text-white p-6 text-center relative">
                <div class="h-16 w-16 rounded-full bg-white/15 border border-white/25 flex items-center justify-center mb-3 backdrop-blur-xs">
                    <i class="ph-fill ph-play text-3xl text-white ml-0.5"></i>
                </div>
                <p class="text-sm sm:text-base font-bold max-w-md" id="demo-modal-caption"></p>
                <p class="text-xs text-purple-200 mt-1.5" id="demo-modal-meta"></p>
            </div>

            <div class="px-5 py-3.5 bg-slate-50 flex flex-wrap items-center justify-between gap-3 text-xs sm:text-sm">
                <span class="text-slate-600">Enroll to unlock full HD classes &amp; lecture notes.</span>
                <button type="button"
                        onclick="closeDemoModal()"
                        class="rounded-xl bg-[#3b2670] text-white font-semibold px-4 py-1.5 hover:bg-[#2a1a54] transition-colors cursor-pointer">
                    Close
                </button>
            </div>
        </div>
    </div>

    {{-- Login Required Modal (For Guests Clicking Enroll) --}}
    @if (! Auth::guard('student')->check())
        <div id="enroll-login-modal"
             class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 backdrop-blur-xs p-4"
             role="dialog"
             aria-modal="true"
             aria-labelledby="enroll-login-title">
            <div class="w-full max-w-md rounded-2xl bg-white shadow-2xl overflow-hidden border border-slate-200">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="h-9 w-9 rounded-xl bg-purple-100 text-[#3b2670] flex items-center justify-center">
                            <i class="ph-fill ph-sign-in text-lg"></i>
                        </span>
                        <h3 id="enroll-login-title" class="text-base font-bold text-slate-900">Student Sign In Required</h3>
                    </div>
                    <button type="button"
                            onclick="closeEnrollLoginModal()"
                            aria-label="Close login modal"
                            class="h-8 w-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center shrink-0 cursor-pointer">
                        <i class="ph ph-x text-base"></i>
                    </button>
                </div>

                <div class="p-5 sm:p-6 space-y-4">
                    <div class="rounded-xl bg-purple-50/70 border border-purple-100 p-3.5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#3b2670]">Selected Program</p>
                        <p class="text-sm font-bold text-slate-900 mt-0.5">{{ $course->title }}</p>
                        <p class="text-xs font-bold text-[#3b2670] mt-1">
                            Fee: ৳{{ number_format($effectivePrice) }}{{ $course->billingSuffix() }}
                            @if ($hasDiscount)
                                <span class="text-slate-400 line-through font-normal ml-1">৳{{ number_format($regularPrice) }}</span>
                            @endif
                        </p>
                    </div>

                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        To purchase or enroll in this {{ $isCombo ? 'combo package' : 'course' }}, please sign in to your Zihad Academy student account first. You will return right back here to confirm enrollment.
                    </p>

                    <div class="space-y-2.5 pt-1">
                        <a href="{{ route('student.login', ['redirect' => route('courses.show', ['course' => $course->slug, 'enroll' => 1])]) }}"
                           class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#3b2670] to-[#5b3ea6] hover:from-[#2a1a54] hover:to-[#3b2670] text-white font-bold py-3 px-4 text-sm shadow-md shadow-purple-900/15 transition-all">
                            <i class="ph ph-sign-in text-base"></i>
                            <span>Sign In &amp; Continue Enrollment</span>
                        </a>

                        <a href="{{ route('student.register', ['redirect' => route('courses.show', ['course' => $course->slug, 'enroll' => 1])]) }}"
                           class="w-full inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-800 font-bold py-2.5 px-4 text-sm transition-colors">
                            <i class="ph ph-user-plus text-base text-[#3b2670]"></i>
                            <span>New Student? Register First</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Confirm Enrollment Modal (For Authenticated Students) --}}
    @if (Auth::guard('student')->check() && ! $isEnrolled)
        @php
            $authStudent = Auth::guard('student')->user();
            $shouldOpenConfirmModal = request()->boolean('enroll') || $errors->hasAny(['agree_terms', 'agree_refund', 'notes']);
        @endphp
        <div id="enroll-confirm-modal"
             class="fixed inset-0 z-50 {{ $shouldOpenConfirmModal ? 'flex' : 'hidden' }} items-center justify-center bg-slate-900/70 backdrop-blur-xs p-4 overflow-y-auto"
             role="dialog"
             aria-modal="true"
             aria-labelledby="enroll-confirm-title">
            <div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl overflow-hidden border border-slate-200 my-auto">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-slate-100 bg-gradient-to-r from-[#3b2670] to-[#5b3ea6] text-white">
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-purple-200">Course Enrollment</p>
                        <h3 id="enroll-confirm-title" class="text-base font-bold truncate">Confirm Your Enrollment</h3>
                    </div>
                    <button type="button"
                            onclick="closeEnrollConfirmModal()"
                            aria-label="Close enrollment modal"
                            class="h-8 w-8 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center shrink-0 cursor-pointer">
                        <i class="ph ph-x text-base"></i>
                    </button>
                </div>

                <form action="{{ route('courses.enroll', $course->slug) }}" method="POST" class="p-5 sm:p-6 space-y-4">
                    @csrf

                    {{-- Student Info --}}
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs">
                        <div class="min-w-0">
                            <span class="text-slate-500">Enrolling as</span>
                            <p class="font-bold text-slate-900 truncate">{{ $authStudent->name }}</p>
                        </div>
                        <span class="shrink-0 rounded-md bg-purple-100 text-[#3b2670] px-2.5 py-1 font-bold">
                            #{{ $authStudent->student_code }}
                        </span>
                    </div>

                    {{-- Course & Money Breakdown --}}
                    <div class="rounded-xl border border-purple-100 bg-purple-50/50 p-4 space-y-2.5 text-xs sm:text-sm">
                        <div class="pb-2 border-b border-purple-100">
                            <p class="font-bold text-slate-900">{{ $course->title }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $course->academicClass?->name ?? 'All Classes' }}
                                @if ($course->batch) • {{ $course->batch->name }} @endif
                                • {{ $course->billingLabel() }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between text-slate-600">
                            <span>Regular Course Fee</span>
                            <span class="font-semibold">৳{{ number_format($regularPrice) }}</span>
                        </div>

                        @if ($hasDiscount)
                            <div class="flex items-center justify-between text-emerald-700">
                                <span>Offer Discount ({{ $discountPercent }}% OFF)</span>
                                <span class="font-bold">- ৳{{ number_format($savings) }}</span>
                            </div>
                        @endif

                        <div class="pt-2 border-t border-purple-200/70 flex items-center justify-between text-slate-900">
                            <span class="font-bold">Total Payable Fee</span>
                            <span class="text-lg font-extrabold text-[#3b2670]">
                                {{ $effectivePrice > 0 ? '৳' . number_format($effectivePrice) . $course->billingSuffix() : 'Free' }}
                            </span>
                        </div>

                        @if ($effectivePrice > 0)
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Once confirmed, this {{ $isCombo ? 'combo' : 'course' }} will be assigned to your student profile immediately. Tuition fee ({{ $course->isMonthly() ? 'monthly billing' : 'one-time package' }}) can be settled via Cash, bKash, Nagad, or Bank at our academy desk.
                            </p>
                        @endif
                    </div>

                    {{-- Optional Note --}}
                    <div>
                        <label for="enroll-notes" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Enrollment Note (Optional)
                        </label>
                        <textarea id="enroll-notes"
                                  name="notes"
                                  rows="2"
                                  placeholder="Optional: preferred batch timing, payment note, or question..."
                                  class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Required Policy Checkboxes --}}
                    <div class="space-y-2.5 rounded-xl border border-slate-200 bg-slate-50/60 p-3.5 text-xs">
                        <label class="flex items-start gap-2.5 cursor-pointer">
                            <input type="checkbox"
                                   name="agree_terms"
                                   value="1"
                                   {{ old('agree_terms') ? 'checked' : '' }}
                                   required
                                   class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#3b2670] focus:ring-[#3b2670]/30 shrink-0">
                            <span class="text-slate-700 leading-relaxed">
                                I have read and accept the
                                <a href="{{ route('policies.terms') }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   onclick="event.stopPropagation()"
                                   class="font-semibold text-[#3b2670] underline decoration-[#3b2670]/40 underline-offset-2 hover:text-[#2a1a54]">Terms &amp; Conditions</a>
                                and course fee schedule.
                            </span>
                        </label>
                        @error('agree_terms')
                            <p class="pl-6 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror

                        <label class="flex items-start gap-2.5 cursor-pointer">
                            <input type="checkbox"
                                   name="agree_refund"
                                   value="1"
                                   {{ old('agree_refund') ? 'checked' : '' }}
                                   required
                                   class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#3b2670] focus:ring-[#3b2670]/30 shrink-0">
                            <span class="text-slate-700 leading-relaxed">
                                I have read and accept the
                                <a href="{{ route('policies.refund') }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   onclick="event.stopPropagation()"
                                   class="font-semibold text-[#3b2670] underline decoration-[#3b2670]/40 underline-offset-2 hover:text-[#2a1a54]">Refund Policy</a>
                                for this enrollment.
                            </span>
                        </label>
                        @error('agree_refund')
                            <p class="pl-6 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 pt-1">
                        <button type="button"
                                onclick="closeEnrollConfirmModal()"
                                class="w-full sm:w-auto rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold px-4 py-2.5 text-sm transition-colors cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#3b2670] to-[#5b3ea6] hover:from-[#2a1a54] hover:to-[#3b2670] text-white font-bold px-6 py-2.5 text-sm shadow-md shadow-purple-900/15 transition-all cursor-pointer">
                            <i class="ph-fill ph-check-circle text-base"></i>
                            <span>Confirm Enrollment</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <script>
        function switchCourseTab(tab) {
            const overviewBtn = document.getElementById('tab-btn-overview');
            const demoBtn = document.getElementById('tab-btn-demo');
            const overviewPanel = document.getElementById('tab-panel-overview');
            const demoPanel = document.getElementById('tab-panel-demo');

            if (!overviewBtn || !demoBtn || !overviewPanel || !demoPanel) {
                return;
            }

            const isOverview = tab === 'overview';

            overviewPanel.classList.toggle('hidden', !isOverview);
            demoPanel.classList.toggle('hidden', isOverview);

            overviewBtn.setAttribute('aria-selected', isOverview ? 'true' : 'false');
            demoBtn.setAttribute('aria-selected', isOverview ? 'false' : 'true');

            if (isOverview) {
                overviewBtn.classList.add('text-[#3b2670]', 'border-[#3b2670]', 'bg-white', 'font-bold');
                overviewBtn.classList.remove('text-slate-600', 'border-transparent', 'font-semibold');
                demoBtn.classList.remove('text-[#3b2670]', 'border-[#3b2670]', 'bg-white', 'font-bold');
                demoBtn.classList.add('text-slate-600', 'border-transparent', 'font-semibold');
            } else {
                demoBtn.classList.add('text-[#3b2670]', 'border-[#3b2670]', 'bg-white', 'font-bold');
                demoBtn.classList.remove('text-slate-600', 'border-transparent', 'font-semibold');
                overviewBtn.classList.remove('text-[#3b2670]', 'border-[#3b2670]', 'bg-white', 'font-bold');
                overviewBtn.classList.add('text-slate-600', 'border-transparent', 'font-semibold');
            }
        }

        function toggleCourseDescription() {
            const box = document.getElementById('course-description-box');
            const fade = document.getElementById('course-description-fade');
            const label = document.getElementById('course-description-toggle-label');
            const icon = document.getElementById('course-description-toggle-icon');

            if (!box || !label || !icon) {
                return;
            }

            const expanded = box.classList.contains('max-h-none');

            if (expanded) {
                box.classList.remove('max-h-none');
                box.classList.add('max-h-40', 'overflow-hidden');
                if (fade) {
                    fade.classList.remove('hidden');
                }
                label.textContent = 'See more';
                icon.className = 'ph ph-caret-down text-base';
            } else {
                box.classList.remove('max-h-40', 'overflow-hidden');
                box.classList.add('max-h-none');
                if (fade) {
                    fade.classList.add('hidden');
                }
                label.textContent = 'See less';
                icon.className = 'ph ph-caret-up text-base';
            }
        }

        function openDemoModal(groupTitle, lectureTitle, duration) {
            const modal = document.getElementById('demo-preview-modal');
            const groupEl = document.getElementById('demo-modal-group');
            const titleEl = document.getElementById('demo-modal-title');
            const captionEl = document.getElementById('demo-modal-caption');
            const metaEl = document.getElementById('demo-modal-meta');

            if (!modal) {
                return;
            }

            if (groupEl) groupEl.textContent = groupTitle;
            if (titleEl) titleEl.textContent = lectureTitle;
            if (captionEl) captionEl.textContent = lectureTitle;
            if (metaEl) metaEl.textContent = duration + ' • Sample Preview Session';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDemoModal() {
            const modal = document.getElementById('demo-preview-modal');
            if (!modal) {
                return;
            }
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openEnrollLoginModal() {
            const modal = document.getElementById('enroll-login-modal');
            if (!modal) {
                return;
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEnrollLoginModal() {
            const modal = document.getElementById('enroll-login-modal');
            if (!modal) {
                return;
            }
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openEnrollConfirmModal() {
            const modal = document.getElementById('enroll-confirm-modal');
            if (!modal) {
                return;
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEnrollConfirmModal() {
            const modal = document.getElementById('enroll-confirm-modal');
            if (!modal) {
                return;
            }
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeDemoModal();
                closeEnrollLoginModal();
                closeEnrollConfirmModal();
            }
        });
    </script>
@endsection
