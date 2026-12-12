@extends('backend.master')

@section('title', 'Product Categories - Z Academy Admin')
@section('page_title', 'Product Categories')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.products.index') }}"
               class="inline-flex h-10 items-center gap-2 whitespace-nowrap rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 shadow-xs transition hover:border-[#3b2670]/30 hover:text-[#3b2670] sm:text-sm">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                <span>Back to Products</span>
            </a>

            <button
                type="button"
                onclick="openCategoryModal()"
                class="inline-flex h-10 cursor-pointer items-center gap-2 whitespace-nowrap rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-[#2a1a54] sm:text-sm"
            >
                <i data-lucide="plus" class="h-4 w-4"></i>
                <span>Add Category</span>
            </button>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                        <i data-lucide="tags" class="h-5 w-5"></i>
                    </span>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="font-display text-base font-bold text-slate-900">Product Categories</h2>
                            <span class="rounded-full bg-[#f4f0ff] px-2.5 py-0.5 text-xs font-bold text-[#3b2670]">
                                {{ $categories->total() }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Organize academy merchandise, books, and stationery products</p>
                    </div>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.product-categories.index') }}" class="border-b border-slate-100 bg-slate-50/50 px-5 py-3 sm:px-6">
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative min-w-[200px] flex-1">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <i data-lucide="search" class="h-4 w-4"></i>
                        </span>
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Search category name..."
                            class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-white pl-9 pr-3.5 text-xs font-medium text-slate-800"
                        >
                    </div>

                    <select name="status" class="admin-input h-10 w-auto min-w-[140px] shrink-0 rounded-xl border border-slate-200 bg-white pl-3.5 pr-9 text-xs font-semibold text-slate-700">
                        <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>All Statuses</option>
                        <option value="active" {{ $statusFilter === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $statusFilter === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>

                    <button type="submit" class="inline-flex h-10 shrink-0 cursor-pointer items-center gap-1.5 whitespace-nowrap rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white transition hover:bg-[#2a1a54]">
                        <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                        <span>Filter</span>
                    </button>

                    @if ($search !== '' || $statusFilter !== 'all')
                        <a href="{{ route('admin.product-categories.index') }}" class="inline-flex h-10 shrink-0 items-center whitespace-nowrap rounded-xl border border-slate-200 bg-white px-3.5 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">#</th>
                            <th class="px-4 py-3.5">Category Name</th>
                            <th class="px-4 py-3.5">Products</th>
                            <th class="px-4 py-3.5">Order</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($categories as $index => $cat)
                            @php
                                $rowNumber = ($categories->firstItem() ?? 1) + $index;
                                $isActive = $cat->status === \App\Enums\ClassStatus::Active;
                                $editPayload = [
                                    'action' => route('admin.product-categories.update', $cat),
                                    'name' => $cat->name,
                                    'sort_order' => $cat->sort_order,
                                    'status' => $cat->status?->value ?? 'active',
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4 text-xs font-bold text-slate-400">
                                    {{ str_pad((string) $rowNumber, 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-4 py-4">
                                    <div class="font-bold text-slate-900">{{ $cat->name }}</div>
                                    <div class="text-xs text-slate-400">/{{ $cat->slug }}</div>
                                </td>
                                <td class="px-4 py-4 text-xs whitespace-nowrap">
                                    <span class="rounded-md bg-[#f4f0ff] px-2.5 py-1 font-bold text-[#3b2670]">
                                        {{ $cat->products_count }} {{ Str::plural('Product', $cat->products_count) }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-xs font-semibold text-slate-600">{{ $cat->sort_order }}</td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex rounded-md px-2.5 py-1 text-xs font-bold {{ $isActive ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $isActive ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <button
                                            type="button"
                                            onclick='openCategoryModal(@json($editPayload))'
                                            class="inline-flex h-8 cursor-pointer items-center gap-1 whitespace-nowrap rounded-lg border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 transition hover:border-[#3b2670]/40 hover:text-[#3b2670]"
                                        >
                                            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                            <span>Edit</span>
                                        </button>

                                        <form action="{{ route('admin.product-categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Delete this category? Products inside will stay uncategorized.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex h-8 cursor-pointer items-center gap-1 whitespace-nowrap rounded-lg border border-rose-200 bg-rose-50 px-3 text-xs font-semibold text-rose-600 transition hover:bg-rose-600 hover:text-white">
                                                <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">
                                    No product categories yet. Click Add Category to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $categories->links('backend.partials.pagination') }}
        </div>
    </div>

    <!-- Category Create / Edit Modal -->
    <div id="product-category-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">
        <div class="w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-100 bg-gradient-to-r from-[#3b2670] to-[#5b3ea6] px-5 py-4 text-white">
                <h3 id="cat-modal-title" class="font-display text-base font-bold">Add Product Category</h3>
                <button type="button" onclick="closeCategoryModal()" class="grid h-8 w-8 cursor-pointer place-items-center rounded-full bg-white/15 hover:bg-white/25">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <form id="product-category-form" action="{{ route('admin.product-categories.store') }}" method="POST" class="space-y-4 p-5">
                @csrf
                <input type="hidden" name="_method" id="cat-modal-method" value="POST">

                <div>
                    <label for="cat-name-input" class="mb-1 block text-xs font-bold text-slate-700">Category Name <span class="text-rose-500">*</span></label>
                    <input id="cat-name-input" name="name" type="text" required placeholder="e.g., Jerseys &amp; Apparel" class="admin-input h-10 w-full rounded-xl border border-slate-200 px-3 text-sm font-medium text-slate-900">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="cat-sort-input" class="mb-1 block text-xs font-bold text-slate-700">Sort Order</label>
                        <input id="cat-sort-input" name="sort_order" type="number" min="0" value="0" class="admin-input h-10 w-full rounded-xl border border-slate-200 px-3 text-sm font-semibold text-slate-900">
                    </div>

                    <div>
                        <label for="cat-status-input" class="mb-1 block text-xs font-bold text-slate-700">Status</label>
                        <select id="cat-status-input" name="status" class="admin-input h-10 w-full rounded-xl border border-slate-200 pl-3 pr-9 text-xs font-semibold text-slate-800">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 border-t border-slate-100 pt-3">
                    <button type="button" onclick="closeCategoryModal()" class="cursor-pointer rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        Cancel
                    </button>
                    <button type="submit" class="cursor-pointer rounded-xl bg-[#3b2670] px-5 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-[#2a1a54]">
                        Save Category
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openCategoryModal(payload = null) {
            const modal = document.getElementById('product-category-modal');
            const form = document.getElementById('product-category-form');
            const methodInput = document.getElementById('cat-modal-method');
            const titleEl = document.getElementById('cat-modal-title');
            const nameInput = document.getElementById('cat-name-input');
            const sortInput = document.getElementById('cat-sort-input');
            const statusInput = document.getElementById('cat-status-input');

            if (payload) {
                titleEl.textContent = 'Edit Product Category';
                form.action = payload.action;
                methodInput.value = 'PUT';
                nameInput.value = payload.name || '';
                sortInput.value = payload.sort_order ?? 0;
                statusInput.value = payload.status || 'active';
            } else {
                titleEl.textContent = 'Add Product Category';
                form.action = "{{ route('admin.product-categories.store') }}";
                methodInput.value = 'POST';
                nameInput.value = '';
                sortInput.value = 0;
                statusInput.value = 'active';
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeCategoryModal() {
            const modal = document.getElementById('product-category-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endsection
