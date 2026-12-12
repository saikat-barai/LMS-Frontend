<?php

namespace App\Http\Controllers\Backend;

use App\Enums\ClassStatus;
use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SlidersController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploadService) {}

    /**
     * Display the Hero Sliders management page.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $statusFilter = (string) $request->query('status', 'all');

        $query = Slider::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('url', 'like', "%{$search}%");
            });
        }

        if (in_array($statusFilter, ClassStatus::values(), true)) {
            $query->where('status', $statusFilter);
        }

        $sliders = $query
            ->orderBy('sort_order', 'asc')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('backend.sliders.index', [
            'sliders' => $sliders,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'totalCount' => Slider::query()->count(),
            'activeCount' => Slider::query()->where('status', ClassStatus::Active)->count(),
        ]);
    }

    /**
     * Store a newly created hero slider banner.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'url' => ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/|\/).+/i'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999999'],
            'status' => ['required', Rule::enum(ClassStatus::class)],
        ]);

        $imagePath = $this->imageUploadService->uploadWebp($request->file('image'), 'sliders');

        Slider::create([
            'title' => trim($validated['title']),
            'image' => $imagePath,
            'url' => isset($validated['url']) && trim($validated['url']) !== '' ? trim($validated['url']) : null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.sliders.index')
            ->with('success', 'Hero slider created successfully.');
    }

    /**
     * Update an existing hero slider banner.
     */
    public function update(Request $request, Slider $slider): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'url' => ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/|\/).+/i'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999999'],
            'status' => ['required', Rule::enum(ClassStatus::class)],
        ]);

        $imagePath = $slider->image;
        if ($request->hasFile('image')) {
            $newImage = $this->imageUploadService->uploadWebp($request->file('image'), 'sliders');
            $this->imageUploadService->delete($slider->image);
            $imagePath = $newImage;
        }

        $slider->update([
            'title' => trim($validated['title']),
            'image' => $imagePath,
            'url' => isset($validated['url']) && trim($validated['url']) !== '' ? trim($validated['url']) : null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.sliders.index')
            ->with('success', 'Hero slider updated successfully.');
    }

    /**
     * Toggle active/inactive status of a slider quickly.
     */
    public function updateStatus(Request $request, Slider $slider): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(ClassStatus::class)],
        ]);

        $slider->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.sliders.index')
            ->with('success', 'Slider status updated.');
    }

    /**
     * Delete a hero slider and its stored banner image.
     */
    public function destroy(Slider $slider): RedirectResponse
    {
        $this->imageUploadService->delete($slider->image);
        $slider->delete();

        return redirect()
            ->route('admin.sliders.index')
            ->with('success', 'Hero slider deleted successfully.');
    }
}
