<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\AdminRole;
use App\Enums\AdminStatus;
use App\Enums\ClassStatus;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Course;
use App\Models\Slider;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the public landing page with active hero sliders, top courses, and instructors.
     */
    public function index(): View
    {
        $sliders = Schema::hasTable('sliders')
            ? Slider::query()
                ->where('status', ClassStatus::Active)
                ->orderBy('sort_order', 'asc')
                ->latest()
                ->get()
            : collect();

        $topCourses = Schema::hasTable('courses')
            ? Course::query()
                ->where('status', ClassStatus::Active)
                ->with([
                    'academicClass:id,name',
                    'batch:id,name',
                    'instructors' => function ($query): void {
                        $query->where('status', AdminStatus::Active)
                            ->orderBy('sort_order', 'asc')
                            ->orderBy('name', 'asc');
                    },
                ])
                ->orderByDesc('is_featured')
                ->orderBy('sort_order', 'asc')
                ->latest()
                ->limit(3)
                ->get()
            : collect();

        $instructors = Schema::hasTable('admins')
            ? Admin::query()
                ->where('role', AdminRole::Teacher)
                ->where('status', AdminStatus::Active)
                ->with([
                    'subjects' => function ($query): void {
                        $query->where('status', ClassStatus::Active)
                            ->orderBy('sort_order', 'asc')
                            ->orderBy('name', 'asc');
                    },
                ])
                ->orderBy('sort_order', 'asc')
                ->latest()
                ->limit(12)
                ->get()
            : collect();

        return view('frontend.home.index', [
            'sliders' => $sliders,
            'topCourses' => $topCourses,
            'instructors' => $instructors,
        ]);
    }
}
