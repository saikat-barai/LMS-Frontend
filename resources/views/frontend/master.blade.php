<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
@php
    $siteSettings = \App\Models\Setting::allMap();
    $siteLogoUrl = \App\Models\Setting::logoUrl();
    $siteFaviconUrl = \App\Models\Setting::faviconUrl();
@endphp
    <title>@yield('title', $siteSettings['site_name'] . ' - ' . $siteSettings['site_tagline'])</title>
    <meta name="description" content="{{ $siteSettings['site_description'] }}">
    @if ($siteFaviconUrl)
        <link rel="icon" type="image/webp" href="{{ $siteFaviconUrl }}">
    @endif

    <!-- Google Fonts: Manrope & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Manrope', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['Outfit', 'Manrope', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            DEFAULT: '#8b5cf6',
                            glow: '#e879f9',
                            dark: '#7c3aed',
                            light: '#c4b5fd',
                        },
                        secondary: {
                            DEFAULT: '#fb923c',
                            foreground: '#431407',
                        },
                        surface: '#f7f5ff',
                        'surface-2': '#f0ebff',
                        card: '#ffffff',
                        border: '#ebe6ff',
                        foreground: '#1e1635',
                        'muted-foreground': '#6f6785',
                    },
                    boxShadow: {
                        soft: '0 8px 24px -10px rgba(139, 92, 246, 0.18)',
                        card: '0 10px 30px -10px rgba(30, 22, 53, 0.08)',
                        elegant: '0 24px 48px -20px rgba(139, 92, 246, 0.3)',
                        glow: '0 0 40px rgba(232, 121, 249, 0.28)',
                    }
                }
            }
        }
    </script>

    <!-- Swiper CSS CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/style.css') }}?v={{ filemtime(public_path('assets/frontend/css/style.css')) }}">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Phosphor Icons (stats / course cards) -->
    <script src="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1"></script>
</head>

