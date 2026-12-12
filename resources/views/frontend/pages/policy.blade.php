@extends('frontend.master')

@section('title', ($page->title ?? $fallbackLabel) . ' — Zihad Academy')

@section('content')
    <div class="relative bg-gradient-to-b from-purple-50/70 via-slate-50 to-slate-50/40 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-14 sm:pt-28 lg:pt-32 lg:pb-20">
            {{-- Breadcrumb --}}
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-slate-500 mb-5 sm:mb-6">
                <a href="{{ route('home') }}" class="hover:text-[#3b2670] transition-colors">Home</a>
                <span>/</span>
                <span class="font-semibold text-slate-800">{{ $page->title }}</span>
            </nav>

            {{-- Main Policy Document Card --}}
            <article class="rounded-2xl sm:rounded-3xl bg-white border border-slate-200/80 shadow-sm overflow-hidden">
                <header class="bg-gradient-to-r from-[#1a1340] via-[#2a1c58] to-[#3b2670] px-6 py-7 sm:px-9 sm:py-9 text-white">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-purple-200">
                        <i class="ph-fill ph-shield-check text-sm"></i>
                        Zihad Academy Policy
                    </span>

                    <h1 class="mt-3 font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight">
                        {{ $page->title }}
                    </h1>

                    @if ($page->updated_at)
                        <p class="mt-2 text-xs sm:text-sm text-purple-200/90">
                            Last updated: {{ $page->updated_at->format('d M Y') }}
                        </p>
                    @endif
                </header>

                <div class="p-6 sm:p-9">
                    @if ($page->description)
                        <div class="prose prose-sm sm:prose-base prose-slate max-w-none leading-relaxed prose-headings:font-display prose-headings:text-slate-900 prose-a:text-[#3b2670] prose-a:font-semibold">
                            {!! $page->description !!}
                        </div>
                    @else
                        <p class="text-sm text-slate-500">Policy content will be updated soon.</p>
                    @endif

                    <div class="mt-8 pt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <a href="{{ route('courses') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#3b2670] hover:bg-[#2a1a54] text-white font-bold px-5 py-2.5 text-xs sm:text-sm transition-colors">
                            <i class="ph ph-arrow-left text-base"></i>
                            <span>Browse Courses</span>
                        </a>

                        @if ($page->slug === \App\Models\PolicyPage::SLUG_TERMS)
                            <a href="{{ route('policies.refund') }}" class="text-xs sm:text-sm font-bold text-[#3b2670] hover:underline">
                                View Refund Policy →
                            </a>
                        @else
                            <a href="{{ route('policies.terms') }}" class="text-xs sm:text-sm font-bold text-[#3b2670] hover:underline">
                                View Terms &amp; Conditions →
                            </a>
                        @endif
                    </div>
                </div>
            </article>
        </div>
    </div>
@endsection
