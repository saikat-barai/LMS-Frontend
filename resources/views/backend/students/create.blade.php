@extends('backend.master')

@section('title', 'Add New Student - Z Academy Admin')
@section('page_title', 'Add New Student')

@section('content')
    <div class="space-y-6">
        <!-- Top Header Bar with Back Link -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-lg font-bold text-slate-900">Register New Student</h2>
                <p class="text-xs text-slate-500">Add a student profile, academic class &amp; batch, and optionally enroll in courses or combos</p>
            </div>

            <a
                href="{{ route('admin.students.index') }}"
                class="inline-flex h-10 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 shadow-xs transition hover:border-[#3b2670]/30 hover:text-[#3b2670] sm:text-sm"
            >
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                <span>Back to Students</span>
            </a>
        </div>

        <form action="{{ route('admin.students.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('backend.students._form', ['student' => null])
        </form>
    </div>
@endsection
