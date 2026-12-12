<?php

namespace App\Http\Controllers\Backend;

use App\Enums\ClassStatus;
use App\Http\Controllers\Controller;
use App\Models\PolicyPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PolicyPagesController extends Controller
{
    /**
     * Show the Terms & Conditions editor.
     */
    public function terms(): View
    {
        return $this->renderEditor(
            PolicyPage::SLUG_TERMS,
            'Terms & Conditions',
            route('admin.pages.terms.update'),
            route('policies.terms')
        );
    }

    /**
     * Update Terms & Conditions page content.
     */
    public function updateTerms(Request $request): RedirectResponse
    {
        return $this->savePolicy(PolicyPage::SLUG_TERMS, 'Terms & Conditions', $request);
    }

    /**
     * Show the Refund Policy editor.
     */
    public function refund(): View
    {
        return $this->renderEditor(
            PolicyPage::SLUG_REFUND,
            'Refund Policy',
            route('admin.pages.refund.update'),
            route('policies.refund')
        );
    }

    /**
     * Update Refund Policy page content.
     */
    public function updateRefund(Request $request): RedirectResponse
    {
        return $this->savePolicy(PolicyPage::SLUG_REFUND, 'Refund Policy', $request);
    }

    /**
     * Render the shared Summernote policy page editor.
     */
    private function renderEditor(
        string $slug,
        string $moduleTitle,
        string $updateRoute,
        string $publicUrl
    ): View {
        $page = PolicyPage::resolveForEdit($slug);

        return view('backend.pages.edit', [
            'page' => $page,
            'moduleTitle' => $moduleTitle,
            'updateRoute' => $updateRoute,
            'publicUrl' => $publicUrl,
        ]);
    }

    /**
     * Persist validated title, description, and active status for a policy page.
     */
    private function savePolicy(string $slug, string $moduleTitle, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(ClassStatus::values())],
        ]);

        $page = PolicyPage::resolveForEdit($slug);

        $page->update([
            'title' => trim((string) $validated['title']),
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        return back()->with('success', $moduleTitle.' updated successfully.');
    }
}
