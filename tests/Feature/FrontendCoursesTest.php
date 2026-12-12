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

it('renders dynamic active courses with batch filter tabs ordered by sort_order', function () {
    $class10 = AcademicClass::query()->create([
        'name' => 'Class 10',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $sscBatch = Batch::query()->create([
        'class_id' => $class10->id,
        'name' => 'SSC 27',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $hscBatch = Batch::query()->create([
        'class_id' => $class10->id,
        'name' => 'HSC 28',
        'sort_order' => 2,
        'status' => ClassStatus::Active->value,
    ]);

    $unusedBatch = Batch::query()->create([
        'class_id' => $class10->id,
        'name' => 'Empty Batch',
        'sort_order' => 3,
        'status' => ClassStatus::Active->value,
    ]);

    $math = Subject::query()->create([
        'name' => 'General Math',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $single = Course::query()->create([
        'type' => 'single',
        'delivery_mode' => 'offline',
        'billing_type' => 'monthly',
        'duration_label' => '1 Year Coaching',
        'class_id' => $class10->id,
        'batch_id' => $sscBatch->id,
        'title' => 'SSC Math Special Batch',
        'slug' => 'ssc-math-special-batch',
        'short_description' => 'Complete math mastery for SSC candidates.',
        'regular_price' => 1500,
        'sale_price' => 1000,
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);
    $single->subjects()->attach($math->id);

    Course::query()->create([
        'type' => 'combo',
        'delivery_mode' => 'online',
        'billing_type' => 'one_time',
        'duration_label' => '6 Months',
        'class_id' => $class10->id,
        'batch_id' => $hscBatch->id,
        'title' => 'HSC Science Combo',
        'slug' => 'hsc-science-combo',
        'combo_items' => ['Physics 1st Paper', 'Chemistry 1st Paper'],
        'regular_price' => 4000,
        'sale_price' => 2500,
        'sort_order' => 2,
        'status' => ClassStatus::Active->value,
    ]);

    Course::query()->create([
        'type' => 'single',
        'delivery_mode' => 'online',
        'class_id' => $class10->id,
        'batch_id' => $unusedBatch->id,
        'title' => 'Inactive Hidden Course',
        'slug' => 'inactive-hidden-course',
        'regular_price' => 1000,
        'sort_order' => 3,
        'status' => ClassStatus::Inactive->value,
    ]);

    $response = $this->get(route('courses'));

    $response->assertOk()
        ->assertSee('All Courses')
        ->assertSee('SSC 27')
        ->assertSee('HSC 28')
        ->assertSee('SSC Math Special Batch')
        ->assertSee('HSC Science Combo')
        ->assertSee('General Math')
        ->assertSee('Physics 1st Paper')
        ->assertSee(route('courses.show', 'ssc-math-special-batch'))
        ->assertSee(route('courses.show', 'hsc-science-combo'))
        ->assertDontSee('Inactive Hidden Course')
        ->assertDontSee('Empty Batch');
});

it('displays full course details including subjects, rich description, billing info, and assigned instructors', function () {
    $class10 = AcademicClass::query()->create([
        'name' => 'Class 10',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $batch = Batch::query()->create([
        'class_id' => $class10->id,
        'name' => 'Batch 26',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $physics = Subject::query()->create([
        'name' => 'Physics',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $teacher = Admin::query()->create([
        'name' => 'Niaz Morshed Faysal',
        'phone' => '01700000011',
        'role' => AdminRole::Teacher->value,
        'designation' => 'B.Sc. in CSE, AUST',
        'experience' => '5+ Years Teaching Experience',
        'bio' => 'Lead Physics Instructor',
        'social_links' => [
            'facebook' => 'https://facebook.com/niazmorshed',
            'youtube' => 'https://youtube.com/@niazmorshed',
        ],
        'password' => '12345678',
        'status' => AdminStatus::Active->value,
        'sort_order' => 1,
    ]);
    $teacher->subjects()->attach($physics->id);

    $course = Course::query()->create([
        'type' => 'single',
        'delivery_mode' => 'offline',
        'billing_type' => 'monthly',
        'duration_label' => '8 Months Program',
        'class_id' => $class10->id,
        'batch_id' => $batch->id,
        'title' => 'SSC Physics Basic To Pro',
        'slug' => 'ssc-physics-basic-to-pro',
        'short_description' => 'Full physics syllabus with weekly model tests.',
        'description' => '<p>Detailed chapter-by-chapter live &amp; recorded lessons.</p>',
        'regular_price' => 2000,
        'sale_price' => 1500,
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);
    $course->subjects()->attach($physics->id);
    $course->instructors()->attach($teacher->id);

    $this->get(route('courses.show', $course->slug))
        ->assertOk()
        ->assertSee('SSC Physics Basic To Pro')
        ->assertSee('Full physics syllabus with weekly model tests.')
        ->assertSee('Detailed chapter-by-chapter live &amp; recorded lessons.', false)
        ->assertSee('8 Months Program')
        ->assertSee('Monthly Recurring')
        ->assertSee('Physics')
        ->assertSee('Niaz Morshed Faysal')
        ->assertSee('Lead Physics Instructor')
        ->assertSee('B.Sc. in CSE, AUST')
        ->assertSee('5+ Years Teaching Experience')
        ->assertSee('Overview')
        ->assertSee('Demo Class')
        ->assertSee('See more')
        ->assertSee('Save ৳500 (25% OFF)');

    $inactive = Course::query()->create([
        'type' => 'single',
        'delivery_mode' => 'online',
        'class_id' => $class10->id,
        'batch_id' => $batch->id,
        'title' => 'Draft Course',
        'slug' => 'draft-course',
        'regular_price' => 1200,
        'status' => ClassStatus::Inactive->value,
    ]);

    $this->get(route('courses.show', $inactive->slug))->assertNotFound();
});

it('filters courses by delivery_mode when clicking online or offline course links', function () {
    $class10 = AcademicClass::query()->create([
        'name' => 'Class 10',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $batch = Batch::query()->create([
        'class_id' => $class10->id,
        'name' => 'SSC 27',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    Course::query()->create([
        'type' => 'single',
        'delivery_mode' => 'online',
        'class_id' => $class10->id,
        'batch_id' => $batch->id,
        'title' => 'Online Live Physics Batch',
        'slug' => 'online-live-physics-batch',
        'regular_price' => 1500,
        'status' => ClassStatus::Active->value,
    ]);

    Course::query()->create([
        'type' => 'single',
        'delivery_mode' => 'offline',
        'class_id' => $class10->id,
        'batch_id' => $batch->id,
        'title' => 'Campus Offline Chemistry Batch',
        'slug' => 'campus-offline-chemistry-batch',
        'regular_price' => 2000,
        'status' => ClassStatus::Active->value,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee(route('courses', ['mode' => 'online']), false)
        ->assertSee(route('courses', ['mode' => 'offline']), false);

    $this->get(route('courses', ['mode' => 'online']))
        ->assertOk()
        ->assertSee('Online Live Physics Batch')
        ->assertDontSee('Campus Offline Chemistry Batch');

    $this->get(route('courses', ['mode' => 'offline']))
        ->assertOk()
        ->assertSee('Campus Offline Chemistry Batch')
        ->assertDontSee('Online Live Physics Batch');
});

it('renders dynamic top courses on the homepage prioritized by featured and sort_order', function () {
    $class10 = AcademicClass::query()->create([
        'name' => 'HSC',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $batch = Batch::query()->create([
        'class_id' => $class10->id,
        'name' => 'HSC 28',
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $instructor = Admin::query()->create([
        'name' => 'Dr. Rafiul Alam',
        'phone' => '01744444444',
        'email' => 'rafiul@zacademy.edu',
        'role' => AdminRole::Teacher->value,
        'designation' => 'Senior Chemistry Mentor',
        'password' => '12345678',
        'status' => AdminStatus::Active->value,
        'sort_order' => 1,
    ]);

    $regularCourse = Course::query()->create([
        'type' => 'single',
        'delivery_mode' => 'online',
        'class_id' => $class10->id,
        'batch_id' => $batch->id,
        'title' => 'Regular Biology Batch',
        'slug' => 'regular-biology-batch',
        'regular_price' => 2000,
        'sale_price' => 1500,
        'is_featured' => false,
        'sort_order' => 1,
        'status' => ClassStatus::Active->value,
    ]);

    $featuredCourse = Course::query()->create([
        'type' => 'combo',
        'delivery_mode' => 'online',
        'class_id' => $class10->id,
        'batch_id' => $batch->id,
        'title' => 'Featured Chemistry Master Combo',
        'slug' => 'featured-chemistry-master-combo',
        'regular_price' => 4500,
        'sale_price' => 3200,
        'is_featured' => true,
        'sort_order' => 5,
        'status' => ClassStatus::Active->value,
    ]);
    $featuredCourse->instructors()->sync([$instructor->id]);

    Course::query()->create([
        'type' => 'single',
        'delivery_mode' => 'online',
        'class_id' => $class10->id,
        'batch_id' => $batch->id,
        'title' => 'Inactive Hidden Course',
        'slug' => 'inactive-hidden-course',
        'regular_price' => 1000,
        'is_featured' => true,
        'status' => ClassStatus::Inactive->value,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder([$featuredCourse->title, $regularCourse->title])
        ->assertSee('Dr. Rafiul Alam')
        ->assertSee('Senior Chemistry Mentor')
        ->assertSee('৳3,200')
        ->assertSee('Save ৳1,300')
        ->assertSee(route('courses.show', $featuredCourse->slug), false)
        ->assertDontSee('Inactive Hidden Course');
});
