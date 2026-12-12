@extends('backend.master')

@section('title', 'Edit Product - Z Academy Admin')
@section('page_title', 'Edit Product')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.products.show', $product) }}"
               class="inline-flex h-10 items-center gap-2 rounded-xl border border-[#3b2670]/20 bg-[#f4f0ff] px-4 text-xs font-semibold text-[#3b2670] transition hover:bg-[#3b2670] hover:text-white sm:text-sm">
                <i data-lucide="users" class="h-4 w-4"></i>
                <span>View Product Buyers</span>
            </a>

            <a href="{{ route('admin.products.index') }}"
               class="inline-flex h-10 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 shadow-xs transition hover:border-[#3b2670]/30 hover:text-[#3b2670] sm:text-sm">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                <span>Back to Products</span>
            </a>
        </div>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('backend.products._form', ['product' => $product])
        </form>
    </div>
@endsection
