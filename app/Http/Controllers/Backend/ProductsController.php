<?php

namespace App\Http\Controllers\Backend;

use App\Enums\ClassStatus;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductPurchase;
use App\Models\Student;
use App\Services\ImageUploadService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductsController extends Controller
{
    public function __construct(public ImageUploadService $imageUploadService) {}

    /**
     * Display products list, stock summary, and quick student assignment modal.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryFilter = $request->query('category_id');
        $statusFilter = (string) $request->query('status', 'all');
        $stockFilter = (string) $request->query('stock_state', 'all');

        $query = Product::query()
            ->with('category')
            ->withCount('purchases')
            ->withSum('purchases as sold_qty_sum', 'quantity');

        if ($search !== '') {
            $query->where('title', 'like', "%{$search}%");
        }

        if (! empty($categoryFilter) && is_numeric($categoryFilter)) {
            $query->where('category_id', (int) $categoryFilter);
        }

        if (in_array($statusFilter, ClassStatus::values(), true)) {
            $query->where('status', $statusFilter);
        }

        if ($stockFilter === 'in_stock') {
            $query->where('stock', '>', 0);
        } elseif ($stockFilter === 'out_of_stock') {
            $query->where('stock', '<=', 0);
        }

        $products = $query
            ->orderBy('sort_order', 'asc')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = ProductCategory::query()
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        $students = $this->loadSelectableStudents();

        $totalProducts = Product::query()->count();
        $totalStockPcs = (int) Product::query()->sum('stock');
        $outOfStockCount = Product::query()->where('stock', '<=', 0)->count();
        $totalSoldUnits = (int) ProductPurchase::query()->sum('quantity');

        return view('backend.products.index', [
            'products' => $products,
            'categories' => $categories,
            'students' => $students,
            'search' => $search,
            'categoryFilter' => $categoryFilter,
            'statusFilter' => $statusFilter,
            'stockFilter' => $stockFilter,
            'totalProducts' => $totalProducts,
            'totalStockPcs' => $totalStockPcs,
            'outOfStockCount' => $outOfStockCount,
            'totalSoldUnits' => $totalSoldUnits,
        ]);
    }

    /**
     * Show the create product form.
     */
    public function create(): View
    {
        $categories = ProductCategory::query()
            ->where('status', ClassStatus::Active)
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        return view('backend.products.create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created product with multiple WebP images.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProductRequest($request);

        $uploadedImages = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imageFile) {
                $uploadedImages[] = $this->imageUploadService->uploadWebp($imageFile, 'products');
            }
        }

        $title = trim((string) $validated['title']);

        Product::query()->create([
            'category_id' => ! empty($validated['category_id']) ? (int) $validated['category_id'] : null,
            'title' => $title,
            'slug' => $this->generateUniqueSlug($title),
            'images' => $uploadedImages,
            'regular_price' => (int) $validated['regular_price'],
            'sale_price' => isset($validated['sale_price']) && $validated['sale_price'] !== '' ? (int) $validated['sale_price'] : null,
            'stock' => (int) $validated['stock'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Display product details and all students who purchased this product.
     */
    public function show(Product $product): View
    {
        $product->load([
            'category',
            'purchases' => fn ($q) => $q->with('student')->latest('purchased_at'),
        ]);

        $students = $this->loadSelectableStudents();

        return view('backend.products.show', [
            'product' => $product,
            'students' => $students,
            'totalOrders' => $product->purchases->count(),
            'totalSoldQty' => (int) $product->purchases->sum('quantity'),
            'totalRevenue' => (int) $product->purchases->sum('total_amount'),
            'totalCollected' => (int) $product->purchases->sum('paid_amount'),
            'totalDue' => (int) $product->purchases->sum('due_amount'),
        ]);
    }

    /**
     * Show the edit product form.
     */
    public function edit(Product $product): View
    {
        $categories = ProductCategory::query()
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        return view('backend.products.edit', [
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    /**
     * Update product details, pricing, stock, and gallery images.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProductRequest($request);

        $existingImages = is_array($product->images) ? array_values($product->images) : [];
        $removePaths = array_filter((array) $request->input('remove_images', []));

        $keptImages = [];
        foreach ($existingImages as $path) {
            if (in_array($path, $removePaths, true)) {
                $this->imageUploadService->delete($path);
            } else {
                $keptImages[] = $path;
            }
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imageFile) {
                if (count($keptImages) >= 8) {
                    break;
                }
                $keptImages[] = $this->imageUploadService->uploadWebp($imageFile, 'products');
            }
        }

        $title = trim((string) $validated['title']);
        $slug = $product->title === $title
            ? $product->slug
            : $this->generateUniqueSlug($title, $product->id);

        $product->update([
            'category_id' => ! empty($validated['category_id']) ? (int) $validated['category_id'] : null,
            'title' => $title,
            'slug' => $slug,
            'images' => array_values($keptImages),
            'regular_price' => (int) $validated['regular_price'],
            'sale_price' => isset($validated['sale_price']) && $validated['sale_price'] !== '' ? (int) $validated['sale_price'] : null,
            'stock' => (int) $validated['stock'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Delete a product and its stored gallery images.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $images = is_array($product->images) ? $product->images : [];
        foreach ($images as $path) {
            $this->imageUploadService->delete($path);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    /**
     * Assign/sell a product to a student, recording payment & decrementing stock atomically.
     */
    public function purchase(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'discount_amount' => ['nullable', 'integer', 'min:0'],
            'paid_amount' => ['nullable', 'integer', 'min:0'],
            'payment_method' => ['required', Rule::in(['cash', 'bkash', 'nagad', 'rocket', 'bank', 'online'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $quantity = (int) $validated['quantity'];

        $purchase = DB::transaction(function () use ($product, $validated, $quantity): ProductPurchase {
            /** @var Product $lockedProduct */
            $lockedProduct = Product::query()->whereKey($product->id)->lockForUpdate()->firstOrFail();

            if ($lockedProduct->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Insufficient stock available ('.$lockedProduct->stock.' pcs left).',
                ]);
            }

            $lockedProduct->decrement('stock', $quantity);

            $unitPrice = $lockedProduct->effectivePrice();
            $grossTotal = $unitPrice * $quantity;
            $discount = min($grossTotal, (int) ($validated['discount_amount'] ?? 0));
            $totalAmount = max(0, $grossTotal - $discount);
            $paidAmount = min($totalAmount, (int) ($validated['paid_amount'] ?? $totalAmount));
            $dueAmount = max(0, $totalAmount - $paidAmount);

            $paymentStatus = 'paid';
            if ($dueAmount > 0 && $paidAmount > 0) {
                $paymentStatus = 'partial';
            } elseif ($dueAmount > 0 && $paidAmount === 0) {
                $paymentStatus = 'due';
            }

            return ProductPurchase::query()->create([
                'order_code' => ProductPurchase::generateCode(),
                'product_id' => $lockedProduct->id,
                'student_id' => (int) $validated['student_id'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'discount_amount' => $discount,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'due_amount' => $dueAmount,
                'payment_method' => $validated['payment_method'],
                'payment_status' => $paymentStatus,
                'notes' => isset($validated['notes']) && trim((string) $validated['notes']) !== ''
                    ? trim((string) $validated['notes'])
                    : null,
                'purchased_at' => now(),
            ]);
        });

        return back()->with('success', 'Product assigned to student! Order #'.$purchase->order_code);
    }

    /**
     * Remove a recorded product purchase and restore product stock.
     */
    public function destroyPurchase(Product $product, ProductPurchase $purchase): RedirectResponse
    {
        if ((int) $purchase->product_id !== (int) $product->id) {
            abort(404);
        }

        DB::transaction(function () use ($product, $purchase): void {
            $product->increment('stock', $purchase->quantity);
            $purchase->delete();
        });

        return back()->with('success', 'Product purchase #'.$purchase->order_code.' removed and stock restored.');
    }

    /**
     * Load active students with profile images and academic info for sale modals.
     *
     * @return Collection<int, Student>
     */
    private function loadSelectableStudents(): Collection
    {
        return Student::query()
            ->where('status', ClassStatus::Active)
            ->with(['academicClass:id,name', 'batch:id,name'])
            ->orderBy('name', 'asc')
            ->get(['id', 'student_code', 'name', 'phone', 'profile_image', 'class_id', 'batch_id']);
    }

    /**
     * Validate store/update product inputs.
     *
     * @return array<string, mixed>
     */
    private function validateProductRequest(Request $request): array
    {
        return $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:product_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'regular_price' => ['required', 'integer', 'min:0'],
            'sale_price' => ['nullable', 'integer', 'min:0', 'lte:regular_price'],
            'stock' => ['required', 'integer', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(ClassStatus::values())],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['string'],
        ]);
    }

    /**
     * Generate a unique URL slug for a product.
     */
    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'product';
        $slug = $base;
        $suffix = 2;

        while (
            Product::query()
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
