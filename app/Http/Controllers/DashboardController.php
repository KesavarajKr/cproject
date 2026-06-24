<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Lead;
use App\Models\LeadCallUpdate;
use App\Models\LeadQuotation;
use App\Models\ProjectCompletedImage;
use App\Models\ProjectCompletedImageStage;
use App\Models\ProjectDrawing;
use App\Models\ProjectDocument;
use App\Models\ProjectEstimate;
use App\Models\ProjectExpense;
use App\Models\ProjectMaterial;
use App\Models\ProjectPayment;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        return view('pages.dashboard.dashboard', [
            'title' => 'Dashboard',
            'activeNav' => 'dashboard',
            'roleLabel' => $user->roleLabel(),
            'visibleModules' => $this->visibleModules($user),
        ]);
    }

    public function section(string $section): View
    {
        $user = auth()->user();
        $sections = [
            'vendors' => 'Vendors',
            'projects' => 'Projects',
            'leads' => 'Leads',
            'materials' => 'Materials',
        ];

        abort_unless(isset($sections[$section]), 404);
        abort_unless($user->canAccessSection($section), 403);

        if ($section === 'projects') {
            $projectsQuery = Project::query()->with(['client', 'engineer', 'completedImages']);

            if ($user->isEngineer()) {
                $projectsQuery->where('engineer_id', $user->id);
            } elseif ($user->isClient()) {
                $projectsQuery->where('client_id', $user->id);
            }

            return view('pages.projects.index', [
                'title' => 'Projects',
                'activeNav' => 'projects',
                'projects' => $projectsQuery->latest()->paginate(9)->withQueryString(),
            ]);
        }

        if ($section === 'leads') {
            return redirect()->route('dashboard.leads');
        }

        return view('pages.dashboard.section', [
            'title' => $sections[$section],
            'activeNav' => $section,
            'description' => $this->sectionDescription($user, $sections[$section], $section),
        ]);
    }

    public function clients(): View
    {
        abort_unless(auth()->user()->canAccessSection('clients'), 403);

        $clientIds = User::where('role', User::ROLE_CLIENT)->pluck('id');
        $clientProjects = Project::query()->whereIn('client_id', $clientIds);
        $totalProjectValue = (float) $clientProjects->sum('budget');
        $activeProjects = (clone $clientProjects)
            ->where(function ($query) {
                $query->whereNull('status')
                    ->orWhereRaw('LOWER(status) != ?', ['completed']);
            })
            ->count();
        $totalCollectedAmount = (float) ProjectPayment::query()
            ->whereHas('project', fn ($query) => $query->whereIn('client_id', $clientIds))
            ->sum('amount');

        return view('pages.clients.index', [
            'title' => 'Clients',
            'activeNav' => 'clients',
            'clients' => User::where('role', User::ROLE_CLIENT)->withCount('clientProjects')->latest()->paginate(10)->withQueryString(),
            'clientSummary' => [
                'total_clients' => $clientIds->count(),
                'active_projects' => $activeProjects,
                'total_project_value' => $totalProjectValue,
                'total_collected_amount' => $totalCollectedAmount,
                'total_pending_amount' => max(0, $totalProjectValue - $totalCollectedAmount),
            ],
        ]);
    }

    public function vendors(): View
    {
        $user = auth()->user();

        abort_unless($user->canAccessSection('vendors'), 403);

        $vendorsQuery = Vendor::query()->with('engineer');

        if ($user->isEngineer()) {
            $vendorsQuery->where('engineer_id', $user->id);
        }

        $vendors = $vendorsQuery->latest()->paginate(10)->withQueryString();

        return view('pages.vendors.index', [
            'title' => 'Vendors',
            'activeNav' => 'vendors',
            'vendors' => $vendors,
        ]);
    }

    public function leads(): View
    {
        $user = auth()->user();

        abort_unless($user->canAccessSection('leads'), 403);

        $leadsQuery = Lead::query()->with(['engineer', 'callUpdates', 'quotations']);

        if ($user->isEngineer()) {
            $leadsQuery->where('engineer_id', $user->id);
        }

        return view('pages.leads.index', [
            'title' => 'Leads',
            'activeNav' => 'leads',
            'leads' => $leadsQuery->latest()->paginate(10)->withQueryString(),
        ]);
    }

    public function createLead(): View
    {
        abort_unless(auth()->user()->canAccessSection('leads'), 403);

        return view('pages.leads.create', [
            'title' => 'Add Lead',
            'activeNav' => 'leads',
        ]);
    }

    public function storeLead(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->canAccessSection('leads'), 403);

        $validated = $this->validateLead($request);

        Lead::create([
            ...$validated,
            'engineer_id' => $user->id,
            'name' => trim($validated['name']),
            'address' => $validated['address'] ? trim($validated['address']) : null,
            'notes' => $validated['notes'] ? trim($validated['notes']) : null,
        ]);

        return redirect()
            ->route('dashboard.leads')
            ->with('status', 'Lead created successfully.');
    }

    public function showLead(Lead $lead): View
    {
        $user = auth()->user();

        abort_unless($user->canAccessSection('leads'), 403);
        $this->authorizeLeadAccess($lead, $user);

        $lead->loadMissing(['engineer', 'callUpdates.engineer', 'quotations.engineer']);

        return view('pages.leads.show', [
            'title' => $lead->name,
            'activeNav' => 'leads',
            'lead' => $lead,
        ]);
    }

    public function editLead(Lead $lead): View
    {
        $user = auth()->user();

        abort_unless($user->canAccessSection('leads'), 403);
        $this->authorizeLeadAccess($lead, $user);

        return view('pages.leads.edit', [
            'title' => 'Edit Lead',
            'activeNav' => 'leads',
            'lead' => $lead,
        ]);
    }

    public function updateLead(Request $request, Lead $lead): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->canAccessSection('leads'), 403);
        $this->authorizeLeadAccess($lead, $user);

        $validated = $this->validateLead($request);

        $lead->update([
            ...$validated,
            'name' => trim($validated['name']),
            'address' => $validated['address'] ? trim($validated['address']) : null,
            'notes' => $validated['notes'] ? trim($validated['notes']) : null,
        ]);

        return redirect()
            ->route('dashboard.leads.show', $lead)
            ->with('status', 'Lead updated successfully.');
    }

    public function deleteLead(Request $request, Lead $lead): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->canAccessSection('leads'), 403);
        $this->authorizeLeadAccess($lead, $user);

        $lead->delete();

        return redirect()
            ->route('dashboard.leads')
            ->with('status', 'Lead deleted successfully.');
    }

    public function storeLeadCallUpdate(Request $request, Lead $lead): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->canAccessSection('leads'), 403);
        $this->authorizeLeadAccess($lead, $user);

        $validated = $request->validate([
            'update_date' => ['required', 'date'],
            'contact_mode' => ['required', 'string', 'max:50'],
            'summary' => ['required', 'string', 'max:2000'],
            'outcome' => ['nullable', 'string', 'max:100'],
            'next_follow_up_date' => ['nullable', 'date'],
        ]);

        LeadCallUpdate::create([
            ...$validated,
            'lead_id' => $lead->id,
            'engineer_id' => $user->id,
            'summary' => trim($validated['summary']),
        ]);

        if (! empty($validated['next_follow_up_date'])) {
            $lead->update(['next_follow_up_date' => $validated['next_follow_up_date']]);
        }

        return redirect()
            ->route('dashboard.leads.show', ['lead' => $lead, 'tab' => 'calls'])
            ->with('status', 'Call update added successfully.');
    }

    public function storeLeadQuotation(Request $request, Lead $lead): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->canAccessSection('leads'), 403);
        $this->authorizeLeadAccess($lead, $user);

        $validated = $request->validate([
            'quotation_title' => ['required', 'string', 'max:255'],
            'quotation_number' => ['nullable', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'max:50'],
            'quotation_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        LeadQuotation::create([
            ...$validated,
            'lead_id' => $lead->id,
            'engineer_id' => $user->id,
            'quotation_title' => trim($validated['quotation_title']),
            'notes' => $validated['notes'] ? trim($validated['notes']) : null,
        ]);

        if ($lead->status === 'new') {
            $lead->update(['status' => 'quotation shared']);
        }

        return redirect()
            ->route('dashboard.leads.show', ['lead' => $lead, 'tab' => 'quotations'])
            ->with('status', 'Quotation saved successfully.');
    }

    public function storeVendor(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->canAccessSection('vendors'), 403);

        $validated = $this->validateVendor($request);

        Vendor::create([
            'engineer_id' => $user->id,
            'vendor_name' => $validated['vendor_name'],
            'company_name' => $validated['company_name'] ?? null,
            'mobile_number' => $validated['mobile_number'],
            'address' => $validated['address'] ?? null,
            'status' => $validated['status'] ?? 'active',
            'products' => $this->normalizeVendorProducts($validated['products']),
        ]);

        return redirect()
            ->route('dashboard.vendors')
            ->with('status', 'Vendor added successfully.');
    }

    public function updateVendor(Request $request, Vendor $vendor): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->canAccessSection('vendors'), 403);
        $this->authorizeVendorAccess($vendor, $user);

        $validated = $this->validateVendor($request);

        $vendor->update([
            'vendor_name' => $validated['vendor_name'],
            'company_name' => $validated['company_name'] ?? null,
            'mobile_number' => $validated['mobile_number'],
            'address' => $validated['address'] ?? null,
            'status' => $validated['status'] ?? 'active',
            'products' => $this->normalizeVendorProducts($validated['products']),
        ]);

        return redirect()
            ->route('dashboard.vendors')
            ->with('status', 'Vendor updated successfully.');
    }

    public function deleteVendor(Request $request, Vendor $vendor): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->canAccessSection('vendors'), 403);
        $this->authorizeVendorAccess($vendor, $user);

        $vendor->delete();

        return redirect()
            ->route('dashboard.vendors')
            ->with('status', 'Vendor deleted successfully.');
    }

    public function clientProjects(User $client): View
    {
        abort_unless(auth()->user()->canAccessSection('clients'), 403);
        abort_unless($client->isClient(), 404);

        return view('pages.projects.client-projects', [
            'title' => 'Client Projects',
            'activeNav' => 'clients',
            'client' => $client,
            'projects' => Project::where('client_id', $client->id)
                ->with(['engineer', 'completedImages'])
                ->latest()
                ->paginate(9)
                ->withQueryString(),
        ]);
    }

    public function showProject(Project $project): View
    {
        $user = auth()->user();

        $this->authorizeProjectAccess($project, $user);

        $project->loadMissing('client', 'engineer');

        return view('pages.projects.show', [
            'title' => $project->name,
            'activeNav' => $user->isClient() ? 'projects' : 'clients',
            'backUrl' => $user->isClient()
                ? route('dashboard.index')
                : route('dashboard.clients.projects', $project->client),
            'project' => $project,
            'projectSections' => [
                [
                    'title' => 'Drawings',
                    'description' => 'Architectural, structural, and working drawings can be managed here.',
                    'accent' => 'gold',
                    'action' => 'Open Drawings',
                ],
                [
                    'title' => 'Estimates',
                    'description' => 'Cost estimates, BOQ summaries, and revision details can be tracked here.',
                    'accent' => 'sand',
                    'action' => 'Open Estimates',
                ],
                [
                    'title' => 'Completed Images',
                    'description' => 'Site progress photos and final handover images can be organized here.',
                    'accent' => 'clay',
                    'action' => 'Open Images',
                ],
                [
                    'title' => 'Payment History',
                    'description' => 'Invoice payments, received amounts, and balance history can be viewed here.',
                    'accent' => 'olive',
                    'action' => 'Open Payments',
                ],
                [
                    'title' => 'Documents',
                    'description' => 'Approvals, agreements, permits, and project files can be stored here.',
                    'accent' => 'stone',
                    'action' => 'Open Documents',
                ],
                [
                    'title' => 'Expenses',
                    'description' => 'Project expense logs, dates, and supporting attachments can be tracked here.',
                    'accent' => 'gold',
                    'action' => 'Open Expenses',
                ],
                [
                    'title' => 'Materials',
                    'description' => 'Purchased materials, dates, and total spend can be recorded and reviewed here.',
                    'accent' => 'stone',
                    'action' => 'Open Materials',
                ],
            ],
        ]);
    }

    public function projectDrawings(Project $project): View
    {
        $user = auth()->user();

        $this->authorizeProjectAccess($project, $user);

        $project->loadMissing('client', 'drawings');

        return view('pages.projects.drawings', [
            'title' => $project->name.' Drawings',
            'activeNav' => $user->isClient() ? 'projects' : 'clients',
            'backUrl' => route('dashboard.projects.show', $project),
            'project' => $project,
        ]);
    }

    public function projectEstimates(Project $project): View
    {
        $user = auth()->user();

        $this->authorizeProjectAccess($project, $user);

        $project->loadMissing('client', 'estimates', 'payments');

        return view('pages.projects.estimates-index', [
            'title' => $project->name.' Estimates',
            'activeNav' => $user->isClient() ? 'projects' : 'clients',
            'backUrl' => route('dashboard.projects.show', $project),
            'project' => $project,
            'savedEstimates' => $project->estimates,
        ]);
    }

    public function projectCompletedImages(Project $project): View
    {
        $user = auth()->user();

        $this->authorizeProjectAccess($project, $user);

        $project->loadMissing([
            'client',
            'completedImageStages.images',
        ]);

        return view('pages.projects.completed-images', [
            'title' => $project->name.' Completed Images',
            'activeNav' => $user->isClient() ? 'projects' : 'clients',
            'backUrl' => route('dashboard.projects.show', $project),
            'project' => $project,
            'completedImageStages' => $project->completedImageStages,
        ]);
    }

    public function projectPayments(Project $project): View
    {
        $user = auth()->user();

        $this->authorizeProjectAccess($project, $user);

        $project->loadMissing('client', 'payments', 'estimates');

        return view('pages.projects.payments', [
            'title' => $project->name.' Payment History',
            'activeNav' => $user->isClient() ? 'projects' : 'clients',
            'backUrl' => route('dashboard.projects.show', $project),
            'project' => $project,
            'payments' => $project->payments,
            'totalPayments' => $project->payments->sum('amount'),
        ]);
    }

    public function projectDocuments(Project $project): View
    {
        $user = auth()->user();

        $this->authorizeProjectAccess($project, $user);

        $project->loadMissing('client', 'documents');

        return view('pages.projects.documents', [
            'title' => $project->name.' Documents',
            'activeNav' => $user->isClient() ? 'projects' : 'clients',
            'backUrl' => route('dashboard.projects.show', $project),
            'project' => $project,
            'documents' => $project->documents,
        ]);
    }

    public function projectExpenses(Project $project): View
    {
        $user = auth()->user();

        $this->authorizeProjectAccess($project, $user);

        $project->loadMissing('client', 'expenses');

        return view('pages.projects.expenses', [
            'title' => $project->name.' Expenses',
            'activeNav' => $user->isClient() ? 'projects' : 'clients',
            'backUrl' => route('dashboard.projects.show', $project),
            'project' => $project,
            'expenses' => $project->expenses,
        ]);
    }

    public function projectMaterials(Project $project): View
    {
        $user = auth()->user();

        $this->authorizeProjectAccess($project, $user);

        $project->loadMissing('client', 'materials');

        return view('pages.projects.materials', [
            'title' => $project->name.' Materials',
            'activeNav' => $user->isClient() ? 'projects' : 'clients',
            'backUrl' => route('dashboard.projects.show', $project),
            'project' => $project,
            'materials' => $project->materials,
        ]);
    }

    public function projectEstimateBuilder(Project $project, ?ProjectEstimate $estimate = null): View
    {
        $user = auth()->user();

        $this->authorizeProjectAccess($project, $user);
        abort_unless(! $estimate || $estimate->project_id === $project->id, 404);

        $project->loadMissing('client');

        $importedEstimateState = session('estimate_import_state');
        $importedEstimateMeta = session('estimate_import_meta', []);

        return view('pages.projects.estimates', [
            'title' => $project->name.' Estimate Builder',
            'activeNav' => $user->isClient() ? 'projects' : 'clients',
            'backUrl' => route('dashboard.projects.estimates', $project),
            'project' => $project,
            'estimate' => $estimate,
            'importedEstimateState' => $importedEstimateState,
            'importedEstimateMeta' => $importedEstimateMeta,
        ]);
    }

    public function storeProjectEstimate(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeProjectAccess($project, $request->user());

        $validated = $request->validate([
            'sheet_name' => ['required', 'string', 'max:255'],
            'currency_label' => ['required', 'string', 'max:20'],
            'total_column_id' => ['nullable', 'string', 'max:100'],
            'estimate_data' => ['required', 'string'],
        ]);

        $estimateData = $this->normalizeEstimateState($validated['estimate_data']);

        $estimateId = $request->integer('estimate_id');
        $estimate = $estimateId
            ? ProjectEstimate::where('project_id', $project->id)->findOrFail($estimateId)
            : new ProjectEstimate(['project_id' => $project->id]);

        $estimate->fill([
            'sheet_name' => $validated['sheet_name'],
            'currency_label' => $validated['currency_label'],
            'total_column_id' => $validated['total_column_id'],
            'data' => $estimateData,
        ])->save();

        return redirect()
            ->route('dashboard.projects.estimate.builder.edit', ['project' => $project, 'estimate' => $estimate->id])
            ->with('status', $estimateId ? 'Estimate updated successfully.' : 'Estimate saved successfully.');
    }

    public function importProjectEstimate(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeProjectAccess($project, $request->user());

        $validated = $request->validate([
            'estimate_import_file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:10240'],
            'estimate_id' => ['nullable', 'integer'],
        ]);

        $state = $this->parseEstimateImportFile($request->file('estimate_import_file'));

        abort_unless(count($state['columns']) > 0 && count($state['rows']) > 0, 422, 'Imported sheet is empty.');

        $estimateId = $request->integer('estimate_id');

        $targetRoute = $estimateId
            ? route('dashboard.projects.estimate.builder.edit', ['project' => $project, 'estimate' => $estimateId])
            : route('dashboard.projects.estimate.builder', $project);

        return redirect($targetRoute)->with([
            'status' => 'Estimate sheet imported successfully. Select the final amount column and save the estimate.',
            'estimate_import_state' => $state,
            'estimate_import_meta' => [
                'file_name' => $validated['estimate_import_file']->getClientOriginalName(),
                'imported_at' => now()->timestamp,
            ],
        ]);
    }

    public function downloadProjectEstimatePdf(Project $project, ProjectEstimate $estimate): \Symfony\Component\HttpFoundation\Response
    {
        $this->authorizeProjectAccess($project, auth()->user());
        $project->loadMissing('client');
        abort_unless($estimate->project_id === $project->id, 404);

        $pdf = $this->buildEstimatePdf($project, $estimate);
        $fileName = str($project->name)->slug('-')->toString().'-estimate-'.$estimate->id.'.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$fileName.'"',
        ]);
    }

    public function storeProjectDrawing(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeProjectAccess($project, $request->user());

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'drawing_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,dwg,dxf', 'max:10240'],
        ]);

        $file = $request->file('drawing_file');
        $path = $file->store('project-drawings');

        ProjectDrawing::create([
            'project_id' => $project->id,
            'title' => $validated['title'],
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize(),
        ]);

        return redirect()
            ->route('dashboard.projects.drawings', $project)
            ->with('status', 'Drawing uploaded successfully.');
    }

    public function storeProjectCompletedImageStage(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeProjectAccess($project, $request->user());

        $validated = $request->validate([
            'form_type' => ['nullable', 'string'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $normalizedName = trim($validated['name']);

        ProjectCompletedImageStage::firstOrCreate([
            'project_id' => $project->id,
            'name' => $normalizedName,
        ]);

        return redirect()
            ->route('dashboard.projects.completed-images', $project)
            ->with('status', 'Stage saved successfully.');
    }

    public function storeProjectCompletedImages(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeProjectAccess($project, $request->user());

        $validated = $request->validate([
            'form_type' => ['nullable', 'string'],
            'stage_id' => ['required', 'integer', 'exists:project_completed_image_stages,id'],
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $stage = ProjectCompletedImageStage::where('project_id', $project->id)
            ->findOrFail($validated['stage_id']);

        foreach ($request->file('images', []) as $imageFile) {
            $path = $imageFile->store('project-completed-images');

            ProjectCompletedImage::create([
                'project_id' => $project->id,
                'stage_id' => $stage->id,
                'file_name' => $imageFile->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $imageFile->getClientOriginalExtension(),
                'file_size' => $imageFile->getSize(),
            ]);
        }

        return redirect()
            ->route('dashboard.projects.completed-images', $project)
            ->with('status', 'Images uploaded successfully.');
    }

    public function downloadProjectDrawing(Project $project, ProjectDrawing $drawing): BinaryFileResponse
    {
        $this->authorizeProjectAccess($project, auth()->user());
        abort_unless($drawing->project_id === $project->id, 404);
        abort_unless(Storage::exists($drawing->file_path), 404);

        return response()->download(Storage::path($drawing->file_path), $drawing->file_name);
    }

    public function showProjectCompletedImageFile(Project $project, ProjectCompletedImage $image): Response
    {
        $this->authorizeProjectAccess($project, auth()->user());
        abort_unless($image->project_id === $project->id, 404);
        abort_unless(Storage::exists($image->file_path), 404);

        return response()->file(Storage::path($image->file_path), [
            'Content-Type' => Storage::mimeType($image->file_path) ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="'.$image->file_name.'"',
        ]);
    }

    public function storeProjectPayment(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeProjectAccess($project, $request->user());

        $validated = $request->validate([
            'payment_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
        ]);

        ProjectPayment::create([
            'project_id' => $project->id,
            'payment_date' => $validated['payment_date'],
            'description' => trim($validated['description']),
            'amount' => $validated['amount'],
        ]);

        return redirect()
            ->route('dashboard.projects.payments', $project)
            ->with('status', 'Payment added successfully.');
    }

    public function storeProjectDocument(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeProjectAccess($project, $request->user());

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'document_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $file = $request->file('document_file');
        $path = $file->store('project-documents');

        ProjectDocument::create([
            'project_id' => $project->id,
            'title' => trim($validated['title']),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => strtolower($file->getClientOriginalExtension()),
            'file_size' => $file->getSize(),
        ]);

        return redirect()
            ->route('dashboard.projects.documents', $project)
            ->with('status', 'Document uploaded successfully.');
    }

    public function showProjectDocumentFile(Project $project, ProjectDocument $document): Response
    {
        $this->authorizeProjectAccess($project, auth()->user());
        abort_unless($document->project_id === $project->id, 404);
        abort_unless(Storage::exists($document->file_path), 404);

        return response()->file(Storage::path($document->file_path), [
            'Content-Type' => Storage::mimeType($document->file_path) ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="'.$document->file_name.'"',
        ]);
    }

    public function storeProjectExpense(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeProjectAccess($project, $request->user());

        $validated = $request->validate([
            'expense_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $file = $request->file('attachment');

        ProjectExpense::create([
            'project_id' => $project->id,
            'expense_date' => $validated['expense_date'],
            'description' => trim($validated['description']),
            'amount' => $validated['amount'],
            'attachment_name' => $file?->getClientOriginalName(),
            'attachment_path' => $file?->store('project-expenses'),
            'attachment_type' => $file ? strtolower($file->getClientOriginalExtension()) : null,
            'attachment_size' => $file?->getSize(),
        ]);

        return redirect()
            ->route('dashboard.projects.expenses', $project)
            ->with('status', 'Expense saved successfully.');
    }

    public function updateProjectExpense(Request $request, Project $project, ProjectExpense $expense): RedirectResponse
    {
        $this->authorizeProjectAccess($project, $request->user());
        abort_unless($expense->project_id === $project->id, 404);

        $validated = $request->validate([
            'expense_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $payload = [
            'expense_date' => $validated['expense_date'],
            'description' => trim($validated['description']),
            'amount' => $validated['amount'],
        ];

        if ($request->hasFile('attachment')) {
            if ($expense->attachment_path) {
                Storage::delete($expense->attachment_path);
            }

            $file = $request->file('attachment');
            $payload['attachment_name'] = $file->getClientOriginalName();
            $payload['attachment_path'] = $file->store('project-expenses');
            $payload['attachment_type'] = strtolower($file->getClientOriginalExtension());
            $payload['attachment_size'] = $file->getSize();
        }

        $expense->update($payload);

        return redirect()
            ->route('dashboard.projects.expenses', $project)
            ->with('status', 'Expense updated successfully.');
    }

    public function deleteProjectExpense(Request $request, Project $project, ProjectExpense $expense): RedirectResponse
    {
        $this->authorizeProjectAccess($project, $request->user());
        abort_unless($expense->project_id === $project->id, 404);

        if ($expense->attachment_path) {
            Storage::delete($expense->attachment_path);
        }

        $expense->delete();

        return redirect()
            ->route('dashboard.projects.expenses', $project)
            ->with('status', 'Expense deleted successfully.');
    }

    public function storeProjectMaterial(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeProjectAccess($project, $request->user());

        $validated = $request->validate([
            'material_name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'purchase_date' => ['required', 'date'],
        ]);

        ProjectMaterial::create([
            'project_id' => $project->id,
            'material_name' => trim($validated['material_name']),
            'price' => $validated['price'],
            'purchase_date' => $validated['purchase_date'],
        ]);

        return redirect()
            ->route('dashboard.projects.materials', $project)
            ->with('status', 'Material entry saved successfully.');
    }

    public function updateProjectMaterial(Request $request, Project $project, ProjectMaterial $material): RedirectResponse
    {
        $this->authorizeProjectAccess($project, $request->user());
        abort_unless($material->project_id === $project->id, 404);

        $validated = $request->validate([
            'material_name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'purchase_date' => ['required', 'date'],
        ]);

        $material->update([
            'material_name' => trim($validated['material_name']),
            'price' => $validated['price'],
            'purchase_date' => $validated['purchase_date'],
        ]);

        return redirect()
            ->route('dashboard.projects.materials', $project)
            ->with('status', 'Material entry updated successfully.');
    }

    public function deleteProjectMaterial(Request $request, Project $project, ProjectMaterial $material): RedirectResponse
    {
        $this->authorizeProjectAccess($project, $request->user());
        abort_unless($material->project_id === $project->id, 404);

        $material->delete();

        return redirect()
            ->route('dashboard.projects.materials', $project)
            ->with('status', 'Material entry deleted successfully.');
    }

    public function showProjectExpenseAttachment(Project $project, ProjectExpense $expense): Response
    {
        $this->authorizeProjectAccess($project, auth()->user());
        abort_unless($expense->project_id === $project->id, 404);
        abort_unless($expense->attachment_path, 404);
        abort_unless(Storage::exists($expense->attachment_path), 404);

        return response()->file(Storage::path($expense->attachment_path), [
            'Content-Type' => Storage::mimeType($expense->attachment_path) ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="'.$expense->attachment_name.'"',
        ]);
    }

    public function createProject(User $client): View
    {
        abort_unless(auth()->user()->canAccessSection('clients'), 403);
        abort_unless($client->isClient(), 404);

        return view('pages.projects.create', [
            'title' => 'Create Project',
            'activeNav' => 'clients',
            'client' => $client,
        ]);
    }

    public function storeProject(Request $request, User $client): RedirectResponse
    {
        $user = auth()->user();

        abort_unless($user->canAccessSection('clients'), 403);
        abort_unless($client->isClient(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'project_code' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'string', 'max:50'],
            'location' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'area_sqft' => ['nullable', 'numeric', 'min:0'],
            'construction_sqft' => ['nullable', 'numeric', 'min:0'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'project_type' => ['nullable', 'string', 'max:100'],
            'construction_stage' => ['nullable', 'string', 'max:100'],
            'floors' => ['nullable', 'integer', 'min:0', 'max:200'],
            'soil_type' => ['nullable', 'string', 'max:100'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        Project::create([
            ...$validated,
            'client_id' => $client->id,
            'engineer_id' => $user->isEngineer() ? $user->id : null,
        ]);

        return redirect()
            ->route('dashboard.clients.projects', $client)
            ->with('status', 'Project created successfully.');
    }

    public function createClient(): View
    {
        abort_unless(auth()->user()->canAccessSection('clients'), 403);

        return view('pages.clients.create', [
            'title' => 'New Client',
            'activeNav' => 'clients',
        ]);
    }

    public function storeClient(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->canAccessSection('clients'), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'mobile_number' => ['required', 'string', 'max:20', 'unique:users,mobile_number'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => User::ROLE_CLIENT,
            'mobile_number' => $validated['mobile_number'],
            'is_active' => true,
            'password' => bcrypt($validated['password']),
        ]);

        return redirect()
            ->route('dashboard.clients')
            ->with('status', 'Client created successfully.');
    }

    public function editClient(User $client): View
    {
        abort_unless(auth()->user()->canAccessSection('clients'), 403);
        abort_unless($client->isClient(), 404);

        return view('pages.clients.edit', [
            'title' => 'Edit Client',
            'activeNav' => 'clients',
            'client' => $client,
        ]);
    }

    public function updateClient(Request $request, User $client): RedirectResponse
    {
        abort_unless(auth()->user()->canAccessSection('clients'), 403);
        abort_unless($client->isClient(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$client->id],
            'mobile_number' => ['required', 'string', 'max:20', 'unique:users,mobile_number,'.$client->id],
            'is_active' => ['nullable', 'boolean'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $client->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'mobile_number' => $validated['mobile_number'],
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        if (filled($validated['password'] ?? null)) {
            $client->password = bcrypt($validated['password']);
        }

        $client->save();

        return redirect()
            ->route('dashboard.clients')
            ->with('status', 'Client updated successfully.');
    }

    public function destroyClient(User $client): RedirectResponse
    {
        abort_unless(auth()->user()->canAccessSection('clients'), 403);
        abort_unless($client->isClient(), 404);

        $client->delete();

        return redirect()
            ->route('dashboard.clients')
            ->with('status', 'Client deleted successfully.');
    }

    public function toggleClientStatus(User $client): RedirectResponse
    {
        abort_unless(auth()->user()->canAccessSection('clients'), 403);
        abort_unless($client->isClient(), 404);

        $client->update([
            'is_active' => ! $client->is_active,
        ]);

        return redirect()
            ->route('dashboard.clients')
            ->with(
                'status',
                $client->is_active
                    ? "{$client->name} activated successfully."
                    : "{$client->name} deactivated successfully."
            );
    }

    public function authSection(string $section): View
    {
        $sections = [
            'users' => 'Users',
            'roles' => 'Roles',
            'permissions' => 'Permissions',
        ];

        abort_unless(isset($sections[$section]), 404);

        return view('pages.dashboard.section', [
            'title' => $sections[$section],
            'activeNav' => $section,
            'description' => "Manage authentication {$sections[$section]} settings here.",
        ]);
    }

    public function engineers(): View
    {
        return view('pages.engineers.index', [
            'title' => 'Engineers',
            'activeNav' => 'engineers',
            'engineers' => User::latest()->paginate(10)->withQueryString(),
        ]);
    }

    public function toggleEngineerStatus(User $engineer): RedirectResponse
    {
        $engineer->update([
            'is_active' => ! $engineer->is_active,
        ]);

        return back()->with(
            'status',
            $engineer->is_active
                ? "{$engineer->name} is now active and can log in."
                : "{$engineer->name} is now inactive and cannot log in."
        );
    }

    public function editEngineer(User $engineer): View
    {
        return view('pages.engineers.edit', [
            'title' => 'Edit Engineer',
            'activeNav' => 'engineers',
            'engineer' => $engineer,
        ]);
    }

    public function updateEngineer(Request $request, User $engineer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$engineer->id],
            'mobile_number' => ['required', 'string', 'max:20', 'unique:users,mobile_number,'.$engineer->id],
            'company_name' => ['nullable', 'string', 'max:255'],
            'company_email' => ['nullable', 'email', 'max:255'],
            'company_phone' => ['nullable', 'string', 'max:20'],
            'company_address' => ['nullable', 'string', 'max:500'],
            'company_city' => ['nullable', 'string', 'max:100'],
            'company_state' => ['nullable', 'string', 'max:100'],
            'company_pincode' => ['nullable', 'string', 'max:20'],
            'aadhaar_card_number' => ['nullable', 'string', 'max:20'],
            'pan_number' => ['nullable', 'string', 'max:20'],
            'gst_number' => ['nullable', 'string', 'max:30'],
        ]);

        $engineer->update($validated);

        return redirect()
            ->route('dashboard.engineers')
            ->with('status', "{$engineer->name} details updated successfully.");
    }

    public function profile(): View
    {
        return view('pages.dashboard.profile', [
            'title' => 'My Profile',
            'activeNav' => 'profile',
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.auth()->id()],
            'mobile_number' => ['required', 'string', 'max:20', 'unique:users,mobile_number,'.auth()->id()],
            'aadhaar_card_number' => ['nullable', 'string', 'max:20'],
            'pan_number' => ['nullable', 'string', 'max:20'],
            'gst_number' => ['nullable', 'string', 'max:30'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'company_email' => ['nullable', 'email', 'max:255'],
            'company_phone' => ['nullable', 'string', 'max:20'],
            'company_address' => ['nullable', 'string', 'max:500'],
            'company_city' => ['nullable', 'string', 'max:100'],
            'company_state' => ['nullable', 'string', 'max:100'],
            'company_pincode' => ['nullable', 'string', 'max:20'],
            'designation' => ['nullable', 'string', 'max:100'],
            'alternate_mobile_number' => ['nullable', 'string', 'max:20'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:60'],
            'date_of_birth' => ['nullable', 'date'],
            'personal_address' => ['nullable', 'string', 'max:500'],
            'aadhaar_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'gst_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $user = $request->user();

        foreach (['aadhaar_attachment', 'gst_attachment'] as $fileField) {
            if ($request->hasFile($fileField)) {
                if ($user->{$fileField}) {
                    Storage::delete($user->{$fileField});
                }

                $validated[$fileField] = $request->file($fileField)->store('profile-documents');
            }
        }

        $user->update($validated);

        return back()->with('status', 'Profile details updated successfully.');
    }

    public function profileDocument(string $type): BinaryFileResponse
    {
        $field = match ($type) {
            'aadhaar' => 'aadhaar_attachment',
            'gst' => 'gst_attachment',
            default => abort(404),
        };

        $path = auth()->user()->{$field};

        abort_unless($path && Storage::exists($path), 404);

        return response()->download(Storage::path($path));
    }

    private function visibleModules(User $user): array
    {
        if ($user->isSuperAdmin()) {
            return ['Dashboard', 'Authentication', 'Engineers', 'Clients', 'Vendors', 'Projects', 'Leads', 'Materials'];
        }

        if ($user->isEngineer()) {
            return ['Dashboard', 'Clients', 'Vendors', 'Projects', 'Leads', 'Materials'];
        }

        return ['Dashboard', 'Projects'];
    }

    private function sectionDescription(User $user, string $title, string $section): string
    {
        if ($user->isSuperAdmin()) {
            return "Manage all {$title} records across the full software as Super Admin.";
        }

        if ($user->isEngineer()) {
            return "Only this engineer's {$title} records should be visible in the {$section} module.";
        }

        return "Only this client's own project records should be visible here.";
    }

    private function authorizeProjectAccess(Project $project, User $user): void
    {
        abort_unless(
            $user->isSuperAdmin() || $user->isEngineer() || ($user->isClient() && $project->client_id === $user->id),
            403
        );
    }

    private function authorizeVendorAccess(Vendor $vendor, User $user): void
    {
        abort_unless($user->isSuperAdmin() || $vendor->engineer_id === $user->id, 403);
    }

    private function authorizeLeadAccess(Lead $lead, User $user): void
    {
        abort_unless($user->isSuperAdmin() || $lead->engineer_id === $user->id, 403);
    }

    private function validateVendor(Request $request): array
    {
        return $request->validate([
            'vendor_name' => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'mobile_number' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:active,inactive'],
            'products' => ['required', 'array', 'min:1'],
            'products.*.name' => ['required', 'string', 'max:255'],
            'products.*.price' => ['required', 'numeric', 'min:0'],
        ]);
    }

    private function normalizeVendorProducts(array $products): array
    {
        return collect($products)
            ->filter(fn ($product) => is_array($product))
            ->map(fn ($product) => [
                'name' => trim((string) ($product['name'] ?? '')),
                'price' => round((float) ($product['price'] ?? 0), 2),
            ])
            ->filter(fn ($product) => $product['name'] !== '')
            ->values()
            ->all();
    }

    private function validateLead(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'mobile_number' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'project_type' => ['required', 'string', 'max:150'],
            'status' => ['required', 'string', 'max:50'],
            'source' => ['nullable', 'string', 'max:100'],
            'budget_estimate' => ['nullable', 'numeric', 'min:0'],
            'next_follow_up_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    private function normalizeEstimateState(string $json): array
    {
        $decoded = json_decode($json, true);

        abort_unless(is_array($decoded), 422);

        $columns = collect($decoded['columns'] ?? [])
            ->filter(fn ($column) => is_array($column) && ! empty($column['id']))
            ->map(fn ($column) => [
                'id' => (string) $column['id'],
                'label' => (string) ($column['label'] ?? 'Untitled Column'),
            ])
            ->values()
            ->all();

        abort_unless(count($columns) > 0, 422);

        $rows = collect($decoded['rows'] ?? [])
            ->filter(fn ($row) => is_array($row))
            ->map(function ($row) use ($columns) {
                $cells = [];

                foreach ($columns as $column) {
                    $cells[$column['id']] = (string) data_get($row, 'cells.'.$column['id'], '');
                }

                return [
                    'id' => (string) ($row['id'] ?? uniqid('row-', true)),
                    'cells' => $cells,
                ];
            })
            ->values()
            ->all();

        return [
            'sheetName' => (string) ($decoded['sheetName'] ?? 'Estimate Sheet'),
            'currencyLabel' => (string) ($decoded['currencyLabel'] ?? 'INR'),
            'totalColumnId' => (string) ($decoded['totalColumnId'] ?? data_get($columns, '0.id', '')),
            'columns' => $columns,
            'rows' => $rows,
        ];
    }

    private function parseEstimateImportFile(\Illuminate\Http\UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());

        $rows = match ($extension) {
            'csv', 'txt' => $this->readEstimateCsvRows($file->getRealPath()),
            'xlsx' => $this->readEstimateXlsxRows($file->getRealPath()),
            default => abort(422, 'Unsupported file format. Please upload an XLSX or CSV file.'),
        };

        return $this->buildImportedEstimateState($rows, pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
    }

    private function readEstimateCsvRows(string $path): array
    {
        $handle = fopen($path, 'rb');
        abort_unless($handle !== false, 422, 'Unable to read the uploaded CSV file.');

        $rows = [];

        while (($row = fgetcsv($handle)) !== false) {
            $rows[] = array_map(
                static fn ($cell) => is_string($cell) ? trim($cell) : (string) $cell,
                $row
            );
        }

        fclose($handle);

        return $rows;
    }

    private function readEstimateXlsxRows(string $path): array
    {
        abort_unless(class_exists(\ZipArchive::class), 422, 'XLSX import is not supported on this server.');

        $zip = new \ZipArchive();
        abort_unless($zip->open($path) === true, 422, 'Unable to open the uploaded XLSX file.');

        try {
            $sharedStrings = $this->readEstimateSharedStrings($zip);
            $sheetPath = $this->resolveEstimateWorksheetPath($zip);
            $sheetXml = $zip->getFromName($sheetPath);

            abort_unless(is_string($sheetXml) && $sheetXml !== '', 422, 'Unable to read worksheet data from the XLSX file.');

            $sheet = simplexml_load_string($sheetXml);
            abort_unless($sheet !== false, 422, 'Worksheet data could not be parsed.');

            $namespaces = $sheet->getNamespaces(true);
            if (isset($namespaces[''])) {
                $sheet->registerXPathNamespace('main', $namespaces['']);
            }

            $rows = [];

            foreach ($sheet->xpath('//main:sheetData/main:row') ?: [] as $rowNode) {
                $row = [];

                foreach ($rowNode->c as $cell) {
                    $reference = (string) ($cell['r'] ?? '');
                    $columnIndex = $this->xlsxColumnIndexFromReference($reference);
                    $row[$columnIndex] = $this->extractXlsxCellValue($cell, $sharedStrings);
                }

                if ($row !== []) {
                    ksort($row);
                    $maxIndex = max(array_keys($row));
                    $normalizedRow = [];

                    for ($index = 0; $index <= $maxIndex; $index++) {
                        $normalizedRow[] = $row[$index] ?? '';
                    }

                    $rows[] = $normalizedRow;
                }
            }

            return $rows;
        } finally {
            $zip->close();
        }
    }

    private function readEstimateSharedStrings(\ZipArchive $zip): array
    {
        $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');

        if (! is_string($sharedStringsXml) || $sharedStringsXml === '') {
            return [];
        }

        $xml = simplexml_load_string($sharedStringsXml);
        if ($xml === false) {
            return [];
        }

        $namespaces = $xml->getNamespaces(true);
        if (isset($namespaces[''])) {
            $xml->registerXPathNamespace('main', $namespaces['']);
        }

        $strings = [];

        foreach ($xml->xpath('//main:si') ?: [] as $item) {
            $text = '';

            if (isset($item->t)) {
                $text = (string) $item->t;
            } else {
                foreach ($item->xpath('./main:r') ?: [] as $run) {
                    $text .= (string) ($run->t ?? '');
                }
            }

            $strings[] = trim($text);
        }

        return $strings;
    }

    private function resolveEstimateWorksheetPath(\ZipArchive $zip): string
    {
        $workbookXml = $zip->getFromName('xl/workbook.xml');
        abort_unless(is_string($workbookXml) && $workbookXml !== '', 422, 'Workbook definition not found in the XLSX file.');

        $workbook = simplexml_load_string($workbookXml);
        abort_unless($workbook !== false, 422, 'Workbook definition could not be parsed.');

        $workbook->registerXPathNamespace('main', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $workbook->registerXPathNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');

        $firstSheet = $workbook->xpath('//main:sheets/main:sheet[1]');
        abort_unless(is_array($firstSheet) && isset($firstSheet[0]), 422, 'No worksheet was found in the XLSX file.');

        $relationshipId = (string) ($firstSheet[0]->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'] ?? '');
        abort_unless($relationshipId !== '', 422, 'Worksheet relationship could not be resolved.');

        $relsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');
        abort_unless(is_string($relsXml) && $relsXml !== '', 422, 'Workbook relationships were not found.');

        $rels = simplexml_load_string($relsXml);
        abort_unless($rels !== false, 422, 'Workbook relationships could not be parsed.');

        $namespaces = $rels->getNamespaces(true);
        if (isset($namespaces[''])) {
            $rels->registerXPathNamespace('rel', $namespaces['']);
        }

        foreach ($rels->xpath('//rel:Relationship') ?: [] as $relationship) {
            if ((string) ($relationship['Id'] ?? '') === $relationshipId) {
                $target = (string) ($relationship['Target'] ?? '');
                abort_unless($target !== '', 422, 'Worksheet target could not be resolved.');

                return str_starts_with($target, 'xl/')
                    ? $target
                    : 'xl/' . ltrim($target, '/');
            }
        }

        abort(422, 'Worksheet relationship was not found in the XLSX file.');
    }

    private function extractXlsxCellValue(\SimpleXMLElement $cell, array $sharedStrings): string
    {
        $type = (string) ($cell['t'] ?? '');

        if ($type === 'inlineStr') {
            return trim((string) ($cell->is->t ?? ''));
        }

        $value = isset($cell->v) ? (string) $cell->v : '';

        if ($type === 's') {
            $index = (int) $value;

            return trim((string) ($sharedStrings[$index] ?? ''));
        }

        return trim($value);
    }

    private function xlsxColumnIndexFromReference(string $reference): int
    {
        preg_match('/[A-Z]+/i', $reference, $matches);
        $letters = strtoupper($matches[0] ?? 'A');
        $index = 0;

        foreach (str_split($letters) as $letter) {
            $index = ($index * 26) + (ord($letter) - 64);
        }

        return max(0, $index - 1);
    }

    private function buildImportedEstimateState(array $rows, string $fallbackSheetName): array
    {
        $sanitizedRows = collect($rows)
            ->map(function ($row) {
                return collect($row)
                    ->map(fn ($cell) => trim((string) $cell))
                    ->all();
            })
            ->filter(function ($row) {
                return collect($row)->contains(fn ($cell) => $cell !== '');
            })
            ->values();

        abort_unless($sanitizedRows->isNotEmpty(), 422, 'Imported sheet is empty.');

        $headers = collect($sanitizedRows->shift() ?? [])->values();
        abort_unless($headers->isNotEmpty(), 422, 'The imported file needs at least one header row.');

        $columns = [];
        $usedColumnIds = [];

        foreach ($headers as $index => $header) {
            $label = trim((string) $header);
            $label = $label !== '' ? $label : 'Column '.($index + 1);
            $baseId = Str::slug($label, '_');
            $columnId = $baseId !== '' ? $baseId : 'column_'.($index + 1);

            while (in_array($columnId, $usedColumnIds, true)) {
                $columnId .= '_'.($index + 1);
            }

            $usedColumnIds[] = $columnId;
            $columns[] = [
                'id' => $columnId,
                'label' => $label,
            ];
        }

        $importedRows = $sanitizedRows
            ->map(function ($row, $rowIndex) use ($columns) {
                $cells = [];

                foreach ($columns as $columnIndex => $column) {
                    $cells[$column['id']] = trim((string) ($row[$columnIndex] ?? ''));
                }

                return [
                    'id' => 'row_import_'.($rowIndex + 1).'_'.Str::random(6),
                    'cells' => $cells,
                ];
            })
            ->filter(function ($row) {
                return collect($row['cells'])->contains(fn ($cell) => $cell !== '');
            })
            ->values()
            ->all();

        abort_unless(count($importedRows) > 0, 422, 'The imported file does not contain any estimate rows.');

        $detectedTotalColumn = collect($columns)
            ->first(function ($column) {
                $label = strtolower((string) $column['label']);

                return str_contains($label, 'amount')
                    || str_contains($label, 'total')
                    || str_contains($label, 'final')
                    || str_contains($label, 'grand total');
            });

        return [
            'sheetName' => Str::title(str_replace(['-', '_'], ' ', $fallbackSheetName)) ?: 'Estimate Sheet',
            'currencyLabel' => 'INR',
            'totalColumnId' => $detectedTotalColumn['id'] ?? ($columns[0]['id'] ?? ''),
            'columns' => $columns,
            'rows' => $importedRows,
        ];
    }

    private function buildEstimatePdf(Project $project, ProjectEstimate $estimate): string
    {
        $state = $estimate->data ?? [];
        $columns = collect($state['columns'] ?? [])->values();
        $rows = collect($state['rows'] ?? [])->values();
        $totalColumnId = $estimate->total_column_id ?: data_get($state, 'totalColumnId');
        $currencyLabel = $estimate->currency_label ?: data_get($state, 'currencyLabel', 'INR');
        $sheetName = $estimate->sheet_name ?: data_get($state, 'sheetName', 'Estimate Sheet');

        $total = $rows->reduce(function (float $sum, array $row) use ($totalColumnId) {
            return $sum + $this->estimateNumber(data_get($row, 'cells.'.$totalColumnId));
        }, 0.0);
        $pageWidth = 842.0;
        $pageHeight = 595.0;
        $left = 32.0;
        $right = 32.0;
        $top = 36.0;
        $bottom = 32.0;
        $tableWidth = $pageWidth - $left - $right;
        $rowHeight = 22.0;
        $headerHeight = 26.0;
        $detailsHeight = 62.0;
        $summaryHeight = 34.0;

        $columnCount = max($columns->count(), 1);
        $indexWidth = 34.0;
        $usableTableWidth = $tableWidth - $indexWidth;
        $columnWidth = $usableTableWidth / $columnCount;

        $pages = [];
        $stream = '';
        $cursorY = $pageHeight - $top;

        $addNewPage = function () use (&$pages, &$stream, &$cursorY, $pageHeight, $top): void {
            if ($stream !== '') {
                $pages[] = $stream;
            }

            $stream = '';
            $cursorY = $pageHeight - $top;
        };

        $drawPageHeader = function () use (
            &$stream,
            &$cursorY,
            $left,
            $tableWidth,
            $detailsHeight,
            $sheetName,
            $project,
            $estimate,
            $pageHeight
        ): void {
            $boxTop = $cursorY;
            $boxBottom = $boxTop - $detailsHeight;

            $stream .= $this->pdfFillRect($left, $boxBottom, $tableWidth, $detailsHeight, [0.91, 0.96, 0.98]);
            $stream .= $this->pdfStrokeRect($left, $boxBottom, $tableWidth, $detailsHeight, [0.73, 0.84, 0.88], 0.8);
            $stream .= $this->pdfText($sheetName, $left + 12, $boxTop - 22, 16, 'F2', [0.08, 0.24, 0.27]);
            $stream .= $this->pdfText('Project: ' . $project->name, $left + 12, $boxTop - 40, 10, 'F1', [0.17, 0.33, 0.37]);
            $stream .= $this->pdfText('Client: ' . ($project->client->name ?? 'Not assigned'), $left + 250, $boxTop - 40, 10, 'F1', [0.17, 0.33, 0.37]);
            $stream .= $this->pdfText('Generated: ' . now()->format('d M Y h:i A'), $left + 12, $boxTop - 55, 9, 'F1', [0.27, 0.41, 0.45]);
            $stream .= $this->pdfText('Saved Estimate ID: ' . $estimate->id, $left + 250, $boxTop - 55, 9, 'F1', [0.27, 0.41, 0.45]);

            $cursorY = $boxBottom - 16;
        };

        $drawTableHeader = function () use (
            &$stream,
            &$cursorY,
            $left,
            $indexWidth,
            $columnWidth,
            $columns,
            $tableWidth,
            $headerHeight
        ): void {
            $y = $cursorY - $headerHeight;

            $stream .= $this->pdfFillRect($left, $y, $tableWidth, $headerHeight, [0.84, 0.92, 0.95]);
            $stream .= $this->pdfStrokeRect($left, $y, $tableWidth, $headerHeight, [0.73, 0.84, 0.88], 0.8);
            $stream .= $this->pdfText('#', $left + 12, $y + 8, 9, 'F2', [0.08, 0.24, 0.27]);

            $x = $left + $indexWidth;

            foreach ($columns as $column) {
                $stream .= $this->pdfStrokeRect($x, $y, $columnWidth, $headerHeight, [0.73, 0.84, 0.88], 0.6);
                $stream .= $this->pdfText(
                    $this->pdfCellText((string) ($column['label'] ?? 'Column'), $this->pdfTextLimit($columnWidth)),
                    $x + 6,
                    $y + 8,
                    9,
                    'F2',
                    [0.08, 0.24, 0.27]
                );
                $x += $columnWidth;
            }

            $cursorY = $y;
        };

        $drawRow = function (int $rowNumber, array $row, bool $shade) use (
            &$stream,
            &$cursorY,
            $left,
            $indexWidth,
            $columnWidth,
            $columns,
            $tableWidth,
            $rowHeight
        ): void {
            $y = $cursorY - $rowHeight;
            $fill = $shade ? [0.97, 0.99, 0.99] : [1, 1, 1];

            $stream .= $this->pdfFillRect($left, $y, $tableWidth, $rowHeight, $fill);
            $stream .= $this->pdfStrokeRect($left, $y, $tableWidth, $rowHeight, [0.85, 0.9, 0.92], 0.5);
            $stream .= $this->pdfText((string) $rowNumber, $left + 10, $y + 7, 9, 'F1', [0.2, 0.32, 0.36]);

            $x = $left + $indexWidth;

            foreach ($columns as $column) {
                $stream .= $this->pdfStrokeRect($x, $y, $columnWidth, $rowHeight, [0.85, 0.9, 0.92], 0.5);
                $stream .= $this->pdfText(
                    $this->pdfCellText((string) data_get($row, 'cells.' . $column['id'], ''), $this->pdfTextLimit($columnWidth)),
                    $x + 6,
                    $y + 7,
                    8,
                    'F1',
                    [0.16, 0.29, 0.33]
                );
                $x += $columnWidth;
            }

            $cursorY = $y;
        };

        $addNewPage();
        $drawPageHeader();
        $drawTableHeader();

        foreach ($rows as $index => $row) {
            if (($cursorY - $rowHeight) < ($bottom + $summaryHeight + 12)) {
                $addNewPage();
                $drawPageHeader();
                $drawTableHeader();
            }

            $drawRow($index + 1, $row, $index % 2 === 0);
        }

        if (($cursorY - $summaryHeight) < $bottom) {
            $addNewPage();
            $drawPageHeader();
            $drawTableHeader();
        }

        $summaryY = $cursorY - $summaryHeight;
        $stream .= $this->pdfFillRect($left, $summaryY, $tableWidth, $summaryHeight, [0.12, 0.37, 0.44]);
        $stream .= $this->pdfText('Final Amount', $left + 12, $summaryY + 12, 10, 'F2', [1, 1, 1]);
        $stream .= $this->pdfText($currencyLabel . ' ' . number_format($total, 2), $pageWidth - $right - 170, $summaryY + 10, 12, 'F2', [1, 1, 1]);

        if ($stream !== '') {
            $pages[] = $stream;
        }

        return $this->simplePdfDocument($pages, $pageWidth, $pageHeight);
    }

    private function simplePdfDocument(array $pages, float $pageWidth, float $pageHeight): string
    {
        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '',
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>',
        ];

        $pageIds = [];
        $nextId = 5;

        foreach ($pages as $pageStream) {
            $pageId = $nextId++;
            $contentId = $nextId++;
            $pageIds[] = $pageId;

            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {$pageWidth} {$pageHeight}] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents {$contentId} 0 R >>";
            $objects[$contentId] = "<< /Length " . strlen($pageStream) . " >>\nstream\n{$pageStream}\nendstream";
        }

        $kids = implode(' ', array_map(fn ($pageId) => "{$pageId} 0 R", $pageIds));
        $objects[2] = "<< /Type /Pages /Count " . count($pageIds) . " /Kids [ {$kids} ] >>";

        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $id => $content) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$content}\nendobj\n";
        }

        $xrefPosition = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";

        foreach (array_keys($objects) as $id) {
            $pdf .= str_pad((string) $offsets[$id], 10, '0', STR_PAD_LEFT) . " 00000 n \n";
        }

        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefPosition}\n%%EOF";

        return $pdf;
    }

    private function escapePdfText(string $value): string
    {
        $value = preg_replace('/[^\x20-\x7E]/', '?', $value) ?? '';
        $value = str_replace('\\', '\\\\', $value);
        $value = str_replace('(', '\(', $value);

        return str_replace(')', '\)', $value);
    }

    private function pdfCellText(string $value, int $limit): string
    {
        $clean = trim(preg_replace('/\s+/', ' ', $value) ?? '');

        if ($clean === '') {
            return '-';
        }

        return strlen($clean) > $limit
            ? substr($clean, 0, $limit - 3) . '...'
            : $clean;
    }

    private function pdfText(string $text, float $x, float $y, float $size, string $font, array $color): string
    {
        [$r, $g, $b] = $color;

        return sprintf(
            "BT /%s %.2F Tf %.3F %.3F %.3F rg 1 0 0 1 %.2F %.2F Tm (%s) Tj ET\n",
            $font,
            $size,
            $r,
            $g,
            $b,
            $x,
            $y,
            $this->escapePdfText($text)
        );
    }

    private function pdfFillRect(float $x, float $y, float $width, float $height, array $color): string
    {
        [$r, $g, $b] = $color;

        return sprintf("%.3F %.3F %.3F rg %.2F %.2F %.2F %.2F re f\n", $r, $g, $b, $x, $y, $width, $height);
    }

    private function pdfStrokeRect(float $x, float $y, float $width, float $height, array $color, float $lineWidth): string
    {
        [$r, $g, $b] = $color;

        return sprintf("%.2F w %.3F %.3F %.3F RG %.2F %.2F %.2F %.2F re S\n", $lineWidth, $r, $g, $b, $x, $y, $width, $height);
    }

    private function pdfTextLimit(float $columnWidth): int
    {
        return max(8, (int) floor(($columnWidth - 12) / 4.8));
    }

    private function estimateNumber(mixed $value): float
    {
        if (! is_string($value) && ! is_numeric($value)) {
            return 0;
        }

        $parsed = (float) preg_replace('/[^0-9.\-]/', '', (string) $value);

        return is_finite($parsed) ? $parsed : 0.0;
    }
}
