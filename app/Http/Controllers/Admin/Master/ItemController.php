<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Master\StoreItemRequest;
use App\Http\Requests\Admin\Master\UpdateItemRequest;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the items with filters and pagination.
     */
    public function index(Request $request)
    {
        $query = Item::query()->with('creator');

        // Apply filters
        if ($request->filled('item_name')) {
            $query->where('item_name', 'like', '%' . $request->input('item_name') . '%');
        }
        if ($request->filled('item_code')) {
            $query->where('item_code', 'like', '%' . $request->input('item_code') . '%');
        }
        if ($request->filled('brand')) {
            $query->where('brand', 'like', '%' . $request->input('brand') . '%');
        }
        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        // Apply unified general search if provided
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                  ->orWhere('item_code', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }

        // Pagination
        $items = $query->latest()->paginate(10)->withQueryString();

        return view('admin.master.items.index', compact('items'));
    }

    /**
     * Show the form for creating a new item.
     */
    public function create()
    {
        $item = new Item();
        return view('admin.master.items.create', compact('item'));
    }

    /**
     * Store a newly created item in database.
     */
    public function store(StoreItemRequest $request)
    {
        $validated = $request->validated();
        $validated['created_by'] = auth()->id();

        Item::create($validated);

        return redirect()->route('admin.master.items.index')
            ->with('success', 'Item created successfully.');
    }

    /**
     * Display the specified item details.
     */
    public function show(Item $item)
    {
        $item->load('creator');
        return view('admin.master.items.show', compact('item'));
    }

    /**
     * Show the form for editing the specified item.
     */
    public function edit(Item $item)
    {
        return view('admin.master.items.edit', compact('item'));
    }

    /**
     * Update the specified item in database.
     */
    public function update(UpdateItemRequest $request, Item $item)
    {
        $validated = $request->validated();

        $item->update($validated);

        return redirect()->route('admin.master.items.index')
            ->with('success', 'Item updated successfully.');
    }

    /**
     * Remove the specified item (Soft Delete).
     */
    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('admin.master.items.index')
            ->with('success', 'Item soft deleted successfully.');
    }

    /**
     * Toggle status between Active and Inactive.
     */
    public function toggleStatus(Item $item)
    {
        $item->status = $item->status === 'Active' ? 'Inactive' : 'Active';
        $item->save();

        return redirect()->back()
            ->with('success', 'Item status toggled to ' . $item->status . ' successfully.');
    }
}
