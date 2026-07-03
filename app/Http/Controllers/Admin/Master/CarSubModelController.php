<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Master\StoreCarSubModelRequest;
use App\Http\Requests\Admin\Master\UpdateCarSubModelRequest;
use App\Models\CarModel;
use App\Models\CarSubModel;
use Illuminate\Http\Request;

class CarSubModelController extends Controller
{
    public function index(Request $request)
    {
        $query = CarSubModel::query()->with(['model.company', 'creator']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('sub_model_name', 'like', "%{$search}%")
                  ->orWhere('fuel_type', 'like', "%{$search}%")
                  ->orWhere('transmission', 'like', "%{$search}%")
                  ->orWhere('variant', 'like', "%{$search}%")
                  ->orWhereHas('model', function ($q) use ($search) {
                      $q->where('model_name', 'like', "%{$search}%")
                        ->orWhereHas('company', function ($qc) use ($search) {
                            $qc->where('company_name', 'like', "%{$search}%");
                        });
                  });
        }

        if ($request->filled('car_model_id')) {
            $query->where('car_model_id', $request->input('car_model_id'));
        }

        $subModels = $query->latest()->paginate(10)->withQueryString();
        $models = CarModel::where('status', 'Active')->with('company')->get();

        return view('admin.master.car_sub_models.index', compact('subModels', 'models'));
    }

    public function create()
    {
        $subModel = new CarSubModel();
        $models = CarModel::where('status', 'Active')->with('company')->get();
        return view('admin.master.car_sub_models.create', compact('subModel', 'models'));
    }

    public function store(StoreCarSubModelRequest $request)
    {
        $validated = $request->validated();
        $validated['created_by'] = auth()->id();

        CarSubModel::create($validated);

        return redirect()->route('admin.master.car-sub-models.index')
            ->with('success', 'Car sub model created successfully.');
    }

    public function show(CarSubModel $car_sub_model)
    {
        $car_sub_model->load(['creator', 'model.company']);
        return view('admin.master.car_sub_models.show', compact('car_sub_model'));
    }

    public function edit(CarSubModel $car_sub_model)
    {
        $models = CarModel::where('status', 'Active')->with('company')->get();
        return view('admin.master.car_sub_models.edit', compact('car_sub_model', 'models'));
    }

    public function update(UpdateCarSubModelRequest $request, CarSubModel $car_sub_model)
    {
        $validated = $request->validated();

        $car_sub_model->update($validated);

        return redirect()->route('admin.master.car-sub-models.index')
            ->with('success', 'Car sub model updated successfully.');
    }

    public function destroy(CarSubModel $car_sub_model)
    {
        $car_sub_model->delete();

        return redirect()->route('admin.master.car-sub-models.index')
            ->with('success', 'Car sub model soft deleted successfully.');
    }

    public function toggleStatus(CarSubModel $car_sub_model)
    {
        $car_sub_model->status = $car_sub_model->status === 'Active' ? 'Inactive' : 'Active';
        $car_sub_model->save();

        return redirect()->back()
            ->with('success', 'Status toggled successfully.');
    }
}
