<?php

namespace App\Http\Controllers;

use App\Models\Shoe;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for browsing the php-kicks footwear catalog (Page 2)
 * and viewing individual shoe details.
 *
 * Uses Eloquent ORM (which executes parameterized PDO SQL queries under the hood)
 * so user filter/search inputs are safely bound rather than concatenated into SQL strings.
 */
class ProductController extends Controller
{
    /**
     * Display the paginated Products Catalog with optional search and category filtering.
     */
    public function index(Request $request): View
    {
        // Start a base Eloquent query builder on the `shoes` table
        $query = Shoe::query();

        // Optional search term (?search=runner or ?search=kinetix)
        $search = trim((string) $request->input('search', ''));
        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('colorway', 'like', "%{$search}%");
            });
        }

        // Optional category filter (?category=Running)
        $selectedCategory = trim((string) $request->input('category', ''));
        if ($selectedCategory !== '' && $selectedCategory !== 'All') {
            $query->where('category', $selectedCategory);
        }

        // Fetch distinct categories from the database so filter pills/dropdown stay dynamic
        $categories = Shoe::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        // Order featured pairs first, then newest arrivals, and paginate 9 per page
        // withQueryString() keeps active ?search= and ?category= parameters across page clicks
        $shoes = $query
            ->orderByDesc('is_featured')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        return view('products.index', [
            'shoes' => $shoes,
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    /**
     * Display a single shoe's full specifications.
     *
     * Route Model Binding automatically looks up the Shoe by primary key ($id)
     * or returns a 404 Not Found response if no matching record exists.
     */
    public function show(Shoe $shoe): View
    {
        // Find up to 3 related shoes in the same category (excluding the current shoe)
        $relatedShoes = Shoe::query()
            ->where('category', $shoe->category)
            ->where('id', '!=', $shoe->id)
            ->take(3)
            ->get();

        return view('products.show', [
            'shoe' => $shoe,
            'relatedShoes' => $relatedShoes,
        ]);
    }
}