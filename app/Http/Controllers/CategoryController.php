<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CategoryController extends Controller
{
    
    use AuthorizesRequests;

    public function index()
    {
        // Admin sees all, Others see only what they are allowed to see
        if (auth()->user()->hasRole('admin')) {
            $categories = Categories::all();
        } else {
            // Filter categories where the user is assigned (Staff) or owns the product (Manager)
            $categories = Categories::where('assigned_to', auth()->id())
                ->orWhereHas('product', function ($query) {
                    $query->where('user_id', auth()->id());
                })->get();
        }

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        // Enforce the Gate defined in AppServiceProvider
        Gate::authorize('categories.create');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'product_id' => 'required|exists:products,id',
            'assigned_to' => 'required|exists:users,id',
        ]);

        $category = Categories::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Created', 'data' => $category], 201);
        }

        return redirect()->route('categories.index')->with('success', 'Category created.');
    }

    public function show(Categories $category)
    {
        // Calls CategoryPolicy@view
        $this->authorize('view', $category);

        if (request()->wantsJson()) {
            return response()->json($category);
        }

        return view('categories.show', compact('category'));
    }

    public function updateStatus(Request $request, Categories $category)
    {
        // Calls CategoryPolicy@updateStatus
        $this->authorize('updateStatus', $category);

        $request->validate([
            'status' => 'required|string|in:pending,in-progress,completed'
        ]);

        $category->update(['status' => $request->status]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Status updated', 'status' => $category->status]);
        }

        return back()->with('success', 'Status updated successfully!');
    }
}
