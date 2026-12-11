<?php

use App\Enums\AdminRole;
use App\Enums\AdminStatus;
use App\Enums\ClassStatus;
use App\Models\AcademicClass;
use App\Models\Admin;
use App\Models\Batch;
use App\Models\Course;
use App\Models\Subject;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createActiveAdmin(): Admin
{
    return Admin::query()->create([
        'name' => 'Test Super Admin',
        'phone' => '01799999999',
        'email' => 'testadmin@zacademy.edu',
        'role' => AdminRole::SuperAdmin->value,
        'password' => '12345678',
        'status' => AdminStatus::Active->value,
    ]);
}

function createAcademicContext(): array
{
    $academicClass = AcademicClass::query()->create([
        'name' => 'Class 10',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $batch = Batch::query()->create([
        'class_id' => $academicClass->id,
        'name' => 'Batch 26',
        'is_featured' => true,
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $math = Subject::query()->create([
        'name' => 'Math',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $physics = Subject::query()->create([
        'name' => 'Physics',
        'sort_order' => 2,
        'status' => ClassStatus::Active->value,
    ]);

    return compact('academicClass', 'batch', 'math', 'physics');
}

it('renders courses index and create pages for authenticated admin', function () {
    $admin = createActiveAdmin();
    createAcademicContext();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.courses.index'))
        ->assertOk()
        ->assertSee('Courses &amp; Combos', false);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.courses.create'))
        ->assertOk()
        ->assertSee('Single Course', false)
        ->assertSee('Course Mode', false)
        ->assertSee('Full Description', false);
});

it('stores a single course with assigned class batch subjects and summernote description', function () {
    $admin = createActiveAdmin();
    ['academicClass' => $academicClass, 'batch' => $batch, 'math' => $math] = createAcademicContext();

    $response = $this->actingAs($admin, 'admin')
        ->post(route('admin.courses.store'), [
            'type' => 'single',
            'delivery_mode' => 'online',
            'title' => 'Math Basic To Pro — Class 10',
            'class_id' => $academicClass->id,
            'batch_id' => $batch->id,
            'subjects' => [$math->id],
            'short_description' => 'Complete chapter-by-chapter live course.',
            'description' => '<p><strong>Syllabus:</strong> Full board coverage.</p>',
            'regular_price' => 2500,
            'sale_price' => 1490,
            'is_featured' => '1',
            'sort_order' => 1,
            'status' => ClassStatus::Active->value,
        ]);

    $response->assertRedirect(route('admin.courses.index'));

    $course = Course::query()->firstOrFail();

    expect($course->type)->toBe('single')
        ->and($course->delivery_mode)->toBe('online')
        ->and($course->title)->toBe('Math Basic To Pro — Class 10')
        ->and($course->class_id)->toBe($academicClass->id)
        ->and($course->batch_id)->toBe($batch->id)
        ->and($course->short_description)->toBe('Complete chapter-by-chapter live course.')
        ->and($course->description)->toBe('<p><strong>Syllabus:</strong> Full board coverage.</p>')
        ->and($course->regular_price)->toBe(2500)
        ->and($course->sale_price)->toBe(1490)
        ->and($course->is_featured)->toBeTrue()
        ->and($course->sort_order)->toBe(1)
        ->and($course->combo_items)->toBeNull()
        ->and($course->subjects->pluck('id')->all())->toBe([$math->id]);
});

it('stores a combo pack with serialized combo items and rich description', function () {
    $admin = createActiveAdmin();
    ['academicClass' => $academicClass, 'batch' => $batch, 'math' => $math, 'physics' => $physics] = createAcademicContext();

    $response = $this->actingAs($admin, 'admin')
        ->post(route('admin.courses.store'), [
            'type' => 'combo',
            'delivery_mode' => 'offline',
            'title' => 'Class 10 Science All-in-One Combo',
            'class_id' => $academicClass->id,
            'batch_id' => $batch->id,
            'subjects' => [$math->id, $physics->id],
            'short_description' => 'Complete science combo bundle.',
            'description' => '<ul><li>Live classes</li><li>Model tests</li></ul>',
            'combo_items' => [
                'Math Basic To Pro',
                '  ',
                'Physics Masterclass',
            ],
            'regular_price' => 5000,
            'sale_price' => 2990,
            'sort_order' => 0,
            'status' => ClassStatus::Active->value,
        ]);

    $response->assertRedirect(route('admin.courses.index'));

    $combo = Course::query()->firstOrFail();

    expect($combo->isCombo())->toBeTrue()
        ->and($combo->delivery_mode)->toBe('offline')
        ->and($combo->combo_items)->toBe(['Math Basic To Pro', 'Physics Masterclass'])
        ->and($combo->description)->toBe('<ul><li>Live classes</li><li>Model tests</li></ul>')
        ->and($combo->savingsAmount())->toBe(2010)
        ->and($combo->subjects->pluck('id')->all())->toBe([$math->id, $physics->id]);
});

it('updates deletes and filters courses and combos correctly', function () {
    $admin = createActiveAdmin();
    ['academicClass' => $academicClass, 'batch' => $batch, 'math' => $math] = createAcademicContext();

    $single = Course::query()->create([
        'type' => 'single',
        'class_id' => $academicClass->id,
        'batch_id' => $batch->id,
        'title' => 'Single Alpha Course',
        'slug' => 'single-alpha-course',
        'regular_price' => 2000,
        'sale_price' => 1500,
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $combo = Course::query()->create([
        'type' => 'combo',
        'class_id' => $academicClass->id,
        'batch_id' => $batch->id,
        'title' => 'Mega Science Combo',
        'slug' => 'mega-science-combo',
        'regular_price' => 6000,
        'sale_price' => 3500,
        'combo_items' => ['Course A', 'Course B'],
        'sort_order' => 0,
        'status' => ClassStatus::Active->value,
    ]);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.courses.index', ['type' => 'combo']))
        ->assertOk()
        ->assertSee('Mega Science Combo')
        ->assertDontSee('Single Alpha Course');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.courses.edit', $combo))
        ->assertOk()
        ->assertSee('Mega Science Combo');

    $this->actingAs($admin, 'admin')
        ->put(route('admin.courses.update', $single), [
            'type' => 'single',
            'delivery_mode' => 'offline',
            'title' => 'Updated Alpha Course',
            'class_id' => $academicClass->id,
            'batch_id' => $batch->id,
            'subjects' => [$math->id],
            'short_description' => 'Updated summary',
            'description' => '<p><br></p>',
            'regular_price' => 2200,
            'sale_price' => null,
            'sort_order' => 2,
            'status' => ClassStatus::Inactive->value,
        ])
        ->assertRedirect(route('admin.courses.index'));

    $single->refresh();
    expect($single->title)->toBe('Updated Alpha Course')
        ->and($single->delivery_mode)->toBe('offline')
        ->and($single->description)->toBeNull()
        ->and($single->sale_price)->toBeNull()
        ->and($single->status)->toBe(ClassStatus::Inactive);

    $this->actingAs($admin, 'admin')
        ->delete(route('admin.courses.destroy', $combo))
        ->assertRedirect(route('admin.courses.index'));

    expect(Course::query()->whereKey($combo->id)->exists())->toBeFalse();
});

it('rejects sale price higher than regular price', function () {
    $admin = createActiveAdmin();
    ['academicClass' => $academicClass, 'batch' => $batch] = createAcademicContext();

    $this->actingAs($admin, 'admin')
        ->post(route('admin.courses.store'), [
            'type' => 'single',
            'delivery_mode' => 'online',
            'title' => 'Invalid Pricing Course',
            'class_id' => $academicClass->id,
            'batch_id' => $batch->id,
            'regular_price' => 1000,
            'sale_price' => 1500,
            'status' => ClassStatus::Active->value,
        ])
        ->assertSessionHasErrors('sale_price');
});
