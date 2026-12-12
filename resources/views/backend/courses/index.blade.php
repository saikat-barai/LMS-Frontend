@extends('backend.master')

@section('title', 'Courses & Combos - Z Academy Admin')
@section('page_title', 'Courses & Combos')

@section('content')
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
        <!-- Card Header: Title on Left + Type Tabs, Real-Time Search & Add New on Right -->
        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                    <i data-lucide="book-open" class="h-5 w-5"></i>
                </span>
                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 class="font-display text-base font-bold text-slate-900">Courses &amp; Combos</h2>
                        <span
                            id="course-count-badge"
                            class="rounded-full bg-[#f4f0ff] px-2.5 py-0.5 text-xs font-bold text-[#3b2670]"
                        >
                            {{ $courses->total() }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500">Manage courses, combo bundles, assigned subjects, and pricing</p>
                </div>
            </div>

            <!-- Right Controls -->
            <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center lg:justify-end">
                <!-- Type Filter Switcher -->
                <div class="inline-flex shrink-0 items-center rounded-xl border border-slate-200 bg-slate-50 p-1">
                    <button
                        type="button"
                        data-course-type-filter="all"
                        class="course-type-tab rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $typeFilter === 'all' ? 'bg-[#3b2670] text-white shadow-sm' : 'text-slate-600 hover:text-[#3b2670]' }}"
                    >
                        All
                    </button>
                    <button
                        type="button"
                        data-course-type-filter="single"
                        class="course-type-tab rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $typeFilter === 'single' ? 'bg-[#3b2670] text-white shadow-sm' : 'text-slate-600 hover:text-[#3b2670]' }}"
                    >
                        Course
                    </button>
                    <button
                        type="button"
                        data-course-type-filter="combo"
                        class="course-type-tab rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $typeFilter === 'combo' ? 'bg-[#3b2670] text-white shadow-sm' : 'text-slate-600 hover:text-[#3b2670]' }}"
                    >
                        Combo
                    </button>
                </div>

                <!-- Real-Time Search -->
                <div class="relative w-full sm:w-64 lg:w-72">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i data-lucide="search" class="h-4 w-4"></i>
                    </span>
                    <input
                        id="course-realtime-search"
                        type="search"
                        value="{{ $search }}"
                        data-search-url="{{ route('admin.courses.index') }}"
                        placeholder="Search course, class, batch or subject..."
                        autocomplete="off"
                        class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/80 pl-9 pr-8 text-xs font-medium text-slate-800 placeholder:text-slate-400 transition-colors focus:bg-white sm:text-sm"
                    >
                    <span
                        id="course-search-spinner"
                        class="pointer-events-none absolute inset-y-0 right-0 hidden items-center pr-3 text-[#3b2670]"
                    >
                        <svg class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                    </span>
                </div>

                <!-- Add New Button -->
                <a
                    href="{{ route('admin.courses.create') }}"
                    class="inline-flex h-10 shrink-0 items-center justify-center gap-2 rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-[#2d1b57] sm:text-sm"
                >
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    <span>Add New</span>
                </a>
            </div>
        </div>

        @if (! $tableReady)
            <div class="m-5 rounded-xl border border-amber-200 bg-amber-50/70 p-4 text-xs text-amber-800">
                <div class="flex items-start gap-2.5">
                    <i data-lucide="alert-triangle" class="mt-0.5 h-4 w-4 shrink-0 text-amber-600"></i>
                    <div>
                        <p class="font-bold">Migration Pending</p>
                        <p class="mt-0.5 text-amber-700">The <code>courses</code> table has not been migrated to the database yet. Please run <code>php artisan migrate</code>.</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Courses & Combos Card Grid Wrapper (Updated Live via Real-Time Search & Type Filter) -->
        <div id="course-table-wrapper">
            @if ($courses->isNotEmpty())
                <div class="grid grid-cols-1 gap-5 bg-slate-50/40 p-5 sm:grid-cols-2 sm:p-6 xl:grid-cols-3">
                    @foreach ($courses as $item)
                        @php
                            $comboItems = is_array($item->combo_items) ? $item->combo_items : [];
                            $regular = (int) $item->regular_price;
                            $effective = $item->effectivePrice();
                            $savings = $item->savingsAmount();
                            $searchHaystack = strtolower(
                                $item->title.' '
                                .($item->delivery_mode ?? '').' '
                                .($item->academicClass?->name ?? '').' '
                                .($item->batch?->name ?? '').' '
                                .$item->subjects->pluck('name')->implode(' ').' '
                                .implode(' ', $comboItems)
                            );
                            $previewPayload = [
                                'title' => $item->title,
                                'type' => $item->type,
                                'delivery_mode' => $item->delivery_mode ?? 'online',
                                'class_name' => $item->academicClass?->name ?? '',
                                'batch_name' => $item->batch?->name ?? '',
                                'thumbnail' => $item->thumbnailUrl() ?? asset('assets/frontend/images/course-ssc-batch.jpg'),
                                'short_description' => $item->short_description ?? '',
                                'description' => $item->description ?? '',
                                'regular_price' => $regular,
                                'sale_price' => $item->sale_price,
                                'subject_names' => $item->subjects->pluck('name')->values()->all(),
                                'combo_items' => $comboItems,
                            ];
                        @endphp

                        <article
                            data-course-row
                            data-course-type="{{ $item->type }}"
                            data-search-text="{{ $searchHaystack }}"
                            class="group flex flex-col overflow-hidden rounded-2xl border border-[#3b2670]/12 bg-white shadow-[0_8px_24px_-10px_rgba(26,19,64,0.08)] transition-all duration-300 ease-out hover:-translate-y-1 hover:border-[#3b2670]/35 hover:shadow-[0_20px_38px_-14px_rgba(59,38,112,0.18)]"
                        >
                            <!-- 16:9 Thumbnail Banner -->
                            <div class="relative aspect-video w-full overflow-hidden bg-slate-100">
                                @if ($item->thumbnailUrl())
                                    <img
                                        src="{{ $item->thumbnailUrl() }}"
                                        alt="{{ $item->title }}"
                                        class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                                    >
                                @else
                                    <div class="flex h-full w-full flex-col items-center justify-center bg-[#f4f0ff] text-[#3b2670]/50">
                                        <i data-lucide="book-open" class="h-9 w-9"></i>
                                        <span class="mt-1 text-xs font-semibold">No Thumbnail</span>
                                    </div>
                                @endif

                                <!-- Top Left: Type Pill (Combo / Course) -->
                                <span class="absolute left-3 top-3 inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold shadow-sm {{ $item->isCombo() ? 'bg-[#3b2670] text-white' : 'bg-[#6d28d9] text-white' }}">
                                    {{ $item->isCombo() ? 'Combo' : 'Course' }}
                                </span>

                                <!-- Top Right: Delivery Mode + Featured Star -->
                                <div class="absolute right-3 top-3 flex items-center gap-1.5">
                                    @if ($item->is_featured)
                                        <span
                                            title="Featured"
                                            class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-amber-400 text-white shadow-sm"
                                        >
                                            <svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24">
                                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                            </svg>
                                        </span>
                                    @endif

                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wide shadow-sm backdrop-blur-sm {{ ($item->delivery_mode ?? 'online') === 'offline' ? 'bg-amber-50/95 text-amber-800' : 'bg-white/95 text-[#3b2670]' }}">
                                        {{ ucfirst($item->delivery_mode ?? 'online') }}
                                    </span>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="flex flex-1 flex-col p-5">
                                <!-- Top Meta Pills (Count / Class & Batch) -->
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        @if ($item->isCombo())
                                            <span class="inline-flex items-center rounded-md bg-[#f4f0ff] px-2.5 py-1 text-xs font-semibold text-[#3b2670]">
                                                {{ count($comboItems) }} {{ count($comboItems) === 1 ? 'course' : 'courses' }}
                                            </span>
                                        @endif

                                        @if ($item->academicClass)
                                            <span class="inline-flex items-center gap-1 rounded-md bg-[#f4f0ff] px-2.5 py-1 text-xs font-semibold text-[#3b2670]">
                                                <i data-lucide="school" class="h-3 w-3"></i>
                                                <span>{{ $item->academicClass->name }}</span>
                                            </span>
                                        @endif

                                        @if ($item->batch)
                                            <span class="inline-flex items-center gap-1 rounded-md bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                                <span>{{ $item->batch->name }}</span>
                                            </span>
                                        @endif

                                        <span class="inline-flex items-center gap-1 rounded-md px-2.5 py-1 text-xs font-semibold {{ $item->isMonthly() ? 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/70' : 'bg-emerald-50 text-emerald-700' }}">
                                            <span>{{ $item->isMonthly() ? 'Monthly' : 'Full Package' }}</span>
                                        </span>

                                        @if ($item->duration_label)
                                            <span class="inline-flex items-center gap-1 rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">
                                                <i data-lucide="clock" class="h-3 w-3"></i>
                                                <span>{{ $item->duration_label }}</span>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Title -->
                                <h3 class="mt-3 line-clamp-2 font-display text-base font-bold leading-snug tracking-tight text-slate-900 transition-colors group-hover:text-[#3b2670]">
                                    {{ $item->title }}
                                </h3>

                                @if ($item->short_description)
                                    <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-500">
                                        {{ $item->short_description }}
                                    </p>
                                @endif

                                <!-- Middle Box: Combo Included Courses OR Single Course Subjects -->
                                @if ($item->isCombo())
                                    <div class="mt-4 rounded-xl border border-[#3b2670]/10 bg-[#f9f7ff] p-3.5">
                                        <div class="text-center text-xs font-semibold text-slate-700">Courses:</div>
                                        @if (count($comboItems) > 0)
                                            <div class="mt-2.5 flex flex-col gap-2">
                                                @foreach ($comboItems as $comboTitle)
                                                    <div class="rounded-lg border border-[#3b2670]/12 bg-white px-3 py-2 text-center text-xs font-medium text-[#3b2670] shadow-sm">
                                                        {{ $comboTitle }}
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="mt-2 text-center text-xs text-slate-400">No courses added yet</div>
                                        @endif
                                    </div>
                                @else
                                    <div class="mt-4 rounded-xl border border-[#3b2670]/10 bg-[#f9f7ff] p-3.5">
                                        <div class="text-center text-xs font-semibold text-slate-700">Subjects:</div>
                                        <div class="mt-2 flex flex-wrap items-center justify-center gap-1.5">
                                            @forelse ($item->subjects as $subject)
                                                <span class="rounded-lg border border-[#3b2670]/12 bg-white px-3 py-1.5 text-xs font-medium text-[#3b2670] shadow-sm">
                                                    {{ $subject->name }}
                                                </span>
                                            @empty
                                                <span class="text-xs text-slate-400">Not assigned</span>
                                            @endforelse
                                        </div>
                                    </div>
                                @endif

                                <!-- Price & Savings Row -->
                                <div class="mt-auto pt-5">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-baseline gap-1.5">
                                            <span class="font-display text-lg font-bold text-[#3b2670] sm:text-xl">
                                                ৳{{ number_format($effective) }}
                                            </span>
                                            @if ($item->isMonthly())
                                                <span class="text-xs font-bold text-slate-500">/mo</span>
                                            @endif
                                            @if ($savings > 0)
                                                <span class="text-xs text-slate-400 line-through sm:text-sm">
                                                    ৳{{ number_format($regular) }}
                                                </span>
                                            @endif
                                        </div>

                                        @if ($savings > 0)
                                            <span class="text-sm font-bold text-emerald-600">
                                                Save ৳{{ number_format($savings) }}
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Admin Footer Bar: Order + Status + Actions -->
                                    <div class="mt-3.5 flex items-center justify-between gap-2 border-t border-slate-100 pt-3.5">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] font-semibold text-slate-700">
                                                #{{ $item->sort_order ?? 0 }}
                                            </span>

                                            @if ($item->status?->value === 'active')
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 ring-1 ring-emerald-200/80">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                    Active
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600 ring-1 ring-slate-200/80">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                                    Inactive
                                                </span>
                                            @endif
                                        </div>

                                        <div class="inline-flex items-center gap-1.5">
                                            <button
                                                type="button"
                                                data-preview-course='@json($previewPayload)'
                                                title="Preview"
                                                class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-[#3b2670]/30 hover:bg-[#f4f0ff] hover:text-[#3b2670]"
                                            >
                                                <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                            </button>

                                            <a
                                                href="{{ route('admin.courses.edit', $item) }}"
                                                title="Edit"
                                                class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-[#3b2670]/30 hover:bg-[#f4f0ff] hover:text-[#3b2670]"
                                            >
                                                <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                            </a>

                                            <form
                                                action="{{ route('admin.courses.destroy', $item) }}"
                                                method="POST"
                                                class="inline-block"
                                                onsubmit="return confirm('Are you sure you want to delete this course?');"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    title="Delete"
                                                    class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600"
                                                >
                                                    <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-[#f4f0ff] text-[#3b2670]">
                        <i data-lucide="book-open" class="h-6 w-6"></i>
                    </div>
                    <h3 class="mt-3 font-display text-sm font-bold text-slate-800">
                        {{ $search !== '' || $typeFilter !== 'all' ? 'No matching courses or combos' : 'No courses or combos created yet' }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        {{ $search !== '' || $typeFilter !== 'all' ? 'Try clearing your search or switching filter tabs.' : 'Click Add New to create your first course or combo pack.' }}
                    </p>
                </div>
            @endif

            <!-- Reusable System Pagination -->
            {{ $courses->links('backend.partials.pagination') }}
        </div>
    </div>

    <!-- Clean Quick Preview Modal -->
    <div id="course-preview-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">
        <div class="relative max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white/95 px-5 py-3.5 backdrop-blur-sm">
                <h3 class="font-display text-sm font-bold text-slate-900 sm:text-base">Course / Combo Preview</h3>
                <button
                    type="button"
                    id="course-preview-close"
                    class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-slate-500 transition hover:bg-slate-100 hover:text-slate-800"
                >
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
            <div id="course-preview-body" class="p-5"></div>
        </div>
    </div>
@endsection
