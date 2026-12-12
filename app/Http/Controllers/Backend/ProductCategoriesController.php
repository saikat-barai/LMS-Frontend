<?php

namespace App\Http\Controllers\Backend;

use App\Enums\ClassStatus;
use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductCategoriesController extends Controller
{
    /**
     * List product categories with search and product counts.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $statusFilter = (string) $request->query('status', 'all');

        $query = ProductCategory::query()->withCount('products');

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        if (in_array($statusFilter, ClassStatus::values(), true)) {
            $query->where('status', $statusFilter);
        }

        $categories = $query
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->paginate(12)
            ->withQueryString();

        return view('backend.product_categories.index', [
            'categories' => $categories,
            'search' => $search,
            'statusFilter' => $statusFilter,
        ]);
    }

    /**
     * Store a new product category.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(ClassStatus::values())],
        ]);

        $name = trim((string) $validated['name']);

        ProductCategory::query()->create([
            'name' => $name,
            'slug' => $this->generateUniqueSlug($name),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Product category created successfully.');
    }

    /**
     * Update an existing product category.
     */
    public function update(Request $request, ProductCategory $productCategory): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(ClassStatus::values())],
        ]);

        $name = trim((string) $validated['name']);
        $slug = $productCategory->name === $name
            ? $productCategory->slug
            : $this->generateUniqueSlug($name, $productCategory->id);

        $productCategory->update([
            'name' => $name,
            'slug' => $slug,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Product category updated successfully.');
    }

    /**
     * Delete a product category.
     */
    public function destroy(ProductCategory $productCategory): RedirectResponse
    {
        $productCategory->delete();

        return back()->with('success', 'Product category deleted successfully.');
    }

    /**
     * Generate a unique URL slug for a product category.
     */
    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $suffix = 2;

        while (
            ProductCategory::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
