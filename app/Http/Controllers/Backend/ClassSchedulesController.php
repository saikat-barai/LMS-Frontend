<?php

namespace App\Http\Controllers\Backend;

use App\Enums\AdminRole;
use App\Enums\AdminStatus;
use App\Enums\ClassStatus;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\ClassSchedule;
use App\Models\Course;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassSchedulesController extends Controller
{
    /**
     * Display class schedule management page for online and offline courses.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $modeFilter = (string) $request->query('mode', 'all');
        $courseFilter = $request->query('course_id');
        $timeframe = (string) $request->query('timeframe', 'all');

        $query = ClassSchedule::query()
            ->with(['course.batch', 'instructor', 'subject']);

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhereHas('course', fn ($cq) => $cq->where('title', 'like', "%{$search}%"));
            });
        }

        if (in_array($modeFilter, ['online', 'offline'], true)) {
            $query->where('mode', $modeFilter);
        }

        if (! empty($courseFilter) && is_numeric($courseFilter)) {
            $query->where('course_id', (int) $courseFilter);
        }

        $today = now()->toDateString();
        if ($timeframe === 'today') {
            $query->whereDate('scheduled_date', $today);
        } elseif ($timeframe === 'upcoming') {
            $query->whereIn('status', ['scheduled', 'live'])
                ->whereDate('scheduled_date', '>=', $today);
        } elseif ($timeframe === 'live') {
            $query->where('status', 'live');
        } elseif ($timeframe === 'completed') {
            $query->where('status', 'completed');
        }

        $schedules = $query
            ->orderByRaw("CASE WHEN status = 'live' THEN 0 WHEN status = 'scheduled' THEN 1 ELSE 2 END")
            ->orderBy('scheduled_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->paginate(15)
            ->withQueryString();

        $allActive = ClassSchedule::query()
            ->whereIn('status', ['scheduled', 'live'])
            ->get();

        $liveCount = $allActive->filter(fn (ClassSchedule $s): bool => $s->isLiveNow())->count();
        $upcomingOnlineCount = $allActive->filter(fn (ClassSchedule $s): bool => $s->mode === 'online' && $s->isUpcoming())->count();
        $upcomingOfflineCount = $allActive->filter(fn (ClassSchedule $s): bool => $s->mode === 'offline' && $s->isUpcoming())->count();
        $totalSchedules = ClassSchedule::query()->count();

        $courses = Course::query()
            ->where('status', ClassStatus::Active)
            ->with(['academicClass:id,name', 'batch:id,name'])
            ->orderBy('sort_order', 'asc')
            ->orderBy('title', 'asc')
            ->get();

        $instructors = Admin::query()
            ->where('role', AdminRole::Teacher)
            ->where('status', AdminStatus::Active)
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'designation']);

        $subjects = Subject::query()
            ->where('status', ClassStatus::Active)
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        return view('backend.schedules.index', [
            'schedules' => $schedules,
            'courses' => $courses,
            'instructors' => $instructors,
            'subjects' => $subjects,
            'search' => $search,
            'modeFilter' => $modeFilter,
            'courseFilter' => $courseFilter,
            'timeframe' => $timeframe,
            'totalSchedules' => $totalSchedules,
            'liveCount' => $liveCount,
            'upcomingOnlineCount' => $upcomingOnlineCount,
            'upcomingOfflineCount' => $upcomingOfflineCount,
        ]);
    }

    /**
     * Store a new online or offline class schedule.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateScheduleRequest($request);

        ClassSchedule::query()->create($this->buildPayload($validated));

        return back()->with('success', 'Class schedule created successfully.');
    }

    /**
     * Update an existing class schedule.
     */
    public function update(Request $request, ClassSchedule $classSchedule): RedirectResponse
    {
        $validated = $this->validateScheduleRequest($request);

        $classSchedule->update($this->buildPayload($validated));

        return back()->with('success', 'Class schedule updated successfully.');
    }

    /**
     * Quickly transition a class schedule status (e.g., Go Live or Mark Completed).
     */
    public function updateStatus(Request $request, ClassSchedule $classSchedule): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['scheduled', 'live', 'completed', 'cancelled'])],
        ]);

        $classSchedule->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Class schedule marked as '.ucfirst((string) $validated['status']).'.');
    }

    /**
     * Remove a class schedule.
     */
    public function destroy(ClassSchedule $classSchedule): RedirectResponse
    {
        $classSchedule->delete();

        return back()->with('success', 'Class schedule deleted successfully.');
    }

    /**
     * Validate store and update schedule requests.
     *
     * @return array<string, mixed>
     */
    private function validateScheduleRequest(Request $request): array
    {
        return $request->validate([
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'admin_id' => ['nullable', 'integer', 'exists:admins,id'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'title' => ['required', 'string', 'max:255'],
            'mode' => ['required', Rule::in(['online', 'offline'])],
            'scheduled_date' => ['required', 'date'],
            'start_time' => ['required', 'string', 'max:10'],
            'end_time' => ['nullable', 'string', 'max:10'],
            'meeting_link' => ['required_if:mode,online', 'nullable', 'url', 'max:500'],
            'location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(['scheduled', 'live', 'completed', 'cancelled'])],
        ], [
            'meeting_link.required_if' => 'Google Meet / online class link is required for Online mode.',
        ]);
    }

    /**
     * Normalize validated payload for persistence.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function buildPayload(array $validated): array
    {
        $mode = (string) $validated['mode'];

        return [
            'course_id' => (int) $validated['course_id'],
            'admin_id' => ! empty($validated['admin_id']) ? (int) $validated['admin_id'] : null,
            'subject_id' => ! empty($validated['subject_id']) ? (int) $validated['subject_id'] : null,
            'title' => trim((string) $validated['title']),
            'mode' => $mode,
            'scheduled_date' => $validated['scheduled_date'],
            'start_time' => $validated['start_time'],
            'end_time' => ! empty($validated['end_time']) ? $validated['end_time'] : null,
            'meeting_link' => $mode === 'online' && ! empty($validated['meeting_link'])
                ? trim((string) $validated['meeting_link'])
                : null,
            'location' => ! empty($validated['location']) ? trim((string) $validated['location']) : null,
            'notes' => ! empty($validated['notes']) ? trim((string) $validated['notes']) : null,
            'status' => $validated['status'],
        ];
    }
}
