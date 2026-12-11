@extends('backend.master')

@section('title', 'Add Course or Combo - Z Academy Admin')
@section('page_title', 'Add Course or Combo')

@section('content')
    <div class="space-y-6">
        <!-- Top Header Action -->
        <div class="flex justify-end">
            <a
                href="{{ route('admin.courses.index') }}"
                class="inline-flex h-10 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-[#3b2670]/30 hover:text-[#3b2670] sm:text-sm"
            >
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                <span>Back to Courses</span>
            </a>
        </div>

        <form id="course-builder-form" action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('backend.courses._form', ['course' => null])
        </form>
    </div>
@endsection
