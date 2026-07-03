<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Master\StoreCarCompanyRequest;
use App\Http\Requests\Admin\Master\UpdateCarCompanyRequest;
use App\Models\CarCompany;
use Illuminate\Http\Request;

class CarCompanyController extends Controller
{
    public function index(Request $request)
    {
        $query = CarCompany::query()->with('creator');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('company_name', 'like', "%{$search}%");
        }

        $companies = $query->latest()->paginate(10)->withQueryString();

        return view('admin.master.car_companies.index', compact('companies'));
    }

    public function create()
    {
        $company = new CarCompany();
        return view('admin.master.car_companies.create', compact('company'));
    }

    public function store(StoreCarCompanyRequest $request)
    {
        $validated = $request->validated();
        $validated['created_by'] = auth()->id();

        CarCompany::create($validated);

        return redirect()->route('admin.master.car-companies.index')
            ->with('success', 'Car company created successfully.');
    }

    public function show(CarCompany $car_company)
    {
        $car_company->load(['creator', 'models']);
        return view('admin.master.car_companies.show', compact('car_company'));
    }

    public function edit(CarCompany $car_company)
    {
        return view('admin.master.car_companies.edit', compact('car_company'));
    }

    public function update(UpdateCarCompanyRequest $request, CarCompany $car_company)
    {
        $validated = $request->validated();

        $car_company->update($validated);

        return redirect()->route('admin.master.car-companies.index')
            ->with('success', 'Car company updated successfully.');
    }

    public function destroy(CarCompany $car_company)
    {
        $car_company->delete();

        return redirect()->route('admin.master.car-companies.index')
            ->with('success', 'Car company soft deleted successfully.');
    }

    public function toggleStatus(CarCompany $car_company)
    {
        $car_company->status = $car_company->status === 'Active' ? 'Inactive' : 'Active';
        $car_company->save();

        return redirect()->back()
            ->with('success', 'Status toggled successfully.');
    }
}
