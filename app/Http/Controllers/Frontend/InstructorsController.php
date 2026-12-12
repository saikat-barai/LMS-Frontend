<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\AdminRole;
use App\Enums\AdminStatus;
use App\Enums\ClassStatus;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Subject;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class InstructorsController extends Controller
{
    public function index(): View
    {
        if (! Schema::hasTable('admins')) {
            return view('frontend.instructor.index', [
                'instructors' => collect(),
                'subjects' => collect(),
            ]);
        }

        $instructors = Admin::query()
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
            ->get();

        $subjects = Schema::hasTable('subjects') && Schema::hasTable('instructor_subject')
            ? Subject::query()
                ->where('status', ClassStatus::Active)
                ->whereHas('instructors', function ($query): void {
                    $query->where('role', AdminRole::Teacher)
                        ->where('status', AdminStatus::Active);
                })
                ->withCount([
                    'instructors' => function ($query): void {
                        $query->where('role', AdminRole::Teacher)
                            ->where('status', AdminStatus::Active);
                    },
                ])
                ->orderBy('sort_order', 'asc')
                ->orderBy('name', 'asc')
                ->get()
            : collect();

        return view('frontend.instructor.index', [
            'instructors' => $instructors,
            'subjects' => $subjects,
        ]);
    }
}
