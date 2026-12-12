@php
    $isEdit = isset($course) && $course !== null;
    $courseType = old('type', $isEdit ? ($course->type ?? 'single') : 'single');
    $deliveryMode = old('delivery_mode', $isEdit ? ($course->delivery_mode ?? 'online') : 'online');
    $billingType = old('billing_type', $isEdit ? ($course->billing_type ?? 'one_time') : 'one_time');
    $durationLabel = old('duration_label', $isEdit ? ($course->duration_label ?? '') : '');
    $selectedClassId = old('class_id', $isEdit ? $course->class_id : ($classes->first()->id ?? ''));
    $selectedBatchId = old('batch_id', $isEdit ? $course->batch_id : ($batches->first()->id ?? ''));

    $selectedClassObj = $classes->firstWhere('id', (int) $selectedClassId) ?? $classes->first();
    $selectedBatchObj = $batches->firstWhere('id', (int) $selectedBatchId) ?? $batches->first();

    $selectedSubjects = old(
        'subjects',
        $isEdit ? $course->subjects->pluck('id')->all() : []
    );

    $rawComboItems = old(
        'combo_items',
        $isEdit && is_array($course->combo_items) && count($course->combo_items) > 0
            ? $course->combo_items
            : ['', '']
    );
    $comboItems = is_array($rawComboItems) && count($rawComboItems) > 0 ? $rawComboItems : ['', ''];

    $regularPrice = old('regular_price', $isEdit ? $course->regular_price : '');
    $salePrice = old('sale_price', $isEdit ? $course->sale_price : '');
    $isFeatured = (bool) old('is_featured', $isEdit ? $course->is_featured : false);
    $sortOrder = old('sort_order', $isEdit ? ($course->sort_order ?? 0) : 0);
    $status = old('status', $isEdit ? ($course->status?->value ?? 'active') : 'active');
    $existingThumb = $isEdit ? $course->thumbnailUrl() : null;
@endphp

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    <style>
        .note-editor.note-frame {
            border: 1px solid #e2e8f0 !important;
            border-radius: 0.75rem !important;
            overflow: hidden;
            background-color: #ffffff;
        }
        .note-editor.note-frame:focus-within {
            border-color: #3b2670 !important;
            box-shadow: 0 0 0 3px rgba(59, 38, 112, 0.12);
        }
        .note-editor .note-toolbar {
            background-color: #f8fafc !important;
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 6px 8px !important;
        }
        .note-editor .note-btn {
            border-radius: 0.45rem !important;
            border-color: transparent !important;
            background-color: transparent !important;
            color: #334155 !important;
            font-size: 12px !important;
        }
        .note-editor .note-btn:hover,
        .note-editor .note-btn.active {
            background-color: #f4f0ff !important;
            color: #3b2670 !important;
        }
        .note-editor .note-editing-area .note-editable {
            background-color: #ffffff !important;
            font-family: 'Manrope', ui-sans-serif, system-ui, sans-serif !important;
            font-size: 14px !important;
            line-height: 1.65 !important;
            color: #0f172a !important;
            padding: 14px 16px !important;
        }
        .note-editor .note-statusbar {
            background-color: #f8fafc !important;
            border-top: 1px solid #f1f5f9 !important;
        }
    </style>
@endpush

