@extends('frontend.master')

@section('title', $pageTitle . ' — Upcoming | Zihad Academy')

@section('content')
    <div class="relative bg-gradient-to-b from-purple-50/70 via-slate-50 to-slate-50/40 min-h-[calc(100vh-140px)] flex items-center">
        <div class="w-full max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16 sm:pt-28 lg:pt-32 lg:pb-20">
            <div class="rounded-2xl sm:rounded-3xl bg-white border border-slate-200/80 shadow-sm overflow-hidden text-center">
                <div class="bg-gradient-to-r from-[#1a1340] via-[#2a1c58] to-[#3b2670] px-6 py-8 sm:px-10 sm:py-10 text-white">
                    <div class="mx-auto grid h-14 w-14 sm:h-16 sm:w-16 place-items-center rounded-2xl border border-white/20 bg-white/10 shadow-inner">
                        <i class="ph-fill {{ $icon }} text-2xl sm:text-3xl text-purple-200"></i>
                    </div>

                    <span class="mt-4 inline-flex items-center gap-1.5 rounded-full border border-purple-300/30 bg-purple-400/15 px-3.5 py-1 text-[11px] font-bold uppercase tracking-wider text-purple-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        Upcoming
                    </span>

                    <h1 class="mt-3 font-display text-2xl sm:text-3xl font-extrabold tracking-tight">
                        {{ $heading }}
                    </h1>
                </div>

                <div class="px-6 py-7 sm:px-10 sm:py-9">
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-lg mx-auto">
                        {{ $subtitle }}
                    </p>

                    <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                        <a href="{{ route('courses') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#3b2670] hover:bg-[#2a1a54] text-white font-bold px-5 py-2.5 text-xs sm:text-sm transition-colors shadow-sm">
                            <i class="ph-bold ph-graduation-cap text-base"></i>
                            <span>Explore Courses</span>
                        </a>
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold px-5 py-2.5 text-xs sm:text-sm transition-colors">
                            <i class="ph-bold ph-house text-base"></i>
                            <span>Back to Home</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
