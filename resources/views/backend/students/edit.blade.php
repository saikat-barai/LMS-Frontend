@extends('backend.master')

@section('title', 'Edit Student - Z Academy Admin')
@section('page_title', 'Edit Student')

@section('content')
    <div class="space-y-6">
        <!-- Top Header Bar with Back Link -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-lg font-bold text-slate-900">Edit Student: {{ $student->name }}</h2>
                <p class="text-xs text-slate-500">Update personal information, class, batch, and student portal credentials</p>
            </div>

            <div class="flex items-center gap-2">
                <a
                    href="{{ route('admin.students.show', $student) }}"
                    class="inline-flex h-10 items-center gap-2 rounded-xl border border-[#3b2670]/25 bg-[#f4f0ff] px-4 text-xs font-semibold text-[#3b2670] transition hover:bg-[#3b2670] hover:text-white sm:text-sm"
                >
                    <i data-lucide="eye" class="h-4 w-4"></i>
                    <span>View 360° Profile</span>
                </a>
                <a
                    href="{{ route('admin.students.index') }}"
                    class="inline-flex h-10 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 shadow-xs transition hover:border-[#3b2670]/30 hover:text-[#3b2670] sm:text-sm"
                >
                    <i data-lucide="arrow-left" class="h-4 w-4"></i>
                    <span>Back to Students</span>
                </a>
            </div>
        </div>

        <form action="{{ route('admin.students.update', $student) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('backend.students._form', ['student' => $student])
        </form>
    </div>
@endsection
