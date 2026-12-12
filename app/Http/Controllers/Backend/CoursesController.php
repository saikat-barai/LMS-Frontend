<?php

namespace App\Http\Controllers\Backend;

use App\Enums\ClassStatus;
use App\Http\Controllers\Controller;
use App\Models\AcademicClass;
use App\Models\Batch;
use App\Models\Course;
use App\Models\Subject;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CoursesController extends Controller
{
    public function __construct(public ImageUploadService $imageUploadService) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $typeFilter = (string) $request->query('type', 'all');
        $tableReady = Schema::hasTable('courses');

        if ($tableReady) {
            $courses = Course::query()
                ->with(['academicClass', 'batch', 'subjects'])
                ->when(in_array($typeFilter, ['single', 'combo'], true), function ($query) use ($typeFilter): void {
                    $query->where('type', $typeFilter);
                })
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where(function ($q) use ($search): void {
                        $q->where('title', 'like', "%{$search}%")
                            ->orWhere('delivery_mode', 'like', "%{$search}%")
                            ->orWhere('short_description', 'like', "%{$search}%")
                            ->orWhere('combo_items', 'like', "%{$search}%")
                            ->orWhereHas('academicClass', function ($cq) use ($search): void {
                                $cq->where('name', 'like', "%{$search}%");
                            })
                            ->orWhereHas('batch', function ($bq) use ($search): void {
                                $bq->where('name', 'like', "%{$search}%");
                            })
                            ->orWhereHas('subjects', function ($sq) use ($search): void {
                                $sq->where('name', 'like', "%{$search}%");
                            });
                    });
                })
                ->orderBy('sort_order', 'asc')
                ->latest()
                ->paginate(10)
                ->withQueryString();
        } else {
            $courses = new LengthAwarePaginator([], 0, 10, 1, [
                'path' => $request->url(),
                'query' => $request->query(),
            ]);
        }

        return view('backend.courses.index', [
            'courses' => $courses,
            'search' => $search,
            'typeFilter' => $typeFilter,
            'tableReady' => $tableReady,
        ]);
    }

    public function create(): View
    {
        return view('backend.courses.create', [
            'classes' => $this->loadAcademicClasses(),
            'batches' => $this->loadBatches(),
            'subjects' => $this->loadSubjects(),
            'singleCourses' => $this->loadSingleCourses(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCourseRequest($request);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $this->imageUploadService->uploadWebp($request->file('thumbnail'), 'courses');
        }

        $title = trim((string) $validated['title']);

        DB::transaction(function () use ($request, $validated, $thumbnailPath, $title): void {
            $course = Course::query()->create([
                'type' => $validated['type'],
                'delivery_mode' => $validated['delivery_mode'],
                'billing_type' => $validated['billing_type'] ?? 'one_time',
                'duration_label' => $this->cleanNullableText($validated['duration_label'] ?? null),
                'class_id' => (int) $validated['class_id'],
                'batch_id' => (int) $validated['batch_id'],
                'title' => $title,
                'slug' => $this->generateUniqueSlug($title),
                'short_description' => $this->cleanNullableText($validated['short_description'] ?? null),
                'description' => $this->cleanSummernoteHtml($validated['description'] ?? null),
                'thumbnail' => $thumbnailPath,
                'regular_price' => (int) $validated['regular_price'],
                'sale_price' => isset($validated['sale_price']) && $validated['sale_price'] !== null ? (int) $validated['sale_price'] : null,
                'combo_items' => $validated['type'] === 'combo' ? $this->cleanComboItems($validated['combo_items'] ?? []) : null,
                'is_featured' => $request->boolean('is_featured'),
                'sort_order' => (int) ($validated['sort_order'] ?? 0),
                'status' => $validated['status'],
            ]);

            $course->subjects()->sync($validated['subjects'] ?? []);
        });

        $label = $validated['type'] === 'combo' ? 'Combo pack' : 'Course';

        return redirect()
            ->route('admin.courses.index')
            ->with('success', "{$label} created successfully.");
    }

    public function edit(Course $course): View
    {
        $course->load('subjects');

        return view('backend.courses.edit', [
            'course' => $course,
            'classes' => $this->loadAcademicClasses(),
            'batches' => $this->loadBatches(),
            'subjects' => $this->loadSubjects(),
            'singleCourses' => $this->loadSingleCourses($course->id),
        ]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $this->validateCourseRequest($request);

        $thumbnailPath = $course->thumbnail;
        if ($request->hasFile('thumbnail')) {
            $this->imageUploadService->delete($course->thumbnail);
            $thumbnailPath = $this->imageUploadService->uploadWebp($request->file('thumbnail'), 'courses');
        }

        $title = trim((string) $validated['title']);
        $slug = $course->title !== $title
            ? $this->generateUniqueSlug($title, $course->id)
            : $course->slug;

        DB::transaction(function () use ($request, $course, $validated, $thumbnailPath, $title, $slug): void {
            $course->update([
                'type' => $validated['type'],
                'delivery_mode' => $validated['delivery_mode'],
                'billing_type' => $validated['billing_type'] ?? 'one_time',
                'duration_label' => $this->cleanNullableText($validated['duration_label'] ?? null),
                'class_id' => (int) $validated['class_id'],
                'batch_id' => (int) $validated['batch_id'],
                'title' => $title,
                'slug' => $slug,
                'short_description' => $this->cleanNullableText($validated['short_description'] ?? null),
                'description' => $this->cleanSummernoteHtml($validated['description'] ?? null),
                'thumbnail' => $thumbnailPath,
                'regular_price' => (int) $validated['regular_price'],
                'sale_price' => isset($validated['sale_price']) && $validated['sale_price'] !== null ? (int) $validated['sale_price'] : null,
                'combo_items' => $validated['type'] === 'combo' ? $this->cleanComboItems($validated['combo_items'] ?? []) : null,
                'is_featured' => $request->boolean('is_featured'),
                'sort_order' => (int) ($validated['sort_order'] ?? 0),
                'status' => $validated['status'],
            ]);

            $course->subjects()->sync($validated['subjects'] ?? []);
        });

        $label = $validated['type'] === 'combo' ? 'Combo pack' : 'Course';

        return redirect()
            ->route('admin.courses.index')
            ->with('success', "{$label} updated successfully.");
    }

    public function destroy(Course $course): RedirectResponse
    {
        $this->imageUploadService->delete($course->thumbnail);
        $course->delete();

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    /**
     * Validate store/update request payload cleanly.
     *
     * @return array<string, mixed>
     */
    private function validateCourseRequest(Request $request): array
    {
        return $request->validate([
            'type' => ['required', Rule::in(['single', 'combo'])],
            'delivery_mode' => ['required', Rule::in(['online', 'offline'])],
            'billing_type' => ['nullable', Rule::in(['one_time', 'monthly'])],
            'duration_label' => ['nullable', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:255'],
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'batch_id' => ['required', 'integer', 'exists:batches,id'],
            'subjects' => ['nullable', 'array'],
            'subjects.*' => ['integer', 'exists:subjects,id'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'combo_items' => ['nullable', 'array'],
            'combo_items.*' => ['nullable', 'string', 'max:255'],
            'regular_price' => ['required', 'integer', 'min:0'],
            'sale_price' => ['nullable', 'integer', 'min:0', 'lte:regular_price'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(ClassStatus::values())],
        ]);
    }

    /**
     * Generate a unique URL slug for the course or combo.
     */
    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        if ($baseSlug === '') {
            $baseSlug = 'course';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Course::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Trim nullable plain text.
     */
    private function cleanNullableText(?string $value): ?string
    {
        $trimmed = trim((string) $value);

        return $trimmed !== '' ? $trimmed : null;
    }

    /**
     * Normalize Summernote rich HTML to null when empty.
     */
    private function cleanSummernoteHtml(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }

        $plainText = trim(str_replace("\xc2\xa0", ' ', html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8')));

        if ($plainText === '') {
            return null;
        }

        return trim($html);
    }

    /**
     * Clean and preserve serialized order of combo course item titles.
     *
     * @param  array<int, string|null>  $items
     * @return array<int, string>
     */
    private function cleanComboItems(array $items): array
    {
        $cleaned = [];

        foreach ($items as $item) {
            $trimmed = trim((string) $item);
            if ($trimmed !== '') {
                $cleaned[] = $trimmed;
            }
        }

        return $cleaned;
    }

    /**
     * Load active Academic Classes from DB.
     *
     * @return Collection<int, AcademicClass>
     */
    private function loadAcademicClasses(): Collection
    {
        return AcademicClass::query()
            ->where('status', ClassStatus::Active)
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get();
    }

    /**
     * Load active Batches with Academic Class relation.
     *
     * @return Collection<int, Batch>
     */
    private function loadBatches(): Collection
    {
        if (! Schema::hasTable('batches')) {
            return collect();
        }

        return Batch::query()
            ->with('academicClass')
            ->where('status', ClassStatus::Active)
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get();
    }

    /**
     * Load active Subjects from DB.
     *
     * @return Collection<int, Subject>
     */
    private function loadSubjects(): Collection
    {
        return Subject::query()
            ->where('status', ClassStatus::Active)
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get();
    }

    /**
     * Load existing single courses for Quick Add in Combo Builder.
     *
     * @return Collection<int, Course>
     */
    private function loadSingleCourses(?int $ignoreId = null): Collection
    {
        if (! Schema::hasTable('courses')) {
            return collect();
        }

        return Course::query()
            ->where('type', 'single')
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->orderBy('sort_order', 'asc')
            ->orderBy('title', 'asc')
            ->get(['id', 'title']);
    }
}