<div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-12">
    <!-- ==================== LEFT 8 COLUMNS ==================== -->
    <div class="space-y-6 xl:col-span-8">
        <!-- Card 1: Type, Basic Info & Academic Mapping -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
            <!-- Type Switcher: Course vs Combo -->
            <input type="hidden" name="type" id="course_type_input" value="{{ $courseType }}">
            <div class="grid grid-cols-2 gap-3">
                <button
                    type="button"
                    data-select-course-type="single"
                    class="course-type-option flex items-center gap-3 rounded-xl border-2 px-4 py-3 text-left transition-all {{ $courseType === 'single' ? 'border-[#3b2670] bg-[#f4f0ff]/60' : 'border-slate-200 bg-slate-50/50 hover:border-[#3b2670]/40' }}"
                >
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg {{ $courseType === 'single' ? 'bg-[#3b2670] text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200' }}">
                        <i data-lucide="book-open" class="h-4 w-4"></i>
                    </span>
                    <div class="min-w-0">
                        <div class="font-display text-sm font-bold text-slate-900">Single Course</div>
                        <div class="text-[11px] text-slate-500">Class &amp; subject course</div>
                    </div>
                </button>

                <button
                    type="button"
                    data-select-course-type="combo"
                    class="course-type-option flex items-center gap-3 rounded-xl border-2 px-4 py-3 text-left transition-all {{ $courseType === 'combo' ? 'border-[#3b2670] bg-[#f4f0ff]/60' : 'border-slate-200 bg-slate-50/50 hover:border-[#3b2670]/40' }}"
                >
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg {{ $courseType === 'combo' ? 'bg-[#3b2670] text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200' }}">
                        <i data-lucide="layers" class="h-4 w-4"></i>
                    </span>
                    <div class="min-w-0">
                        <div class="font-display text-sm font-bold text-slate-900">Combo Pack</div>
                        <div class="text-[11px] text-slate-500">Bundle multiple courses</div>
                    </div>
                </button>
            </div>

            <!-- Form Fields -->
            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <!-- Course / Combo Title -->
                <div class="sm:col-span-2">
                    <label for="course_title_input" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Title <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="course_title_input"
                        name="title"
                        type="text"
                        value="{{ old('title', $isEdit ? $course->title : '') }}"
                        required
                        placeholder="e.g., Math Basic To Pro — Class 10"
                        class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm font-medium text-slate-900 placeholder:text-slate-400"
                    >
                </div>

                <div class="sm:col-span-2 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <!-- Academic Class Custom Dropdown -->
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-slate-700">
                            Assign Class <span class="text-rose-500">*</span>
                        </label>
                        <input type="hidden" name="class_id" id="course_class_id" value="{{ $selectedClassId }}" required>
                        <div id="course-class-dropdown" class="relative">
                            <button
                                id="course-class-trigger"
                                type="button"
                                class="admin-input flex h-11 w-full items-center justify-between rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-left text-sm text-slate-800 transition focus:border-[#3b2670] focus:bg-white focus:outline-none"
                            >
                                <span class="flex items-center gap-2 truncate">
                                    <span class="grid h-6 w-6 shrink-0 place-items-center rounded-md bg-[#f4f0ff] text-[#3b2670]">
                                        <i data-lucide="school" class="h-3.5 w-3.5"></i>
                                    </span>
                                    <span id="course-class-label" class="truncate font-semibold">
                                        {{ $selectedClassObj ? $selectedClassObj->name : 'Select Class...' }}
                                    </span>
                                </span>
                                <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-slate-400"></i>
                            </button>

                            <div
                                id="course-class-menu"
                                class="absolute left-0 top-full z-30 mt-1.5 hidden w-full overflow-hidden rounded-xl border border-slate-200 bg-white py-1.5 shadow-xl"
                            >
                                <div class="max-h-56 space-y-0.5 overflow-y-auto px-1">
                                    @forelse ($classes as $cls)
                                        <div
                                            data-course-class-option
                                            data-id="{{ $cls->id }}"
                                            data-name="{{ $cls->name }}"
                                            class="flex cursor-pointer items-center justify-between rounded-lg px-3 py-2 text-xs font-semibold transition hover:bg-[#f4f0ff] hover:text-[#3b2670] sm:text-sm {{ (int) $selectedClassId === (int) $cls->id ? 'bg-[#f4f0ff] text-[#3b2670]' : 'text-slate-700' }}"
                                        >
                                            <span class="truncate">{{ $cls->name }}</span>
                                            <i data-lucide="check" class="h-3.5 w-3.5 {{ (int) $selectedClassId === (int) $cls->id ? '' : 'hidden' }}"></i>
                                        </div>
                                    @empty
                                        <div class="px-3 py-2.5 text-center text-xs text-slate-400">
                                            No active classes found.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Target Batch Custom Dropdown -->
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-slate-700">
                            Assign Batch <span class="text-rose-500">*</span>
                        </label>
                        <input type="hidden" name="batch_id" id="course_batch_id" value="{{ $selectedBatchId }}" required>
                        <div id="course-batch-dropdown" class="relative">
                            <button
                                id="course-batch-trigger"
                                type="button"
                                class="admin-input flex h-11 w-full items-center justify-between rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-left text-sm text-slate-800 transition focus:border-[#3b2670] focus:bg-white focus:outline-none"
                            >
                                <span class="flex items-center gap-2 truncate">
                                    <span class="grid h-6 w-6 shrink-0 place-items-center rounded-md bg-[#f4f0ff] text-[#3b2670]">
                                        <i data-lucide="layers" class="h-3.5 w-3.5"></i>
                                    </span>
                                    <span id="course-batch-label" class="truncate font-semibold">
                                        {{ $selectedBatchObj ? $selectedBatchObj->name : 'Select Batch...' }}
                                    </span>
                                </span>
                                <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-slate-400"></i>
                            </button>

                            <div
                                id="course-batch-menu"
                                class="absolute left-0 top-full z-30 mt-1.5 hidden w-full overflow-hidden rounded-xl border border-slate-200 bg-white py-1.5 shadow-xl"
                            >
                                <div class="max-h-56 space-y-0.5 overflow-y-auto px-1">
                                    @forelse ($batches as $batch)
                                        <div
                                            data-course-batch-option
                                            data-id="{{ $batch->id }}"
                                            data-class-id="{{ $batch->class_id }}"
                                            data-name="{{ $batch->name }}"
                                            class="flex cursor-pointer items-center justify-between rounded-lg px-3 py-2 text-xs font-semibold transition hover:bg-[#f4f0ff] hover:text-[#3b2670] sm:text-sm {{ (int) $selectedBatchId === (int) $batch->id ? 'bg-[#f4f0ff] text-[#3b2670]' : 'text-slate-700' }}"
                                        >
                                            <span class="truncate">
                                                {{ $batch->name }}
                                                @if ($batch->academicClass)
                                                    <span class="text-[11px] font-normal text-slate-400">({{ $batch->academicClass->name }})</span>
                                                @endif
                                            </span>
                                            <i data-lucide="check" class="h-3.5 w-3.5 {{ (int) $selectedBatchId === (int) $batch->id ? '' : 'hidden' }}"></i>
                                        </div>
                                    @empty
                                        <div class="px-3 py-2.5 text-center text-xs text-slate-400">
                                            No active batches found.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Mode Custom Dropdown (Online / Offline) -->
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-slate-700">
                            Course Mode <span class="text-rose-500">*</span>
                        </label>
                        <input type="hidden" name="delivery_mode" id="course_delivery_mode" value="{{ $deliveryMode }}" required>
                        <div id="course-mode-dropdown" class="relative">
                            <button
                                id="course-mode-trigger"
                                type="button"
                                class="admin-input flex h-11 w-full items-center justify-between rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-left text-sm text-slate-800 transition focus:border-[#3b2670] focus:bg-white focus:outline-none"
                            >
                                <span class="flex items-center gap-2 truncate">
                                    <span class="grid h-6 w-6 shrink-0 place-items-center rounded-md bg-[#f4f0ff] text-[#3b2670]">
                                        <i data-lucide="{{ $deliveryMode === 'offline' ? 'building-2' : 'wifi' }}" id="course-mode-trigger-icon" class="h-3.5 w-3.5"></i>
                                    </span>
                                    <span id="course-mode-label" class="truncate font-semibold">
                                        {{ ucfirst($deliveryMode) }}
                                    </span>
                                </span>
                                <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-slate-400"></i>
                            </button>

                            <div
                                id="course-mode-menu"
                                class="absolute left-0 top-full z-30 mt-1.5 hidden w-full overflow-hidden rounded-xl border border-slate-200 bg-white py-1.5 shadow-xl"
                            >
                                <div class="space-y-0.5 px-1">
                                    <div
                                        data-course-mode-option
                                        data-value="online"
                                        data-label="Online"
                                        class="flex cursor-pointer items-center justify-between rounded-lg px-3 py-2 text-xs font-semibold transition hover:bg-[#f4f0ff] hover:text-[#3b2670] sm:text-sm {{ $deliveryMode === 'online' ? 'bg-[#f4f0ff] text-[#3b2670]' : 'text-slate-700' }}"
                                    >
                                        <span class="flex items-center gap-2">
                                            <i data-lucide="wifi" class="h-3.5 w-3.5"></i>
                                            <span>Online</span>
                                        </span>
                                        <i data-lucide="check" class="course-mode-check h-3.5 w-3.5 {{ $deliveryMode === 'online' ? '' : 'hidden' }}"></i>
                                    </div>
                                    <div
                                        data-course-mode-option
                                        data-value="offline"
                                        data-label="Offline"
                                        class="flex cursor-pointer items-center justify-between rounded-lg px-3 py-2 text-xs font-semibold transition hover:bg-[#f4f0ff] hover:text-[#3b2670] sm:text-sm {{ $deliveryMode === 'offline' ? 'bg-[#f4f0ff] text-[#3b2670]' : 'text-slate-700' }}"
                                    >
                                        <span class="flex items-center gap-2">
                                            <i data-lucide="building-2" class="h-3.5 w-3.5"></i>
                                            <span>Offline</span>
                                        </span>
                                        <i data-lucide="check" class="course-mode-check h-3.5 w-3.5 {{ $deliveryMode === 'offline' ? '' : 'hidden' }}"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Assign Subjects -->
                <div class="sm:col-span-2">
                    <div class="mb-2 flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-700">
                            Assign Subjects
                        </label>
                        <a href="{{ route('admin.subjects.index') }}" class="text-[11px] font-bold text-[#3b2670] hover:underline">+ Add Subject</a>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($subjects as $subject)
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:border-[#3b2670]/40 hover:bg-[#f4f0ff]/60">
                                <input
                                    type="checkbox"
                                    name="subjects[]"
                                    value="{{ $subject->id }}"
                                    data-subject-checkbox
                                    data-subject-name="{{ $subject->name }}"
                                    @checked(in_array($subject->id, $selectedSubjects))
                                    class="h-4 w-4 rounded border-slate-300 text-[#3b2670] focus:ring-[#3b2670]"
                                >
                                <span>{{ $subject->name }}</span>
                            </label>
                        @empty
                            <span class="text-xs text-slate-400">No active subjects found.</span>
                        @endforelse
                    </div>
                </div>

                <!-- Short Description -->
                <div class="sm:col-span-2">
                    <label for="short_description" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Short Description
                    </label>
                    <textarea
                        id="short_description"
                        name="short_description"
                        rows="2"
                        placeholder="Brief summary of the course or combo..."
                        class="admin-input w-full rounded-xl border border-slate-200 bg-slate-50/60 p-3.5 text-sm text-slate-900 placeholder:text-slate-400"
                    >{{ old('short_description', $isEdit ? $course->short_description : '') }}</textarea>
                </div>

                <!-- Full Description (Summernote Rich Text Editor) -->
                <div class="sm:col-span-2">
                    <label for="course_full_description" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Full Description
                    </label>
                    <textarea
                        id="course_full_description"
                        name="description"
                        rows="6"
                        placeholder="Write complete details, syllabus overview, and highlights..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/60 p-3.5 text-sm text-slate-900"
                    >{{ old('description', $isEdit ? $course->description : '') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Card 2: Combo Course Items Builder (Visible When Type === 'combo') -->
        <div
            id="combo-builder-card"
            class="{{ $courseType === 'combo' ? '' : 'hidden' }} rounded-2xl border border-[#3b2670]/25 bg-white p-5 shadow-xs sm:p-6"
        >
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#3b2670] text-white">
                        <i data-lucide="layers" class="h-4 w-4"></i>
                    </span>
                    <div>
                        <h2 class="font-display text-base font-bold text-slate-900">Combo Course Items</h2>
                        <p class="text-xs text-slate-500">Add courses manually or pick from your existing courses list</p>
                    </div>
                </div>

                <button
                    type="button"
                    id="add-combo-item-btn"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#3b2670] px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#2d1b57]"
                >
                    <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                    <span>Add Course</span>
                </button>
            </div>

            @if ($singleCourses->isNotEmpty())
                <div class="mt-4 rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5">
                    <div class="mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        Quick Add from Existing Courses
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($singleCourses as $sc)
                            <button
                                type="button"
                                data-quick-add-course="{{ $sc->title }}"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-[#3b2670]/40 hover:bg-[#f4f0ff] hover:text-[#3b2670]"
                            >
                                <i data-lucide="plus" class="h-3 w-3 text-[#3b2670]"></i>
                                <span>{{ $sc->title }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Repeatable Serialized Combo Item Rows -->
            <div id="combo-items-container" class="mt-4 space-y-2.5">
                @foreach ($comboItems as $idx => $itemTitle)
                    <div class="combo-item-row flex items-center gap-2.5">
                        <span class="combo-item-index grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#f4f0ff] font-mono text-xs font-bold text-[#3b2670]">
                            #{{ $idx + 1 }}
                        </span>
                        <input
                            type="text"
                            name="combo_items[]"
                            value="{{ $itemTitle }}"
                            placeholder="Type course name (e.g., Bangla Basic To Pro)"
                            class="admin-input combo-item-input h-10 flex-1 rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm font-medium text-slate-800 placeholder:text-slate-400"
                        >
                        <button
                            type="button"
                            class="remove-combo-item-btn grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-slate-200 text-slate-400 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600"
                            title="Remove course"
                        >
                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Card 3: Pricing & Billing Model -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i data-lucide="banknote" class="h-4 w-4"></i>
                    </span>
                    <div>
                        <h2 class="font-display text-base font-bold text-slate-900">Pricing &amp; Billing Model</h2>
                        <p class="text-xs text-slate-500">Choose One-Time full course fee or Monthly recurring coaching fee</p>
                    </div>
                </div>

                <span id="course-discount-pill" class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 ring-1 ring-emerald-200">
                    No Discount
                </span>
            </div>

            <!-- Billing Type Selector -->
            <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-slate-50/50 p-3.5 transition hover:border-[#3b2670]/40 has-[:checked]:border-[#3b2670] has-[:checked]:bg-[#f4f0ff]/60">
                    <input
                        type="radio"
                        name="billing_type"
                        value="one_time"
                        {{ $billingType === 'one_time' ? 'checked' : '' }}
                        class="mt-0.5 h-4 w-4 shrink-0 border-slate-300 text-[#3b2670] focus:ring-[#3b2670]"
                    >
                    <span>
                        <span class="block text-xs font-bold text-slate-900">One-Time / Full Course Package</span>
                        <span class="mt-0.5 block text-[11px] text-slate-500">Fixed price for entire course duration (supports partial due)</span>
                    </span>
                </label>

                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-slate-50/50 p-3.5 transition hover:border-[#3b2670]/40 has-[:checked]:border-[#3b2670] has-[:checked]:bg-[#f4f0ff]/60">
                    <input
                        type="radio"
                        name="billing_type"
                        value="monthly"
                        {{ $billingType === 'monthly' ? 'checked' : '' }}
                        class="mt-0.5 h-4 w-4 shrink-0 border-slate-300 text-[#3b2670] focus:ring-[#3b2670]"
                    >
                    <span>
                        <span class="block text-xs font-bold text-slate-900">Monthly / Recurring Tuition</span>
                        <span class="mt-0.5 block text-[11px] text-slate-500">Monthly coaching fee (৳/month) billed month by month</span>
                    </span>
                </label>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label for="course_regular_price" class="mb-1.5 block text-xs font-bold text-slate-700">
                        <span id="course-regular-price-label">{{ $billingType === 'monthly' ? 'Monthly Regular Fee (৳)' : 'Regular Price (৳)' }}</span> <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="course_regular_price"
                        name="regular_price"
                        type="number"
                        min="0"
                        required
                        value="{{ $regularPrice }}"
                        placeholder="e.g., 2500"
                        class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm font-semibold text-slate-900"
                    >
                </div>

                <div>
                    <label for="course_sale_price" class="mb-1.5 block text-xs font-bold text-slate-700">
                        <span id="course-sale-price-label">{{ $billingType === 'monthly' ? 'Monthly Offer Fee (৳)' : 'Offer / Sale Price (৳)' }}</span>
                    </label>
                    <input
                        id="course_sale_price"
                        name="sale_price"
                        type="number"
                        min="0"
                        value="{{ $salePrice }}"
                        placeholder="e.g., 1490 (Optional)"
                        class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm font-semibold text-[#3b2670]"
                    >
                </div>

                <div>
                    <label for="course_duration_label" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Course Duration
                    </label>
                    <input
                        id="course_duration_label"
                        name="duration_label"
                        type="text"
                        value="{{ $durationLabel }}"
                        placeholder="e.g., 6 Months / 1 Year"
                        class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900 placeholder:text-slate-400"
                    >
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== RIGHT 4 COLUMNS ==================== -->
    <div class="space-y-6 xl:sticky xl:top-24 xl:col-span-4">
        <!-- Card 1: Live Card Preview -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3.5">
                <h3 class="font-display text-sm font-bold text-slate-900">Card Preview</h3>
                <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700">Live</span>
            </div>

            <div class="mt-4 overflow-hidden rounded-2xl border border-[#3b2670]/15 bg-white shadow-sm">
                <div class="relative aspect-video w-full overflow-hidden bg-slate-100">
                    <img
                        id="live-preview-thumb"
                        src="{{ $existingThumb ?? '' }}"
                        alt="Course Preview"
                        class="{{ $existingThumb ? '' : 'hidden' }} h-full w-full object-cover"
                    >
                    <div
                        id="live-preview-thumb-placeholder"
                        class="{{ $existingThumb ? 'hidden' : 'flex' }} h-full w-full flex-col items-center justify-center bg-[#f4f0ff] text-[#3b2670]/50"
                    >
                        <i data-lucide="image" class="h-8 w-8"></i>
                        <span class="mt-1 text-[11px] font-semibold">16:9 Thumbnail</span>
                    </div>
                    <span id="live-preview-type-badge" class="absolute left-3 top-3 inline-flex items-center rounded-full bg-[#3b2670] px-2.5 py-0.5 text-[11px] font-semibold text-white">
                        {{ $courseType === 'combo' ? 'Combo' : 'Course' }}
                    </span>
                    <span id="live-preview-mode-badge" class="absolute right-3 top-3 inline-flex items-center rounded-full bg-white/95 px-2.5 py-0.5 text-[11px] font-bold uppercase text-[#3b2670] shadow-xs">
                        {{ ucfirst($deliveryMode) }}
                    </span>
                </div>

                <div class="p-4">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span id="live-preview-class-badge" class="rounded-md bg-[#f4f0ff] px-2 py-0.5 text-[11px] font-bold text-[#3b2670]">
                            {{ $selectedClassObj ? $selectedClassObj->name : 'Class' }}
                        </span>
                        <span id="live-preview-batch-badge" class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">
                            {{ $selectedBatchObj ? $selectedBatchObj->name : 'Batch' }}
                        </span>
                    </div>

                    <h4 id="live-preview-title" class="mt-2.5 line-clamp-2 font-display text-sm font-bold leading-snug text-slate-900">
                        {{ old('title', $isEdit ? $course->title : 'Course or Combo Title') }}
                    </h4>

                    <!-- Live Combo Items Mini Preview -->
                    <div id="live-preview-combo-box" class="{{ $courseType === 'combo' ? '' : 'hidden' }} mt-3 rounded-xl border border-[#3b2670]/10 bg-[#f9f7ff] p-3">
                        <div class="text-center text-xs font-semibold text-slate-700">Courses:</div>
                        <ul id="live-preview-combo-list" class="mt-2 space-y-1.5 text-center text-xs font-medium text-[#3b2670]"></ul>
                    </div>

                    <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-3">
                        <div class="flex items-baseline gap-1.5">
                            <span id="live-preview-sale-price" class="font-display text-base font-bold text-[#3b2670]">৳{{ number_format((int) ($salePrice !== '' && $salePrice !== null ? $salePrice : ($regularPrice ?: 0))) }}</span>
                            <span id="live-preview-billing-suffix" class="{{ $billingType === 'monthly' ? '' : 'hidden' }} text-[11px] font-bold text-slate-500">/mo</span>
                            <span id="live-preview-regular-price" class="text-xs text-slate-400 line-through">৳{{ number_format((int) ($regularPrice ?: 0)) }}</span>
                        </div>
                        <span id="live-preview-save-text" class="text-xs font-bold text-emerald-600"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Thumbnail Upload -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <div class="flex items-center gap-2.5 border-b border-slate-100 pb-3.5">
                <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                    <i data-lucide="image" class="h-4 w-4"></i>
                </span>
                <div>
                    <h3 class="font-display text-sm font-bold text-slate-900">Thumbnail Image</h3>
                    <p class="text-[11px] text-slate-500">16:9 ratio • Auto WebP</p>
                </div>
            </div>

            <div class="mt-4">
                <label
                    for="course_thumbnail_input"
                    class="group flex cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50/60 p-4 text-center transition hover:border-[#3b2670] hover:bg-[#f4f0ff]/40"
                >
                    <div class="grid h-10 w-10 place-items-center rounded-xl bg-white text-slate-500 shadow-sm ring-1 ring-slate-200 transition group-hover:text-[#3b2670]">
                        <i data-lucide="upload-cloud" class="h-5 w-5"></i>
                    </div>
                    <span id="course-thumb-filename" class="mt-2 text-xs font-semibold text-slate-700 group-hover:text-[#3b2670]">
                        {{ $existingThumb ? 'Change thumbnail image' : 'Click to upload thumbnail' }}
                    </span>
                    <span class="mt-0.5 text-[11px] text-slate-400">PNG, JPG or WEBP</span>
                    <input
                        id="course_thumbnail_input"
                        name="thumbnail"
                        type="file"
                        accept="image/*"
                        class="sr-only"
                    >
                </label>
            </div>
        </div>

        <!-- Card 3: Order, Featured & Publish -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <div class="space-y-4">
                <!-- Featured Toggle -->
                <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-3.5 transition hover:border-[#3b2670]/30">
                    <label class="flex cursor-pointer items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-amber-50 text-amber-600 ring-1 ring-amber-200/70">
                                <svg class="h-4 w-4 fill-amber-500 text-amber-500" viewBox="0 0 24 24">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                </svg>
                            </span>
                            <div>
                                <div class="text-xs font-bold text-slate-800">Featured</div>
                                <p class="text-[11px] text-slate-500">Show on homepage</p>
                            </div>
                        </div>
                        <input
                            type="checkbox"
                            name="is_featured"
                            value="1"
                            @checked($isFeatured)
                            class="h-4 w-4 rounded border-slate-300 text-[#3b2670] focus:ring-[#3b2670]"
                        >
                    </label>
                </div>

                <!-- Sort Order -->
                <div>
                    <label for="course_sort_order" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Sort Order <span class="font-normal text-slate-400">(Lower appears first)</span>
                    </label>
                    <input
                        id="course_sort_order"
                        name="sort_order"
                        type="number"
                        min="0"
                        value="{{ $sortOrder }}"
                        class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm font-medium text-slate-800"
                    >
                </div>

                <!-- Status -->
                <div>
                    <label for="course_status" class="mb-1.5 block text-xs font-bold text-slate-700">Status</label>
                    <select
                        id="course_status"
                        name="status"
                        class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm font-medium text-slate-800"
                    >
                        <option value="active" @selected($status === 'active')>Active</option>
                        <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                    </select>
                </div>

                <!-- Submit Buttons -->
                <div class="flex flex-col gap-2.5 pt-2">
                    <button
                        type="submit"
                        class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-[#3b2670] px-5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#2d1b57]"
                    >
                        <i data-lucide="check" class="h-4 w-4"></i>
                        <span>{{ $isEdit ? 'Update' : 'Save' }}</span>
                    </button>

                    <a
                        href="{{ route('admin.courses.index') }}"
                        class="inline-flex h-10 w-full items-center justify-center rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-600 transition hover:bg-slate-50"
                    >
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
    <script>
        $(function () {
            if ($('#course_full_description').length) {
                $('#course_full_description').summernote({
                    placeholder: 'Write complete details, syllabus overview, and highlights...',
                    height: 220,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'clear']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link']],
                        ['view', ['codeview']]
                    ]
                });
            }
        });
    </script>
@endpush
