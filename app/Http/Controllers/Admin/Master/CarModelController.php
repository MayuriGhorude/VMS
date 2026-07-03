<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Master\StoreCarModelRequest;
use App\Http\Requests\Admin\Master\UpdateCarModelRequest;
use App\Models\CarCompany;
use App\Models\CarModel;
use Illuminate\Http\Request;

class CarModelController extends Controller
{
    public function index(Request $request)
    {
        $query = CarModel::query()->with(['company', 'creator']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('model_name', 'like', "%{$search}%")
                  ->orWhereHas('company', function ($q) use ($search) {
                      $q->where('company_name', 'like', "%{$search}%");
                  });
        }

        if ($request->filled('car_company_id')) {
            $query->where('car_company_id', $request->input('car_company_id'));
        }

        $models = $query->latest()->paginate(10)->withQueryString();
        $companies = CarCompany::where('status', 'Active')->get();

        return view('admin.master.car_models.index', compact('models', 'companies'));
    }

    public function create()
    {
        $model = new CarModel();
        $companies = CarCompany::where('status', 'Active')->get();
        return view('admin.master.car_models.create', compact('model', 'companies'));
    }

    public function store(StoreCarModelRequest $request)
    {
        $validated = $request->validated();
        $validated['created_by'] = auth()->id();

        CarModel::create($validated);

        return redirect()->route('admin.master.car-models.index')
            ->with('success', 'Car model created successfully.');
    }

    public function show(CarModel $car_model)
    {
        $car_model->load(['creator', 'company', 'subModels']);
        return view('admin.master.car_models.show', compact('car_model'));
    }

    public function edit(CarModel $car_model)
    {
        $companies = CarCompany::where('status', 'Active')->get();
        return view('admin.master.car_models.edit', compact('car_model', 'companies'));
    }

    public function update(UpdateCarModelRequest $request, CarModel $car_model)
    {
        $validated = $request->validated();

        $car_model->update($validated);

        return redirect()->route('admin.master.car-models.index')
            ->with('success', 'Car model updated successfully.');
    }

    public function destroy(CarModel $car_model)
    {
        $car_model->delete();

        return redirect()->route('admin.master.car-models.index')
            ->with('success', 'Car model soft deleted successfully.');
    }

    public function toggleStatus(CarModel $car_model)
    {
        $car_model->status = $car_model->status === 'Active' ? 'Inactive' : 'Active';
        $car_model->save();

        return redirect()->back()
            ->with('success', 'Status toggled successfully.');
    }
}
