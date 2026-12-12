@extends('backend.master')

@section('title', $moduleTitle . ' - Z Academy Admin')
@section('page_title', $moduleTitle)

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    <style>
        .note-editor.note-frame {
            border: 1px solid #e2e8f0 !important;
            border-radius: 0.75rem !important;
            overflow: hidden;
            background-color: #ffffff;
        }
        .note-editor.note-frame:focus-within {
            border-color: #3b2670 !important;
            box-shadow: 0 0 0 3px rgba(59, 38, 112, 0.12);
        }
        .note-editor .note-toolbar {
            background-color: #f8fafc !important;
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 6px 8px !important;
        }
        .note-editor .note-btn {
            border-radius: 0.45rem !important;
            border-color: transparent !important;
            background-color: transparent !important;
            color: #334155 !important;
            font-size: 12px !important;
        }
        .note-editor .note-btn:hover,
        .note-editor .note-btn.active {
            background-color: #f4f0ff !important;
            color: #3b2670 !important;
        }
        .note-editor .note-editing-area .note-editable {
            background-color: #ffffff !important;
            font-family: 'Manrope', ui-sans-serif, system-ui, sans-serif !important;
            font-size: 14px !important;
            line-height: 1.65 !important;
            color: #0f172a !important;
            padding: 14px 16px !important;
        }
        .note-editor .note-statusbar {
            background-color: #f8fafc !important;
            border-top: 1px solid #f1f5f9 !important;
        }
    </style>
@endpush

@section('content')
    @php
        $currentStatus = old('status', $page->status instanceof \App\Enums\ClassStatus ? $page->status->value : (string) $page->status);
    @endphp

    <div class="space-y-6">
        <!-- Top Action Bar -->
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:px-6">
            <div>
                <h2 class="font-display text-base font-bold text-slate-900 sm:text-lg">{{ $moduleTitle }}</h2>
                <p class="text-xs text-slate-500">Manage page title, rich description, and public visibility status.</p>
            </div>

            <div class="flex items-center gap-2.5">
                @if ($currentStatus === \App\Enums\ClassStatus::Active->value)
                    <a href="{{ $publicUrl }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex h-10 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 shadow-xs transition hover:border-[#3b2670]/30 hover:text-[#3b2670] sm:text-sm">
                        <i data-lucide="external-link" class="h-4 w-4"></i>
                        <span>View Live Page</span>
                    </a>
                @else
                    <span class="inline-flex h-9 items-center gap-1.5 rounded-xl bg-slate-100 px-3 text-xs font-semibold text-slate-500">
                        <i data-lucide="eye-off" class="h-3.5 w-3.5"></i>
                        Currently Inactive
                    </span>
                @endif
            </div>
        </div>

        <!-- Edit Form Card -->
        <form action="{{ $updateRoute }}" method="POST" class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-7 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-12">
                <!-- Title -->
                <div class="sm:col-span-8">
                    <label for="policy_page_title" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Page Title <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="policy_page_title"
                        name="title"
                        type="text"
                        value="{{ old('title', $page->title) }}"
                        required
                        placeholder="Enter page title"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 py-2.5 text-sm font-medium text-slate-900 placeholder:text-slate-400 focus:border-[#3b2670] focus:bg-white"
                    >
                    @error('title')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div class="sm:col-span-4">
                    <label for="policy_page_status" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Status <span class="text-rose-500">*</span>
                    </label>
                    <select
                        id="policy_page_status"
                        name="status"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 py-2.5 text-sm font-semibold text-slate-900 focus:border-[#3b2670] focus:bg-white"
                    >
                        <option value="{{ \App\Enums\ClassStatus::Active->value }}" {{ $currentStatus === \App\Enums\ClassStatus::Active->value ? 'selected' : '' }}>
                            Active (Published)
                        </option>
                        <option value="{{ \App\Enums\ClassStatus::Inactive->value }}" {{ $currentStatus === \App\Enums\ClassStatus::Inactive->value ? 'selected' : '' }}>
                            Inactive (Hidden)
                        </option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Full Description (Summernote) -->
                <div class="sm:col-span-12">
                    <label for="policy_full_description" class="mb-1.5 block text-xs font-bold text-slate-700">
                        Full Description
                    </label>
                    <textarea
                        id="policy_full_description"
                        name="description"
                        rows="10"
                        placeholder="Write complete policy details..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/60 p-3.5 text-sm text-slate-900"
                    >{{ old('description', $page->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-5">
                <p class="text-xs text-slate-400">
                    Last updated: {{ $page->updated_at?->format('d M Y, h:i A') ?? 'Just now' }}
                </p>

                <button
                    type="submit"
                    class="inline-flex h-10 cursor-pointer items-center gap-2 rounded-xl bg-gradient-to-r from-[#3b2670] to-[#5b3ea6] px-6 text-xs font-bold text-white shadow-sm transition hover:from-[#2a1a54] hover:to-[#3b2670] sm:text-sm"
                >
                    <i data-lucide="save" class="h-4 w-4"></i>
                    <span>Save {{ $moduleTitle }}</span>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
    <script>
        $(function () {
            if ($('#policy_full_description').length) {
                $('#policy_full_description').summernote({
                    placeholder: 'Write complete policy details...',
                    height: 320,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'clear']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link']],
                        ['view', ['codeview']]
                    ]
                });
            }
        });
    </script>
@endpush
