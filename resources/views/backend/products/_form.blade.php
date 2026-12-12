@php
    $isEdit = isset($product) && $product->exists;
    $existingImages = $isEdit && is_array($product->images) ? $product->images : [];
    $selectedStatus = old('status', $isEdit ? ($product->status?->value ?? 'active') : 'active');
    $selectedCategory = old('category_id', $isEdit ? $product->category_id : '');
@endphp

<div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-7 space-y-6">
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">
            Please review the highlighted fields below and try again.
        </div>
    @endif

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-12">
        <!-- Product Title -->
        <div class="sm:col-span-7">
            <label for="product-title" class="mb-1.5 block text-xs font-bold text-slate-700">
                Product Title <span class="text-rose-500">*</span>
            </label>
            <input
                id="product-title"
                name="title"
                type="text"
                required
                value="{{ old('title', $isEdit ? $product->title : '') }}"
                placeholder="e.g., Z Academy Official Student Batch Jersey"
                class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm font-medium text-slate-900 focus:bg-white"
            >
            @error('title')
                <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Category -->
        <div class="sm:col-span-5">
            <div class="mb-1.5 flex items-center justify-between">
                <label for="product-category" class="text-xs font-bold text-slate-700">Category</label>
                <a href="{{ route('admin.product-categories.index') }}" class="text-[11px] font-bold text-[#3b2670] hover:underline">
                    + Manage Categories
                </a>
            </div>
            <select
                id="product-category"
                name="category_id"
                class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 pl-3.5 pr-9 text-sm font-medium text-slate-900 focus:bg-white"
            >
                <option value="">Uncategorized</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) $selectedCategory === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Regular / Old Price -->
        <div class="sm:col-span-3">
            <label for="product-regular-price" class="mb-1.5 block text-xs font-bold text-slate-700">
                Old / Regular Price (৳) <span class="text-rose-500">*</span>
            </label>
            <input
                id="product-regular-price"
                name="regular_price"
                type="number"
                min="0"
                required
                value="{{ old('regular_price', $isEdit ? $product->regular_price : 0) }}"
                class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm font-bold text-slate-900 focus:bg-white"
            >
            @error('regular_price')
                <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Selling / Discount Price -->
        <div class="sm:col-span-3">
            <label for="product-sale-price" class="mb-1.5 block text-xs font-bold text-slate-700">
                Selling / Discount Price (৳)
            </label>
            <input
                id="product-sale-price"
                name="sale_price"
                type="number"
                min="0"
                value="{{ old('sale_price', $isEdit ? $product->sale_price : '') }}"
                placeholder="Leave blank if no discount"
                class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm font-bold text-[#3b2670] focus:bg-white"
            >
            @error('sale_price')
                <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Stock Quantity -->
        <div class="sm:col-span-2">
            <label for="product-stock" class="mb-1.5 block text-xs font-bold text-slate-700">
                Stock (pcs) <span class="text-rose-500">*</span>
            </label>
            <input
                id="product-stock"
                name="stock"
                type="number"
                min="0"
                required
                value="{{ old('stock', $isEdit ? $product->stock : 0) }}"
                class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm font-bold text-emerald-700 focus:bg-white"
            >
            @error('stock')
                <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Sort Order -->
        <div class="sm:col-span-2">
            <label for="product-sort-order" class="mb-1.5 block text-xs font-bold text-slate-700">Sort Order</label>
            <input
                id="product-sort-order"
                name="sort_order"
                type="number"
                min="0"
                value="{{ old('sort_order', $isEdit ? $product->sort_order : 0) }}"
                class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm font-semibold text-slate-900 focus:bg-white"
            >
        </div>

        <!-- Status -->
        <div class="sm:col-span-2">
            <label for="product-status" class="mb-1.5 block text-xs font-bold text-slate-700">Status</label>
            <select
                id="product-status"
                name="status"
                class="admin-input h-11 w-full rounded-xl border border-slate-200 bg-slate-50/60 pl-3.5 pr-9 text-sm font-semibold text-slate-900 focus:bg-white"
            >
                <option value="active" {{ $selectedStatus === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $selectedStatus === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <!-- Multiple Product Images -->
        <div class="sm:col-span-12">
            <label for="product-images-input" class="mb-1.5 block text-xs font-bold text-slate-700">
                Product Images (Multiple Allowed — Auto-converted to WebP)
            </label>

            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/60 p-5">
                <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">
                    <div>
                        <p class="text-sm font-bold text-slate-800">Upload one or multiple product photos</p>
                        <p class="mt-0.5 text-xs text-slate-500">JPG, PNG or WebP (max 8 photos, 5 MB each). First photo is shown as cover.</p>
                    </div>

                    <label for="product-images-input" class="inline-flex h-10 shrink-0 cursor-pointer items-center gap-2 rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-[#2a1a54]">
                        <i data-lucide="images" class="h-4 w-4"></i>
                        <span>Choose Photos</span>
                        <input
                            id="product-images-input"
                            name="images[]"
                            type="file"
                            accept="image/*"
                            multiple
                            class="hidden"
                        >
                    </label>
                </div>

                <div id="new-product-images-preview" class="mt-4 hidden grid-cols-2 gap-3 sm:grid-cols-4 md:grid-cols-6"></div>

                @if ($isEdit && count($existingImages) > 0)
                    <div class="mt-5 border-t border-slate-200/80 pt-4">
                        <p class="mb-2.5 text-xs font-bold text-slate-600">Current Gallery Photos (check to remove):</p>
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 md:grid-cols-6">
                            @foreach ($existingImages as $imgPath)
                                <label class="group relative flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white p-1.5 shadow-xs cursor-pointer">
                                    <img src="{{ asset($imgPath) }}" alt="{{ $product->title }}" class="aspect-square w-full rounded-lg object-cover">
                                    <span class="mt-1.5 flex items-center justify-center gap-1.5 text-[11px] font-semibold text-rose-600">
                                        <input type="checkbox" name="remove_images[]" value="{{ $imgPath }}" class="h-3.5 w-3.5 rounded border-slate-300 text-rose-600">
                                        <span>Remove</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            @error('images')
                <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
            @enderror
            @error('images.*')
                <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-5">
        <a href="{{ route('admin.products.index') }}" class="inline-flex h-10 items-center rounded-xl border border-slate-200 bg-white px-5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
            Cancel
        </a>
        <button type="submit" class="inline-flex h-10 cursor-pointer items-center gap-2 rounded-xl bg-gradient-to-r from-[#3b2670] to-[#5b3ea6] px-6 text-xs font-bold text-white shadow-sm transition hover:from-[#2a1a54] hover:to-[#3b2670] sm:text-sm">
            <i data-lucide="save" class="h-4 w-4"></i>
            <span>{{ $isEdit ? 'Update Product' : 'Save Product' }}</span>
        </button>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('product-images-input');
        const preview = document.getElementById('new-product-images-preview');
        if (!input || !preview) return;

        input.addEventListener('change', function () {
            preview.innerHTML = '';
            const files = Array.from(input.files || []);
            if (files.length === 0) {
                preview.classList.add('hidden');
                preview.classList.remove('grid');
                return;
            }
            preview.classList.remove('hidden');
            preview.classList.add('grid');
            files.forEach((file) => {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const card = document.createElement('div');
                    card.className = 'overflow-hidden rounded-xl border border-purple-200 bg-white p-1.5 shadow-xs';
                    card.innerHTML = `<img src="${e.target.result}" alt="" class="aspect-square w-full rounded-lg object-cover"><p class="mt-1 truncate text-center text-[10px] font-semibold text-slate-500">${file.name}</p>`;
                    preview.appendChild(card);
                };
                reader.readAsDataURL(file);
            });
        });
    });
</script>
