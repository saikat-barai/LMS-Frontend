<?php

use App\Enums\AdminRole;
use App\Enums\AdminStatus;
use App\Enums\ClassStatus;
use App\Models\Admin;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductPurchase;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

uses(RefreshDatabase::class);

function createProductModuleAdmin(): Admin
{
    return Admin::query()->create([
        'name' => 'Store Admin',
        'phone' => '01766666666',
        'email' => 'storeadmin@zacademy.edu',
        'role' => AdminRole::SuperAdmin->value,
        'password' => '12345678',
        'status' => AdminStatus::Active->value,
    ]);
}

it('manages product categories and multi-image products cleanly', function () {
    $admin = createProductModuleAdmin();

    // Create category
    $this->actingAs($admin, 'admin')
        ->post(route('admin.product-categories.store'), [
            'name' => 'Jerseys & Apparel',
            'sort_order' => 1,
            'status' => ClassStatus::Active->value,
        ])
        ->assertRedirect();

    $category = ProductCategory::query()->where('name', 'Jerseys & Apparel')->first();
    expect($category)->not->toBeNull();

    // Create product with 2 uploaded images
    $img1 = UploadedFile::fake()->image('jersey-front.jpg', 400, 400);
    $img2 = UploadedFile::fake()->image('jersey-back.png', 400, 400);

    $this->actingAs($admin, 'admin')
        ->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'title' => 'Z Academy Batch Jersey 2027',
            'regular_price' => 650,
            'sale_price' => 450,
            'stock' => 25,
            'sort_order' => 1,
            'status' => ClassStatus::Active->value,
            'images' => [$img1, $img2],
        ])
        ->assertRedirect(route('admin.products.index'));

    $product = Product::query()->where('title', 'Z Academy Batch Jersey 2027')->first();
    expect($product)->not->toBeNull()
        ->and($product->regular_price)->toBe(650)
        ->and($product->sale_price)->toBe(450)
        ->and($product->stock)->toBe(25)
        ->and(count($product->imageUrls()))->toBe(2);

    // Clean up fake uploaded webp files after verification
    $originalPaths = $product->images ?? [];

    // Update product removing first image and editing price/stock
    $this->actingAs($admin, 'admin')
        ->put(route('admin.products.update', $product), [
            'category_id' => $category->id,
            'title' => 'Z Academy Batch Jersey 2027 Pro',
            'regular_price' => 700,
            'sale_price' => 500,
            'stock' => 30,
            'sort_order' => 2,
            'status' => ClassStatus::Active->value,
            'remove_images' => [$originalPaths[0]],
        ])
        ->assertRedirect(route('admin.products.index'));

    $product->refresh();
    expect($product->title)->toBe('Z Academy Batch Jersey 2027 Pro')
        ->and($product->stock)->toBe(30)
        ->and(count($product->images))->toBe(1);

    // Cleanup remaining uploaded test image file
    $this->actingAs($admin, 'admin')
        ->delete(route('admin.products.destroy', $product))
        ->assertRedirect(route('admin.products.index'));

    expect(Product::query()->count())->toBe(0);
});

it('displays active products dynamically on frontend showcase without booking controls', function () {
    $cat = ProductCategory::query()->create([
        'name' => 'Water Bottles',
        'slug' => 'water-bottles',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    Product::query()->create([
        'category_id' => $cat->id,
        'title' => 'Z Academy Insulated Flask',
        'slug' => 'z-academy-insulated-flask',
        'regular_price' => 850,
        'sale_price' => 590,
        'stock' => 15,
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    Product::query()->create([
        'category_id' => $cat->id,
        'title' => 'Hidden Draft Merch',
        'slug' => 'hidden-draft-merch',
        'regular_price' => 300,
        'stock' => 5,
        'sort_order' => 2,
        'status' => ClassStatus::Inactive->value,
    ]);

    $this->get(route('products'))
        ->assertOk()
        ->assertSee('Water Bottles')
        ->assertSee('Z Academy Insulated Flask')
        ->assertSee('৳590')
        ->assertSee('৳850')
        ->assertSee('Save ৳260')
        ->assertSee('Stock: 15 pcs')
        ->assertDontSee('Hidden Draft Merch')
        ->assertDontSee('Add to Cart');
});

it('assigns product purchase to a student, decrements stock, and lists under both product buyers and student 360', function () {
    $admin = createProductModuleAdmin();

    $cat = ProductCategory::query()->create([
        'name' => 'Notebooks & Kits',
        'slug' => 'notebooks-kits',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $product = Product::query()->create([
        'category_id' => $cat->id,
        'title' => 'Spiral Notebook Pack',
        'slug' => 'spiral-notebook-pack',
        'regular_price' => 450,
        'sale_price' => 320,
        'stock' => 10,
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $student = Student::query()->create([
        'student_code' => 'ZA-26301',
        'name' => 'Mahmudul Hasan',
        'phone' => '01711000301',
        'password' => 'secret123',
        'status' => ClassStatus::Active->value,
    ]);

    // Block overselling beyond available stock
    $this->actingAs($admin, 'admin')
        ->post(route('admin.products.purchase', $product), [
            'student_id' => $student->id,
            'quantity' => 12,
            'paid_amount' => 3840,
            'payment_method' => 'cash',
        ])
        ->assertSessionHasErrors('quantity');

    expect($product->fresh()->stock)->toBe(10);

    // Product index renders searchable student selector with profile/initials options
    $this->actingAs($admin, 'admin')
        ->get(route('admin.products.index'))
        ->assertOk()
        ->assertSee('purchase-student-search')
        ->assertSee('data-purchase-student-option', false)
        ->assertSee('#ZA-26301');

    // Valid purchase assignment
    $this->actingAs($admin, 'admin')
        ->post(route('admin.products.purchase', $product), [
            'student_id' => $student->id,
            'quantity' => 2,
            'discount_amount' => 40,
            'paid_amount' => 500,
            'payment_method' => 'bkash',
            'notes' => 'Delivered at campus desk',
        ])
        ->assertRedirect();

    $product->refresh();
    $purchase = ProductPurchase::query()->where('product_id', $product->id)->first();

    expect($product->stock)->toBe(8)
        ->and($purchase)->not->toBeNull()
        ->and($purchase->quantity)->toBe(2)
        ->and($purchase->unit_price)->toBe(320)
        ->and($purchase->discount_amount)->toBe(40)
        ->and($purchase->total_amount)->toBe(600)
        ->and($purchase->paid_amount)->toBe(500)
        ->and($purchase->due_amount)->toBe(100)
        ->and($purchase->payment_status)->toBe('partial');

    // Listed under Product Buyers page
    $this->actingAs($admin, 'admin')
        ->get(route('admin.products.show', $product))
        ->assertOk()
        ->assertSee('Mahmudul Hasan')
        ->assertSee('#'.$purchase->order_code)
        ->assertSee('2 pcs');

    // Listed under Student 360 details page
    $this->actingAs($admin, 'admin')
        ->get(route('admin.students.show', $student))
        ->assertOk()
        ->assertSee('Purchased Products')
        ->assertSee('Spiral Notebook Pack')
        ->assertSee('#'.$purchase->order_code);

    // Removing purchase restores stock
    $this->actingAs($admin, 'admin')
        ->delete(route('admin.products.purchases.destroy', [$product, $purchase]))
        ->assertRedirect();

    expect($product->fresh()->stock)->toBe(10)
        ->and(ProductPurchase::query()->count())->toBe(0);
});
