<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreVendorRequest;
use App\Http\Requests\Admin\UpdateVendorRequest;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    /**
     * Display a listing of the vendors with filters and pagination.
     */
    public function index(Request $request)
    {
        $query = Vendor::query()->with('creator');

        // Apply filters
        if ($request->filled('company_name')) {
            $query->where('company_name', 'like', '%' . $request->input('company_name') . '%');
        }
        if ($request->filled('vendor_for')) {
            $query->where('vendor_for', 'like', '%' . $request->input('vendor_for') . '%');
        }
        if ($request->filled('contact_no')) {
            $query->where('contact_no', 'like', '%' . $request->input('contact_no') . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Apply general unified search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('vendor_for', 'like', "%{$search}%")
                  ->orWhere('contact_no', 'like', "%{$search}%")
                  ->orWhere('point_of_contact', 'like', "%{$search}%");
            });
        }

        // Pagination
        $vendors = $query->latest()->paginate(10)->withQueryString();

        return view('admin.vendor.index', compact('vendors'));
    }

    /**
     * Show the form for creating a new vendor.
     */
    public function create()
    {
        $vendor = new Vendor();
        return view('admin.vendor.create', compact('vendor'));
    }

    /**
     * Store a newly created vendor in database.
     */
    public function store(StoreVendorRequest $request)
    {
        $validated = $request->validated();
        $validated['created_by'] = auth()->id();

        Vendor::create($validated);

        return redirect()->route('admin.vendors.index')
            ->with('success', 'Vendor created successfully.');
    }

    /**
     * Display the specified vendor details.
     */
    public function show(Vendor $vendor)
    {
        $vendor->load('creator');
        return view('admin.vendor.show', compact('vendor'));
    }

    /**
     * Show the form for editing the specified vendor.
     */
    public function edit(Vendor $vendor)
    {
        return view('admin.vendor.edit', compact('vendor'));
    }

    /**
     * Update the specified vendor in database.
     */
    public function update(UpdateVendorRequest $request, Vendor $vendor)
    {
        $validated = $request->validated();

        $vendor->update($validated);

        return redirect()->route('admin.vendors.index')
            ->with('success', 'Vendor updated successfully.');
    }

    /**
     * Remove the specified vendor (Soft Delete).
     */
    public function destroy(Vendor $vendor)
    {
        $vendor->delete();

        return redirect()->route('admin.vendors.index')
            ->with('success', 'Vendor soft deleted successfully.');
    }

    /**
     * Toggle status between Active and Inactive.
     */
    public function toggleStatus(Vendor $vendor)
    {
        $vendor->status = $vendor->status === 'Active' ? 'Inactive' : 'Active';
        $vendor->save();

        return redirect()->back()
            ->with('success', 'Vendor status toggled to ' . $vendor->status . ' successfully.');
    }
}
