<?php

use App\Enums\AdminRole;
use App\Enums\AdminStatus;
use App\Enums\ClassStatus;
use App\Models\Admin;
use App\Models\Slider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

uses(RefreshDatabase::class);

function createSliderAdmin(): Admin
{
    return Admin::query()->create([
        'name' => 'Slider Admin',
        'phone' => '01766666666',
        'email' => 'slideradmin@zacademy.edu',
        'role' => AdminRole::SuperAdmin->value,
        'password' => '12345678',
        'status' => AdminStatus::Active->value,
    ]);
}

it('renders upcoming pages for exams and ebooks and links them in the navbar', function () {
    $homeResponse = $this->get(route('home'));
    $homeResponse->assertOk()
        ->assertSee(route('exams'), false)
        ->assertSee(route('ebooks'), false);

    $this->get(route('exams'))
        ->assertOk()
        ->assertSee('Online Exams — Upcoming')
        ->assertSee('Upcoming');

    $this->get(route('ebooks'))
        ->assertOk()
        ->assertSee('Digital E-Books — Upcoming')
        ->assertSee('Upcoming');
});

it('allows admin to create, update, toggle status, and delete hero sliders', function () {
    $admin = createSliderAdmin();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.sliders.index'))
        ->assertOk()
        ->assertSee('Homepage Hero Sliders');

    $fakeImage = UploadedFile::fake()->image('hero-slide.jpg', 1200, 675);

    $storeResponse = $this->actingAs($admin, 'admin')
        ->post(route('admin.sliders.store'), [
            'title' => 'HSC 28 Batch Launch Banner',
            'image' => $fakeImage,
            'url' => '/courses',
            'sort_order' => 2,
            'status' => ClassStatus::Active->value,
        ]);

    $storeResponse->assertRedirect(route('admin.sliders.index'));

    $slider = Slider::query()->firstOrFail();
    expect($slider->title)->toBe('HSC 28 Batch Launch Banner');
    expect($slider->url)->toBe('/courses');
    expect($slider->sort_order)->toBe(2);
    expect($slider->status)->toBe(ClassStatus::Active);
    expect(File::exists(public_path($slider->image)))->toBeTrue();

    $oldImagePath = $slider->image;

    $newFakeImage = UploadedFile::fake()->image('hero-slide-updated.png', 1200, 675);

    $updateResponse = $this->actingAs($admin, 'admin')
        ->put(route('admin.sliders.update', $slider), [
            'title' => 'HSC 28 Updated Banner',
            'image' => $newFakeImage,
            'url' => 'https://zihadacademy.test/courses',
            'sort_order' => 1,
            'status' => ClassStatus::Active->value,
        ]);

    $updateResponse->assertRedirect(route('admin.sliders.index'));

    $slider->refresh();
    expect($slider->title)->toBe('HSC 28 Updated Banner');
    expect($slider->url)->toBe('https://zihadacademy.test/courses');
    expect($slider->sort_order)->toBe(1);
    expect(File::exists(public_path($oldImagePath)))->toBeFalse();
    expect(File::exists(public_path($slider->image)))->toBeTrue();

    $this->actingAs($admin, 'admin')
        ->patch(route('admin.sliders.status', $slider), [
            'status' => ClassStatus::Inactive->value,
        ])
        ->assertRedirect(route('admin.sliders.index'));

    expect($slider->fresh()->status)->toBe(ClassStatus::Inactive);

    $finalImagePath = $slider->image;

    $this->actingAs($admin, 'admin')
        ->delete(route('admin.sliders.destroy', $slider))
        ->assertRedirect(route('admin.sliders.index'));

    expect(Slider::query()->count())->toBe(0);
    expect(File::exists(public_path($finalImagePath)))->toBeFalse();
});

it('displays active sliders ordered by sort_order on the homepage and hides inactive sliders', function () {
    $second = Slider::query()->create([
        'title' => 'Second Slide Banner',
        'image' => 'assets/frontend/images/hero_banner_2.jpg',
        'url' => '/courses',
        'sort_order' => 2,
        'status' => ClassStatus::Active->value,
    ]);

    $first = Slider::query()->create([
        'title' => 'First Slide Banner',
        'image' => 'assets/frontend/images/hero_banner_1.jpg',
        'url' => null,
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    Slider::query()->create([
        'title' => 'Hidden Inactive Banner',
        'image' => 'assets/frontend/images/hero_banner_3.jpg',
        'url' => '/ebooks',
        'sort_order' => 0,
        'status' => ClassStatus::Inactive->value,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSeeInOrder([$first->title, $second->title])
        ->assertSee('href="/courses"', false)
        ->assertSee('hero-swiper-prev', false)
        ->assertSee('hero-swiper-pagination', false)
        ->assertDontSee('Hidden Inactive Banner');
});

it('displays a single active slider cleanly without navigation arrows or pagination dots', function () {
    $only = Slider::query()->create([
        'title' => 'Only Single Banner',
        'image' => 'assets/frontend/images/hero_banner_1.jpg',
        'url' => '/courses',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee($only->title)
        ->assertSee('href="/courses"', false)
        ->assertDontSee('hero-swiper-prev', false)
        ->assertDontSee('hero-swiper-pagination', false);
});
