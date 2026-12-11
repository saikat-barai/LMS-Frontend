<?php

namespace App\Http\Controllers\Backend;

use App\Enums\AdminRole;
use App\Enums\AdminStatus;
use App\Enums\ClassStatus;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseInstructorsController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $typeFilter = (string) $request->query('type', 'all');
        $tableReady = Schema::hasTable('courses') && Schema::hasTable('course_instructor');

        if ($tableReady) {
            $assignedCourses = Course::query()
                ->with(['academicClass', 'batch', 'instructors.subjects'])
                ->has('instructors')
                ->when(in_array($typeFilter, ['single', 'combo'], true), function ($query) use ($typeFilter): void {
                    $query->where('type', $typeFilter);
                })
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where(function ($q) use ($search): void {
                        $q->where('title', 'like', "%{$search}%")
                            ->orWhereHas('academicClass', function ($cq) use ($search): void {
                                $cq->where('name', 'like', "%{$search}%");
                            })
                            ->orWhereHas('batch', function ($bq) use ($search): void {
                                $bq->where('name', 'like', "%{$search}%");
                            })
                            ->orWhereHas('instructors', function ($iq) use ($search): void {
                                $iq->where('name', 'like', "%{$search}%")
                                    ->orWhere('phone', 'like', "%{$search}%")
                                    ->orWhere('designation', 'like', "%{$search}%");
                            });
                    });
                })
                ->orderBy('sort_order', 'asc')
                ->latest()
                ->paginate(10)
                ->withQueryString();

            $courses = Course::query()
                ->with(['academicClass', 'batch', 'instructors:id'])
                ->where('status', ClassStatus::Active)
                ->orderBy('sort_order', 'asc')
                ->orderBy('title', 'asc')
                ->get();
        } else {
            $assignedCourses = new LengthAwarePaginator([], 0, 10, 1, [
                'path' => $request->url(),
                'query' => $request->query(),
            ]);
            $courses = collect();
        }

        $instructors = Admin::query()
            ->where('role', AdminRole::Teacher)
            ->where('status', AdminStatus::Active)
            ->with('subjects')
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        return view('backend.course_instructors.index', [
            'assignedCourses' => $assignedCourses,
            'courses' => $courses,
            'instructors' => $instructors,
            'search' => $search,
            'typeFilter' => $typeFilter,
            'tableReady' => $tableReady,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'instructors' => ['required', 'array', 'min:1'],
            'instructors.*' => [
                'integer',
                Rule::exists('admins', 'id')->where('role', AdminRole::Teacher->value),
            ],
        ]);

        $course = Course::query()->findOrFail((int) $validated['course_id']);
        $course->instructors()->sync($validated['instructors']);

        return redirect()
            ->route('admin.course-instructors.index')
            ->with('success', 'Instructors assigned to course successfully.');
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'instructors' => ['required', 'array', 'min:1'],
            'instructors.*' => [
                'integer',
                Rule::exists('admins', 'id')->where('role', AdminRole::Teacher->value),
            ],
        ]);

        $course->instructors()->sync($validated['instructors']);

        return redirect()
            ->route('admin.course-instructors.index')
            ->with('success', 'Assigned instructors updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->instructors()->detach();

        return redirect()
            ->route('admin.course-instructors.index')
            ->with('success', 'Instructor assignment removed from course.');
    }
}
