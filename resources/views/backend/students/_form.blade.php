@php
    $isEdit = isset($student) && $student !== null;
    $selectedClassId = (int) old('class_id', $student?->class_id ?? 0);
    $selectedBatchId = (int) old('batch_id', $student?->batch_id ?? 0);
    $selectedGender = old('gender', $student?->gender ?? 'male');
    $selectedStatus = old('status', $student?->status?->value ?? 'active');
    $selectedCourses = collect(old('courses', []))->map(fn ($id) => (int) $id)->all();
@endphp

<div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
    <!-- Left Column: Personal, Academic & Enrollment -->
    <div class="space-y-6 lg:col-span-8">
        <!-- Card 1: Personal & Contact Information -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
            <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                    <i data-lucide="user-round" class="h-4 w-4"></i>
                </span>
                <div>
                    <h3 class="font-display text-sm font-bold text-slate-900">Personal &amp; Contact Information</h3>
                    <p class="text-xs text-slate-500">Aligned with student registration fields on the portal</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <!-- Full Name -->
                <div>
                    <label for="student_name" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Full Name <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="student_name"
                        type="text"
                        name="name"
                        value="{{ old('name', $student?->name) }}"
                        required
                        placeholder="e.g., Tasnim Mahi"
                        class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 text-sm text-slate-900 placeholder:text-slate-400"
                    >
                    @error('name')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label for="student_phone" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Phone Number <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="student_phone"
                        type="text"
                        name="phone"
                        value="{{ old('phone', $student?->phone) }}"
                        required
                        placeholder="e.g., 01711-000000"
                        class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 text-sm text-slate-900 placeholder:text-slate-400"
                    >
                    @error('phone')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Guardian Phone -->
                <div>
                    <label for="student_guardian_phone" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Guardian Phone
                    </label>
                    <input
                        id="student_guardian_phone"
                        type="text"
                        name="guardian_phone"
                        value="{{ old('guardian_phone', $student?->guardian_phone) }}"
                        placeholder="e.g., 01811-000000"
                        class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 text-sm text-slate-900 placeholder:text-slate-400"
                    >
                    @error('guardian_phone')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- WhatsApp -->
                <div>
                    <label for="student_whatsapp" class="mb-1.5 block text-xs font-bold text-slate-700">
                        WhatsApp Number
                    </label>
                    <input
                        id="student_whatsapp"
                        type="text"
                        name="whatsapp_number"
                        value="{{ old('whatsapp_number', $student?->whatsapp_number) }}"
                        placeholder="e.g., 01711-000000"
                        class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 text-sm text-slate-900 placeholder:text-slate-400"
                    >
                    @error('whatsapp_number')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="student_email" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Email Address
                    </label>
                    <input
                        id="student_email"
                        type="email"
                        name="email"
                        value="{{ old('email', $student?->email) }}"
                        placeholder="e.g., student@zihadacademy.com"
                        class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 text-sm text-slate-900 placeholder:text-slate-400"
                    >
                    @error('email')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date of Birth -->
                <div>
                    <label for="student_dob" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Date of Birth
                    </label>
                    <div class="relative">
                        <input
                            id="student_dob"
                            type="text"
                            name="date_of_birth"
                            data-flatpickr="date"
                            value="{{ old('date_of_birth', $student?->date_of_birth?->format('Y-m-d')) }}"
                            placeholder="Select date of birth"
                            class="admin-input h-11 w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50/50 pl-3.5 pr-10 text-sm text-slate-900 placeholder:text-slate-400"
                        >
                        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-[#3b2670]">
                            <i data-lucide="calendar" class="h-4 w-4"></i>
                        </span>
                    </div>
                    @error('date_of_birth')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Gender -->
                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-xs font-bold text-slate-700">
                        Gender <span class="text-rose-500">*</span>
                    </label>
                    <div class="grid grid-cols-3 gap-2.5">
                        @foreach (['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $genderKey => $genderLabel)
                            <label class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50/60 px-3 py-2.5 text-xs font-semibold text-slate-700 transition has-[:checked]:border-[#3b2670] has-[:checked]:bg-[#f4f0ff] has-[:checked]:text-[#3b2670]">
                                <input
                                    type="radio"
                                    name="gender"
                                    value="{{ $genderKey }}"
                                    {{ $selectedGender === $genderKey ? 'checked' : '' }}
                                    class="h-3.5 w-3.5 border-slate-300 text-[#3b2670] focus:ring-[#3b2670]"
                                >
                                <span>{{ $genderLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('gender')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Card 2: Academic Details & Address -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
            <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                    <i data-lucide="school" class="h-4 w-4"></i>
                </span>
                <div>
                    <h3 class="font-display text-sm font-bold text-slate-900">Academic Class, Batch &amp; Address</h3>
                    <p class="text-xs text-slate-500">Assign class and optional batch matching your academy structure</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <!-- Academic Class -->
                <div>
                    <label for="student_class_id" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Academic Class <span class="text-rose-500">*</span>
                    </label>
                    <select
                        id="student_class_id"
                        name="class_id"
                        required
                        class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 text-sm font-medium text-slate-800"
                    >
                        <option value="">Choose an Academic Class...</option>
                        @foreach ($classes as $classItem)
                            <option value="{{ $classItem->id }}" {{ $selectedClassId === $classItem->id ? 'selected' : '' }}>
                                {{ $classItem->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('class_id')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Batch -->
                <div>
                    <label for="student_batch_id" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Batch <span class="text-[11px] font-normal text-slate-400">(Optional)</span>
                    </label>
                    <select
                        id="student_batch_id"
                        name="batch_id"
                        class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 text-sm font-medium text-slate-800"
                    >
                        <option value="">No specific batch / Assign later</option>
                        @foreach ($batches as $batchItem)
                            <option value="{{ $batchItem->id }}" {{ $selectedBatchId === $batchItem->id ? 'selected' : '' }}>
                                {{ $batchItem->name }}@if ($batchItem->academicClass) ({{ $batchItem->academicClass->name }})@endif
                            </option>
                        @endforeach
                    </select>
                    @error('batch_id')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- School / College -->
                <div class="sm:col-span-2">
                    <label for="student_institution" class="mb-1.5 block text-xs font-bold text-slate-700">
                        School / College
                    </label>
                    <input
                        id="student_institution"
                        type="text"
                        name="institution"
                        value="{{ old('institution', $student?->institution) }}"
                        placeholder="e.g., Notre Dame College, Dhaka"
                        class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 text-sm text-slate-900 placeholder:text-slate-400"
                    >
                    @error('institution')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Address -->
                <div class="sm:col-span-2">
                    <label for="student_address" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Present Address
                    </label>
                    <textarea
                        id="student_address"
                        name="address"
                        rows="2"
                        placeholder="e.g., House 14, Road 07, Dhanmondi, Dhaka-1205"
                        class="admin-input w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400"
                    >{{ old('address', $student?->address) }}</textarea>
                    @error('address')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Card 3: Optional Direct Course / Combo Enrollment on Student Creation -->
        @if (! $isEdit)
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                            <i data-lucide="book-plus" class="h-4 w-4"></i>
                        </span>
                        <div>
                            <h3 class="font-display text-sm font-bold text-slate-900">Enroll Courses &amp; Combos (Optional)</h3>
                            <p class="text-xs text-slate-500">Directly book single courses or combo bundles and collect initial payment</p>
                        </div>
                    </div>

                    <span id="student-form-enroll-fee" class="rounded-full bg-[#f4f0ff] px-3 py-1 text-xs font-bold text-[#3b2670]">
                        Selected Fee: ৳0
                    </span>
                </div>

                @if ($courses->isNotEmpty())
                    <div class="mb-3 relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <i data-lucide="search" class="h-4 w-4"></i>
                        </span>
                        <input
                            id="student-form-course-search"
                            type="search"
                            placeholder="Filter courses or combos by title, class, batch..."
                            class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 pl-9 pr-3 text-xs text-slate-800 placeholder:text-slate-400"
                        >
                    </div>

                    <div class="max-h-60 space-y-2 overflow-y-auto pr-1">
                        @foreach ($courses as $courseItem)
                            <label
                                data-student-form-course-item
                                data-course-search="{{ strtolower(trim($courseItem->title . ' ' . ($courseItem->academicClass?->name ?? '') . ' ' . ($courseItem->batch?->name ?? '') . ' ' . ($courseItem->isCombo() ? 'combo' : 'course'))) }}"
                                class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-slate-50/60 p-3 transition hover:border-[#3b2670]/40 hover:bg-[#f4f0ff]/40 has-[:checked]:border-[#3b2670] has-[:checked]:bg-[#f4f0ff]/60"
                            >
                                <span class="flex min-w-0 items-center gap-2.5">
                                    <input
                                        type="checkbox"
                                        name="courses[]"
                                        value="{{ $courseItem->id }}"
                                        data-student-form-course-checkbox
                                        data-price="{{ $courseItem->effectivePrice() }}"
                                        {{ in_array($courseItem->id, $selectedCourses, true) ? 'checked' : '' }}
                                        class="h-4 w-4 shrink-0 rounded border-slate-300 text-[#3b2670] focus:ring-[#3b2670]"
                                    >
                                    @if ($courseItem->thumbnailUrl())
                                        <img
                                            src="{{ $courseItem->thumbnailUrl() }}"
                                            alt="{{ $courseItem->title }}"
                                            class="h-10 w-14 shrink-0 rounded-lg border border-slate-200 object-cover"
                                        >
                                    @else
                                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-[#f4f0ff] text-[#3b2670]">
                                            <i data-lucide="{{ $courseItem->isCombo() ? 'layers' : 'book-open' }}" class="h-4 w-4"></i>
                                        </span>
                                    @endif
                                    <span class="min-w-0">
                                        <span class="flex flex-wrap items-center gap-1.5">
                                            <span class="rounded bg-[#3b2670] px-1.5 py-0.5 text-[9px] font-bold uppercase text-white">
                                                {{ $courseItem->isCombo() ? 'Combo' : 'Course' }}
                                            </span>
                                            <span class="rounded px-1.5 py-0.5 text-[9px] font-bold {{ $courseItem->isMonthly() ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                                                {{ $courseItem->isMonthly() ? 'Monthly' : 'Full Package' }}
                                            </span>
                                            <span class="text-[10px] font-semibold text-slate-500">
                                                {{ $courseItem->academicClass?->name }} • {{ $courseItem->batch?->name }}
                                            </span>
                                        </span>
                                        <span class="mt-0.5 block truncate text-xs font-bold text-slate-800">{{ $courseItem->title }}</span>
                                    </span>
                                </span>
                                <span class="shrink-0 font-display text-xs font-bold text-[#3b2670]">
                                    ৳{{ number_format($courseItem->effectivePrice()) }}@if ($courseItem->isMonthly())<span class="text-[10px] font-semibold text-slate-500">/mo</span>@endif
                                </span>
                            </label>
                        @endforeach
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-3.5 border-t border-slate-100 pt-4 sm:grid-cols-3">
                        <div>
                            <label for="student_initial_paid" class="mb-1 block text-xs font-bold text-slate-700">
                                Initial Paid Amount (৳)
                            </label>
                            <input
                                id="student_initial_paid"
                                type="number"
                                name="initial_paid"
                                min="0"
                                value="{{ old('initial_paid', 0) }}"
                                class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 text-sm font-bold text-emerald-700"
                            >
                        </div>

                        <div>
                            <label for="student_payment_method" class="mb-1 block text-xs font-bold text-slate-700">
                                Payment Method
                            </label>
                            <select
                                id="student_payment_method"
                                name="payment_method"
                                class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 text-sm font-medium text-slate-800"
                            >
                                @foreach (['cash' => 'Cash', 'bkash' => 'bKash', 'nagad' => 'Nagad', 'rocket' => 'Rocket', 'bank' => 'Bank Transfer', 'online' => 'Online Gateway'] as $mKey => $mLabel)
                                    <option value="{{ $mKey }}" {{ old('payment_method', 'cash') === $mKey ? 'selected' : '' }}>
                                        {{ $mLabel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="student_payment_month" class="mb-1 block text-xs font-bold text-slate-700">
                                Payment Month
                            </label>
                            <div class="relative">
                                <input
                                    id="student_payment_month"
                                    type="text"
                                    name="payment_month"
                                    data-flatpickr="month"
                                    value="{{ old('payment_month', now()->format('F Y')) }}"
                                    placeholder="Select month &amp; year"
                                    readonly
                                    class="admin-input h-10 w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50/60 pl-3 pr-9 text-sm font-semibold text-slate-800"
                                >
                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-[#3b2670]">
                                    <i data-lucide="calendar" class="h-4 w-4"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                @else
                    <p class="rounded-xl border border-dashed border-slate-200 p-4 text-center text-xs text-slate-500">
                        No active courses or combos available right now. You can enroll this student later from the Students list or 360° profile page.
                    </p>
                @endif
            </div>
        @endif
    </div>

    <!-- Right Column: Profile Photo, Portal Login & Submit -->
    <div class="space-y-6 lg:col-span-4">
        <!-- Profile Photo Upload Card (Auto WebP via ImageUploadService) -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
            <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="font-display text-sm font-bold text-slate-900">Student Photo</h3>
                    <p class="text-[11px] text-slate-500">Auto-converted to crisp WebP format</p>
                </div>
                <span class="rounded bg-[#f4f0ff] px-2 py-0.5 text-[10px] font-bold text-[#3b2670]">Auto WebP</span>
            </div>

            <label for="class_image" class="group block cursor-pointer">
                <div class="relative flex aspect-square w-full flex-col items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 p-4 text-center transition group-hover:border-[#3b2670]/50 group-hover:bg-[#f4f0ff]/30">
                    <img
                        id="class-image-preview"
                        src="{{ $student?->profileImageUrl() ?? '' }}"
                        alt="Student photo preview"
                        class="{{ $student?->profileImageUrl() ? '' : 'hidden' }} h-full w-full rounded-xl object-cover"
                    >

                    <div id="class-image-placeholder" class="{{ $student?->profileImageUrl() ? 'hidden' : '' }} flex flex-col items-center">
                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-[#f4f0ff] text-[#3b2670]">
                            <i data-lucide="camera" class="h-6 w-6"></i>
                        </span>
                        <p class="mt-3 text-xs font-bold text-slate-700">Upload Student Photo</p>
                        <p class="mt-1 text-[11px] text-slate-400">JPG, PNG or WEBP up to 5MB</p>
                    </div>
                </div>
                <p id="class-image-label" class="mt-2 truncate text-center text-[11px] font-medium text-slate-500">
                    {{ $student?->profileImageUrl() ? 'Click to change current photo' : 'Click to upload image' }}
                </p>
            </label>

            <input id="class_image" type="file" name="profile_image" accept="image/*" class="sr-only">
            @error('profile_image')
                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Portal Credentials, Status & Submit Card -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
            <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-display text-sm font-bold text-slate-900">Portal Access &amp; Status</h3>
                <span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] font-bold text-[#3b2670]">
                    {{ $isEdit ? $student->student_code : 'Auto ID (#ZA-...)' }}
                </span>
            </div>

            <div class="space-y-4">
                <!-- Password -->
                <div>
                    <label for="student_password" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Portal Password
                        @if ($isEdit)
                            <span class="text-[11px] font-normal text-slate-400">(Leave blank to keep unchanged)</span>
                        @else
                            <span class="text-rose-500">*</span>
                        @endif
                    </label>
                    <div class="relative">
                        <input
                            id="student_password"
                            type="password"
                            name="password"
                            {{ $isEdit ? '' : 'required' }}
                            placeholder="{{ $isEdit ? 'Enter new password to reset' : 'Minimum 6 characters' }}"
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/50 pl-3.5 pr-10 text-sm text-slate-900 placeholder:text-slate-400"
                        >
                        <button
                            type="button"
                            data-toggle-password="student_password"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-[#3b2670]"
                            aria-label="Toggle password visibility"
                        >
                            <i data-lucide="eye" class="eye-open h-4 w-4"></i>
                            <i data-lucide="eye-off" class="eye-closed hidden h-4 w-4"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Account Status -->
                <div>
                    <label for="student_status" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Account Status <span class="text-rose-500">*</span>
                    </label>
                    <select
                        id="student_status"
                        name="status"
                        required
                        class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 text-sm font-medium text-slate-800"
                    >
                        <option value="active" {{ $selectedStatus === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $selectedStatus === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-2.5 border-t border-slate-100 pt-4">
                    <button
                        type="submit"
                        class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-[#3b2670] px-5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#2d1b57]"
                    >
                        <i data-lucide="check" class="h-4 w-4"></i>
                        <span>{{ $isEdit ? 'Update Student' : 'Save Student' }}</span>
                    </button>
                    <a
                        href="{{ $isEdit ? route('admin.students.show', $student) : route('admin.students.index') }}"
                        class="inline-flex h-10 w-full items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-600 transition hover:bg-slate-50"
                    >
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
