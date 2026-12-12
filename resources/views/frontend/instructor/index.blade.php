@extends('frontend.master')

@section('content')
    @php
        $socialStyles = [
            'youtube' => [
                'icon' => 'ph-fill ph-youtube-logo',
                'bg' => 'bg-[#ef4444] hover:bg-[#dc2626] shadow-[0_6px_16px_-4px_rgba(239,68,68,0.5)] hover:shadow-[0_10px_20px_-4px_rgba(239,68,68,0.65)]',
            ],
            'facebook' => [
                'icon' => 'ph-fill ph-facebook-logo',
                'bg' => 'bg-[#2563eb] hover:bg-[#1d4ed8] shadow-[0_6px_16px_-4px_rgba(37,99,235,0.5)] hover:shadow-[0_10px_20px_-4px_rgba(37,99,235,0.65)]',
            ],
            'linkedin' => [
                'icon' => 'ph-fill ph-linkedin-logo',
                'bg' => 'bg-[#0a66c2] hover:bg-[#004182] shadow-[0_6px_16px_-4px_rgba(10,102,194,0.5)] hover:shadow-[0_10px_20px_-4px_rgba(10,102,194,0.65)]',
            ],
            'instagram' => [
                'icon' => 'ph-fill ph-instagram-logo',
                'bg' => 'bg-[#e1306c] hover:bg-[#c13584] shadow-[0_6px_16px_-4px_rgba(225,48,108,0.5)] hover:shadow-[0_10px_20px_-4px_rgba(225,48,108,0.65)]',
            ],
            'twitter' => [
                'icon' => 'ph-fill ph-x-logo',
                'bg' => 'bg-[#0f172a] hover:bg-[#1e293b] shadow-[0_6px_16px_-4px_rgba(15,23,42,0.45)] hover:shadow-[0_10px_20px_-4px_rgba(15,23,42,0.6)]',
            ],
            'message-circle' => [
                'icon' => 'ph-fill ph-whatsapp-logo',
                'bg' => 'bg-[#16a34a] hover:bg-[#15803d] shadow-[0_6px_16px_-4px_rgba(22,163,74,0.5)] hover:shadow-[0_10px_20px_-4px_rgba(22,163,74,0.65)]',
            ],
            'send' => [
                'icon' => 'ph-fill ph-telegram-logo',
                'bg' => 'bg-[#0ea5e9] hover:bg-[#0284c7] shadow-[0_6px_16px_-4px_rgba(14,165,233,0.5)] hover:shadow-[0_10px_20px_-4px_rgba(14,165,233,0.65)]',
            ],
            'globe' => [
                'icon' => 'ph-fill ph-globe',
                'bg' => 'bg-[#3b2670] hover:bg-[#2d1b57] shadow-[0_6px_16px_-4px_rgba(59,38,112,0.5)] hover:shadow-[0_10px_20px_-4px_rgba(59,38,112,0.65)]',
            ],
        ];
    @endphp

    <!-- ==================== ALL INSTRUCTORS PAGE ==================== -->
    <section class="relative min-h-screen overflow-hidden bg-soft-gradient pb-14 pt-24 sm:pb-16 sm:pt-28 lg:pb-20 lg:pt-32">
        <!-- Subtle Ambient Glows -->
        <div class="pointer-events-none absolute -left-24 top-20 h-72 w-72 rounded-full bg-[#3b2670]/8 blur-[95px]"></div>
        <div class="pointer-events-none absolute -right-24 top-1/3 h-80 w-80 rounded-full bg-primary/10 blur-[100px]"></div>

        <div class="container-lms relative z-10">
            <!-- Page Title Header (Clean Centered, No Left Icon) -->
            <div class="text-center">
                <h1 class="font-display text-2xl font-bold tracking-tight text-foreground sm:text-3xl lg:text-4xl">
                    Our <span class="bg-[linear-gradient(90deg,#3b2670_0%,#8b5cf6_100%)] bg-clip-text text-transparent">Instructors</span>
                </h1>
            </div>

            <!-- Dynamic Subject Filter Tabs (Ordered by Subject sort_order) -->
            <div class="mt-6 flex flex-wrap items-center justify-center gap-2 sm:mt-8 sm:gap-3" role="tablist" aria-label="Instructor Subjects">
                <button
                    type="button"
                    data-instructor-filter="all"
                    class="course-filter-pill is-active inline-flex shrink-0 items-center gap-2 rounded-lg border border-[#3b2670] bg-[#3b2670] px-4 py-2 text-xs font-semibold text-white hover:text-white shadow-[0_8px_20px_-6px_rgba(59,38,112,0.45)] transition-all duration-200 sm:px-5 sm:py-2.5 sm:text-sm"
                >
                    <span>All Teachers</span>
                    <span class="filter-count rounded-md bg-white/20 px-2 py-0.5 text-[11px] font-semibold text-white">{{ $instructors->count() }}</span>
                </button>

                @foreach ($subjects as $subject)
                    <button
                        type="button"
                        data-instructor-filter="{{ $subject->id }}"
                        class="course-filter-pill inline-flex shrink-0 items-center gap-2 rounded-lg border border-[#3b2670]/12 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm transition-all duration-200 hover:border-[#3b2670]/35 hover:text-[#3b2670] sm:px-5 sm:py-2.5 sm:text-sm"
                    >
                        <span>{{ $subject->name }}</span>
                        <span class="filter-count rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">{{ $subject->instructors_count }}</span>
                    </button>
                @endforeach
            </div>

            <!-- ==================== DYNAMIC INSTRUCTORS GRID ==================== -->
            <div class="mt-8 grid grid-cols-1 gap-6 sm:mt-10 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($instructors as $instructor)
                    @php
                        $subjectIdsAttr = ',' . $instructor->subjects->pluck('id')->implode(',') . ',';
                        $socialLinks = is_array($instructor->social_links) ? $instructor->social_links : [];
                    @endphp

                    <article
                        data-instructor-subjects="{{ $subjectIdsAttr }}"
                        class="instructor-card-item group relative flex h-full flex-col overflow-hidden rounded-2xl border border-[#3b2670]/12 bg-white shadow-[0_8px_26px_-10px_rgba(26,19,64,0.1)] transition-all duration-300 ease-out hover:-translate-y-1.5 hover:border-[#3b2670]/35 hover:shadow-[0_22px_44px_-14px_rgba(59,38,112,0.24)]"
                    >
                        <!-- Top Hero-Matched Banner -->
                        <div class="relative h-28 w-full overflow-hidden bg-gradient-to-r from-[#1a1340] via-[#3b2670] to-[#4c328a] transition-all duration-500 group-hover:brightness-110">
                            <div class="pointer-events-none absolute inset-0 opacity-30 [background:radial-gradient(circle_at_20%_30%,#a78bfa_0%,transparent_55%),radial-gradient(circle_at_85%_70%,#e879f9_0%,transparent_50%)]"></div>
                            <div class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full border border-white/10"></div>
                            <div class="pointer-events-none absolute -left-4 -bottom-10 h-28 w-28 rounded-full border border-white/10"></div>
                        </div>

                        <!-- Overlapping Larger Avatar -->
                        <div class="relative mx-auto -mt-14 flex justify-center sm:-mt-16">
                            <div class="relative h-28 w-28 rounded-full bg-white p-1 shadow-[0_10px_24px_-6px_rgba(26,19,64,0.32)] ring-4 ring-[#3b2670]/20 transition-all duration-300 group-hover:ring-[#3b2670]/45 group-hover:shadow-[0_14px_28px_-6px_rgba(59,38,112,0.38)] sm:h-32 sm:w-32">
                                @if ($instructor->profileImageUrl())
                                    <img
                                        src="{{ $instructor->profileImageUrl() }}"
                                        alt="{{ $instructor->name }}"
                                        class="h-full w-full rounded-full object-cover"
                                    >
                                @else
                                    <div class="grid h-full w-full place-items-center rounded-full bg-gradient-to-br from-[#3b2670] to-[#6d28d9] font-display text-2xl font-bold text-white sm:text-3xl">
                                        {{ strtoupper(substr($instructor->name, 0, 2)) }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="flex flex-1 flex-col items-center px-6 pb-6 pt-4 text-center">
                            <!-- Instructor Name -->
                            <h3 class="font-display text-lg font-semibold tracking-tight text-slate-900 transition-colors duration-200 group-hover:text-[#3b2670] sm:text-xl">
                                {{ $instructor->name }}
                            </h3>

                            <!-- Assigned Subject Pills (Ordered by sort_order) -->
                            @if ($instructor->subjects->isNotEmpty())
                                <div class="mt-2.5 flex flex-wrap items-center justify-center gap-1.5">
                                    @foreach ($instructor->subjects as $subject)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#3b2670]/15 bg-[#f4f0ff] px-3.5 py-1 text-xs font-semibold text-[#3b2670]">
                                            <i data-lucide="book-open" class="h-3.5 w-3.5"></i>
                                            <span>{{ $subject->name }}</span>
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Short Bio (After Subject) -->
                            @if ($instructor->bio)
                                <p class="mt-3.5 text-sm leading-relaxed text-slate-600">
                                    {{ $instructor->bio }}
                                </p>
                            @endif

                            <!-- Educational Qualification / Designation (Bottom) -->
                            @if ($instructor->designation)
                                <p class="{{ $instructor->bio ? 'mt-1' : 'mt-3.5' }} text-xs text-slate-500">
                                    {{ $instructor->designation }}
                                </p>
                            @endif

                            <!-- Dynamic Social Media Icons -->
                            @if (count($socialLinks) > 0)
                                <div class="mt-auto flex flex-wrap items-center justify-center gap-3.5 pt-5">
                                    @foreach ($socialLinks as $social)
                                        @php
                                            $iconKey = strtolower((string) ($social['icon'] ?? 'globe'));
                                            $style = $socialStyles[$iconKey] ?? $socialStyles['globe'];
                                            $title = $social['title'] ?? ucfirst($iconKey);
                                            $url = $social['url'] ?? '#';
                                        @endphp
                                        <a
                                            href="{{ $url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            aria-label="{{ $title }}"
                                            title="{{ $title }}"
                                            class="grid h-10 w-10 place-items-center rounded-full text-white transition-all duration-200 hover:-translate-y-0.5 {{ $style['bg'] }}"
                                        >
                                            <i class="{{ $style['icon'] }} text-lg"></i>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-[#3b2670]/12 bg-white px-6 py-16 text-center shadow-sm">
                        <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-[#f4f0ff] text-[#3b2670]">
                            <i data-lucide="users" class="h-7 w-7"></i>
                        </div>
                        <h3 class="mt-4 font-display text-lg font-bold text-slate-900">No Instructors Found</h3>
                        <p class="mt-1 text-sm text-slate-500">Active instructors will appear here once added from the admin panel.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const filterButtons = document.querySelectorAll('[data-instructor-filter]');
            const instructorCards = document.querySelectorAll('.instructor-card-item');

            filterButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const selected = btn.getAttribute('data-instructor-filter');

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

                    instructorCards.forEach((card) => {
                        const subjectIds = card.getAttribute('data-instructor-subjects') || '';
                        const shouldShow = selected === 'all' || subjectIds.includes(`,${selected},`);
                        card.classList.toggle('hidden', !shouldShow);
                        card.classList.toggle('flex', shouldShow);
                    });
                });
            });
        });
    </script>
@endsection
