<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTechnicianRequest;
use App\Http\Requests\Admin\UpdateTechnicianRequest;
use App\Models\Technician;
use Illuminate\Http\Request;

class TechnicianController extends Controller
{
    /**
     * Display a listing of the technicians with filters and search.
     */
    public function index(Request $request)
    {
        $query = Technician::query()->with('creator');

        // Apply filters
        if ($request->filled('employee_code')) {
            $query->where('employee_code', 'like', '%' . $request->input('employee_code') . '%');
        }
        if ($request->filled('specialization')) {
            $query->where('specialization', $request->input('specialization'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Apply unified search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('employee_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhere('specialization', 'like', "%{$search}%")
                  ->orWhere('mobile_no', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        // Pagination
        $technicians = $query->latest()->paginate(10)->withQueryString();

        // Standard specializations list
        $specializations = [
            'General Service',
            'Engine',
            'Electrical',
            'Denting',
            'Painting',
            'AC Repair',
            'Wheel Alignment'
        ];

        return view('admin.master.technicians.index', compact('technicians', 'specializations'));
    }

    /**
     * Show the form for creating a new technician.
     */
    public function create()
    {
        $technician = new Technician();
        
        $specializations = [
            'General Service',
            'Engine',
            'Electrical',
            'Denting',
            'Painting',
            'AC Repair',
            'Wheel Alignment'
        ];

        return view('admin.master.technicians.create', compact('technician', 'specializations'));
    }

    /**
     * Store a newly created technician in database.
     */
    public function store(StoreTechnicianRequest $request)
    {
        $validated = $request->validated();
        $validated['created_by'] = auth()->id();

        Technician::create($validated);

        return redirect()->route('admin.master.technicians.index')
            ->with('success', 'Technician master profile created successfully.');
    }

    /**
     * Display the specified technician details.
     */
    public function show(Technician $technician)
    {
        $technician->load('creator');
        return view('admin.master.technicians.show', compact('technician'));
    }

    /**
     * Show the form for editing the specified technician.
     */
    public function edit(Technician $technician)
    {
        $specializations = [
            'General Service',
            'Engine',
            'Electrical',
            'Denting',
            'Painting',
            'AC Repair',
            'Wheel Alignment'
        ];

        return view('admin.master.technicians.edit', compact('technician', 'specializations'));
    }

    /**
     * Update the specified technician in database.
     */
    public function update(UpdateTechnicianRequest $request, Technician $technician)
    {
        $validated = $request->validated();

        $technician->update($validated);

        return redirect()->route('admin.master.technicians.index')
            ->with('success', 'Technician master profile updated successfully.');
    }

    /**
     * Remove the specified technician (Soft Delete).
     */
    public function destroy(Technician $technician)
    {
        $technician->delete();

        return redirect()->route('admin.master.technicians.index')
            ->with('success', 'Technician master profile soft deleted successfully.');
    }

    /**
     * Toggle status between Active and Inactive.
     */
    public function toggleStatus(Technician $technician)
    {
        $technician->status = $technician->status === 'Active' ? 'Inactive' : 'Active';
        $technician->save();

        return redirect()->back()
            ->with('success', 'Technician status toggled to ' . $technician->status . ' successfully.');
    }
}
