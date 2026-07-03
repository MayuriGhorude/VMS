<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreWorkMasterRequest;
use App\Http\Requests\Admin\UpdateWorkMasterRequest;
use App\Models\WorkMaster;
use Illuminate\Http\Request;

class WorkMasterController extends Controller
{
    /**
     * Display a listing of the work (labour) master services with filters and search.
     */
    public function index(Request $request)
    {
        $query = WorkMaster::query()->with('creator');

        // Apply filters
        if ($request->filled('work_code')) {
            $query->where('work_code', 'like', '%' . $request->input('work_code') . '%');
        }
        if ($request->filled('work_category')) {
            $query->where('work_category', $request->input('work_category'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Apply unified search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('work_name', 'like', "%{$search}%")
                  ->orWhere('work_code', 'like', "%{$search}%")
                  ->orWhere('work_category', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Pagination
        $workMasters = $query->latest()->paginate(10)->withQueryString();

        // Standard categories for drop-down filter
        $categories = [
            'General Service',
            'Denting',
            'Painting',
            'AC Repair',
            'Electrical',
            'Engine Work',
            'Wheel Alignment',
            'Washing',
            'Polishing',
            'Inspection'
        ];

        return view('admin.master.work_masters.index', compact('workMasters', 'categories'));
    }

    /**
     * Show the form for creating a new work master.
     */
    public function create()
    {
        $workMaster = new WorkMaster();
        
        $categories = [
            'General Service',
            'Denting',
            'Painting',
            'AC Repair',
            'Electrical',
            'Engine Work',
            'Wheel Alignment',
            'Washing',
            'Polishing',
            'Inspection'
        ];

        return view('admin.master.work_masters.create', compact('workMaster', 'categories'));
    }

    /**
     * Store a newly created work master in database.
     */
    public function store(StoreWorkMasterRequest $request)
    {
        $validated = $request->validated();
        $validated['created_by'] = auth()->id();

        WorkMaster::create($validated);

        return redirect()->route('admin.master.work-masters.index')
            ->with('success', 'Work (Labour) service master created successfully.');
    }

    /**
     * Display the specified work master details.
     */
    public function show(WorkMaster $workMaster)
    {
        $workMaster->load('creator');
        return view('admin.master.work_masters.show', compact('workMaster'));
    }

    /**
     * Show the form for editing the specified work master.
     */
    public function edit(WorkMaster $workMaster)
    {
        $categories = [
            'General Service',
            'Denting',
            'Painting',
            'AC Repair',
            'Electrical',
            'Engine Work',
            'Wheel Alignment',
            'Washing',
            'Polishing',
            'Inspection'
        ];

        return view('admin.master.work_masters.edit', compact('workMaster', 'categories'));
    }

    /**
     * Update the specified work master in database.
     */
    public function update(UpdateWorkMasterRequest $request, WorkMaster $workMaster)
    {
        $validated = $request->validated();

        $workMaster->update($validated);

        return redirect()->route('admin.master.work-masters.index')
            ->with('success', 'Work (Labour) service master updated successfully.');
    }

    /**
     * Remove the specified work master (Soft Delete).
     */
    public function destroy(WorkMaster $workMaster)
    {
        $workMaster->delete();

        return redirect()->route('admin.master.work-masters.index')
            ->with('success', 'Work (Labour) service master soft deleted successfully.');
    }

    /**
     * Toggle status between Active and Inactive.
     */
    public function toggleStatus(WorkMaster $workMaster)
    {
        $workMaster->status = $workMaster->status === 'Active' ? 'Inactive' : 'Active';
        $workMaster->save();

        return redirect()->back()
            ->with('success', 'Service status toggled to ' . $workMaster->status . ' successfully.');
    }
}
