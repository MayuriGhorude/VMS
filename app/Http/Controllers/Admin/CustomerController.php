<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCustomerRequest;
use App\Http\Requests\Admin\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the customers with filters and pagination.
     */
    public function index(Request $request)
    {
        $query = Customer::query()->with('creator');

        // Apply filters
        if ($request->filled('customer_name')) {
            $query->where('customer_name', 'like', '%' . $request->input('customer_name') . '%');
        }
        if ($request->filled('company_name')) {
            $query->where('company_name', 'like', '%' . $request->input('company_name') . '%');
        }
        if ($request->filled('mobile_no')) {
            $query->where('mobile_no', 'like', '%' . $request->input('mobile_no') . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Apply general unified search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhere('mobile_no', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        // Pagination
        $customers = $query->latest()->paginate(10)->withQueryString();

        return view('admin.customer.index', compact('customers'));
    }

    /**
     * Show the form for creating a new customer.
     */
    public function create()
    {
        $customer = new Customer();
        return view('admin.customer.create', compact('customer'));
    }

    /**
     * Store a newly created customer in database.
     */
    public function store(StoreCustomerRequest $request)
    {
        $validated = $request->validated();
        $validated['created_by'] = auth()->id();

        Customer::create($validated);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer created successfully.');
    }

    /**
     * Display the specified customer details.
     */
    public function show(Customer $customer)
    {
        $customer->load('creator');
        return view('admin.customer.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified customer.
     */
    public function edit(Customer $customer)
    {
        return view('admin.customer.edit', compact('customer'));
    }

    /**
     * Update the specified customer in database.
     */
    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        $validated = $request->validated();

        $customer->update($validated);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    /**
     * Remove the specified customer (Soft Delete).
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer soft deleted successfully.');
    }

    /**
     * Toggle status between Active and Inactive.
     */
    public function toggleStatus(Customer $customer)
    {
        $customer->status = $customer->status === 'Active' ? 'Inactive' : 'Active';
        $customer->save();

        return redirect()->back()
            ->with('success', 'Customer status toggled to ' . $customer->status . ' successfully.');
    }
}
