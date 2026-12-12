@extends('backend.master')

@section('title', 'Settings - Z Academy Admin')
@section('page_title', 'Platform Settings')

@section('content')
    <div class="mx-auto max-w-5xl space-y-6">
        <!-- Header Banner -->
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
            <div class="flex items-center gap-3.5">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-[#f4f0ff] text-[#3b2670]">
                    <i data-lucide="settings" class="h-5 w-5"></i>
                </span>
                <div>
                    <h2 class="font-display text-lg font-bold text-slate-900">General Platform Settings</h2>
                    <p class="text-xs text-slate-500">Configure site identity, logo, support contact details, and social media links</p>
                </div>
            </div>

            <a
                href="{{ route('home') }}"
                target="_blank"
                class="inline-flex h-9 items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3.5 text-xs font-semibold text-slate-700 transition hover:border-[#3b2670] hover:bg-[#f4f0ff] hover:text-[#3b2670]"
            >
                <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                <span>Preview Live Site</span>
            </a>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- 1. Brand & Identity -->
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
                <div class="border-b border-slate-100 pb-3.5">
                    <h3 class="font-display text-base font-bold text-slate-900">Site Identity &amp; Branding</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Displayed in browser title, header logo, metadata, and footer</p>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="site_name" class="mb-1.5 block text-xs font-bold text-slate-700">
                            Platform Name <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="site_name"
                            name="site_name"
                            type="text"
                            required
                            value="{{ old('site_name', $settings['site_name']) }}"
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                        >
                        @error('site_name')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="site_tagline" class="mb-1.5 block text-xs font-bold text-slate-700">
                            Site Tagline
                        </label>
                        <input
                            id="site_tagline"
                            name="site_tagline"
                            type="text"
                            value="{{ old('site_tagline', $settings['site_tagline']) }}"
                            placeholder="e.g., Modern Online Learning Platform"
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                        >
                        @error('site_tagline')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="site_description" class="mb-1.5 block text-xs font-bold text-slate-700">
                            Short About / Meta Description
                        </label>
                        <textarea
                            id="site_description"
                            name="site_description"
                            rows="3"
                            class="admin-input w-full rounded-xl border border-slate-200 bg-slate-50/60 p-3.5 text-sm text-slate-900"
                        >{{ old('site_description', $settings['site_description']) }}</textarea>
                        @error('site_description')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Site Logo Upload -->
                    <div>
                        <div class="mb-1.5 flex items-center justify-between">
                            <label for="site_logo" class="block text-xs font-bold text-slate-700">Website Logo</label>
                            <span class="text-[11px] font-medium text-slate-400">Auto WebP</span>
                        </div>

                        <label
                            for="site_logo"
                            class="group flex cursor-pointer items-center gap-3.5 rounded-xl border border-dashed border-slate-300 bg-slate-50/60 p-3 transition hover:border-[#3b2670] hover:bg-[#f4f0ff]/40"
                        >
                            <div class="grid h-14 w-28 shrink-0 place-items-center overflow-hidden rounded-lg border border-slate-200 bg-white px-2">
                                <img
                                    id="setting-logo-preview"
                                    src="{{ asset($settings['site_logo']) }}"
                                    alt="Site Logo"
                                    class="max-h-10 w-auto object-contain"
                                >
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-semibold text-slate-700 group-hover:text-[#3b2670]">
                                    Change Website Logo
                                </div>
                                <p class="mt-0.5 text-[11px] text-slate-400">PNG, JPG or WEBP up to 3MB</p>
                            </div>
                            <input id="site_logo" name="site_logo" type="file" accept="image/*" class="sr-only">
                        </label>
                        @error('site_logo')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Favicon Upload -->
                    <div>
                        <div class="mb-1.5 flex items-center justify-between">
                            <label for="site_favicon" class="block text-xs font-bold text-slate-700">Browser Favicon</label>
                            @if (! empty($settings['site_favicon']))
                                <label class="inline-flex cursor-pointer items-center gap-1.5 text-[11px] font-semibold text-rose-600">
                                    <input type="checkbox" name="remove_favicon" value="1" class="rounded border-slate-300 text-rose-600">
                                    <span>Remove</span>
                                </label>
                            @endif
                        </div>

                        <label
                            for="site_favicon"
                            class="group flex cursor-pointer items-center gap-3.5 rounded-xl border border-dashed border-slate-300 bg-slate-50/60 p-3 transition hover:border-[#3b2670] hover:bg-[#f4f0ff]/40"
                        >
                            <div class="grid h-14 w-14 shrink-0 place-items-center overflow-hidden rounded-lg border border-slate-200 bg-white">
                                <img
                                    id="setting-favicon-preview"
                                    src="{{ ! empty($settings['site_favicon']) ? asset($settings['site_favicon']) : '' }}"
                                    alt="Favicon"
                                    class="{{ ! empty($settings['site_favicon']) ? '' : 'hidden' }} h-9 w-9 object-contain"
                                >
                                <i
                                    id="setting-favicon-placeholder"
                                    data-lucide="sparkles"
                                    class="{{ ! empty($settings['site_favicon']) ? 'hidden' : '' }} h-5 w-5 text-slate-400 group-hover:text-[#3b2670]"
                                ></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-semibold text-slate-700 group-hover:text-[#3b2670]">
                                    Upload Site Icon
                                </div>
                                <p class="mt-0.5 text-[11px] text-slate-400">Square PNG or WEBP (e.g., 64×64)</p>
                            </div>
                            <input id="site_favicon" name="site_favicon" type="file" accept="image/*" class="sr-only">
                        </label>
                        @error('site_favicon')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- 2. Contact & Support Information -->
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
                <div class="border-b border-slate-100 pb-3.5">
                    <h3 class="font-display text-base font-bold text-slate-900">Contact &amp; Support Details</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Shown in the website footer and student support helplines</p>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="support_phone" class="mb-1.5 block text-xs font-bold text-slate-700">Helpline Phone</label>
                        <input
                            id="support_phone"
                            name="support_phone"
                            type="text"
                            value="{{ old('support_phone', $settings['support_phone']) }}"
                            placeholder="+880 1700-000000"
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                        >
                    </div>

                    <div>
                        <label for="support_hours" class="mb-1.5 block text-xs font-bold text-slate-700">Support Hours</label>
                        <input
                            id="support_hours"
                            name="support_hours"
                            type="text"
                            value="{{ old('support_hours', $settings['support_hours']) }}"
                            placeholder="10 AM – 10 PM"
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                        >
                    </div>

                    <div>
                        <label for="support_email" class="mb-1.5 block text-xs font-bold text-slate-700">Support Email</label>
                        <input
                            id="support_email"
                            name="support_email"
                            type="email"
                            value="{{ old('support_email', $settings['support_email']) }}"
                            placeholder="support@zihadacademy.com"
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                        >
                        @error('support_email')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="whatsapp_number" class="mb-1.5 block text-xs font-bold text-slate-700">WhatsApp Number</label>
                        <input
                            id="whatsapp_number"
                            name="whatsapp_number"
                            type="text"
                            value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}"
                            placeholder="+880 1700-000000"
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                        >
                    </div>

                    <div class="md:col-span-2">
                        <label for="office_address" class="mb-1.5 block text-xs font-bold text-slate-700">Campus / Office Address</label>
                        <input
                            id="office_address"
                            name="office_address"
                            type="text"
                            value="{{ old('office_address', $settings['office_address']) }}"
                            placeholder="House 14, Road 07, Dhanmondi, Dhaka-1205, Bangladesh"
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                        >
                    </div>
                </div>
            </div>

            <!-- 3. Social Media & Footer -->
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
                <div class="border-b border-slate-100 pb-3.5">
                    <h3 class="font-display text-base font-bold text-slate-900">Social Links &amp; Footer Copyright</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Connect official social media channels shown in the footer</p>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="facebook_url" class="mb-1.5 block text-xs font-bold text-slate-700">Facebook URL</label>
                        <input
                            id="facebook_url"
                            name="facebook_url"
                            type="url"
                            value="{{ old('facebook_url', $settings['facebook_url']) }}"
                            placeholder="https://facebook.com/zihadacademy"
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                        >
                        @error('facebook_url')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="youtube_url" class="mb-1.5 block text-xs font-bold text-slate-700">YouTube URL</label>
                        <input
                            id="youtube_url"
                            name="youtube_url"
                            type="url"
                            value="{{ old('youtube_url', $settings['youtube_url']) }}"
                            placeholder="https://youtube.com/@zihadacademy"
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                        >
                        @error('youtube_url')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="instagram_url" class="mb-1.5 block text-xs font-bold text-slate-700">Instagram URL</label>
                        <input
                            id="instagram_url"
                            name="instagram_url"
                            type="url"
                            value="{{ old('instagram_url', $settings['instagram_url']) }}"
                            placeholder="https://instagram.com/zihadacademy"
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                        >
                        @error('instagram_url')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="linkedin_url" class="mb-1.5 block text-xs font-bold text-slate-700">LinkedIn URL</label>
                        <input
                            id="linkedin_url"
                            name="linkedin_url"
                            type="url"
                            value="{{ old('linkedin_url', $settings['linkedin_url']) }}"
                            placeholder="https://linkedin.com/company/zihadacademy"
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                        >
                        @error('linkedin_url')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="footer_copyright" class="mb-1.5 block text-xs font-bold text-slate-700">Footer Copyright Text</label>
                        <input
                            id="footer_copyright"
                            name="footer_copyright"
                            type="text"
                            value="{{ old('footer_copyright', $settings['footer_copyright']) }}"
                            placeholder="Zihad Academy. All rights reserved."
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900"
                        >
                    </div>
                </div>
            </div>

            <!-- Save Action Bar -->
            <div class="flex items-center justify-end gap-3">
                <button
                    type="submit"
                    class="inline-flex h-11 items-center gap-2 rounded-xl bg-[#3b2670] px-6 text-sm font-semibold text-white shadow-xs transition hover:bg-[#2d1b57]"
                >
                    <i data-lucide="save" class="h-4 w-4"></i>
                    <span>Save Settings</span>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            function bindPreview(inputId, imgId, placeholderId) {
                const input = document.getElementById(inputId);
                const img = document.getElementById(imgId);
                const placeholder = placeholderId ? document.getElementById(placeholderId) : null;
                if (!input || !img) {
                    return;
                }
                input.addEventListener('change', function () {
                    const file = this.files && this.files[0];
                    if (!file) {
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        img.src = e.target.result;
                        img.classList.remove('hidden');
                        if (placeholder) {
                            placeholder.classList.add('hidden');
                        }
                    };
                    reader.readAsDataURL(file);
                });
            }

            bindPreview('site_logo', 'setting-logo-preview', null);
            bindPreview('site_favicon', 'setting-favicon-preview', 'setting-favicon-placeholder');
        })();
    </script>
@endpush
