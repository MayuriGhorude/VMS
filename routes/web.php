<?php

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InwardController;
use App\Http\Controllers\Admin\Master\CarCompanyController;
use App\Http\Controllers\Admin\Master\CarModelController;
use App\Http\Controllers\Admin\JobCardController;
use App\Http\Controllers\Admin\QuotationController;
use App\Http\Controllers\Admin\ConsumptionController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\StockAdjustmentController;
use App\Http\Controllers\Admin\Master\CarSubModelController;
use App\Http\Controllers\Admin\Master\ItemController;
use App\Http\Controllers\Admin\Master\ServiceAdvisorController;
use App\Http\Controllers\Admin\Master\TechnicianController;
use App\Http\Controllers\Admin\Master\WorkMasterController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\Admin\JobCardWorkController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('profile.edit');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Item Master Module Routes
    Route::patch('master/items/{item}/toggle', [ItemController::class, 'toggleStatus'])
        ->name('admin.master.items.toggle');
    Route::resource('master/items', ItemController::class)
        ->names('admin.master.items');

    // Vendor Module Routes
    Route::patch('vendors/{vendor}/toggle', [VendorController::class, 'toggleStatus'])
        ->name('admin.vendors.toggle');
    Route::resource('vendors', VendorController::class)
        ->names('admin.vendors');

    // Customer Module Routes
    Route::patch('customers/{customer}/toggle', [CustomerController::class, 'toggleStatus'])
        ->name('admin.customers.toggle');
    Route::resource('customers', CustomerController::class)
        ->names('admin.customers');

    // Vehicle Module Routes
    Route::get('vehicles/get-models', [VehicleController::class, 'getModels'])
        ->name('admin.vehicles.get-models');
    Route::get('vehicles/get-sub-models', [VehicleController::class, 'getSubModels'])
        ->name('admin.vehicles.get-sub-models');
    Route::patch('vehicles/{vehicle}/toggle', [VehicleController::class, 'toggleStatus'])
        ->name('admin.vehicles.toggle');
    Route::resource('vehicles', VehicleController::class)
        ->names('admin.vehicles');

    // Inward Module Routes
    Route::get('inwards/get-item-details', [InwardController::class, 'getItemDetails'])
        ->name('admin.inwards.get-item-details');
    Route::resource('inwards', InwardController::class)
        ->names('admin.inwards');

    // Job Card Module Routes
    Route::get('job-cards/get-vehicle-details', [JobCardController::class, 'getVehicleDetails'])
        ->name('admin.job-cards.get-vehicle-details');
    Route::get('job-cards/get-labour-details', [JobCardController::class, 'getLabourDetails'])
        ->name('admin.job-cards.get-labour-details');
    Route::get('job-cards/get-item-details', [JobCardController::class, 'getItemDetails'])
        ->name('admin.job-cards.get-item-details');
    Route::get('job-cards/{job_card}/print', [JobCardController::class, 'print'])
        ->name('admin.job-cards.print');
    Route::patch('job-cards/{job_card}/submit-approval', [JobCardController::class, 'submitApproval'])
        ->name('admin.job-cards.submit-approval');
    Route::patch('job-cards/{job_card}/approve', [JobCardController::class, 'approve'])
        ->name('admin.job-cards.approve');
    Route::patch('job-cards/{job_card}/reject', [JobCardController::class, 'reject'])
        ->name('admin.job-cards.reject');
    Route::patch('job-cards/{job_card}/status-update', [JobCardController::class, 'updateStatusInline'])
        ->name('admin.job-cards.status-update');
    Route::resource('job-cards', JobCardController::class)
        ->names('admin.job-cards');

    // Job Card Work Details (Labour Tasks) Routes
    Route::post('job-cards/{job_card}/work', [JobCardWorkController::class, 'store'])
        ->name('admin.job-cards.work.store');
    Route::put('job-card-labours/{work}', [JobCardWorkController::class, 'update'])
        ->name('admin.job-cards.work.update');
    Route::delete('job-card-labours/{work}', [JobCardWorkController::class, 'destroy'])
        ->name('admin.job-cards.work.destroy');
    Route::patch('job-card-labours/{work}/assign', [JobCardWorkController::class, 'assignTechnician'])
        ->name('admin.job-cards.work.assign');
    Route::patch('job-card-labours/{work}/status', [JobCardWorkController::class, 'updateStatus'])
        ->name('admin.job-cards.work.status');

    // Quotation Module Routes
    Route::get('quotations/{quotation}/print', [QuotationController::class, 'print'])
        ->name('admin.quotations.print');
    Route::post('quotations/{quotation}/send-email', [QuotationController::class, 'sendEmail'])
        ->name('admin.quotations.send-email');
    Route::patch('quotations/{quotation}/submit-approval', [QuotationController::class, 'submitApproval'])
        ->name('admin.quotations.submit-approval');
    Route::patch('quotations/{quotation}/approve', [QuotationController::class, 'approve'])
        ->name('admin.quotations.approve');
    Route::patch('quotations/{quotation}/reject', [QuotationController::class, 'reject'])
        ->name('admin.quotations.reject');
    Route::patch('quotations/{quotation}/status-update', [QuotationController::class, 'updateStatusInline'])
        ->name('admin.quotations.status-update');
    Route::resource('quotations', QuotationController::class)
        ->names('admin.quotations');

    // Consumption Module Routes
    Route::get('consumptions/get-job-card-items', [ConsumptionController::class, 'getJobCardItems'])
        ->name('admin.consumptions.get-job-card-items');
    Route::patch('consumptions/{consumption}/submit-approval', [ConsumptionController::class, 'submitApproval'])
        ->name('admin.consumptions.submit-approval');
    Route::patch('consumptions/{consumption}/approve', [ConsumptionController::class, 'approve'])
        ->name('admin.consumptions.approve');
    Route::patch('consumptions/{consumption}/reject', [ConsumptionController::class, 'reject'])
        ->name('admin.consumptions.reject');
    Route::patch('consumptions/{consumption}/status-update', [ConsumptionController::class, 'updateStatusInline'])
        ->name('admin.consumptions.status-update');
    Route::resource('consumptions', ConsumptionController::class)
        ->names('admin.consumptions')
        ->except(['edit', 'update']);

    // GST Invoice Module Routes
    Route::get('invoices/{invoice}/print', [InvoiceController::class, 'print'])
        ->name('admin.invoices.print');
    Route::post('invoices/{invoice}/send-email', [InvoiceController::class, 'sendEmail'])
        ->name('admin.invoices.send-email');
    Route::patch('invoices/{invoice}/status-update', [InvoiceController::class, 'updateStatusInline'])
        ->name('admin.invoices.status-update');
    Route::resource('invoices', InvoiceController::class)
        ->names('admin.invoices')
        ->except(['edit', 'update']);

    // Stock Module Routes
    Route::get('stocks', [StockController::class, 'index'])
        ->name('admin.stocks.index');
    Route::get('stocks/{item}/purchase-history', [StockController::class, 'purchaseHistory'])
        ->name('admin.stocks.purchase-history');
    Route::get('stocks/{item}/consumption-history', [StockController::class, 'consumptionHistory'])
        ->name('admin.stocks.consumption-history');
    Route::resource('stock-adjustments', StockAdjustmentController::class)
        ->names('admin.stock-adjustments')
        ->except(['edit', 'update']);

    // Reports Routes
    Route::get('reports', [ReportController::class, 'index'])
        ->name('admin.reports.index');

    // Car Company Routes
    Route::patch('master/car-companies/{car_company}/toggle', [CarCompanyController::class, 'toggleStatus'])
        ->name('admin.master.car-companies.toggle');
    Route::resource('master/car-companies', CarCompanyController::class)
        ->names('admin.master.car-companies');

    // Work Master Routes
    Route::patch('master/work-masters/{work_master}/toggle', [WorkMasterController::class, 'toggleStatus'])
        ->name('admin.master.work-masters.toggle');
    Route::resource('master/work-masters', WorkMasterController::class)
        ->names('admin.master.work-masters');

    // Technician Master Routes
    Route::patch('master/technicians/{technician}/toggle', [TechnicianController::class, 'toggleStatus'])
        ->name('admin.master.technicians.toggle');
    Route::resource('master/technicians', TechnicianController::class)
        ->names('admin.master.technicians');

    // Service Advisor Master Routes
    Route::patch('master/service-advisors/{service_advisor}/toggle', [ServiceAdvisorController::class, 'toggleStatus'])
        ->name('admin.master.service-advisors.toggle');
    Route::resource('master/service-advisors', ServiceAdvisorController::class)
        ->names('admin.master.service-advisors');

    // Car Model Routes
    Route::patch('master/car-models/{car_model}/toggle', [CarModelController::class, 'toggleStatus'])
        ->name('admin.master.car-models.toggle');
    Route::resource('master/car-models', CarModelController::class)
        ->names('admin.master.car-models');

    // Car Sub Model Routes
    Route::patch('master/car-sub-models/{car_sub_model}/toggle', [CarSubModelController::class, 'toggleStatus'])
        ->name('admin.master.car-sub-models.toggle');
    Route::resource('master/car-sub-models', CarSubModelController::class)
        ->names('admin.master.car-sub-models');

});

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';