<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\ClassStatus;
use App\Http\Controllers\Controller;
use App\Models\PolicyPage;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PagesController extends Controller
{
    /**
     * Display the public Terms & Conditions page.
     */
    public function terms(): View
    {
        return $this->renderPolicy(PolicyPage::SLUG_TERMS, 'Terms & Conditions');
    }

    /**
     * Display the public Refund Policy page.
     */
    public function refund(): View
    {
        return $this->renderPolicy(PolicyPage::SLUG_REFUND, 'Refund Policy');
    }

    /**
     * Load an active policy page or abort with 404 when inactive/unavailable.
     */
    private function renderPolicy(string $slug, string $fallbackLabel): View
    {
        if (! Schema::hasTable('policy_pages')) {
            abort(404);
        }

        $page = PolicyPage::query()
            ->where('slug', $slug)
            ->where('status', ClassStatus::Active)
            ->first();

        if (! $page) {
            abort(404);
        }

        return view('frontend.pages.policy', [
            'page' => $page,
            'fallbackLabel' => $fallbackLabel,
        ]);
    }
}
