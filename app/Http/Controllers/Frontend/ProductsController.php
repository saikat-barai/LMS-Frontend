<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\ClassStatus;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ProductsController extends Controller
{
    public function index(): View
    {
        if (! Schema::hasTable('products') || ! Schema::hasTable('product_categories')) {
            return view('frontend.product.index', [
                'categories' => collect(),
                'products' => collect(),
            ]);
        }

        $products = Product::query()
            ->where('status', ClassStatus::Active)
            ->with('category')
            ->orderBy('sort_order', 'asc')
            ->latest()
            ->get();

        $categories = ProductCategory::query()
            ->where('status', ClassStatus::Active)
            ->withCount([
                'products' => fn ($query) => $query->where('status', ClassStatus::Active),
            ])
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get()
            ->filter(fn (ProductCategory $cat): bool => $cat->products_count > 0)
            ->values();

        return view('frontend.product.index', [
            'categories' => $categories,
            'products' => $products,
        ]);
    }
}
