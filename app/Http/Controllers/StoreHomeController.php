<?php

namespace App\Http\Controllers;

use App\Models\Shoe;
use Illuminate\View\View;

/**
 * Handles rendering the storefront home page with available sneaker records,
 * storefront highlights, and featured shoe drops.
 */
class StoreHomeController extends Controller
{
    /**
     * Display the storefront home page.
     */
    public function index(): View
    {
        $viewData = [];
        $viewData['sneakers'] = Shoe::query()
            ->orderByDesc('is_featured')
            ->latest('id')
            ->get();

        $featuredDrops = Shoe::query()
            ->where('is_featured', true)
            ->latest('id')
            ->take(6)
            ->get();

        if ($featuredDrops->isEmpty()) {
            $featuredDrops = Shoe::query()
                ->latest('id')
                ->take(6)
                ->get();
        }

        $storeHighlights = [
            [
                'badge' => 'Curated Pairings',
                'title' => 'Daily Rotation & Classics',
                'description' => 'Hand-picked silhouettes across running, lifestyle, and court categories with clear sizing and colorway details.',
            ],
            [
                'badge' => 'Direct Catalog',
                'title' => 'Fast Spec Lookup',
                'description' => 'Browse live stock counts, pricing, and clean product views without checkout bloat.',
            ],
            [
                'badge' => 'Admin Controlled',
                'title' => 'Fresh Drops & Edits',
                'description' => 'Inventory and registered accounts stay tightly managed through verified administrator roles.',
            ],
        ];

        return view('store.home', [
            'viewData' => $viewData,
            'featuredDrops' => $featuredDrops,
            'storeHighlights' => $storeHighlights,
        ]);
    }
}