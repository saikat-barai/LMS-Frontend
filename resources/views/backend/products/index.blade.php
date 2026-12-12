@extends('backend.master')

@section('title', 'Products - Z Academy Admin')
@section('page_title', 'Products & Inventory')

@section('content')
    <div class="space-y-6">
        <!-- KPI Cards -->
        <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Products</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                        <i data-lucide="shopping-bag" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-slate-900">{{ number_format($totalProducts) }}</div>
                <div class="mt-1 text-xs text-slate-500">{{ $categories->count() }} Categories</div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Available Stock</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i data-lucide="package-check" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-emerald-600">{{ number_format($totalStockPcs) }} <span class="text-sm font-semibold">pcs</span></div>
                <div class="mt-1 text-xs text-slate-500">Ready in inventory</div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Out of Stock</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-rose-50 text-rose-600">
                        <i data-lucide="package-x" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-rose-600">{{ number_format($outOfStockCount) }}</div>
                <div class="mt-1 text-xs text-slate-500">Needs restocking</div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Units Sold</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-sky-50 text-sky-600">
                        <i data-lucide="shopping-cart" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-slate-900">{{ number_format($totalSoldUnits) }}</div>
                <div class="mt-1 text-xs text-slate-500">Assigned to students</div>
            </div>
        </div>

        <!-- Main Products Table Card -->
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                        <i data-lucide="shopping-bag" class="h-5 w-5"></i>
                    </span>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="font-display text-base font-bold text-slate-900">Products Catalog</h2>
                            <span class="rounded-full bg-[#f4f0ff] px-2.5 py-0.5 text-xs font-bold text-[#3b2670]">
                                {{ $products->total() }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Manage products, stock, pricing, and assign student purchases</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <button
                        type="button"
                        onclick="openQuickCategoryModal()"
                        class="inline-flex h-10 cursor-pointer items-center gap-1.5 whitespace-nowrap rounded-xl border border-[#3b2670]/25 bg-[#f4f0ff] px-3.5 text-xs font-semibold text-[#3b2670] transition hover:bg-[#3b2670] hover:text-white"
                    >
                        <i data-lucide="tag" class="h-3.5 w-3.5"></i>
                        <span>+ Quick Category</span>
                    </button>

                    <a href="{{ route('admin.product-categories.index') }}"
                       class="inline-flex h-10 items-center gap-1.5 whitespace-nowrap rounded-xl border border-slate-200 bg-white px-3.5 text-xs font-semibold text-slate-700 transition hover:border-[#3b2670]/40 hover:text-[#3b2670]">
                        <i data-lucide="tags" class="h-3.5 w-3.5"></i>
                        <span>Categories</span>
                    </a>

                    <a href="{{ route('admin.products.create') }}"
                       class="inline-flex h-10 items-center gap-1.5 whitespace-nowrap rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-[#2a1a54] sm:text-sm">
                        <i data-lucide="plus" class="h-4 w-4"></i>
                        <span>Add Product</span>
                    </a>
                </div>
            </div>

            <!-- Single-Row Filter Toolbar -->
            <form method="GET" action="{{ route('admin.products.index') }}" class="border-b border-slate-100 bg-slate-50/50 px-5 py-3 sm:px-6">
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative min-w-[200px] flex-1">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <i data-lucide="search" class="h-4 w-4"></i>
                        </span>
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Search product title..."
                            class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-white pl-9 pr-3.5 text-xs font-medium text-slate-800 placeholder:text-slate-400"
                        >
                    </div>

                    <select name="category_id" class="admin-input h-10 w-auto min-w-[155px] shrink-0 rounded-xl border border-slate-200 bg-white pl-3.5 pr-9 text-xs font-semibold text-slate-700">
                        <option value="">All Categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (string) $categoryFilter === (string) $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="stock_state" class="admin-input h-10 w-auto min-w-[135px] shrink-0 rounded-xl border border-slate-200 bg-white pl-3.5 pr-9 text-xs font-semibold text-slate-700">
                        <option value="all" {{ $stockFilter === 'all' ? 'selected' : '' }}>All Stock</option>
                        <option value="in_stock" {{ $stockFilter === 'in_stock' ? 'selected' : '' }}>In Stock</option>
                        <option value="out_of_stock" {{ $stockFilter === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                    </select>

                    <select name="status" class="admin-input h-10 w-auto min-w-[130px] shrink-0 rounded-xl border border-slate-200 bg-white pl-3.5 pr-9 text-xs font-semibold text-slate-700">
                        <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>All Statuses</option>
                        <option value="active" {{ $statusFilter === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $statusFilter === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>

                    <button type="submit" class="inline-flex h-10 shrink-0 cursor-pointer items-center gap-1.5 whitespace-nowrap rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white transition hover:bg-[#2a1a54]">
                        <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                        <span>Filter</span>
                    </button>

                    @if ($search !== '' || ! empty($categoryFilter) || $stockFilter !== 'all' || $statusFilter !== 'all')
                        <a href="{{ route('admin.products.index') }}" class="inline-flex h-10 shrink-0 items-center whitespace-nowrap rounded-xl border border-slate-200 bg-white px-3.5 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[960px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">Product</th>
                            <th class="px-4 py-3.5">Category</th>
                            <th class="px-4 py-3.5">Price &amp; Discount</th>
                            <th class="px-4 py-3.5">Stock</th>
                            <th class="px-4 py-3.5">Student Sales</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($products as $product)
                            @php
                                $imageCount = count($product->imageUrls());
                                $effective = $product->effectivePrice();
                                $savings = $product->savingsAmount();
                                $isActive = $product->status === \App\Enums\ClassStatus::Active;
                                $soldQty = (int) ($product->sold_qty_sum ?? 0);
                                $sellPayload = [
                                    'action' => route('admin.products.purchase', $product),
                                    'title' => $product->title,
                                    'price' => $effective,
                                    'stock' => $product->stock,
                                ];
                            @endphp
                            <tr class="transition-colors hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="relative h-12 w-12 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                                            @if ($product->primaryImageUrl())
                                                <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->title }}" class="h-full w-full object-cover">
                                            @else
                                                <div class="grid h-full w-full place-items-center text-slate-400">
                                                    <i data-lucide="image" class="h-5 w-5"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.products.show', $product) }}" class="font-bold text-slate-900 hover:text-[#3b2670]">
                                                {{ $product->title }}
                                            </a>
                                            <div class="mt-0.5 text-[11px] font-medium text-slate-500">
                                                {{ $imageCount }} {{ Str::plural('photo', $imageCount) }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-xs whitespace-nowrap">
                                    <span class="rounded-md bg-[#f4f0ff] px-2.5 py-1 font-semibold text-[#3b2670]">
                                        {{ $product->category?->name ?? 'Uncategorized' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-xs whitespace-nowrap">
                                    <div class="flex items-baseline gap-1.5">
                                        <span class="font-display text-sm font-bold text-[#3b2670]">৳{{ number_format($effective) }}</span>
                                        @if ($savings > 0)
                                            <span class="text-slate-400 line-through">৳{{ number_format($product->regular_price) }}</span>
                                        @endif
                                    </div>
                                    @if ($savings > 0)
                                        <div class="font-bold text-emerald-600">Save ৳{{ number_format($savings) }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-xs whitespace-nowrap">
                                    @if ($product->stock > 0)
                                        <span class="inline-flex items-center gap-1.5 rounded-md bg-emerald-50 px-2.5 py-1 font-bold text-emerald-700">
                                            {{ $product->stock }} pcs
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-md bg-rose-50 px-2.5 py-1 font-bold text-rose-600">
                                            Out of Stock
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-xs whitespace-nowrap">
                                    <a href="{{ route('admin.products.show', $product) }}" class="inline-flex items-center gap-1 rounded-md bg-sky-50 px-2.5 py-1 font-bold text-sky-700 hover:bg-sky-100">
                                        <span>{{ $product->purchases_count }} {{ Str::plural('Order', $product->purchases_count) }}</span>
                                        @if ($soldQty > 0)
                                            <span>({{ $soldQty }} pcs)</span>
                                        @endif
                                    </a>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex rounded-md px-2.5 py-1 text-xs font-bold {{ $isActive ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $isActive ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if ($product->stock > 0)
                                            <button
                                                type="button"
                                                onclick='openPurchaseModal(@json($sellPayload))'
                                                class="inline-flex h-8 cursor-pointer items-center gap-1 whitespace-nowrap rounded-lg bg-emerald-600 px-3 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700"
                                            >
                                                <i data-lucide="user-plus" class="h-3.5 w-3.5"></i>
                                                <span>Sell / Assign</span>
                                            </button>
                                        @endif

                                        <a href="{{ route('admin.products.show', $product) }}"
                                           class="inline-flex h-8 items-center gap-1 whitespace-nowrap rounded-lg border border-[#3b2670]/20 bg-[#f4f0ff] px-2.5 text-xs font-semibold text-[#3b2670] transition hover:bg-[#3b2670] hover:text-white">
                                            <i data-lucide="users" class="h-3.5 w-3.5"></i>
                                            <span>Buyers</span>
                                        </a>

                                        <a href="{{ route('admin.products.edit', $product) }}"
                                           class="inline-flex h-8 items-center gap-1 whitespace-nowrap rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-700 transition hover:border-[#3b2670]/40 hover:text-[#3b2670]">
                                            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                        </a>

                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product and all purchase records?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex h-8 cursor-pointer items-center rounded-lg border border-rose-200 bg-rose-50 px-2.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-600 hover:text-white">
                                                <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-500">
                                    No products added yet. Click Add Product to create your first product.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $products->links('backend.partials.pagination') }}
        </div>
    </div>

    <!-- Quick Add Product Category Modal -->
    <div id="quick-product-category-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">
        <div class="w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-100 bg-gradient-to-r from-[#3b2670] to-[#5b3ea6] px-5 py-4 text-white">
                <h3 class="font-display text-base font-bold">Quick Add Product Category</h3>
                <button type="button" onclick="closeQuickCategoryModal()" class="grid h-8 w-8 cursor-pointer place-items-center rounded-full bg-white/15 hover:bg-white/25">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <form action="{{ route('admin.product-categories.store') }}" method="POST" class="space-y-4 p-5">
                @csrf
                <div>
                    <label for="quick-cat-name" class="mb-1 block text-xs font-bold text-slate-700">Category Name <span class="text-rose-500">*</span></label>
                    <input id="quick-cat-name" name="name" type="text" required placeholder="e.g., Water Bottles" class="admin-input h-10 w-full rounded-xl border border-slate-200 px-3 text-sm font-medium text-slate-900">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="quick-cat-sort" class="mb-1 block text-xs font-bold text-slate-700">Sort Order</label>
                        <input id="quick-cat-sort" name="sort_order" type="number" min="0" value="0" class="admin-input h-10 w-full rounded-xl border border-slate-200 px-3 text-sm font-semibold text-slate-900">
                    </div>

                    <div>
                        <label for="quick-cat-status" class="mb-1 block text-xs font-bold text-slate-700">Status</label>
                        <select id="quick-cat-status" name="status" class="admin-input h-10 w-full rounded-xl border border-slate-200 pl-3 pr-9 text-xs font-semibold text-slate-800">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                    <a href="{{ route('admin.product-categories.index') }}" class="text-xs font-bold text-[#3b2670] hover:underline">
                        Manage All Categories →
                    </a>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="closeQuickCategoryModal()" class="cursor-pointer rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                            Cancel
                        </button>
                        <button type="submit" class="cursor-pointer rounded-xl bg-[#3b2670] px-4 py-2 text-xs font-bold text-white shadow-xs hover:bg-[#2a1a54]">
                            Save Category
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Assign / Sell Product to Student Modal -->
    @include('backend.products._purchase_modal', ['students' => $students])

    <script>
        function openQuickCategoryModal() {
            const modal = document.getElementById('quick-product-category-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeQuickCategoryModal() {
            const modal = document.getElementById('quick-product-category-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endsection
