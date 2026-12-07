<?php

namespace App\Http\Controllers;

use App\Models\Shoe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Resource Controller for managing php-kicks footwear inventory (Page 3 - Admin CRUD).
 *
 * Protected by the `auth` middleware in routes/web.php so only logged-in users
 * can view the inventory dashboard, add new shoes, edit specs/stock, or delete items.
 */
class AdminShoeController extends Controller
{
    /**
     * Display the Admin Inventory Management table (Read - List).
     */
    public function index(): View
    {
        // Fetch all shoes ordered newest-first, paginated 10 per page for clean table navigation
        $shoes = Shoe::query()
            ->latest('id')
            ->paginate(10);

        return view('admin.shoes.index', [
            'shoes' => $shoes,
        ]);
    }

    /**
     * Show the form for adding a new shoe to inventory (Create - Form).
     */
    public function create(): View
    {
        return view('admin.shoes.create');
    }

    /**
     * Validate and persist a newly created shoe in MySQL (Create - Store).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateShoe($request);

        // Checkboxes only appear in $request when checked; cast explicitly to boolean
        $validated['is_featured'] = $request->boolean('is_featured');

        // Insert into `shoes` via Eloquent (parameterized PDO INSERT under the hood)
        $shoe = Shoe::create($validated);

        return redirect()
            ->route('admin.shoes.index')
            ->with('success', "Added \"{$shoe->name}\" ({$shoe->brand}) to inventory.");
    }

    /**
     * Show the form for editing an existing shoe (Update - Form).
     * Route Model Binding injects the matching Shoe instance automatically.
     */
    public function edit(Shoe $shoe): View
    {
        return view('admin.shoes.edit', [
            'shoe' => $shoe,
        ]);
    }

    /**
     * Validate and update an existing shoe record in MySQL (Update - Persist).
     */
    public function update(Request $request, Shoe $shoe): RedirectResponse
    {
        $validated = $this->validateShoe($request);
        $validated['is_featured'] = $request->boolean('is_featured');

        $shoe->update($validated);

        return redirect()
            ->route('admin.shoes.index')
            ->with('success', "Updated \"{$shoe->name}\" successfully.");
    }

    /**
     * Remove a shoe from the database (Delete).
     */
    public function destroy(Shoe $shoe): RedirectResponse
    {
        $deletedName = $shoe->name;
        $shoe->delete();

        return redirect()
            ->route('admin.shoes.index')
            ->with('success', "Deleted \"{$deletedName}\" from inventory.");
    }

    /**
     * Shared server-side validation rules for both creating and updating a Shoe.
     *
     * @return array<string, mixed>
     */
    private function validateShoe(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'brand' => ['required', 'string', 'max:80'],
            'category' => ['required', 'string', 'max:60'],
            'size' => ['required', 'numeric', 'min:1', 'max:25'],
            'colorway' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:100000'],
            // Accepts direct stock photo URLs (https://...) or leaves null if blank
            'image_url' => ['nullable', 'url', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
        ]);
    }
}