@extends('frontend.student.layout')

@section('student_content')
@php
    $isAuthenticatedStudent = isset($student) && $student !== null;
    $realNotifications = $studentNotifications ?? collect();
    $notiCount = $isAuthenticatedStudent ? $realNotifications->count() : 3;
@endphp
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="flex flex-col justify-between gap-4 rounded-2xl border border-[#3b2670]/12 bg-white p-5 shadow-[0_8px_26px_-10px_rgba(26,19,64,0.08)] sm:flex-row sm:items-center sm:p-6">
            <div>
                <h2 class="font-display text-lg font-bold tracking-tight text-slate-900 sm:text-xl">
                    Notifications &amp; Class Alerts
                </h2>
                <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">
                    Live Google Meet sessions, upcoming class routines, and payment reminders for your enrolled courses
                </p>
            </div>

            <div class="inline-flex w-fit items-center gap-2 rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-2 text-xs font-bold text-rose-600">
                <i data-lucide="bell-ring" class="h-4 w-4"></i>
                <span>{{ str_pad((string) $notiCount, 2, '0', STR_PAD_LEFT) }} Active {{ Str::plural('Alert', $notiCount) }}</span>
            </div>
        </div>

        @if ($isAuthenticatedStudent)
            <div class="space-y-3.5">
                @forelse ($realNotifications as $alert)
                    @php
                        $isLive = $alert['type'] === 'live';
                        $isPay = $alert['type'] === 'payment';
                        $cardBorder = $isLive ? 'border-rose-200' : ($isPay ? 'border-amber-200/80' : 'border-[#3b2670]/20');
                        $iconBg = $isLive ? 'bg-rose-50 text-rose-600 ring-rose-200' : ($isPay ? 'bg-amber-50 text-amber-700 ring-amber-200' : 'bg-[#f4f0ff] text-[#3b2670] ring-[#3b2670]/15');
                        $badgeCls = $isLive ? 'bg-rose-600 text-white' : ($isPay ? 'bg-amber-100 text-amber-800' : 'bg-[#f4f0ff] text-[#3b2670]');
                        $iconName = $isLive ? 'radio' : ($isPay ? 'alert-circle' : 'calendar-clock');
                    @endphp
                    <div class="flex flex-col justify-between gap-4 rounded-2xl border {{ $cardBorder }} bg-white p-4 shadow-[0_8px_24px_-12px_rgba(26,19,64,0.08)] sm:flex-row sm:items-center sm:p-5">
                        <div class="flex items-start gap-3.5">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl ring-1 {{ $iconBg }}">
                                <i data-lucide="{{ $iconName }}" class="h-5 w-5"></i>
                            </span>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded px-2 py-0.5 text-[11px] font-bold {{ $badgeCls }}">
                                        {{ $alert['badge'] }}
                                    </span>
                                    <span class="text-xs font-semibold text-slate-500">{{ $alert['course'] }}</span>
                                    <span class="text-xs text-slate-400">• {{ $alert['time_label'] }}</span>
                                </div>
                                <h3 class="mt-1 font-display text-sm font-bold text-slate-900 sm:text-base">
                                    {{ $alert['title'] }}
                                </h3>
                                <p class="mt-0.5 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                    {{ $alert['message'] }}
                                </p>
                            </div>
                        </div>

                        <a href="{{ $alert['action_url'] }}"
                           @if (! empty($alert['external'])) target="_blank" rel="noopener noreferrer" @endif
                           class="inline-flex shrink-0 items-center justify-center gap-1.5 whitespace-nowrap rounded-lg {{ $isLive ? 'bg-rose-600 text-white hover:bg-rose-700' : 'border border-[#3b2670]/20 bg-[#f4f0ff] text-[#3b2670] hover:bg-[#3b2670] hover:text-white' }} px-4 py-2 text-xs font-semibold transition-colors">
                            <span>{{ $alert['action_label'] }}</span>
                            <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-200 bg-white p-10 text-center">
                        <div class="mx-auto grid h-12 w-12 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                            <i data-lucide="bell" class="h-6 w-6"></i>
                        </div>
                        <h3 class="mt-3 font-display text-base font-bold text-slate-900">No Active Alerts</h3>
                        <p class="mt-1 text-xs text-slate-500">Live Google Meet class links, scheduled routines, and payment notices will appear here.</p>
                    </div>
                @endforelse
            </div>
        @else
            <!-- Preview Notifications -->
            <div class="space-y-3.5">
                <div class="flex flex-col justify-between gap-4 rounded-2xl border border-rose-200/80 bg-white p-4 shadow-[0_8px_24px_-12px_rgba(26,19,64,0.08)] sm:flex-row sm:items-center sm:p-5">
                    <div class="flex items-start gap-3.5">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-rose-50 text-rose-600 ring-1 ring-rose-200">
                            <i data-lucide="alert-circle" class="h-5 w-5"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded bg-rose-100 px-2 py-0.5 text-[11px] font-bold text-rose-700">Payment Alert</span>
                                <span class="text-xs text-slate-400">• Today, 10:30 AM</span>
                            </div>
                            <h3 class="mt-1 font-display text-sm font-bold text-slate-900 sm:text-base">
                                November 2026 Monthly Tuition Fee Reminder (৳1,500 Due)
                            </h3>
                            <p class="mt-0.5 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                Your November 2026 monthly tuition fee for HSC Physics 1st Paper Master Batch is due.
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('student.orders') }}" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-2 text-xs font-semibold text-rose-700 transition-colors hover:bg-rose-600 hover:text-white">
                        <span>View Payment</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
