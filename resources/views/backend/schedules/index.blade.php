@extends('backend.master')

@section('title', 'Class Schedule - Z Academy Admin')
@section('page_title', 'Class Schedule')

@section('content')
    <div class="space-y-6">
        <!-- KPI Cards -->
        <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Schedules</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                        <i data-lucide="calendar-clock" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-slate-900">{{ number_format($totalSchedules) }}</div>
                <div class="mt-1 text-xs text-slate-500">Asia/Dhaka routine</div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Live Now</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-rose-50 text-rose-600">
                        <i data-lucide="radio" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-rose-600">{{ number_format($liveCount) }}</div>
                <div class="mt-1 text-xs text-slate-500">Active live sessions</div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Online Upcoming</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-sky-50 text-sky-600">
                        <i data-lucide="video" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-slate-900">{{ number_format($upcomingOnlineCount) }}</div>
                <div class="mt-1 text-xs text-slate-500">With Google Meet links</div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Offline Upcoming</span>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i data-lucide="building-2" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 font-display text-2xl font-bold text-slate-900">{{ number_format($upcomingOfflineCount) }}</div>
                <div class="mt-1 text-xs text-slate-500">Campus classroom routine</div>
            </div>
        </div>

        <!-- Schedule List Card -->
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#f4f0ff] text-[#3b2670]">
                        <i data-lucide="calendar-days" class="h-5 w-5"></i>
                    </span>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="font-display text-base font-bold text-slate-900">Class Routines &amp; Live Links</h2>
                            <span class="rounded-full bg-[#f4f0ff] px-2.5 py-0.5 text-xs font-bold text-[#3b2670]">
                                {{ $schedules->total() }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Schedule date &amp; time for online (Google Meet) and offline campus classes</p>
                    </div>
                </div>

                <button
                    type="button"
                    onclick="openScheduleModal()"
                    class="inline-flex h-10 cursor-pointer items-center gap-2 whitespace-nowrap rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-[#2a1a54] sm:text-sm"
                >
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    <span>Add Class Schedule</span>
                </button>
            </div>

            <!-- Single-Row Filter Toolbar -->
            <form method="GET" action="{{ route('admin.schedules.index') }}" class="border-b border-slate-100 bg-slate-50/50 px-5 py-3 sm:px-6">
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative min-w-[200px] flex-1">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <i data-lucide="search" class="h-4 w-4"></i>
                        </span>
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Search topic, course, or room..."
                            class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-white pl-9 pr-3.5 text-xs font-medium text-slate-800"
                        >
                    </div>

                    <select name="course_id" class="admin-input h-10 w-auto min-w-[165px] shrink-0 rounded-xl border border-slate-200 bg-white pl-3.5 pr-9 text-xs font-semibold text-slate-700">
                        <option value="">All Courses</option>
                        @foreach ($courses as $courseItem)
                            <option value="{{ $courseItem->id }}" {{ (string) $courseFilter === (string) $courseItem->id ? 'selected' : '' }}>
                                {{ $courseItem->title }}
                            </option>
                        @endforeach
                    </select>

                    <select name="mode" class="admin-input h-10 w-auto min-w-[130px] shrink-0 rounded-xl border border-slate-200 bg-white pl-3.5 pr-9 text-xs font-semibold text-slate-700">
                        <option value="all" {{ $modeFilter === 'all' ? 'selected' : '' }}>Online &amp; Offline</option>
                        <option value="online" {{ $modeFilter === 'online' ? 'selected' : '' }}>Online (Meet)</option>
                        <option value="offline" {{ $modeFilter === 'offline' ? 'selected' : '' }}>Offline (Campus)</option>
                    </select>

                    <select name="timeframe" class="admin-input h-10 w-auto min-w-[135px] shrink-0 rounded-xl border border-slate-200 bg-white pl-3.5 pr-9 text-xs font-semibold text-slate-700">
                        <option value="all" {{ $timeframe === 'all' ? 'selected' : '' }}>All Timeframes</option>
                        <option value="today" {{ $timeframe === 'today' ? 'selected' : '' }}>Today</option>
                        <option value="upcoming" {{ $timeframe === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="live" {{ $timeframe === 'live' ? 'selected' : '' }}>Live Only</option>
                        <option value="completed" {{ $timeframe === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>

                    <button type="submit" class="inline-flex h-10 shrink-0 cursor-pointer items-center gap-1.5 whitespace-nowrap rounded-xl bg-[#3b2670] px-4 text-xs font-semibold text-white transition hover:bg-[#2a1a54]">
                        <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                        <span>Filter</span>
                    </button>

                    @if ($search !== '' || $modeFilter !== 'all' || ! empty($courseFilter) || $timeframe !== 'all')
                        <a href="{{ route('admin.schedules.index') }}" class="inline-flex h-10 shrink-0 items-center whitespace-nowrap rounded-xl border border-slate-200 bg-white px-3.5 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            @if ($errors->any())
                <div class="border-b border-rose-200 bg-rose-50 px-5 py-3 text-xs font-semibold text-rose-700 sm:px-6">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full min-w-[980px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">Date &amp; Time (Dhaka)</th>
                            <th class="px-4 py-3.5">Topic &amp; Course</th>
                            <th class="px-4 py-3.5">Instructor</th>
                            <th class="px-4 py-3.5">Mode &amp; Link / Room</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($schedules as $schedule)
                            @php
                                $effStatus = $schedule->effectiveStatus();
                                $statusBadge = match ($effStatus) {
                                    'live' => 'bg-rose-50 text-rose-600 ring-rose-200',
                                    'completed' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                    'cancelled' => 'bg-slate-100 text-slate-500 ring-slate-200',
                                    default => 'bg-purple-50 text-[#3b2670] ring-purple-200',
                                };
                                $editPayload = [
                                    'action' => route('admin.schedules.update', $schedule),
                                    'course_id' => $schedule->course_id,
                                    'admin_id' => $schedule->admin_id,
                                    'subject_id' => $schedule->subject_id,
                                    'title' => $schedule->title,
                                    'mode' => $schedule->mode,
                                    'scheduled_date' => $schedule->scheduled_date?->format('Y-m-d'),
                                    'start_time' => substr((string) $schedule->start_time, 0, 5),
                                    'end_time' => $schedule->end_time ? substr((string) $schedule->end_time, 0, 5) : '',
                                    'meeting_link' => $schedule->meeting_link ?? '',
                                    'location' => $schedule->location ?? '',
                                    'notes' => $schedule->notes ?? '',
                                    'status' => $schedule->status,
                                ];
                            @endphp
                            <tr class="transition-colors hover:bg-slate-50/70">
                                <td class="px-5 py-4 text-xs whitespace-nowrap">
                                    <div class="font-bold text-slate-900">
                                        {{ $schedule->scheduled_date?->format('d M Y (D)') }}
                                    </div>
                                    <div class="mt-0.5 font-semibold text-[#3b2670]">
                                        {{ $schedule->timeRangeLabel() }}
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-xs">
                                    <div class="font-bold text-slate-900">{{ $schedule->title }}</div>
                                    <div class="mt-0.5 text-slate-500">
                                        {{ $schedule->course?->title ?? 'Course' }}
                                        @if ($schedule->subject)
                                            • {{ $schedule->subject->name }}
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-xs whitespace-nowrap font-semibold text-slate-700">
                                    {{ $schedule->instructor?->name ?? 'Assigned Faculty' }}
                                </td>
                                <td class="px-4 py-4 text-xs">
                                    @if ($schedule->isOnline())
                                        <span class="inline-flex items-center gap-1 whitespace-nowrap rounded-md bg-sky-50 px-2 py-0.5 font-bold text-sky-700">
                                            <i data-lucide="video" class="h-3 w-3"></i>
                                            Online
                                        </span>
                                        @if ($schedule->meeting_link)
                                            <div class="mt-1">
                                                <a href="{{ $schedule->meeting_link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-semibold text-[#3b2670] hover:underline">
                                                    <span>Open Google Meet</span>
                                                    <i data-lucide="external-link" class="h-3 w-3"></i>
                                                </a>
                                            </div>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center gap-1 whitespace-nowrap rounded-md bg-emerald-50 px-2 py-0.5 font-bold text-emerald-700">
                                            <i data-lucide="building-2" class="h-3 w-3"></i>
                                            Offline
                                        </span>
                                        @if ($schedule->location)
                                            <div class="mt-1 text-slate-500">{{ $schedule->location }}</div>
                                        @endif
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1 text-xs font-bold ring-1 {{ $statusBadge }}">
                                        @if ($effStatus === 'live')
                                            <span class="h-1.5 w-1.5 animate-ping rounded-full bg-rose-600"></span>
                                            LIVE NOW
                                        @else
                                            {{ ucfirst($effStatus) }}
                                        @endif
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if ($effStatus === 'scheduled')
                                            <form action="{{ route('admin.schedules.status', $schedule) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="live">
                                                <button type="submit" class="inline-flex h-8 cursor-pointer items-center gap-1 whitespace-nowrap rounded-lg bg-rose-600 px-2.5 text-xs font-semibold text-white transition hover:bg-rose-700">
                                                    <i data-lucide="radio" class="h-3.5 w-3.5"></i>
                                                    <span>Go Live</span>
                                                </button>
                                            </form>
                                        @elseif ($effStatus === 'live')
                                            <form action="{{ route('admin.schedules.status', $schedule) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" class="inline-flex h-8 cursor-pointer items-center gap-1 whitespace-nowrap rounded-lg bg-emerald-600 px-2.5 text-xs font-semibold text-white transition hover:bg-emerald-700">
                                                    <i data-lucide="check" class="h-3.5 w-3.5"></i>
                                                    <span>End Class</span>
                                                </button>
                                            </form>
                                        @endif

                                        <button
                                            type="button"
                                            onclick='openScheduleModal(@json($editPayload))'
                                            class="inline-flex h-8 cursor-pointer items-center gap-1 whitespace-nowrap rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-700 transition hover:border-[#3b2670]/40 hover:text-[#3b2670]"
                                        >
                                            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                        </button>

                                        <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" onsubmit="return confirm('Delete this class schedule?');">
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
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">
                                    No class schedules created yet. Click Add Class Schedule to create your first class routine.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $schedules->links('backend.partials.pagination') }}
        </div>
    </div>

    <!-- Create / Edit Class Schedule Modal -->
    <div id="class-schedule-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">
        <div class="relative flex max-h-[92vh] w-full max-w-2xl flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
            <div class="flex shrink-0 items-center justify-between border-b border-slate-100 bg-gradient-to-r from-[#3b2670] to-[#5b3ea6] px-5 py-4 text-white">
                <h3 id="schedule-modal-heading" class="font-display text-base font-bold">Add Class Schedule</h3>
                <button type="button" onclick="closeScheduleModal()" class="grid h-8 w-8 cursor-pointer place-items-center rounded-full bg-white/15 hover:bg-white/25">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <form id="class-schedule-form" action="{{ route('admin.schedules.store') }}" method="POST" class="flex flex-1 flex-col overflow-hidden">
                @csrf
                <input type="hidden" name="_method" id="schedule-modal-method" value="POST">

                <div class="flex-1 space-y-4 overflow-y-auto p-5 sm:p-6">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-12">
                        <div class="sm:col-span-7">
                            <label for="sched-course" class="mb-1 block text-xs font-bold text-slate-700">Course / Combo <span class="text-rose-500">*</span></label>
                            <select id="sched-course" name="course_id" required onchange="syncScheduleModeFromCourse()" class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 pl-3.5 pr-9 text-xs font-semibold text-slate-800 sm:text-sm">
                                <option value="">Select course or combo...</option>
                                @foreach ($courses as $courseItem)
                                    <option value="{{ $courseItem->id }}" data-delivery-mode="{{ $courseItem->delivery_mode ?? 'online' }}">
                                        {{ $courseItem->title }} ({{ ucfirst($courseItem->delivery_mode ?? 'online') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-5">
                            <label for="sched-mode" class="mb-1 block text-xs font-bold text-slate-700">Class Mode <span class="text-rose-500">*</span></label>
                            <select id="sched-mode" name="mode" required onchange="toggleScheduleModeFields()" class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 pl-3.5 pr-9 text-xs font-semibold text-slate-800 sm:text-sm">
                                <option value="online">Online (Google Meet)</option>
                                <option value="offline">Offline (Campus)</option>
                            </select>
                        </div>

                        <div class="sm:col-span-12">
                            <label for="sched-title" class="mb-1 block text-xs font-bold text-slate-700">Class Topic / Lecture Title <span class="text-rose-500">*</span></label>
                            <input id="sched-title" name="title" type="text" required placeholder="e.g., Physics 1st Paper: Vector Lecture 08" class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm font-medium text-slate-900">
                        </div>

                        <div class="sm:col-span-4">
                            <label for="sched-date" class="mb-1 block text-xs font-bold text-slate-700">Date <span class="text-rose-500">*</span></label>
                            <input id="sched-date" name="scheduled_date" type="date" required value="{{ now()->format('Y-m-d') }}" class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 text-sm font-semibold text-slate-900">
                        </div>

                        <div class="sm:col-span-4">
                            <label for="sched-start" class="mb-1 block text-xs font-bold text-slate-700">Start Time (Dhaka) <span class="text-rose-500">*</span></label>
                            <input id="sched-start" name="start_time" type="time" required value="20:30" class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 text-sm font-semibold text-slate-900">
                        </div>

                        <div class="sm:col-span-4">
                            <label for="sched-end" class="mb-1 block text-xs font-bold text-slate-700">End Time</label>
                            <input id="sched-end" name="end_time" type="time" class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 text-sm font-semibold text-slate-900">
                        </div>

                        <div class="sm:col-span-4">
                            <label for="sched-instructor" class="mb-1 block text-xs font-bold text-slate-700">Instructor</label>
                            <select id="sched-instructor" name="admin_id" class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 pl-3.5 pr-9 text-xs font-semibold text-slate-800">
                                <option value="">Optional</option>
                                @foreach ($instructors as $inst)
                                    <option value="{{ $inst->id }}">{{ $inst->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-4">
                            <label for="sched-subject" class="mb-1 block text-xs font-bold text-slate-700">Subject</label>
                            <select id="sched-subject" name="subject_id" class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 pl-3.5 pr-9 text-xs font-semibold text-slate-800">
                                <option value="">Optional</option>
                                @foreach ($subjects as $sub)
                                    <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-4">
                            <label for="sched-status" class="mb-1 block text-xs font-bold text-slate-700">Status <span class="text-rose-500">*</span></label>
                            <select id="sched-status" name="status" required class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 pl-3.5 pr-9 text-xs font-semibold text-slate-800">
                                <option value="scheduled">Scheduled</option>
                                <option value="live">Live Now</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>

                        <!-- Online Google Meet Link -->
                        <div id="sched-online-group" class="sm:col-span-12">
                            <label for="sched-meet-link" class="mb-1 block text-xs font-bold text-slate-700">
                                Google Meet Link <span class="text-rose-500">*</span>
                            </label>
                            <input id="sched-meet-link" name="meeting_link" type="url" placeholder="https://meet.google.com/abc-defg-hij" class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900">
                        </div>

                        <!-- Offline Campus Location -->
                        <div id="sched-offline-group" class="hidden sm:col-span-12">
                            <label for="sched-location" class="mb-1 block text-xs font-bold text-slate-700">
                                Campus Room / Location (Optional)
                            </label>
                            <input id="sched-location" name="location" type="text" placeholder="e.g., Dhanmondi Campus • Room 302" class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900">
                        </div>

                        <div class="sm:col-span-12">
                            <label for="sched-notes" class="mb-1 block text-xs font-bold text-slate-700">Notes (Optional)</label>
                            <input id="sched-notes" name="notes" type="text" placeholder="Optional instructions for students..." class="admin-input h-10 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 text-sm text-slate-900">
                        </div>
                    </div>
                </div>

                <div class="flex shrink-0 items-center justify-end gap-2.5 border-t border-slate-100 bg-slate-50/50 px-5 py-3.5 sm:px-6">
                    <button type="button" onclick="closeScheduleModal()" class="cursor-pointer rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        Cancel
                    </button>
                    <button type="submit" class="cursor-pointer rounded-xl bg-[#3b2670] px-5 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-[#2a1a54]">
                        Save Schedule
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleScheduleModeFields() {
            const mode = document.getElementById('sched-mode')?.value || 'online';
            const onlineGroup = document.getElementById('sched-online-group');
            const offlineGroup = document.getElementById('sched-offline-group');
            const meetInput = document.getElementById('sched-meet-link');

            const isOnline = mode === 'online';
            if (onlineGroup) onlineGroup.classList.toggle('hidden', !isOnline);
            if (offlineGroup) offlineGroup.classList.toggle('hidden', isOnline);
            if (meetInput) meetInput.required = isOnline;
        }

        function syncScheduleModeFromCourse() {
            const courseSel = document.getElementById('sched-course');
            const modeSel = document.getElementById('sched-mode');
            if (!courseSel || !modeSel) return;

            const opt = courseSel.options[courseSel.selectedIndex];
            const delivery = opt?.getAttribute('data-delivery-mode');
            if (delivery === 'online' || delivery === 'offline') {
                modeSel.value = delivery;
                toggleScheduleModeFields();
            }
        }

        function openScheduleModal(payload = null) {
            const modal = document.getElementById('class-schedule-modal');
            const form = document.getElementById('class-schedule-form');
            const heading = document.getElementById('schedule-modal-heading');
            const methodInput = document.getElementById('schedule-modal-method');

            form.reset();

            if (payload) {
                heading.textContent = 'Edit Class Schedule';
                form.action = payload.action;
                methodInput.value = 'PUT';
                document.getElementById('sched-course').value = payload.course_id || '';
                document.getElementById('sched-instructor').value = payload.admin_id || '';
                document.getElementById('sched-subject').value = payload.subject_id || '';
                document.getElementById('sched-title').value = payload.title || '';
                document.getElementById('sched-mode').value = payload.mode || 'online';
                document.getElementById('sched-date').value = payload.scheduled_date || '';
                document.getElementById('sched-start').value = payload.start_time || '';
                document.getElementById('sched-end').value = payload.end_time || '';
                document.getElementById('sched-meet-link').value = payload.meeting_link || '';
                document.getElementById('sched-location').value = payload.location || '';
                document.getElementById('sched-notes').value = payload.notes || '';
                document.getElementById('sched-status').value = payload.status || 'scheduled';
            } else {
                heading.textContent = 'Add Class Schedule';
                form.action = "{{ route('admin.schedules.store') }}";
                methodInput.value = 'POST';
                document.getElementById('sched-date').value = "{{ now()->format('Y-m-d') }}";
                document.getElementById('sched-start').value = '20:30';
                document.getElementById('sched-status').value = 'scheduled';
            }

            toggleScheduleModeFields();
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeScheduleModal() {
            const modal = document.getElementById('class-schedule-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endsection
