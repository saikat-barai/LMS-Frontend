@extends('frontend.master')

@section('title', 'Our Products — Zihad Academy')

@section('content')
    <!-- ==================== OUR PRODUCTS PAGE (DYNAMIC VIEW-ONLY SHOWCASE) ==================== -->
    <section class="relative min-h-screen overflow-hidden bg-soft-gradient pb-14 pt-24 sm:pb-16 sm:pt-28 lg:pb-20 lg:pt-32">
        <div class="container-lms relative z-10">
            <!-- Page Title Header -->
            <div class="text-center">
                <h1 class="font-display text-2xl font-bold tracking-tight text-foreground sm:text-3xl lg:text-4xl">
                    Our <span class="bg-[linear-gradient(90deg,#3b2670_0%,#8b5cf6_100%)] bg-clip-text text-transparent">Products</span>
                </h1>
                <p class="mt-2 text-xs text-slate-500 sm:text-sm">
                    Official academy merchandise, study kits &amp; stationery — collect directly from Zihad Academy desk.
                </p>
            </div>

            <!-- Dynamic Category Filter Tabs -->
            @if ($products->isNotEmpty())
                <div class="mt-6 flex flex-wrap items-center justify-center gap-2 sm:mt-8 sm:gap-3" role="tablist" aria-label="Product Categories">
                    <button type="button" data-product-filter="all" class="course-filter-pill is-active inline-flex shrink-0 items-center gap-2 rounded-lg border border-[#3b2670] bg-[#3b2670] px-4 py-2 text-xs font-semibold text-white shadow-[0_8px_20px_-6px_rgba(59,38,112,0.45)] transition-all duration-200 hover:text-white sm:px-5 sm:py-2.5 sm:text-sm">
                        <span>All Products</span>
                        <span class="filter-count rounded-md bg-white/20 px-2 py-0.5 text-[11px] font-semibold text-white">{{ $products->count() }}</span>
                    </button>

                    @foreach ($categories as $category)
                        <button type="button" data-product-filter="{{ $category->slug }}" class="course-filter-pill inline-flex shrink-0 items-center gap-2 rounded-lg border border-[#3b2670]/12 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm transition-all duration-200 hover:border-[#3b2670]/35 hover:text-[#3b2670] sm:px-5 sm:py-2.5 sm:text-sm">
                            <span>{{ $category->name }}</span>
                            <span class="filter-count rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">{{ $category->products_count }}</span>
                        </button>
                    @endforeach
                </div>
            @endif

            <!-- ==================== PRODUCTS GRID (1:1 SQUARE IMAGES + CLICK FOR MULTI-IMAGE GALLERY) ==================== -->
            @if ($products->isEmpty())
                <div class="mx-auto mt-10 max-w-lg rounded-2xl border border-dashed border-[#3b2670]/25 bg-white p-10 text-center shadow-sm">
                    <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-[#f4f0ff] text-[#3b2670]">
                        <i data-lucide="shopping-bag" class="h-7 w-7"></i>
                    </div>
                    <h2 class="mt-4 font-display text-lg font-bold text-slate-900">Products Coming Soon</h2>
                    <p class="mt-1.5 text-xs text-slate-500 sm:text-sm">
                        Official Zihad Academy books, jerseys, and stationery kits will appear here soon.
                    </p>
                </div>
            @else
                <div class="mt-8 grid grid-cols-1 gap-6 sm:mt-10 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($products as $product)
                        @php
                            $imageUrls = $product->imageUrls();
                            $primaryUrl = $imageUrls[0] ?? null;
                            $photoCount = count($imageUrls);
                            $effectivePrice = $product->effectivePrice();
                            $savings = $product->savingsAmount();
                            $inStock = $product->stock > 0;
                            $stockSummary = $inStock ? "In Stock ({$product->stock} pcs)" : 'Out of Stock';
                            $categorySlug = $product->category?->slug ?? 'uncategorized';
                        @endphp
                        <article
                            data-product-category="{{ $categorySlug }}"
                            data-product-title="{{ $product->title }}"
                            data-product-price="৳{{ number_format($effectivePrice) }}"
                            data-product-old-price="{{ $savings > 0 ? '৳' . number_format($product->regular_price) : '' }}"
                            data-product-stock="{{ $stockSummary }}"
                            data-product-images='@json($imageUrls)'
                            class="product-card-item group flex {{ $photoCount > 0 ? 'cursor-pointer' : '' }} flex-col overflow-hidden rounded-2xl border border-[#3b2670]/12 bg-white shadow-[0_8px_26px_-10px_rgba(26,19,64,0.1)] transition-all duration-300 ease-out hover:-translate-y-1.5 hover:border-[#3b2670]/35 hover:shadow-[0_22px_44px_-14px_rgba(59,38,112,0.22)]"
                        >
                            <!-- 1:1 Square Product Image -->
                            <div class="relative aspect-square w-full overflow-hidden bg-gradient-to-br from-[#f4f0ff] to-slate-100">
                                @if ($primaryUrl)
                                    <img
                                        src="{{ $primaryUrl }}"
                                        alt="{{ $product->title }}"
                                        class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                                    >
                                @else
                                    <div class="grid h-full w-full place-items-center text-[#3b2670]/40">
                                        <i data-lucide="shopping-bag" class="h-14 w-14"></i>
                                    </div>
                                @endif

                                @if ($product->category)
                                    <span class="absolute left-3 top-3 rounded-lg bg-[#3b2670]/90 px-2.5 py-1 text-[11px] font-bold text-white backdrop-blur-xs">
                                        {{ $product->category->name }}
                                    </span>
                                @endif

                                @if ($photoCount > 0)
                                    <span class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 rounded-lg bg-slate-900/75 px-2.5 py-1 text-xs font-semibold text-white backdrop-blur-sm transition-colors group-hover:bg-[#3b2670]">
                                        <i data-lucide="images" class="h-3.5 w-3.5"></i>
                                        <span>{{ $photoCount }} {{ Str::plural('Photo', $photoCount) }}</span>
                                    </span>
                                @endif
                            </div>

                            <!-- Card Body -->
                            <div class="flex flex-1 flex-col p-5 sm:p-6">
                                <!-- Stock Status & Stock Quantity -->
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    @if ($inStock)
                                        <span class="inline-flex items-center gap-1.5 rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/70">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            In Stock
                                        </span>
                                        <span class="inline-flex items-center gap-1 rounded-md bg-[#f4f0ff] px-2.5 py-1 text-xs font-semibold text-[#3b2670]">
                                            Stock: {{ $product->stock }} pcs
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-md bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-600 ring-1 ring-rose-200/70">
                                            <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                            Out of Stock
                                        </span>
                                    @endif
                                </div>

                                <!-- Product Name -->
                                <h3 class="mt-3.5 font-display text-base font-semibold leading-snug tracking-tight text-slate-900 transition-colors group-hover:text-[#3b2670] sm:text-lg">
                                    {{ $product->title }}
                                </h3>

                                <!-- Price & Discounted Price -->
                                <div class="mt-auto pt-4">
                                    <div class="flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                        <div class="flex items-baseline gap-2">
                                            <span class="font-display text-lg font-bold text-[#3b2670] sm:text-xl">৳{{ number_format($effectivePrice) }}</span>
                                            @if ($savings > 0)
                                                <span class="text-xs text-slate-400 line-through sm:text-sm">৳{{ number_format($product->regular_price) }}</span>
                                            @endif
                                        </div>
                                        @if ($savings > 0)
                                            <span class="text-sm font-bold text-emerald-600 sm:text-[15px]">Save ৳{{ number_format($savings) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- ==================== PRODUCT MULTI-IMAGE GALLERY MODAL ==================== -->
    <div
        id="product-gallery-modal"
        class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modal-product-title"
    >
        <div class="relative w-full max-w-lg overflow-hidden rounded-2xl border border-white/15 bg-white shadow-2xl">
            <!-- Modal Header -->
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-3.5">
                <div class="min-w-0">
                    <h3 id="modal-product-title" class="truncate font-display text-sm font-bold text-slate-900 sm:text-base">
                        Product Name
                    </h3>
                    <div class="mt-0.5 flex items-center gap-2 text-xs">
                        <span id="modal-product-price" class="font-display font-bold text-[#3b2670]">৳0</span>
                        <span id="modal-product-old-price" class="text-slate-400 line-through"></span>
                        <span class="text-slate-300">•</span>
                        <span id="modal-product-stock" class="font-semibold text-emerald-600">In Stock</span>
                    </div>
                </div>

                <button
                    id="close-gallery-modal"
                    type="button"
                    aria-label="Close gallery"
                    class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-slate-100 text-slate-600 transition-colors hover:bg-rose-50 hover:text-rose-600"
                >
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <!-- Main 1:1 Image Viewer with Prev/Next Controls -->
            <div class="relative aspect-square w-full bg-slate-100">
                <img
                    id="modal-main-image"
                    src=""
                    alt="Product Preview"
                    class="h-full w-full object-cover"
                >

                <!-- Prev Button -->
                <button
                    id="modal-prev-btn"
                    type="button"
                    aria-label="Previous image"
                    class="absolute left-3 top-1/2 grid h-9 w-9 -translate-y-1/2 place-items-center rounded-full bg-slate-900/70 text-white shadow-md backdrop-blur-sm transition-colors hover:bg-[#3b2670]"
                >
                    <i data-lucide="chevron-left" class="h-5 w-5"></i>
                </button>

                <!-- Next Button -->
                <button
                    id="modal-next-btn"
                    type="button"
                    aria-label="Next image"
                    class="absolute right-3 top-1/2 grid h-9 w-9 -translate-y-1/2 place-items-center rounded-full bg-slate-900/70 text-white shadow-md backdrop-blur-sm transition-colors hover:bg-[#3b2670]"
                >
                    <i data-lucide="chevron-right" class="h-5 w-5"></i>
                </button>

                <!-- Image Counter Pill -->
                <span id="modal-image-counter" class="absolute bottom-3 left-1/2 -translate-x-1/2 rounded-full bg-slate-900/75 px-3 py-1 text-xs font-semibold text-white backdrop-blur-sm">
                    1 / 1
                </span>
            </div>

            <!-- Thumbnails Strip -->
            <div id="modal-thumbnails" class="flex items-center justify-center gap-2.5 overflow-x-auto bg-slate-50 px-5 py-3.5">
                <!-- Populated dynamically by JS -->
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Category Filter Logic
            const filterButtons = document.querySelectorAll('[data-product-filter]');
            const productCards = document.querySelectorAll('.product-card-item');

            filterButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const selected = btn.getAttribute('data-product-filter');

                    filterButtons.forEach((b) => {
                        const isSelected = b === btn;
                        b.classList.toggle('is-active', isSelected);
                        if (isSelected) {
                            b.classList.add('bg-[#3b2670]', 'border-[#3b2670]', 'text-white');
                            b.classList.remove('bg-white', 'text-slate-700');
                        } else {
                            b.classList.remove('bg-[#3b2670]', 'border-[#3b2670]', 'text-white');
                            b.classList.add('bg-white', 'text-slate-700');
                        }
                    });

                    productCards.forEach((card) => {
                        const category = card.getAttribute('data-product-category');
                        const shouldShow = selected === 'all' || category === selected;
                        card.classList.toggle('hidden', !shouldShow);
                        card.classList.toggle('flex', shouldShow);
                    });
                });
            });

            // 2. Product Multi-Image Lightbox Modal Logic
            const modal = document.getElementById('product-gallery-modal');
            const closeBtn = document.getElementById('close-gallery-modal');
            const mainImg = document.getElementById('modal-main-image');
            const thumbsContainer = document.getElementById('modal-thumbnails');
            const prevBtn = document.getElementById('modal-prev-btn');
            const nextBtn = document.getElementById('modal-next-btn');
            const counterEl = document.getElementById('modal-image-counter');
            const titleEl = document.getElementById('modal-product-title');
            const priceEl = document.getElementById('modal-product-price');
            const oldPriceEl = document.getElementById('modal-product-old-price');
            const stockEl = document.getElementById('modal-product-stock');

            let currentImages = [];
            let currentIndex = 0;

            const renderSlide = (index) => {
                if (!currentImages.length) return;
                currentIndex = (index + currentImages.length) % currentImages.length;
                mainImg.src = currentImages[currentIndex];
                counterEl.textContent = `${currentIndex + 1} / ${currentImages.length}`;

                thumbsContainer.querySelectorAll('button').forEach((thumbBtn, idx) => {
                    if (idx === currentIndex) {
                        thumbBtn.classList.add('ring-2', 'ring-[#3b2670]', 'opacity-100');
                        thumbBtn.classList.remove('opacity-60');
                    } else {
                        thumbBtn.classList.remove('ring-2', 'ring-[#3b2670]', 'opacity-100');
                        thumbBtn.classList.add('opacity-60');
                    }
                });
            };

            const openGalleryModal = (card) => {
                try {
                    currentImages = JSON.parse(card.getAttribute('data-product-images') || '[]');
                } catch (e) {
                    currentImages = [];
                }
                if (!currentImages.length) return;

                titleEl.textContent = card.getAttribute('data-product-title') || '';
                priceEl.textContent = card.getAttribute('data-product-price') || '';
                oldPriceEl.textContent = card.getAttribute('data-product-old-price') || '';
                stockEl.textContent = card.getAttribute('data-product-stock') || '';

                thumbsContainer.innerHTML = '';
                currentImages.forEach((imgUrl, idx) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'h-14 w-14 shrink-0 overflow-hidden rounded-lg border border-slate-200 transition-all hover:opacity-100';
                    btn.innerHTML = `<img src="${imgUrl}" alt="Thumbnail ${idx + 1}" class="h-full w-full object-cover">`;
                    btn.addEventListener('click', () => renderSlide(idx));
                    thumbsContainer.appendChild(btn);
                });

                renderSlide(0);
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            };

            const closeGalleryModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = '';
            };

            productCards.forEach((card) => {
                card.addEventListener('click', () => openGalleryModal(card));
            });

            if (prevBtn) prevBtn.addEventListener('click', (e) => { e.stopPropagation(); renderSlide(currentIndex - 1); });
            if (nextBtn) nextBtn.addEventListener('click', (e) => { e.stopPropagation(); renderSlide(currentIndex + 1); });
            if (closeBtn) closeBtn.addEventListener('click', closeGalleryModal);

            if (modal) {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) closeGalleryModal();
                });
            }

            document.addEventListener('keydown', (e) => {
                if (!modal || modal.classList.contains('hidden')) return;
                if (e.key === 'Escape') closeGalleryModal();
                if (e.key === 'ArrowLeft') renderSlide(currentIndex - 1);
                if (e.key === 'ArrowRight') renderSlide(currentIndex + 1);
            });
        });
    </script>
@endsection
