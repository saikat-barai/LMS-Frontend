@extends('backend.master')

@section('title', 'Add Product - Z Academy Admin')
@section('page_title', 'Add New Product')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-end">
            <a href="{{ route('admin.products.index') }}"
               class="inline-flex h-10 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 shadow-xs transition hover:border-[#3b2670]/30 hover:text-[#3b2670] sm:text-sm">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                <span>Back to Products</span>
            </a>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('backend.products._form')
        </form>
    </div>
@endsection
