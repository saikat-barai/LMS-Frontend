@extends('backend.master')

@section('title', 'Admin Profile - Z Academy Admin')
@section('page_title', 'My Profile')

@section('content')
    <div class="mx-auto max-w-5xl space-y-6">
        <!-- Profile Overview Hero Card -->
        <div class="relative overflow-hidden rounded-2xl border border-slate-200/80 bg-gradient-to-r from-[#1a1340] via-[#2a1c58] to-[#3b2670] p-6 text-white shadow-sm sm:p-7">
            <div class="pointer-events-none absolute -right-12 -top-12 h-44 w-44 rounded-full bg-purple-400/15 blur-2xl"></div>

            <div class="relative flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="relative h-16 w-16 shrink-0 overflow-hidden rounded-2xl border-2 border-white/25 bg-white/10 shadow-md sm:h-20 sm:w-20">
                        <img
                            id="admin-header-avatar-preview"
                            src="{{ $admin->profileImageUrl() ?: asset('assets/frontend/images/instructor-niaz.jpg') }}"
                            alt="{{ $admin->name }}"
                            class="h-full w-full object-cover"
                        >
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-display text-xl font-bold tracking-tight sm:text-2xl">{{ $admin->name }}</h2>
                            <span class="rounded-full border border-purple-300/30 bg-purple-400/20 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-purple-100">
                                {{ $admin->roleLabel() }}
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-purple-200/90 sm:text-sm">
                            {{ $admin->designation ?: 'Administrator' }} • {{ $admin->phone }}
                        </p>
                    </div>
                </div>

                <a
                    href="{{ route('admin.settings.index') }}"
                    class="inline-flex h-9 items-center gap-1.5 rounded-xl border border-white/20 bg-white/10 px-3.5 text-xs font-semibold text-white transition hover:bg-white/20"
                >
                    <i data-lucide="settings" class="h-3.5 w-3.5"></i>
                    <span>Platform Settings</span>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            <!-- Left: Personal Details Update Form (7 Cols) -->
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6 lg:col-span-7">
                <div class="border-b border-slate-100 pb-3.5">
                    <h3 class="font-display text-base font-bold text-slate-900">Personal Information</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Update your display name, contact information, and profile picture</p>
                </div>

                <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <!-- Avatar Upload -->
                    <div>
                        <div class="mb-1.5 flex items-center justify-between">
                            <label for="admin_profile_image" class="block text-xs font-bold text-slate-700">Profile Photo</label>
                            <span class="text-[11px] font-medium text-slate-400">Auto WebP</span>
                        </div>

                        <label
                            for="admin_profile_image"
                            class="group flex cursor-pointer items-center gap-3.5 rounded-xl border border-dashed border-slate-300 bg-slate-50/60 p-3 transition hover:border-[#3b2670] hover:bg-[#f4f0ff]/40"
                        >
                            <div class="h-14 w-14 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-white">
                                <img
                                    id="admin-form-avatar-preview"
                                    src="{{ $admin->profileImageUrl() ?: asset('assets/frontend/images/instructor-niaz.jpg') }}"
                                    alt="{{ $admin->name }}"
                                    class="h-full w-full object-cover"
                                >
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-semibold text-slate-700 group-hover:text-[#3b2670]">
                                    Upload New Photo
                                </div>
                                <p class="mt-0.5 text-[11px] text-slate-400">PNG, JPG or WEBP up to 3MB</p>
                            </div>
                            <input id="admin_profile_image" name="profile_image" type="file" accept="image/*" class="sr-only">
                        </label>
                        @error('profile_image')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="profile_name" class="mb-1.5 block text-xs font-bold text-slate-700">
                                Full Name <span class="text-rose-500">*</span>
                            </label>
                            <input
                                id="profile_name"
                                name="name"
                                type="text"
                                required
                                value="{{ old('name', $admin->name) }}"
                                class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                            >
                            @error('name')
                                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="profile_phone" class="mb-1.5 block text-xs font-bold text-slate-700">
                                Phone Number <span class="text-rose-500">*</span>
                            </label>
                            <input
                                id="profile_phone"
                                name="phone"
                                type="text"
                                required
                                value="{{ old('phone', $admin->phone) }}"
                                class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                            >
                            @error('phone')
                                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="profile_email" class="mb-1.5 block text-xs font-bold text-slate-700">Email Address</label>
                            <input
                                id="profile_email"
                                name="email"
                                type="email"
                                value="{{ old('email', $admin->email) }}"
                                class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                            >
                            @error('email')
                                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="profile_whatsapp" class="mb-1.5 block text-xs font-bold text-slate-700">WhatsApp Number</label>
                            <input
                                id="profile_whatsapp"
                                name="whatsapp_number"
                                type="text"
                                value="{{ old('whatsapp_number', $admin->whatsapp_number) }}"
                                class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                            >
                        </div>

                        <div>
                            <label for="profile_designation" class="mb-1.5 block text-xs font-bold text-slate-700">Designation</label>
                            <input
                                id="profile_designation"
                                name="designation"
                                type="text"
                                value="{{ old('designation', $admin->designation) }}"
                                placeholder="e.g., Founder & Academic Director"
                                class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                            >
                        </div>

                        <div>
                            <label for="profile_address" class="mb-1.5 block text-xs font-bold text-slate-700">Address</label>
                            <input
                                id="profile_address"
                                name="address"
                                type="text"
                                value="{{ old('address', $admin->address) }}"
                                class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="profile_bio" class="mb-1.5 block text-xs font-bold text-slate-700">Short Bio</label>
                        <textarea
                            id="profile_bio"
                            name="bio"
                            rows="3"
                            class="admin-input w-full rounded-xl border border-slate-200 bg-slate-50/60 p-3.5 text-sm text-slate-900"
                        >{{ old('bio', $admin->bio) }}</textarea>
                        @error('bio')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            class="inline-flex h-11 items-center gap-2 rounded-xl bg-[#3b2670] px-6 text-sm font-semibold text-white shadow-xs transition hover:bg-[#2d1b57]"
                        >
                            <i data-lucide="check" class="h-4 w-4"></i>
                            <span>Update Profile</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right: Security & Password Update Card (5 Cols) -->
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6 lg:col-span-5">
                <div class="border-b border-slate-100 pb-3.5">
                    <h3 class="font-display text-base font-bold text-slate-900">Change Password</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Keep your admin account secure with a strong password</p>
                </div>

                <form action="{{ route('admin.profile.password') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="mb-1.5 block text-xs font-bold text-slate-700">
                            Current Password <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="current_password"
                            name="current_password"
                            type="password"
                            required
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                        >
                        @error('current_password')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_password" class="mb-1.5 block text-xs font-bold text-slate-700">
                            New Password <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="new_password"
                            name="password"
                            type="password"
                            required
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                        >
                        @error('password')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_password_confirmation" class="mb-1.5 block text-xs font-bold text-slate-700">
                            Confirm New Password <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="new_password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                        >
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 text-sm font-semibold text-white shadow-xs transition hover:bg-slate-800"
                        >
                            <i data-lucide="key-round" class="h-4 w-4"></i>
                            <span>Update Password</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const input = document.getElementById('admin_profile_image');
            const headerImg = document.getElementById('admin-header-avatar-preview');
            const formImg = document.getElementById('admin-form-avatar-preview');
            if (!input) {
                return;
            }
            input.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) {
                    return;
                }
                const reader = new FileReader();
                reader.onload = function (e) {
                    if (headerImg) {
                        headerImg.src = e.target.result;
                    }
                    if (formImg) {
                        formImg.src = e.target.result;
                    }
                };
                reader.readAsDataURL(file);
            });
        })();
    </script>
@endpush
