<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceAdvisorRequest;
use App\Http\Requests\Admin\UpdateServiceAdvisorRequest;
use App\Models\ServiceAdvisor;
use Illuminate\Http\Request;

class ServiceAdvisorController extends Controller
{
    /**
     * Display a listing of the service advisors with filters and search.
     */
    public function index(Request $request)
    {
        $query = ServiceAdvisor::query()->with('creator');

        // Apply filters
        if ($request->filled('employee_code')) {
            $query->where('employee_code', 'like', '%' . $request->input('employee_code') . '%');
        }
        if ($request->filled('designation')) {
            $query->where('designation', $request->input('designation'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Apply unified search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('advisor_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhere('designation', 'like', "%{$search}%")
                  ->orWhere('mobile_no', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        // Pagination
        $serviceAdvisors = $query->latest()->paginate(10)->withQueryString();

        // Designations list for dropdown filtering
        $designations = [
            'Service Advisor',
            'Senior Service Advisor',
            'Customer Relations Executive',
            'Workshop Manager',
            'Customer Service Manager'
        ];

        return view('admin.master.service_advisors.index', compact('serviceAdvisors', 'designations'));
    }

    /**
     * Show the form for creating a new service advisor.
     */
    public function create()
    {
        $serviceAdvisor = new ServiceAdvisor();
        
        $designations = [
            'Service Advisor',
            'Senior Service Advisor',
            'Customer Relations Executive',
            'Workshop Manager',
            'Customer Service Manager'
        ];

        return view('admin.master.service_advisors.create', compact('serviceAdvisor', 'designations'));
    }

    /**
     * Store a newly created service advisor in database.
     */
    public function store(StoreServiceAdvisorRequest $request)
    {
        $validated = $request->validated();
        $validated['created_by'] = auth()->id();

        ServiceAdvisor::create($validated);

        return redirect()->route('admin.master.service-advisors.index')
            ->with('success', 'Service Advisor profile created successfully.');
    }

    /**
     * Display the specified service advisor details.
     */
    public function show(ServiceAdvisor $serviceAdvisor)
    {
        $serviceAdvisor->load('creator');
        return view('admin.master.service_advisors.show', compact('serviceAdvisor'));
    }

    /**
     * Show the form for editing the specified service advisor.
     */
    public function edit(ServiceAdvisor $serviceAdvisor)
    {
        $designations = [
            'Service Advisor',
            'Senior Service Advisor',
            'Customer Relations Executive',
            'Workshop Manager',
            'Customer Service Manager'
        ];

        return view('admin.master.service_advisors.edit', compact('serviceAdvisor', 'designations'));
    }

    /**
     * Update the specified service advisor in database.
     */
    public function update(UpdateServiceAdvisorRequest $request, ServiceAdvisor $serviceAdvisor)
    {
        $validated = $request->validated();

        $serviceAdvisor->update($validated);

        return redirect()->route('admin.master.service-advisors.index')
            ->with('success', 'Service Advisor profile updated successfully.');
    }

    /**
     * Remove the specified service advisor (Soft Delete).
     */
    public function destroy(ServiceAdvisor $serviceAdvisor)
    {
        $serviceAdvisor->delete();

        return redirect()->route('admin.master.service-advisors.index')
            ->with('success', 'Service Advisor profile soft deleted successfully.');
    }

    /**
     * Toggle status between Active and Inactive.
     */
    public function toggleStatus(ServiceAdvisor $serviceAdvisor)
    {
        $serviceAdvisor->status = $serviceAdvisor->status === 'Active' ? 'Inactive' : 'Active';
        $serviceAdvisor->save();

        return redirect()->back()
            ->with('success', 'Service Advisor status toggled to ' . $serviceAdvisor->status . ' successfully.');
    }
}
