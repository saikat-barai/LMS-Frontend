@extends('backend.master')

@section('title', 'Assign Instructors - Z Academy Admin')
@section('page_title', 'Assign Instructors')

@section('content')
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
        <!-- Card Header: Title on Left + Type Tabs, Real-Time Search & + Assign Instructors Button on Right -->
        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                    <i data-lucide="user-check" class="h-5 w-5"></i>
                </span>
                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 class="font-display text-base font-bold text-slate-900">Course Instructors</h2>
                        <span
                            id="assign-count-badge"
                            class="rounded-full bg-[#f4f0ff] px-2.5 py-0.5 text-xs font-bold text-[#3b2670]"
                        >
                            {{ $assignedCourses->total() }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500">Courses &amp; combos with assigned instructors</p>
                </div>
            </div>

            <!-- Right Controls: Type Filter + Real-Time Search + Assign Button -->
            <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center lg:justify-end">
                <div class="inline-flex shrink-0 items-center rounded-xl border border-slate-200 bg-slate-50 p-1">
                    <button
                        type="button"
                        data-assign-type-filter="all"
                        class="assign-type-tab rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $typeFilter === 'all' ? 'bg-[#3b2670] text-white shadow-sm' : 'text-slate-600 hover:text-[#3b2670]' }}"
                    >
                        All
                    </button>
                    <button
                        type="button"
                        data-assign-type-filter="single"
                        class="assign-type-tab rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $typeFilter === 'single' ? 'bg-[#3b2670] text-white shadow-sm' : 'text-slate-600 hover:text-[#3b2670]' }}"
                    >
                        Course
                    </button>
                    <button
                        type="button"
                        data-assign-type-filter="combo"
                        class="assign-type-tab rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $typeFilter === 'combo' ? 'bg-[#3b2670] text-white shadow-sm' : 'text-slate-600 hover:text-[#3b2670]' }}"
                    >
                        Combo
                    </button>
                </div>

                <div class="relative w-full sm:w-64 lg:w-72">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i data-lucide="search" class="h-4 w-4"></i>
                    </span>
                    <input
                        id="assign-realtime-search"
                        type="search"
                        value="{{ $search }}"
                        data-search-url="{{ route('admin.course-instructors.index') }}"
                        placeholder="Search course, class, batch or teacher..."
                        autocomplete="off"
                        class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/80 pl-9 pr-8 text-xs font-medium text-slate-800 placeholder:text-slate-400 transition-colors focus:bg-white sm:text-sm"
                    >
                    <span
                        id="assign-search-spinner"
                        class="pointer-events-none absolute inset-y-0 right-0 hidden items-center pr-3 text-[#3b2670]"
                    >
                        <svg class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                    </span>
                </div>

                <button
                    type="button"
                    id="open-assign-modal-btn"
                    class="inline-flex h-10 shrink-0 items-center justify-center gap-2 rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-[#2d1b57] sm:text-sm"
                >
                    <i data-lucide="user-plus" class="h-4 w-4"></i>
                    <span>Assign Instructors</span>
                </button>
            </div>
        </div>

        @if (! $tableReady)
            <div class="m-5 rounded-xl border border-amber-200 bg-amber-50/70 p-4 text-xs text-amber-800">
                <div class="flex items-start gap-2.5">
                    <i data-lucide="alert-triangle" class="mt-0.5 h-4 w-4 shrink-0 text-amber-600"></i>
                    <div>
                        <p class="font-bold">Migration Pending</p>
                        <p class="mt-0.5 text-amber-700">The <code>course_instructor</code> table has not been migrated yet. Please run <code>php artisan migrate</code>.</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Card Grid Wrapper (Updated Live via Real-Time Search & Type Filter) -->
        <div id="assign-table-wrapper">
            @if ($assignedCourses->isNotEmpty())
                <div class="grid grid-cols-1 gap-5 bg-slate-50/40 p-5 sm:grid-cols-2 sm:p-6 xl:grid-cols-3">
                    @foreach ($assignedCourses as $item)
                        @php
                            $assignedIds = $item->instructors->pluck('id')->values()->all();
                            $searchHaystack = strtolower(
                                $item->title.' '
                                .($item->delivery_mode ?? '').' '
                                .($item->academicClass?->name ?? '').' '
                                .($item->batch?->name ?? '').' '
                                .$item->instructors->pluck('name')->implode(' ')
                            );
                        @endphp

                        <article
                            data-assign-row
                            data-assign-type="{{ $item->type }}"
                            data-search-text="{{ $searchHaystack }}"
                            class="group flex flex-col overflow-hidden rounded-2xl border border-[#3b2670]/12 bg-white shadow-[0_8px_24px_-10px_rgba(26,19,64,0.08)] transition-all duration-300 ease-out hover:-translate-y-1 hover:border-[#3b2670]/35 hover:shadow-[0_20px_38px_-14px_rgba(59,38,112,0.18)]"
                        >
                            <!-- 16:9 Course Thumbnail -->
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

                                <!-- Top Left: Type Pill -->
                                <span class="absolute left-3 top-3 inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold shadow-sm {{ $item->isCombo() ? 'bg-[#3b2670] text-white' : 'bg-[#6d28d9] text-white' }}">
                                    {{ $item->isCombo() ? 'Combo' : 'Course' }}
                                </span>

                                <!-- Top Right: Delivery Mode -->
                                <span class="absolute right-3 top-3 inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wide shadow-sm backdrop-blur-sm {{ ($item->delivery_mode ?? 'online') === 'offline' ? 'bg-amber-50/95 text-amber-800' : 'bg-white/95 text-[#3b2670]' }}">
                                    {{ ucfirst($item->delivery_mode ?? 'online') }}
                                </span>
                            </div>

                            <!-- Card Body -->
                            <div class="flex flex-1 flex-col p-5">
                                <!-- Class, Batch & Teacher Count Pills -->
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        @if ($item->academicClass)
                                            <span class="inline-flex items-center gap-1 rounded-md bg-[#f4f0ff] px-2.5 py-1 text-xs font-semibold text-[#3b2670]">
                                                <i data-lucide="school" class="h-3 w-3"></i>
                                                <span>{{ $item->academicClass->name }}</span>
                                            </span>
                                        @endif
                                        @if ($item->batch)
                                            <span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                                {{ $item->batch->name }}
                                            </span>
                                        @endif
                                    </div>

                                    <span class="inline-flex items-center gap-1 rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-emerald-700">
                                        <i data-lucide="users" class="h-3 w-3"></i>
                                        <span>{{ $item->instructors->count() }} {{ $item->instructors->count() === 1 ? 'Teacher' : 'Teachers' }}</span>
                                    </span>
                                </div>

                                <!-- Course / Combo Title -->
                                <h3 class="mt-3 line-clamp-2 font-display text-base font-bold leading-snug tracking-tight text-slate-900 transition-colors group-hover:text-[#3b2670]">
                                    {{ $item->title }}
                                </h3>

                                <!-- Assigned Instructors Showcase Box -->
                                <div class="mt-4 rounded-xl border border-[#3b2670]/10 bg-[#f9f7ff] p-3.5">
                                    <div class="text-center text-xs font-semibold text-slate-700">Assigned Instructors:</div>
                                    <div class="mt-2.5 flex flex-col gap-2">
                                        @foreach ($item->instructors as $inst)
                                            <div class="flex items-center gap-2.5 rounded-lg border border-[#3b2670]/12 bg-white px-3 py-2 shadow-sm">
                                                <div class="grid h-8 w-8 shrink-0 place-items-center overflow-hidden rounded-full bg-[#f4f0ff] font-display text-xs font-bold text-[#3b2670]">
                                                    @if ($inst->profileImageUrl())
                                                        <img src="{{ $inst->profileImageUrl() }}" alt="{{ $inst->name }}" class="h-full w-full object-cover">
                                                    @else
                                                        {{ strtoupper(substr($inst->name, 0, 2)) }}
                                                    @endif
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <div class="truncate text-xs font-bold text-[#3b2670]">{{ $inst->name }}</div>
                                                    <div class="truncate text-[11px] text-slate-500">
                                                        {{ $inst->designation ?: 'Instructor' }}
                                                        @if ($inst->subjects->isNotEmpty())
                                                            • {{ $inst->subjects->pluck('name')->implode(', ') }}
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Card Footer: Status + Actions -->
                                <div class="mt-auto pt-4">
                                    <div class="flex items-center justify-between gap-2 border-t border-slate-100 pt-3.5">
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

                                        <div class="inline-flex items-center gap-1.5">
                                            <button
                                                type="button"
                                                data-edit-assignment
                                                data-update-url="{{ route('admin.course-instructors.update', $item) }}"
                                                data-course-id="{{ $item->id }}"
                                                data-course-title="{{ $item->title }}"
                                                data-course-class="{{ $item->academicClass?->name ?? '—' }}"
                                                data-course-batch="{{ $item->batch?->name ?? '—' }}"
                                                data-course-type="{{ $item->isCombo() ? 'Combo' : 'Course' }}"
                                                data-course-mode="{{ ucfirst($item->delivery_mode ?? 'online') }}"
                                                data-course-thumb="{{ $item->thumbnailUrl() ?? '' }}"
                                                data-instructor-ids='@json($assignedIds)'
                                                title="Edit Assigned Instructors"
                                                class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-700 transition hover:border-[#3b2670]/30 hover:bg-[#f4f0ff] hover:text-[#3b2670]"
                                            >
                                                <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                                <span>Edit</span>
                                            </button>

                                            <form
                                                action="{{ route('admin.course-instructors.destroy', $item) }}"
                                                method="POST"
                                                class="inline-block"
                                                onsubmit="return confirm('Remove all assigned instructors from this course?');"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    title="Remove Assignment"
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
                        <i data-lucide="user-check" class="h-6 w-6"></i>
                    </div>
                    <h3 class="mt-3 font-display text-sm font-bold text-slate-800">
                        {{ $search !== '' || $typeFilter !== 'all' ? 'No matching assignments found' : 'No instructors assigned yet' }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        {{ $search !== '' || $typeFilter !== 'all' ? 'Try another search keyword or filter tab.' : 'Click Assign Instructors to link teachers with your courses or combos.' }}
                    </p>
                </div>
            @endif

            <!-- Reusable System Pagination -->
            {{ $assignedCourses->links('backend.partials.pagination') }}
        </div>
    </div>

    <!-- ==================== ASSIGN / EDIT INSTRUCTORS MODAL ==================== -->
    <div id="assign-instructors-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">
        <div class="relative flex max-h-[92vh] w-full max-w-2xl flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
            <!-- Modal Header -->
            <div class="flex shrink-0 items-center justify-between border-b border-slate-100 bg-white px-5 py-4 sm:px-6">
                <div class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#3b2670] text-white">
                        <i data-lucide="user-plus" class="h-4 w-4"></i>
                    </span>
                    <div>
                        <h3 id="assign-form-title" class="font-display text-base font-bold text-slate-900">
                            Assign Instructors
                        </h3>
                        <p id="assign-form-subtitle" class="text-xs text-slate-500">
                            Select a course or combo and assign multiple teachers
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    id="close-assign-modal-btn"
                    class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-slate-500 transition hover:bg-slate-100 hover:text-slate-800"
                >
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <!-- Modal Body (Form) -->
            <form
                id="assign-instructors-form"
                action="{{ route('admin.course-instructors.store') }}"
                data-store-url="{{ route('admin.course-instructors.store') }}"
                method="POST"
                class="flex flex-1 flex-col overflow-hidden"
            >
                @csrf
                <input type="hidden" name="_method" id="assign-form-method" value="POST">

                <div class="flex-1 space-y-5 overflow-y-auto p-5 sm:p-6">
                    <!-- 1. Select Course / Combo Custom Dropdown -->
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-slate-700">
                            Select Course / Combo <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="hidden"
                            name="course_id"
                            id="assign_course_id"
                            value="{{ old('course_id') }}"
                            required
                        >

                        @php
                            $initialCourse = $courses->firstWhere('id', (int) old('course_id'));
                        @endphp

                        <div id="assign-course-dropdown" class="relative">
                            <button
                                id="assign-course-trigger"
                                type="button"
                                class="admin-input flex h-11 w-full items-center justify-between rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-left text-xs text-slate-800 transition focus:border-[#3b2670] focus:bg-white focus:outline-none sm:text-sm"
                            >
                                <span class="flex items-center gap-2 truncate">
                                    <span class="grid h-6 w-6 shrink-0 place-items-center rounded-md bg-[#f4f0ff] text-[#3b2670]">
                                        <i data-lucide="book-open" class="h-3.5 w-3.5"></i>
                                    </span>
                                    <span id="assign-course-label" class="truncate font-semibold">
                                        {{ $initialCourse ? $initialCourse->title : 'Choose Course or Combo...' }}
                                    </span>
                                </span>
                                <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-slate-400"></i>
                            </button>

                            <div
                                id="assign-course-menu"
                                class="absolute left-0 top-full z-30 mt-1.5 hidden w-full overflow-hidden rounded-xl border border-slate-200 bg-white py-1.5 shadow-xl"
                            >
                                <div class="border-b border-slate-100 px-2 pb-1.5 pt-1">
                                    <input
                                        type="text"
                                        id="assign-course-dropdown-search"
                                        placeholder="Search course, class or batch..."
                                        class="h-8 w-full rounded-lg border border-slate-200 bg-slate-50 px-2.5 text-xs text-slate-800 placeholder:text-slate-400 focus:border-[#3b2670] focus:bg-white focus:outline-none"
                                    >
                                </div>

                                <div class="max-h-56 space-y-0.5 overflow-y-auto px-1 pt-1">
                                    @forelse ($courses as $c)
                                        <div
                                            data-assign-course-option
                                            data-id="{{ $c->id }}"
                                            data-title="{{ $c->title }}"
                                            data-class="{{ $c->academicClass?->name ?? '—' }}"
                                            data-batch="{{ $c->batch?->name ?? '—' }}"
                                            data-type="{{ $c->isCombo() ? 'Combo' : 'Course' }}"
                                            data-mode="{{ ucfirst($c->delivery_mode ?? 'online') }}"
                                            data-thumb="{{ $c->thumbnailUrl() ?? '' }}"
                                            data-assigned-ids='@json($c->instructors->pluck('id')->values()->all())'
                                            data-search-text="{{ strtolower($c->title.' '.($c->academicClass?->name ?? '').' '.($c->batch?->name ?? '').' '.$c->type) }}"
                                            class="flex cursor-pointer items-center justify-between gap-2.5 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-[#f4f0ff] hover:text-[#3b2670]"
                                        >
                                            <div class="flex min-w-0 flex-1 items-center gap-2.5">
                                                <div class="grid h-8 w-12 shrink-0 place-items-center overflow-hidden rounded-md border border-slate-200 bg-[#f4f0ff] text-[#3b2670]">
                                                    @if ($c->thumbnailUrl())
                                                        <img src="{{ $c->thumbnailUrl() }}" alt="{{ $c->title }}" class="h-full w-full object-cover">
                                                    @else
                                                        <i data-lucide="book-open" class="h-3.5 w-3.5"></i>
                                                    @endif
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <div class="truncate">{{ $c->title }}</div>
                                                    <div class="mt-0.5 flex items-center gap-1.5 text-[10px] font-medium text-slate-400">
                                                        <span class="uppercase text-[#3b2670]">{{ $c->isCombo() ? 'Combo' : 'Course' }}</span>
                                                        <span>•</span>
                                                        <span>{{ $c->academicClass?->name ?? '—' }}</span>
                                                        @if ($c->batch)
                                                            <span>•</span>
                                                            <span>{{ $c->batch->name }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <i data-lucide="check" class="assign-course-check hidden h-3.5 w-3.5 shrink-0 text-[#3b2670]"></i>
                                        </div>
                                    @empty
                                        <div class="px-3 py-4 text-center text-xs text-slate-400">
                                            No active courses or combos found.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- Selected Course Preview Strip (Visible when a Course is chosen) -->
                        <div
                            id="assign-selected-course-preview"
                            class="mt-3 hidden items-center gap-3.5 rounded-xl border border-[#3b2670]/15 bg-[#f9f7ff] p-3"
                        >
                            <div class="grid h-12 w-20 shrink-0 place-items-center overflow-hidden rounded-lg border border-slate-200 bg-white text-[#3b2670]">
                                <img id="assign-preview-thumb" src="" alt="Course" class="hidden h-full w-full object-cover">
                                <i id="assign-preview-thumb-icon" data-lucide="book-open" class="h-5 w-5"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span id="assign-preview-type" class="rounded bg-[#3b2670] px-2 py-0.5 text-[10px] font-bold uppercase text-white">Course</span>
                                    <span id="assign-preview-mode" class="rounded bg-white px-2 py-0.5 text-[10px] font-bold uppercase text-[#3b2670] ring-1 ring-[#3b2670]/15">Online</span>
                                    <span id="assign-preview-class" class="rounded bg-white px-2 py-0.5 text-[11px] font-semibold text-slate-700 ring-1 ring-slate-200">Class</span>
                                    <span id="assign-preview-batch" class="rounded bg-white px-2 py-0.5 text-[11px] font-semibold text-slate-600 ring-1 ring-slate-200">Batch</span>
                                </div>
                                <div id="assign-preview-title" class="mt-1 truncate font-display text-sm font-bold text-slate-900">
                                    Course Title
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Multiple Instructors Selection -->
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <label class="block text-xs font-bold text-slate-700">
                                Select Instructors <span class="text-rose-500">*</span>
                            </label>
                            <span
                                id="assign-selected-count"
                                class="rounded-full bg-[#f4f0ff] px-2.5 py-0.5 text-[11px] font-bold text-[#3b2670]"
                            >
                                0 Selected
                            </span>
                        </div>

                        @if ($instructors->isNotEmpty())
                            <div class="relative mb-3">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <i data-lucide="search" class="h-3.5 w-3.5"></i>
                                </span>
                                <input
                                    type="search"
                                    id="assign-instructor-filter"
                                    placeholder="Filter instructors by name or subject..."
                                    autocomplete="off"
                                    class="admin-input h-9 w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-8 pr-3 text-xs text-slate-800 placeholder:text-slate-400 focus:bg-white"
                                >
                            </div>

                            <div id="assign-instructors-list" class="grid max-h-64 grid-cols-1 gap-2.5 overflow-y-auto pr-1 sm:grid-cols-2">
                                @php
                                    $oldInstructors = old('instructors', []);
                                @endphp
                                @foreach ($instructors as $inst)
                                    @php
                                        $instText = strtolower($inst->name.' '.($inst->designation ?? '').' '.$inst->subjects->pluck('name')->implode(' '));
                                    @endphp
                                    <label
                                        data-assign-instructor-item
                                        data-search-text="{{ $instText }}"
                                        class="flex cursor-pointer items-center justify-between gap-2.5 rounded-xl border border-slate-200/80 bg-slate-50/60 px-3 py-2.5 transition hover:border-[#3b2670]/40 hover:bg-[#f4f0ff]/40"
                                    >
                                        <span class="flex min-w-0 items-center gap-2.5">
                                            <span class="grid h-9 w-9 shrink-0 place-items-center overflow-hidden rounded-xl bg-[#f4f0ff] font-display text-xs font-bold text-[#3b2670]">
                                                @if ($inst->profileImageUrl())
                                                    <img src="{{ $inst->profileImageUrl() }}" alt="{{ $inst->name }}" class="h-full w-full object-cover">
                                                @else
                                                    {{ strtoupper(substr($inst->name, 0, 2)) }}
                                                @endif
                                            </span>
                                            <span class="min-w-0">
                                                <span class="block truncate text-xs font-bold text-slate-800">{{ $inst->name }}</span>
                                                <span class="block truncate text-[11px] text-slate-500">
                                                    {{ $inst->designation ?: 'Instructor' }}
                                                    @if ($inst->subjects->isNotEmpty())
                                                        • {{ $inst->subjects->pluck('name')->implode(', ') }}
                                                    @endif
                                                </span>
                                            </span>
                                        </span>

                                        <input
                                            type="checkbox"
                                            name="instructors[]"
                                            value="{{ $inst->id }}"
                                            data-assign-instructor-checkbox
                                            @checked(in_array($inst->id, $oldInstructors))
                                            class="h-4 w-4 shrink-0 rounded border-slate-300 text-[#3b2670] focus:ring-[#3b2670]"
                                        >
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/60 p-4 text-center">
                                <p class="text-xs text-slate-500">No active instructors found.</p>
                                <a
                                    href="{{ route('admin.instructors.create') }}"
                                    class="mt-2 inline-flex items-center gap-1 text-xs font-bold text-[#3b2670] hover:underline"
                                >
                                    <span>Add Instructor First</span>
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex shrink-0 items-center justify-end gap-2.5 border-t border-slate-100 bg-slate-50/50 px-5 py-3.5 sm:px-6">
                    <button
                        type="button"
                        id="assign-form-cancel"
                        class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-600 transition hover:bg-slate-50"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-[#3b2670] px-5 text-xs font-semibold text-white shadow-xs transition hover:bg-[#2d1b57] sm:text-sm"
                    >
                        <i data-lucide="check" class="h-4 w-4"></i>
                        <span id="assign-form-submit-text">Save Assignment</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
