@extends('backend.master')

@section('title', $product->title . ' - Buyers & Details - Z Academy Admin')
@section('page_title', 'Product Buyers & Details')

@section('content')
    @php
        $images = $product->imageUrls();
        $effective = $product->effectivePrice();
        $savings = $product->savingsAmount();
        $sellPayload = [
            'action' => route('admin.products.purchase', $product),
            'title' => $product->title,
            'price' => $effective,
            'stock' => $product->stock,
        ];
    @endphp

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.products.index') }}"
               class="inline-flex h-10 items-center gap-2 whitespace-nowrap rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 shadow-xs transition hover:border-[#3b2670]/30 hover:text-[#3b2670] sm:text-sm">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                <span>Back to Products</span>
            </a>

            <div class="flex flex-wrap items-center gap-2.5">
                @if ($product->stock > 0)
                    <button
                        type="button"
                        onclick='openPurchaseModal(@json($sellPayload))'
                        class="inline-flex h-10 cursor-pointer items-center gap-2 whitespace-nowrap rounded-xl bg-emerald-600 px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700 sm:text-sm"
                    >
                        <i data-lucide="user-plus" class="h-4 w-4"></i>
                        <span>Sell to Student</span>
                    </button>
                @endif

                <a href="{{ route('admin.products.edit', $product) }}"
                   class="inline-flex h-10 items-center gap-2 whitespace-nowrap rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-[#2a1a54] sm:text-sm">
                    <i data-lucide="pencil" class="h-4 w-4"></i>
                    <span>Edit Product</span>
                </a>
            </div>
        </div>

        <!-- Product Summary Card -->
        <div class="rounded-2xl border border-[#3b2670]/15 bg-gradient-to-r from-[#1a1340] via-[#2a1c58] to-[#3b2670] p-5 text-white shadow-sm sm:p-6">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-start gap-4">
                    <div class="h-20 w-20 shrink-0 overflow-hidden rounded-2xl border border-white/25 bg-white/10">
                        @if ($product->primaryImageUrl())
                            <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->title }}" class="h-full w-full object-cover">
                        @else
                            <div class="grid h-full w-full place-items-center text-white/70">
                                <i data-lucide="shopping-bag" class="h-7 w-7"></i>
                            </div>
                        @endif
                    </div>

                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="rounded-full bg-white/15 px-2.5 py-0.5 font-bold text-purple-100">
                                {{ $product->category?->name ?? 'Uncategorized' }}
                            </span>
                            <span class="rounded-full bg-emerald-400/20 px-2.5 py-0.5 font-bold text-emerald-200">
                                Stock: {{ $product->stock }} pcs
                            </span>
                        </div>
                        <h2 class="mt-2 font-display text-xl font-bold sm:text-2xl">{{ $product->title }}</h2>
                        <div class="mt-1 flex items-baseline gap-2 text-sm">
                            <span class="font-bold text-white">৳{{ number_format($effective) }}</span>
                            @if ($savings > 0)
                                <span class="text-purple-200/70 line-through">৳{{ number_format($product->regular_price) }}</span>
                                <span class="text-xs font-bold text-emerald-300">(Save ৳{{ number_format($savings) }})</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:shrink-0">
                    <div class="rounded-xl bg-white/10 px-3.5 py-2.5 backdrop-blur-xs">
                        <div class="text-[11px] font-semibold text-purple-200">Orders</div>
                        <div class="mt-0.5 font-display text-lg font-bold">{{ $totalOrders }}</div>
                    </div>
                    <div class="rounded-xl bg-white/10 px-3.5 py-2.5 backdrop-blur-xs">
                        <div class="text-[11px] font-semibold text-purple-200">Units Sold</div>
                        <div class="mt-0.5 font-display text-lg font-bold">{{ $totalSoldQty }} pcs</div>
                    </div>
                    <div class="rounded-xl bg-white/10 px-3.5 py-2.5 backdrop-blur-xs">
                        <div class="text-[11px] font-semibold text-emerald-200">Collected</div>
                        <div class="mt-0.5 font-display text-lg font-bold text-emerald-300">৳{{ number_format($totalCollected) }}</div>
                    </div>
                    <div class="rounded-xl bg-white/10 px-3.5 py-2.5 backdrop-blur-xs">
                        <div class="text-[11px] font-semibold text-rose-200">Due</div>
                        <div class="mt-0.5 font-display text-lg font-bold text-rose-300">৳{{ number_format($totalDue) }}</div>
                    </div>
                </div>
            </div>

            @if (count($images) > 1)
                <div class="mt-4 flex flex-wrap gap-2 border-t border-white/10 pt-4">
                    @foreach ($images as $imgUrl)
                        <img src="{{ $imgUrl }}" alt="{{ $product->title }}" class="h-12 w-12 rounded-lg border border-white/25 object-cover">
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Purchased Students Table -->
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <h3 class="font-display text-base font-bold text-slate-900">Students Who Purchased This Product</h3>
                <p class="text-xs text-slate-500">Complete buyer list recorded under this product (Asia/Dhaka timezone)</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">Order ID &amp; Date</th>
                            <th class="px-4 py-3.5">Student</th>
                            <th class="px-4 py-3.5">Qty &amp; Method</th>
                            <th class="px-4 py-3.5">Total / Paid / Due</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($product->purchases as $purchase)
                            @php
                                $buyer = $purchase->student;
                                $statusBadge = match ($purchase->payment_status) {
                                    'paid' => 'bg-emerald-50 text-emerald-700',
                                    'partial' => 'bg-amber-50 text-amber-700',
                                    default => 'bg-rose-50 text-rose-600',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4 text-xs whitespace-nowrap">
                                    <span class="rounded-md bg-purple-50 px-2.5 py-0.5 font-bold text-[#3b2670]">
                                        #{{ $purchase->order_code }}
                                    </span>
                                    <div class="mt-1 text-slate-500">{{ $purchase->purchased_at?->format('d M Y, h:i A') }}</div>
                                </td>
                                <td class="px-4 py-4 text-xs">
                                    @if ($buyer)
                                        <a href="{{ route('admin.students.show', $buyer) }}" class="font-bold text-slate-900 hover:text-[#3b2670]">
                                            {{ $buyer->name }}
                                        </a>
                                        <div class="text-slate-500">#{{ $buyer->student_code }} • {{ $buyer->phone }}</div>
                                    @else
                                        <span class="text-slate-400">Deleted Student</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-xs whitespace-nowrap">
                                    <div class="font-bold text-slate-900">{{ $purchase->quantity }} pcs</div>
                                    <div class="uppercase text-slate-500">{{ $purchase->payment_method }}</div>
                                    @if ($purchase->notes)
                                        <div class="text-[11px] text-slate-400">{{ $purchase->notes }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-xs whitespace-nowrap">
                                    <div class="font-bold text-slate-900">Total: ৳{{ number_format($purchase->total_amount) }}</div>
                                    <div class="text-emerald-700">Paid: ৳{{ number_format($purchase->paid_amount) }}</div>
                                    @if ($purchase->due_amount > 0)
                                        <div class="font-bold text-rose-600">Due: ৳{{ number_format($purchase->due_amount) }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex rounded-md px-2.5 py-1 text-xs font-bold {{ $statusBadge }}">
                                        {{ ucfirst($purchase->payment_status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        @if ($buyer)
                                            <a href="{{ route('admin.students.show', $buyer) }}"
                                               class="inline-flex h-8 items-center gap-1 whitespace-nowrap rounded-lg border border-[#3b2670]/20 bg-[#f4f0ff] px-3 text-xs font-semibold text-[#3b2670] transition hover:bg-[#3b2670] hover:text-white">
                                                <i data-lucide="user" class="h-3.5 w-3.5"></i>
                                                <span>360°</span>
                                            </a>
                                        @endif

                                        <form action="{{ route('admin.products.purchases.destroy', [$product, $purchase]) }}" method="POST" onsubmit="return confirm('Remove this purchase and restore {{ $purchase->quantity }} pcs back to stock?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex h-8 cursor-pointer items-center gap-1 whitespace-nowrap rounded-lg border border-rose-200 bg-rose-50 px-2.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-600 hover:text-white">
                                                <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">
                                    No students have purchased this product yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('backend.products._purchase_modal', ['students' => $students])
@endsection