<body class="min-h-screen bg-soft-gradient text-foreground font-sans antialiased selection:bg-primary/20 selection:text-primary">

    <!-- ==================== HEADER ==================== -->
    <header id="main-header" class="site-header">
        <div id="header-pill" class="header-bar">
            <div id="header-content" class="header-inner">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="header-logo">
                    <img src="{{ $siteLogoUrl }}" alt="{{ $siteSettings['site_name'] }}" width="122" height="40" class="header-logo-img h-9 w-auto object-contain sm:h-10 lg:h-11">
                </a>

                <!-- Desktop Navigation -->
                <nav class="header-nav" aria-label="Primary">
                    <a href="{{ route('home') }}" data-nav-target="home" class="desktop-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">
                        Home
                        <span class="active-indicator {{ request()->routeIs('home') ? '' : 'is-hidden' }}"></span>
                    </a>
                    <a href="{{ route('courses') }}" data-nav-target="courses" class="desktop-nav-link {{ request()->routeIs('courses*') ? 'is-active' : '' }}">
                        Courses
                        <span class="active-indicator {{ request()->routeIs('courses*') ? '' : 'is-hidden' }}"></span>
                    </a>
                    <a href="{{ route('instructors') }}" data-nav-target="instructors" class="desktop-nav-link {{ request()->routeIs('instructors*') ? 'is-active' : '' }}">
                        Instructors
                        <span class="active-indicator {{ request()->routeIs('instructors*') ? '' : 'is-hidden' }}"></span>
                    </a>
                    <a href="{{ route('products') }}" data-nav-target="products" class="desktop-nav-link {{ request()->routeIs('products*') ? 'is-active' : '' }}">
                        Products
                        <span class="active-indicator {{ request()->routeIs('products*') ? '' : 'is-hidden' }}"></span>
                    </a>
                    <a href="{{ route('exams') }}" data-nav-target="exams" class="desktop-nav-link {{ request()->routeIs('exams') ? 'is-active' : '' }}">
                        Exams
                        <span class="active-indicator {{ request()->routeIs('exams') ? '' : 'is-hidden' }}"></span>
                    </a>
                    <a href="{{ route('ebooks') }}" data-nav-target="ebooks" class="desktop-nav-link {{ request()->routeIs('ebooks') ? 'is-active' : '' }}">
                        E-Books
                        <span class="active-indicator {{ request()->routeIs('ebooks') ? '' : 'is-hidden' }}"></span>
                    </a>
                </nav>

                <!-- Action Buttons -->
                <div class="header-actions">
                    @if (Auth::guard('student')->check())
                        <a href="{{ route('student.dashboard') }}" class="header-cta-btn">Dashboard</a>
                    @else
                        <a href="{{ route('student.login') }}" class="header-cta-btn">Login</a>
                    @endif
                    <button id="mobile-menu-btn" type="button" aria-label="Open menu" aria-expanded="false" class="header-menu-btn">
                        <i id="menu-icon-open" data-lucide="align-right" class="header-menu-icon"></i>
                        <i id="menu-icon-close" data-lucide="x" class="header-menu-icon is-hidden"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Dropdown Menu -->
        <div id="mobile-menu" class="header-mobile-menu is-hidden">
            <nav class="header-mobile-nav">
                <a href="{{ route('home') }}" class="header-mobile-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
                <a href="{{ route('courses') }}" class="header-mobile-link {{ request()->routeIs('courses*') ? 'is-active' : '' }}">Courses</a>
                <a href="{{ route('instructors') }}" class="header-mobile-link {{ request()->routeIs('instructors*') ? 'is-active' : '' }}">Instructors</a>
                <a href="{{ route('products') }}" class="header-mobile-link {{ request()->routeIs('products*') ? 'is-active' : '' }}">Products</a>
                <a href="{{ route('exams') }}" class="header-mobile-link {{ request()->routeIs('exams') ? 'is-active' : '' }}">Exams</a>
                <a href="{{ route('ebooks') }}" class="header-mobile-link {{ request()->routeIs('ebooks') ? 'is-active' : '' }}">E-Books</a>
                <div class="header-mobile-cta">
                    @if (Auth::guard('student')->check())
                        <a href="{{ route('student.dashboard') }}" class="header-cta-btn header-cta-btn--block">Dashboard</a>
                    @else
                        <a href="{{ route('student.login') }}" class="header-cta-btn header-cta-btn--block">Login</a>
                    @endif
                </div>
            </nav>
        </div>
    </header>

    <!-- ==================== MAIN CONTENT ==================== -->
    <main id="main-content" class="site-main">
        @yield('content')
    </main>

    <!-- ==================== FOOTER ==================== -->
    <footer class="site-footer w-full border-t border-[#3b2670]/20 bg-[#160f30] text-white">
        <div class="container-lms pt-10 pb-4 sm:py-12">
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-[1.4fr_0.85fr_0.95fr_1.2fr] lg:gap-10">
                <!-- 1. Brand & Social Media -->
                <div>
                    <a href="{{ route('home') }}" class="inline-flex items-center">
                        <div class="inline-flex items-center rounded-xl bg-white px-3 py-1.5 shadow-sm ring-1 ring-white/20 transition-transform duration-200 hover:scale-[1.02]">
                            <img src="{{ $siteLogoUrl }}" alt="{{ $siteSettings['site_name'] }}" width="130" height="42" class="h-9 w-auto object-contain sm:h-10">
                        </div>
                    </a>
                    <p class="mt-3.5 max-w-xs text-[0.95rem] leading-relaxed text-slate-300/90">
                        {{ $siteSettings['site_description'] }}
                    </p>
                    <div class="mt-5 flex items-center gap-3">
                        <a href="{{ $siteSettings['facebook_url'] ?: '#' }}" @if ($siteSettings['facebook_url']) target="_blank" rel="noopener noreferrer" @endif aria-label="Facebook" class="grid h-10 w-10 place-items-center rounded-full border border-white/20 bg-white/5 text-slate-100 transition-all duration-200 hover:-translate-y-0.5 hover:border-[#2563eb] hover:bg-[#2563eb] hover:text-white">
                            <i class="ph-fill ph-facebook-logo text-[1.3rem] leading-none"></i>
                        </a>
                        <a href="{{ $siteSettings['youtube_url'] ?: '#' }}" @if ($siteSettings['youtube_url']) target="_blank" rel="noopener noreferrer" @endif aria-label="YouTube" class="grid h-10 w-10 place-items-center rounded-full border border-white/20 bg-white/5 text-slate-100 transition-all duration-200 hover:-translate-y-0.5 hover:border-[#ef4444] hover:bg-[#ef4444] hover:text-white">
                            <i class="ph-fill ph-youtube-logo text-[1.3rem] leading-none"></i>
                        </a>
                        <a href="{{ $siteSettings['instagram_url'] ?: '#' }}" @if ($siteSettings['instagram_url']) target="_blank" rel="noopener noreferrer" @endif aria-label="Instagram" class="grid h-10 w-10 place-items-center rounded-full border border-white/20 bg-white/5 text-slate-100 transition-all duration-200 hover:-translate-y-0.5 hover:border-pink-500 hover:bg-pink-600 hover:text-white">
                            <i class="ph-fill ph-instagram-logo text-[1.3rem] leading-none"></i>
                        </a>
                        <a href="{{ $siteSettings['linkedin_url'] ?: '#' }}" @if ($siteSettings['linkedin_url']) target="_blank" rel="noopener noreferrer" @endif aria-label="LinkedIn" class="grid h-10 w-10 place-items-center rounded-full border border-white/20 bg-white/5 text-slate-100 transition-all duration-200 hover:-translate-y-0.5 hover:border-sky-500 hover:bg-sky-600 hover:text-white">
                            <i class="ph-fill ph-linkedin-logo text-[1.3rem] leading-none"></i>
                        </a>
                    </div>
                </div>

                <!-- 2. Quick Links -->
                <div>
                    <h4 class="font-display text-base font-semibold tracking-wide text-white sm:text-[1.05rem]">Quick Links</h4>
                    <ul class="mt-4 space-y-2.5">
                        <li><a href="#" class="text-[0.95rem] text-slate-300/90 transition-colors hover:text-white">About Us</a></li>
                        <li><a href="{{ route('courses') }}" class="text-[0.95rem] text-slate-300/90 transition-colors hover:text-white">All Courses</a></li>
                        <li><a href="{{ route('instructors') }}" class="text-[0.95rem] text-slate-300/90 transition-colors hover:text-white">Instructors</a></li>
                        <li><a href="{{ route('products') }}" class="text-[0.95rem] text-slate-300/90 transition-colors hover:text-white">Products</a></li>
                        <li><a href="#" class="text-[0.95rem] text-slate-300/90 transition-colors hover:text-white">Contact Us</a></li>
                    </ul>
                </div>

                <!-- 3. Legal & Policies -->
                <div>
                    <h4 class="font-display text-base font-semibold tracking-wide text-white sm:text-[1.05rem]">Legal &amp; Policy</h4>
                    @php
                        $activePolicySlugs = \Illuminate\Support\Facades\Schema::hasTable('policy_pages')
                            ? \App\Models\PolicyPage::query()->where('status', \App\Enums\ClassStatus::Active)->pluck('slug')->all()
                            : [\App\Models\PolicyPage::SLUG_TERMS, \App\Models\PolicyPage::SLUG_REFUND];
                    @endphp
                    <ul class="mt-4 space-y-2.5">
                        @if (in_array(\App\Models\PolicyPage::SLUG_TERMS, $activePolicySlugs, true))
                            <li><a href="{{ route('policies.terms') }}" class="text-[0.95rem] text-slate-300/90 transition-colors hover:text-white">Terms &amp; Conditions</a></li>
                        @endif
                        @if (in_array(\App\Models\PolicyPage::SLUG_REFUND, $activePolicySlugs, true))
                            <li><a href="{{ route('policies.refund') }}" class="text-[0.95rem] text-slate-300/90 transition-colors hover:text-white">Refund Policy</a></li>
                        @endif
                        <li><a href="#" class="text-[0.95rem] text-slate-300/90 transition-colors hover:text-white">Privacy Policy</a></li>
                        <li><a href="#" class="text-[0.95rem] text-slate-300/90 transition-colors hover:text-white">Help &amp; FAQ</a></li>
                    </ul>
                </div>

                <!-- 4. Contact Information -->
                <div>
                    <h4 class="font-display text-base font-semibold tracking-wide text-white sm:text-[1.05rem]">Contact Us</h4>
                    <ul class="mt-4 space-y-3 text-[0.95rem] text-slate-300/90">
                        @if ($siteSettings['support_phone'])
                            <li class="flex items-start gap-2.5">
                                <i data-lucide="phone" class="mt-1 h-4 w-4 shrink-0 text-[#c4b5fd]"></i>
                                <a href="tel:{{ preg_replace('/[^+\d]/', '', $siteSettings['support_phone']) }}" class="transition-colors hover:text-white">
                                    {{ $siteSettings['support_phone'] }}@if ($siteSettings['support_hours']) ({{ $siteSettings['support_hours'] }})@endif
                                </a>
                            </li>
                        @endif
                        @if ($siteSettings['support_email'])
                            <li class="flex items-start gap-2.5">
                                <i data-lucide="mail" class="mt-1 h-4 w-4 shrink-0 text-[#c4b5fd]"></i>
                                <a href="mailto:{{ $siteSettings['support_email'] }}" class="transition-colors hover:text-white">{{ $siteSettings['support_email'] }}</a>
                            </li>
                        @endif
                        @if ($siteSettings['office_address'])
                            <li class="flex items-start gap-2.5">
                                <i data-lucide="map-pin" class="mt-1 h-4 w-4 shrink-0 text-[#c4b5fd]"></i>
                                <span>{{ $siteSettings['office_address'] }}</span>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <!-- Bottom Copyright Bar -->
            <div class="mt-8 border-t border-white/10 pt-6 text-center">
                <p class="text-xs text-slate-300/80 sm:text-sm">© {{ date('Y') }} {{ $siteSettings['footer_copyright'] ?: ($siteSettings['site_name'] . '. All rights reserved.') }}</p>
            </div>
        </div>
    </footer>

    <!-- ==================== MOBILE APP BOTTOM NAVIGATION BAR ==================== -->
    <nav aria-label="Mobile Bottom Navigation" class="mobile-bottom-nav lg:hidden">
        <div class="mobile-bottom-nav-inner">
            <a href="{{ route('home') }}" class="mobile-bottom-link {{ request()->routeIs('home') ? 'is-active' : '' }}" data-bottom-nav="home">
                <i class="ph ph-house-simple mobile-bottom-icon"></i>
                <span class="mobile-bottom-label">Home</span>
            </a>

            <a href="{{ route('courses') }}" class="mobile-bottom-link {{ request()->routeIs('courses*') ? 'is-active' : '' }}" data-bottom-nav="courses">
                <i data-lucide="book-open" class="mobile-bottom-icon"></i>
                <span class="mobile-bottom-label">Courses</span>
            </a>

            <a href="{{ route('instructors') }}" class="mobile-bottom-link {{ request()->routeIs('instructors*') ? 'is-active' : '' }}" data-bottom-nav="instructors">
                <i data-lucide="users" class="mobile-bottom-icon"></i>
                <span class="mobile-bottom-label">Teachers</span>
            </a>

            <a href="{{ route('student.dashboard') }}" class="mobile-bottom-link {{ request()->routeIs('student.*') ? 'is-active' : '' }}" data-bottom-nav="login">
                <i data-lucide="user" class="mobile-bottom-icon"></i>
                <span class="mobile-bottom-label">Profile</span>
            </a>
        </div>
    </nav>

    <!-- Swiper JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!-- Main JavaScript File -->
    <script src="{{ asset('assets/frontend/js/main.js') }}?v={{ filemtime(public_path('assets/frontend/js/main.js')) }}"></script>
</body>

</html>