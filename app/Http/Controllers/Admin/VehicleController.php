<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreVehicleRequest;
use App\Http\Requests\Admin\UpdateVehicleRequest;
use App\Models\CarCompany;
use App\Models\CarModel;
use App\Models\CarSubModel;
use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * Display a listing of the vehicles with search filters and pagination.
     */
    public function index(Request $request)
    {
        $query = Vehicle::query()->with(['customer', 'company', 'model', 'subModel', 'creator']);

        // Apply filters
        if ($request->filled('registration_no')) {
            $query->where('registration_no', 'like', '%' . $request->input('registration_no') . '%');
        }
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->input('customer_id'));
        }
        if ($request->filled('car_company_id')) {
            $query->where('car_company_id', $request->input('car_company_id'));
        }
        if ($request->filled('car_model_id')) {
            $query->where('car_model_id', $request->input('car_model_id'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Apply unified general search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('registration_no', 'like', "%{$search}%")
                  ->orWhere('engine_no', 'like', "%{$search}%")
                  ->orWhere('chassis_no', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($qc) use ($search) {
                      $qc->where('customer_name', 'like', "%{$search}%")
                         ->orWhere('company_name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('company', function ($qcc) use ($search) {
                      $qcc->where('company_name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('model', function ($qcm) use ($search) {
                      $qcm->where('model_name', 'like', "%{$search}%");
                  });
            });
        }

        // Pagination
        $vehicles = $query->latest()->paginate(10)->withQueryString();
        
        $customers = Customer::where('status', 'Active')->get();
        $companies = CarCompany::where('status', 'Active')->get();

        return view('admin.vehicle.index', compact('vehicles', 'customers', 'companies'));
    }

    /**
     * Show the form for creating a new vehicle registration.
     */
    public function create()
    {
        $vehicle = new Vehicle();
        $customers = Customer::where('status', 'Active')->get();
        $companies = CarCompany::where('status', 'Active')->get();
        
        // Dynamic dropdown lists start empty
        $models = collect();
        $subModels = collect();

        return view('admin.vehicle.create', compact('vehicle', 'customers', 'companies', 'models', 'subModels'));
    }

    /**
     * Store a newly created vehicle registration in database.
     */
    public function store(StoreVehicleRequest $request)
    {
        $validated = $request->validated();
        $validated['created_by'] = auth()->id();

        Vehicle::create($validated);

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Vehicle registered successfully.');
    }

    /**
     * Display the specified vehicle registration details.
     */
    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['customer', 'company', 'model', 'subModel', 'creator']);
        return view('admin.vehicle.show', compact('vehicle'));
    }

    /**
     * Show the form for editing the specified vehicle registration.
     */
    public function edit(Vehicle $vehicle)
    {
        $customers = Customer::where('status', 'Active')->get();
        $companies = CarCompany::where('status', 'Active')->get();
        
        // Load only models associated with the vehicle's company
        $models = CarModel::where('car_company_id', $vehicle->car_company_id)->where('status', 'Active')->get();
        
        // Load only sub-models associated with the vehicle's model
        $subModels = CarSubModel::where('car_model_id', $vehicle->car_model_id)->where('status', 'Active')->get();

        return view('admin.vehicle.edit', compact('vehicle', 'customers', 'companies', 'models', 'subModels'));
    }

    /**
     * Update the specified vehicle registration in database.
     */
    public function update(UpdateVehicleRequest $request, Vehicle $vehicle)
    {
        $validated = $request->validated();

        $vehicle->update($validated);

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Vehicle updated successfully.');
    }

    /**
     * Remove the specified vehicle registration (Soft Delete).
     */
    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Vehicle soft deleted successfully.');
    }

    /**
     * Toggle status between Active and Inactive.
     */
    public function toggleStatus(Vehicle $vehicle)
    {
        $vehicle->status = $vehicle->status === 'Active' ? 'Inactive' : 'Active';
        $vehicle->save();

        return redirect()->back()
            ->with('success', 'Vehicle status toggled to ' . $vehicle->status . ' successfully.');
    }

    /**
     * AJAX action to get models by company ID.
     */
    public function getModels(Request $request)
    {
        $companyId = $request->input('car_company_id');
        $models = CarModel::where('car_company_id', $companyId)
            ->where('status', 'Active')
            ->orderBy('model_name', 'asc')
            ->get(['id', 'model_name']);

        return response()->json($models);
    }

    /**
     * AJAX action to get sub models by model ID.
     */
    public function getSubModels(Request $request)
    {
        $modelId = $request->input('car_model_id');
        $subModels = CarSubModel::where('car_model_id', $modelId)
            ->where('status', 'Active')
            ->orderBy('sub_model_name', 'asc')
            ->get(['id', 'sub_model_name', 'fuel_type', 'transmission', 'variant']);

        return response()->json($subModels);
    }
}
