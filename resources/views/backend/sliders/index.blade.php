@extends('backend.master')

@section('title', 'Hero Sliders - Z Academy Admin')
@section('page_title', 'Hero Sliders')

@section('content')
    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-12">
        <!-- Left Column: Hero Sliders List (8 Cols) -->
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs xl:col-span-8">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                        <i data-lucide="images" class="h-4 w-4"></i>
                    </span>
                    <div>
                        <h2 class="font-display text-base font-bold text-slate-900">Homepage Hero Sliders</h2>
                        <p class="text-xs text-slate-500">Manage coverflow banner slides shown on the home page</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                        {{ $activeCount }} Active
                    </span>
                    <span class="rounded-full bg-[#f4f0ff] px-3 py-1 text-xs font-bold text-[#3b2670]">
                        {{ $totalCount }} Total
                    </span>
                </div>
            </div>

            <!-- Filter Strip -->
            <form action="{{ route('admin.sliders.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5 border-b border-slate-100 bg-slate-50/50 px-5 py-3 sm:px-6">
                <div class="relative min-w-[200px] flex-1">
                    <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search slider title or link..."
                        class="admin-input h-9 w-full rounded-xl border border-slate-200 bg-white pl-9 pr-3 text-xs text-slate-800 placeholder:text-slate-400"
                    >
                </div>

                <select
                    name="status"
                    class="admin-input h-9 rounded-xl border border-slate-200 bg-white pl-3.5 pr-9 text-xs font-semibold text-slate-700"
                >
                    <option value="all" @selected($statusFilter === 'all')>All Status</option>
                    <option value="active" @selected($statusFilter === 'active')>Active</option>
                    <option value="inactive" @selected($statusFilter === 'inactive')>Inactive</option>
                </select>

                <button
                    type="submit"
                    class="inline-flex h-9 shrink-0 items-center gap-1.5 whitespace-nowrap rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white transition hover:bg-[#2d1b57]"
                >
                    <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                    Filter
                </button>

                @if ($search !== '' || $statusFilter !== 'all')
                    <a
                        href="{{ route('admin.sliders.index') }}"
                        class="inline-flex h-9 shrink-0 items-center whitespace-nowrap rounded-xl border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-600 transition hover:bg-slate-50"
                    >
                        Reset
                    </a>
                @endif
            </form>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/60 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5 sm:px-6">Banner &amp; Title</th>
                            <th class="w-24 px-4 py-3.5 text-center">Order</th>
                            <th class="w-32 px-4 py-3.5">Status</th>
                            <th class="w-36 px-5 py-3.5 text-right sm:px-6">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($sliders as $item)
                            <tr class="admin-table-row transition-colors">
                                <!-- Thumbnail + Title + Optional Link -->
                                <td class="px-5 py-3.5 sm:px-6">
                                    <div class="flex items-center gap-3.5">
                                        <div class="h-14 w-24 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                                            <img
                                                src="{{ $item->imageUrl() }}"
                                                alt="{{ $item->title }}"
                                                class="h-full w-full object-cover"
                                            >
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-display text-sm font-bold text-slate-900 truncate max-w-[260px]">
                                                {{ $item->title }}
                                            </div>
                                            @if ($item->url)
                                                <a
                                                    href="{{ $item->url }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="mt-0.5 inline-flex items-center gap-1 text-xs font-medium text-[#3b2670] hover:underline truncate max-w-[260px]"
                                                >
                                                    <i data-lucide="link-2" class="h-3 w-3 shrink-0"></i>
                                                    <span class="truncate">{{ $item->url }}</span>
                                                </a>
                                            @else
                                                <div class="mt-0.5 text-xs text-slate-400">No click URL attached</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Sort Order -->
                                <td class="px-4 py-3.5 text-center">
                                    <span class="inline-flex items-center justify-center rounded-md bg-slate-100 px-2.5 py-0.5 font-mono text-xs font-semibold text-slate-700">
                                        {{ $item->sort_order ?? 0 }}
                                    </span>
                                </td>

                                <!-- Status Quick Toggle -->
                                <td class="px-4 py-3.5">
                                    <form action="{{ route('admin.sliders.status', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input
                                            type="hidden"
                                            name="status"
                                            value="{{ $item->status === \App\Enums\ClassStatus::Active ? 'inactive' : 'active' }}"
                                        >
                                        <button
                                            type="submit"
                                            title="Click to toggle status"
                                            class="cursor-pointer transition hover:opacity-85"
                                        >
                                            @if ($item->status === \App\Enums\ClassStatus::Active)
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                    Active
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600 ring-1 ring-slate-200/80">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                                    Inactive
                                                </span>
                                            @endif
                                        </button>
                                    </form>
                                </td>

                                <!-- Actions -->
                                <td class="px-5 py-3.5 text-right sm:px-6">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <button
                                            type="button"
                                            title="Edit Slider"
                                            data-edit-slider
                                            data-update-url="{{ route('admin.sliders.update', $item) }}"
                                            data-title="{{ $item->title }}"
                                            data-url="{{ $item->url ?? '' }}"
                                            data-sort-order="{{ $item->sort_order ?? 0 }}"
                                            data-status="{{ $item->status->value }}"
                                            data-image-url="{{ $item->imageUrl() }}"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-[#3b2670]/40 hover:bg-[#f4f0ff] hover:text-[#3b2670]"
                                        >
                                            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                        </button>

                                        <form
                                            action="{{ route('admin.sliders.destroy', $item) }}"
                                            method="POST"
                                            data-delete-confirm="Delete slider '{{ $item->title }}'?"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                title="Delete Slider"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-rose-200/80 bg-rose-50/70 text-rose-600 transition hover:bg-rose-100"
                                            >
                                                <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <div class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-[#f4f0ff] text-[#3b2670]">
                                        <i data-lucide="images" class="h-6 w-6"></i>
                                    </div>
                                    <p class="mt-3 font-display text-sm font-bold text-slate-800">No hero sliders found</p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        Upload your first banner using the form on the right to display dynamic slides on the home page.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($sliders->hasPages())
                <div class="border-t border-slate-100 px-5 py-3.5 sm:px-6">
                    {{ $sliders->links() }}
                </div>
            @endif
        </div>

        <!-- Right Column: Add / Edit Slider Form (4 Cols) -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6 xl:col-span-4 xl:sticky xl:top-24">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                        <i id="slider-form-icon" data-lucide="plus-circle" class="h-4 w-4"></i>
                    </span>
                    <div>
                        <h3 id="slider-form-heading" class="font-display text-base font-bold text-slate-900">
                            Add Hero Slider
                        </h3>
                        <p id="slider-form-subheading" class="text-xs text-slate-500">
                            Upload a wide banner image (recommended 16:9)
                        </p>
                    </div>
                </div>

                <button
                    id="slider-form-cancel"
                    type="button"
                    class="hidden rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-600 transition hover:bg-slate-100"
                >
                    Cancel
                </button>
            </div>

            <form
                id="slider-quick-form"
                action="{{ route('admin.sliders.store') }}"
                data-store-url="{{ route('admin.sliders.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="mt-5 space-y-4"
            >
                @csrf
                <input type="hidden" name="_method" id="slider-form-method" value="POST">

                <!-- 1. Title -->
                <div>
                    <label for="slider_title" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Slider Title <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="slider_title"
                        name="title"
                        type="text"
                        value="{{ old('title') }}"
                        required
                        placeholder="e.g., HSC 28 Physics & Math Full Course"
                        class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900 placeholder:text-slate-400"
                    >
                </div>

                <!-- 2. Banner Image -->
                <div>
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="slider_image" class="block text-xs font-bold text-slate-700">
                            Banner Image <span id="slider-image-required" class="text-rose-500">*</span>
                        </label>
                        <span class="text-[11px] font-medium text-slate-400">Auto WebP</span>
                    </div>

                    <label
                        for="slider_image"
                        class="group relative flex cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50/60 p-3 text-center transition hover:border-[#3b2670] hover:bg-[#f4f0ff]/40"
                    >
                        <div class="relative aspect-[16/9] w-full overflow-hidden rounded-lg border border-slate-200 bg-white">
                            <img
                                id="slider-image-preview"
                                src=""
                                alt="Slider Preview"
                                class="hidden h-full w-full object-cover"
                            >
                            <div id="slider-image-placeholder" class="flex h-full w-full flex-col items-center justify-center gap-1.5 text-slate-400">
                                <i data-lucide="image-plus" class="h-6 w-6 transition group-hover:text-[#3b2670]"></i>
                                <span id="slider-image-label" class="text-xs font-semibold text-slate-600 group-hover:text-[#3b2670]">
                                    Click to upload banner image
                                </span>
                                <span class="text-[11px] text-slate-400">JPG, PNG or WEBP up to 5MB</span>
                            </div>
                        </div>

                        <input
                            id="slider_image"
                            name="image"
                            type="file"
                            accept="image/*"
                            required
                            class="sr-only"
                        >
                    </label>
                </div>

                <!-- 3. Optional Click URL -->
                <div>
                    <label for="slider_url" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Target Link URL <span class="text-[11px] font-normal text-slate-400">(Optional)</span>
                    </label>
                    <input
                        id="slider_url"
                        name="url"
                        type="text"
                        value="{{ old('url') }}"
                        placeholder="https://... or /courses"
                        class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900 placeholder:text-slate-400"
                    >
                    <p class="mt-1 text-[11px] text-slate-400">Clicking the banner opens this link if provided.</p>
                </div>

                <!-- 4. Sort Order & Status -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="slider_sort_order" class="mb-1.5 block text-xs font-bold text-slate-700">
                            Sort Order
                        </label>
                        <input
                            id="slider_sort_order"
                            name="sort_order"
                            type="number"
                            min="0"
                            value="{{ old('sort_order', 0) }}"
                            placeholder="0"
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900 placeholder:text-slate-400"
                        >
                    </div>

                    <div>
                        <label for="slider_status" class="mb-1.5 block text-xs font-bold text-slate-700">
                            Status <span class="text-rose-500">*</span>
                        </label>
                        <select
                            id="slider_status"
                            name="status"
                            class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 pl-3.5 pr-9 text-sm font-medium text-slate-800"
                        >
                            <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                            <option value="inactive" @selected(old('status') === 'inactive')>Inactive</option>
                        </select>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button
                        id="slider-form-submit"
                        type="submit"
                        class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-[#3b2670] px-5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#2d1b57]"
                    >
                        <i data-lucide="check" class="h-4 w-4"></i>
                        <span id="slider-form-submit-text">Save Slider</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const form = document.getElementById('slider-quick-form');
            const methodInput = document.getElementById('slider-form-method');
            const heading = document.getElementById('slider-form-heading');
            const subheading = document.getElementById('slider-form-subheading');
            const submitText = document.getElementById('slider-form-submit-text');
            const cancelBtn = document.getElementById('slider-form-cancel');

            const titleInput = document.getElementById('slider_title');
            const urlInput = document.getElementById('slider_url');
            const sortInput = document.getElementById('slider_sort_order');
            const statusSelect = document.getElementById('slider_status');
            const imageInput = document.getElementById('slider_image');
            const imageRequiredBadge = document.getElementById('slider-image-required');
            const previewImg = document.getElementById('slider-image-preview');
            const placeholderBox = document.getElementById('slider-image-placeholder');

            function showPreview(src) {
                if (src) {
                    previewImg.src = src;
                    previewImg.classList.remove('hidden');
                    placeholderBox.classList.add('hidden');
                } else {
                    previewImg.src = '';
                    previewImg.classList.add('hidden');
                    placeholderBox.classList.remove('hidden');
                }
            }

            function resetForm() {
                form.action = form.dataset.storeUrl;
                methodInput.value = 'POST';
                heading.textContent = 'Add Hero Slider';
                subheading.textContent = 'Upload a wide banner image (recommended 16:9)';
                submitText.textContent = 'Save Slider';
                cancelBtn.classList.add('hidden');

                titleInput.value = '';
                urlInput.value = '';
                sortInput.value = '0';
                statusSelect.value = 'active';
                imageInput.value = '';
                imageInput.required = true;
                imageRequiredBadge.classList.remove('hidden');
                showPreview('');
            }

            if (imageInput) {
                imageInput.addEventListener('change', function () {
                    const file = this.files && this.files[0];
                    if (!file) {
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        showPreview(e.target.result);
                    };
                    reader.readAsDataURL(file);
                });
            }

            document.querySelectorAll('[data-edit-slider]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    form.action = btn.dataset.updateUrl;
                    methodInput.value = 'PUT';
                    heading.textContent = 'Edit Hero Slider';
                    subheading.textContent = 'Update slide details or replace banner image';
                    submitText.textContent = 'Update Slider';
                    cancelBtn.classList.remove('hidden');

                    titleInput.value = btn.dataset.title || '';
                    urlInput.value = btn.dataset.url || '';
                    sortInput.value = btn.dataset.sortOrder || '0';
                    statusSelect.value = btn.dataset.status || 'active';
                    imageInput.value = '';
                    imageInput.required = false;
                    imageRequiredBadge.classList.add('hidden');
                    showPreview(btn.dataset.imageUrl || '');

                    form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                });
            });

            if (cancelBtn) {
                cancelBtn.addEventListener('click', resetForm);
            }
        })();
    </script>
@endpush
