<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard.index');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
    Route::post('/signup', [AuthController::class, 'signup'])->name('signup.store');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/clients', [DashboardController::class, 'clients'])->name('dashboard.clients');
    Route::get('/dashboard/clients/create', [DashboardController::class, 'createClient'])->name('dashboard.clients.create');
    Route::post('/dashboard/clients/create', [DashboardController::class, 'storeClient'])->name('dashboard.clients.store');
    Route::get('/dashboard/clients/{client}/edit', [DashboardController::class, 'editClient'])->name('dashboard.clients.edit');
    Route::post('/dashboard/clients/{client}/edit', [DashboardController::class, 'updateClient'])->name('dashboard.clients.update');
    Route::post('/dashboard/clients/{client}/toggle-status', [DashboardController::class, 'toggleClientStatus'])->name('dashboard.clients.toggle-status');
    Route::post('/dashboard/clients/{client}/delete', [DashboardController::class, 'destroyClient'])->name('dashboard.clients.delete');
    Route::get('/dashboard/clients/{client}/projects', [DashboardController::class, 'clientProjects'])->name('dashboard.clients.projects');
    Route::get('/dashboard/vendors', [DashboardController::class, 'vendors'])->name('dashboard.vendors');
    Route::post('/dashboard/vendors', [DashboardController::class, 'storeVendor'])->name('dashboard.vendors.store');
    Route::post('/dashboard/vendors/{vendor}', [DashboardController::class, 'updateVendor'])->name('dashboard.vendors.update');
    Route::post('/dashboard/vendors/{vendor}/delete', [DashboardController::class, 'deleteVendor'])->name('dashboard.vendors.delete');
    Route::get('/dashboard/leads', [DashboardController::class, 'leads'])->name('dashboard.leads');
    Route::get('/dashboard/leads/create', [DashboardController::class, 'createLead'])->name('dashboard.leads.create');
    Route::post('/dashboard/leads/create', [DashboardController::class, 'storeLead'])->name('dashboard.leads.store');
    Route::get('/dashboard/leads/{lead}', [DashboardController::class, 'showLead'])->name('dashboard.leads.show');
    Route::get('/dashboard/leads/{lead}/edit', [DashboardController::class, 'editLead'])->name('dashboard.leads.edit');
    Route::post('/dashboard/leads/{lead}/edit', [DashboardController::class, 'updateLead'])->name('dashboard.leads.update');
    Route::post('/dashboard/leads/{lead}/delete', [DashboardController::class, 'deleteLead'])->name('dashboard.leads.delete');
    Route::post('/dashboard/leads/{lead}/call-updates', [DashboardController::class, 'storeLeadCallUpdate'])->name('dashboard.leads.call-updates.store');
    Route::post('/dashboard/leads/{lead}/quotations', [DashboardController::class, 'storeLeadQuotation'])->name('dashboard.leads.quotations.store');
    Route::get('/dashboard/clients/{client}/projects/create', [DashboardController::class, 'createProject'])->name('dashboard.projects.create');
    Route::post('/dashboard/clients/{client}/projects/create', [DashboardController::class, 'storeProject'])->name('dashboard.projects.store');
    Route::get('/dashboard/projects/{project}', [DashboardController::class, 'showProject'])->name('dashboard.projects.show');
    Route::get('/dashboard/projects/{project}/drawings', [DashboardController::class, 'projectDrawings'])->name('dashboard.projects.drawings');
    Route::get('/dashboard/projects/{project}/estimates', [DashboardController::class, 'projectEstimates'])->name('dashboard.projects.estimates');
    Route::get('/dashboard/projects/{project}/completed-images', [DashboardController::class, 'projectCompletedImages'])->name('dashboard.projects.completed-images');
    Route::get('/dashboard/projects/{project}/payments', [DashboardController::class, 'projectPayments'])->name('dashboard.projects.payments');
    Route::get('/dashboard/projects/{project}/documents', [DashboardController::class, 'projectDocuments'])->name('dashboard.projects.documents');
    Route::get('/dashboard/projects/{project}/expenses', [DashboardController::class, 'projectExpenses'])->name('dashboard.projects.expenses');
    Route::get('/dashboard/projects/{project}/materials', [DashboardController::class, 'projectMaterials'])->name('dashboard.projects.materials');
    Route::get('/dashboard/projects/{project}/estimates/create', [DashboardController::class, 'projectEstimateBuilder'])->name('dashboard.projects.estimate.builder');
    Route::get('/dashboard/projects/{project}/estimates/{estimate}/edit', [DashboardController::class, 'projectEstimateBuilder'])->name('dashboard.projects.estimate.builder.edit');
    Route::post('/dashboard/projects/{project}/estimates', [DashboardController::class, 'storeProjectEstimate'])->name('dashboard.projects.estimates.store');
    Route::post('/dashboard/projects/{project}/estimates/import', [DashboardController::class, 'importProjectEstimate'])->name('dashboard.projects.estimates.import');
    Route::get('/dashboard/projects/{project}/estimates/{estimate}/pdf', [DashboardController::class, 'downloadProjectEstimatePdf'])->name('dashboard.projects.estimates.pdf');
    Route::post('/dashboard/projects/{project}/drawings', [DashboardController::class, 'storeProjectDrawing'])->name('dashboard.projects.drawings.store');
    Route::get('/dashboard/projects/{project}/drawings/{drawing}/download', [DashboardController::class, 'downloadProjectDrawing'])->name('dashboard.projects.drawings.download');
    Route::post('/dashboard/projects/{project}/completed-images/stages', [DashboardController::class, 'storeProjectCompletedImageStage'])->name('dashboard.projects.completed-images.stages.store');
    Route::post('/dashboard/projects/{project}/completed-images/uploads', [DashboardController::class, 'storeProjectCompletedImages'])->name('dashboard.projects.completed-images.uploads.store');
    Route::get('/dashboard/projects/{project}/completed-images/{image}/file', [DashboardController::class, 'showProjectCompletedImageFile'])->name('dashboard.projects.completed-images.file');
    Route::post('/dashboard/projects/{project}/payments', [DashboardController::class, 'storeProjectPayment'])->name('dashboard.projects.payments.store');
    Route::post('/dashboard/projects/{project}/documents', [DashboardController::class, 'storeProjectDocument'])->name('dashboard.projects.documents.store');
    Route::get('/dashboard/projects/{project}/documents/{document}/file', [DashboardController::class, 'showProjectDocumentFile'])->name('dashboard.projects.documents.file');
    Route::post('/dashboard/projects/{project}/expenses', [DashboardController::class, 'storeProjectExpense'])->name('dashboard.projects.expenses.store');
    Route::post('/dashboard/projects/{project}/expenses/{expense}', [DashboardController::class, 'updateProjectExpense'])->name('dashboard.projects.expenses.update');
    Route::post('/dashboard/projects/{project}/expenses/{expense}/delete', [DashboardController::class, 'deleteProjectExpense'])->name('dashboard.projects.expenses.delete');
    Route::get('/dashboard/projects/{project}/expenses/{expense}/attachment', [DashboardController::class, 'showProjectExpenseAttachment'])->name('dashboard.projects.expenses.attachment');
    Route::post('/dashboard/projects/{project}/materials', [DashboardController::class, 'storeProjectMaterial'])->name('dashboard.projects.materials.store');
    Route::post('/dashboard/projects/{project}/materials/{material}', [DashboardController::class, 'updateProjectMaterial'])->name('dashboard.projects.materials.update');
    Route::post('/dashboard/projects/{project}/materials/{material}/delete', [DashboardController::class, 'deleteProjectMaterial'])->name('dashboard.projects.materials.delete');
    Route::get('/my-profile', [DashboardController::class, 'profile'])->name('profile.show');
    Route::post('/my-profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/my-profile/document/{type}', [DashboardController::class, 'profileDocument'])
        ->whereIn('type', ['aadhaar', 'gst'])
        ->name('profile.document');
    Route::get('/dashboard/{section}', [DashboardController::class, 'section'])
        ->whereIn('section', ['vendors', 'projects', 'leads', 'materials'])
        ->name('dashboard.section');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'active', 'role:super_admin'])->group(function () {
    Route::get('/dashboard/engineers', [DashboardController::class, 'engineers'])->name('dashboard.engineers');
    Route::get('/dashboard/engineers/{engineer}/edit', [DashboardController::class, 'editEngineer'])->name('dashboard.engineers.edit');
    Route::post('/dashboard/engineers/{engineer}/edit', [DashboardController::class, 'updateEngineer'])->name('dashboard.engineers.update');
    Route::post('/dashboard/engineers/{engineer}/toggle-status', [DashboardController::class, 'toggleEngineerStatus'])
        ->name('dashboard.engineers.toggle-status');
    Route::get('/dashboard/authentication/{section}', [DashboardController::class, 'authSection'])
        ->whereIn('section', ['users', 'roles', 'permissions'])
        ->name('dashboard.authentication');
});
