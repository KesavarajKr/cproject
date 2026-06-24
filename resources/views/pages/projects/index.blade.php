@extends('layouts.dashboard')

@section('content')
    @php
        $projectCollection = $projects->getCollection();
        $totalProjects = $projects->total();
        $inProgressProjects = $projectCollection->filter(fn ($project) => str_contains(strtolower((string) $project->status), 'progress'))->count();
        $completedProjects = $projectCollection->filter(fn ($project) => strtolower((string) $project->status) === 'completed')->count();
        $linkedClients = $projectCollection->pluck('client_id')->filter()->unique()->count();
    @endphp

    <style>
        .projects-index-page {
            display: grid;
            gap: 24px;
            padding: 26px;
        }

        .projects-index-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
        }

        .projects-index-title {
            margin: 0;
            color: #0f172a;
            font-size: 1.9rem;
            font-weight: 500;
            letter-spacing: -0.03em;
        }

        .projects-index-copy p {
            margin: 10px 0 0;
            color: #64748b;
            line-height: 1.7;
        }

        .projects-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .projects-summary-card {
            display: grid;
            gap: 14px;
            padding: 18px;
            border: 1px solid #dbe3ee;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.05);
        }

        .projects-summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .projects-summary-label {
            color: #334155;
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .projects-summary-code {
            color: #0f172a;
            font-size: 0.9rem;
            font-weight: 700;
        }

        .projects-summary-card strong {
            color: #0f172a;
            font-size: 1.9rem;
            font-weight: 600;
        }

        .projects-summary-note {
            color: #64748b;
            font-size: 0.84rem;
        }

        .projects-summary-note.positive {
            color: #16a34a;
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .project-card {
            display: grid;
            gap: 0;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #dbe3ee;
            background: #ffffff;
            box-shadow: 0 18px 38px rgba(15, 23, 42, 0.08);
            text-decoration: none;
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        }

        .project-card:hover {
            transform: translateY(-4px);
            border-color: #c7d2fe;
            box-shadow: 0 26px 44px rgba(15, 23, 42, 0.12);
        }

        .project-card-media {
            position: relative;
            min-height: 170px;
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 28%, #fde68a 100%);
            overflow: hidden;
        }

        .project-card-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .project-card-media::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.05) 0%, rgba(15, 23, 42, 0.36) 100%);
            pointer-events: none;
        }

        .project-card-media.is-default::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.02) 0%, rgba(15, 23, 42, 0.18) 100%);
            pointer-events: none;
        }

        .project-card-default-illustration {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            display: block;
        }

        .project-card-topline {
            position: absolute;
            top: 14px;
            left: 14px;
            right: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            z-index: 2;
        }

        .project-card-code,
        .project-card-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 28px;
            padding: 0 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 900;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        .project-card-code {
            background: rgba(15, 23, 42, 0.82);
            color: #f8fafc;
        }

        .project-card-status {
            background: rgba(255, 255, 255, 0.94);
            color: #0f172a;
        }

        .project-card-status.is-progress {
            background: #f97316;
            color: #ffffff;
        }

        .project-card-status.is-critical {
            background: #dc2626;
            color: #ffffff;
        }

        .project-card-status.is-stable {
            background: rgba(100, 116, 139, 0.9);
            color: #ffffff;
        }

        .project-card-body {
            display: grid;
            gap: 16px;
            padding: 18px 18px 20px;
        }

        .project-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
        }

        .project-card-header h4 {
            margin: 0;
            color: #0f172a;
            font-size: 1.28rem;
            font-weight: 500;
            line-height: 1.3;
        }

        .project-card-menu {
            color: #64748b;
            font-size: 1.1rem;
            line-height: 1;
        }

        .project-card-location {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #475569;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .project-card-location svg {
            width: 14px;
            height: 14px;
            flex: 0 0 auto;
        }

        .project-card-progress {
            display: grid;
            gap: 8px;
        }

        .project-card-progress-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: #334155;
            font-size: 0.86rem;
            font-weight: 800;
        }

        .project-card-progress-bar {
            width: 100%;
            height: 6px;
            border-radius: 999px;
            background: #e5e7eb;
            overflow: hidden;
        }

        .project-card-progress-bar span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #b45309, #f97316);
        }

        .project-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-top: 1px solid #e5e7eb;
            padding-top: 14px;
        }

        .project-card-person {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .project-card-person-badge {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #0f172a;
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 800;
            flex: 0 0 auto;
        }

        .project-card-person strong,
        .project-card-deadline strong {
            display: block;
            color: #0f172a;
            font-size: 0.86rem;
        }

        .project-card-person span,
        .project-card-deadline span {
            display: block;
            margin-top: 3px;
            color: #64748b;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .project-card-deadline {
            text-align: right;
        }

        .project-empty {
            padding: 24px;
            border-radius: 14px;
            border: 1px dashed #cbd5e1;
            background: #ffffff;
            color: #64748b;
        }

        .project-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            color: #64748b;
            font-size: 0.86rem;
            flex-wrap: wrap;
        }

        .project-pagination-links {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .project-page-link,
        .project-page-current {
            min-width: 34px;
            height: 34px;
            padding: 0 12px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .project-page-link {
            border: 1px solid #dbe3ee;
            background: #ffffff;
            color: #334155;
        }

        .project-page-current {
            background: #0f172a;
            color: #ffffff;
        }

        @media (max-width: 1100px) {
            .projects-summary-grid,
            .projects-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .projects-index-page {
                padding: 18px;
            }

            .projects-summary-grid,
            .projects-grid {
                grid-template-columns: 1fr;
            }

            .project-card-media {
                min-height: 200px;
            }
        }
    </style>

    <div class="projects-index-page">
        <div class="projects-index-head">
            <div class="projects-index-copy">
                <h3 class="projects-index-title">Projects</h3>
                <p>All projects linked to your current workspace are shown here as cards for quick access.</p>
            </div>
        </div>

        <section class="projects-summary-grid">
            <article class="projects-summary-card">
                <div class="projects-summary-top">
                    <span class="projects-summary-label">Total Projects</span>
                    <span class="projects-summary-code">TP</span>
                </div>
                <strong>{{ $totalProjects }}</strong>
                <span class="projects-summary-note positive">All assigned project records</span>
            </article>
            <article class="projects-summary-card">
                <div class="projects-summary-top">
                    <span class="projects-summary-label">In Progress</span>
                    <span class="projects-summary-code">IP</span>
                </div>
                <strong>{{ $inProgressProjects }}</strong>
                <span class="projects-summary-note">Currently active execution work</span>
            </article>
            <article class="projects-summary-card">
                <div class="projects-summary-top">
                    <span class="projects-summary-label">Completed</span>
                    <span class="projects-summary-code">CP</span>
                </div>
                <strong>{{ $completedProjects }}</strong>
                <span class="projects-summary-note positive">Closed and delivered projects</span>
            </article>
            <article class="projects-summary-card">
                <div class="projects-summary-top">
                    <span class="projects-summary-label">Linked Clients</span>
                    <span class="projects-summary-code">LC</span>
                </div>
                <strong>{{ $linkedClients }}</strong>
                <span class="projects-summary-note">Client accounts in this page</span>
            </article>
        </section>

        @if ($projects->count())
            <div class="projects-grid">
                @foreach ($projects as $index => $project)
                    @php
                        $coverImage = $project->completedImages->first();
                        $progress = match (strtolower((string) $project->status)) {
                            'completed' => 100,
                            'in progress' => 64,
                            'planning' => 18,
                            'on hold' => 35,
                            'critical' => 28,
                            'stable' => 92,
                            default => $project->end_date && now()->greaterThanOrEqualTo($project->end_date) ? 96 : 42,
                        };
                        $statusClass = match (strtolower((string) $project->status)) {
                            'in progress' => 'is-progress',
                            'critical' => 'is-critical',
                            'stable', 'completed' => 'is-stable',
                            default => 'is-progress',
                        };
                        $personName = auth()->user()->isClient() ? ($project->client?->name ?: 'Client') : ($project->engineer?->name ?: 'Project Team');
                        $personRole = auth()->user()->isClient() ? 'Client Account' : ($project->engineer ? 'Lead Engineer' : 'Project Team');
                        $personInitials = collect(explode(' ', trim($personName)))
                            ->filter()
                            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                            ->take(2)
                            ->implode('');
                        $location = collect([$project->city, $project->state])
                            ->filter()
                            ->implode(', ');
                        $deadline = $project->end_date?->format('M d, Y') ?: 'TBD';
                        $projectCode = $project->project_code ?: 'PR-'.str_pad((string) $project->id, 3, '0', STR_PAD_LEFT);
                        $defaultGradient = match ($index % 3) {
                            1 => 'linear-gradient(135deg, #fde68a 0%, #fdba74 34%, #cbd5e1 100%)',
                            2 => 'linear-gradient(135deg, #bfdbfe 0%, #93c5fd 28%, #f5d0fe 100%)',
                            default => 'linear-gradient(135deg, #dbeafe 0%, #c7d2fe 30%, #fde68a 100%)',
                        };
                    @endphp
                    <a href="{{ route('dashboard.projects.show', $project) }}" class="project-card">
                        <div class="project-card-media {{ $coverImage ? '' : 'is-default' }}" @if (! $coverImage) style="background: {{ $defaultGradient }};" @endif>
                            @if ($coverImage)
                                <img src="{{ route('dashboard.projects.completed-images.file', [$project, $coverImage]) }}" alt="{{ $project->name }} cover image">
                            @else
                                <svg class="project-card-default-illustration" viewBox="0 0 420 220" fill="none" aria-hidden="true">
                                    <rect width="420" height="220" fill="url(#bg-{{ $project->id }})"/>
                                    <circle cx="337" cy="54" r="24" fill="white" fill-opacity="0.38"/>
                                    <path d="M48 170h72v-54H98v-28H70v82Z" fill="#0F172A" fill-opacity="0.86"/>
                                    <path d="M128 170h92v-74h-22v-26h-28v26h-18v-22h-24v96Z" fill="#1E293B" fill-opacity="0.9"/>
                                    <path d="M228 170h66v-48h-18v-22h-30v70h-18Z" fill="#334155" fill-opacity="0.9"/>
                                    <path d="M300 170h72v-92h-20v-24h-26v24h-26v92Z" fill="#475569" fill-opacity="0.92"/>
                                    <path d="M182 56h70l-18 14h-70l18-14Z" fill="#F59E0B"/>
                                    <path d="M214 62h6v86h-6V62Z" fill="#F59E0B"/>
                                    <path d="M140 148h188" stroke="white" stroke-opacity="0.38" stroke-width="6" stroke-linecap="round"/>
                                    <path d="M0 170h420v50H0v-50Z" fill="white" fill-opacity="0.28"/>
                                    <path d="M0 182h420" stroke="white" stroke-opacity="0.26" stroke-width="2"/>
                                    <defs>
                                        <linearGradient id="bg-{{ $project->id }}" x1="42" y1="14" x2="364" y2="220" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#DCEBFF"/>
                                            <stop offset="0.46" stop-color="#A7C9FF"/>
                                            <stop offset="1" stop-color="#FDE0A8"/>
                                        </linearGradient>
                                    </defs>
                                </svg>
                            @endif

                            <div class="project-card-topline">
                                <span class="project-card-code">{{ $projectCode }}</span>
                                <span class="project-card-status {{ $statusClass }}">{{ $project->status ?: 'Active' }}</span>
                            </div>
                        </div>

                        <div class="project-card-body">
                            <div class="project-card-header">
                                <div>
                                    <h4>{{ $project->name }}</h4>
                                </div>
                                <span class="project-card-menu">&#8942;</span>
                            </div>

                            <div class="project-card-location">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 21s6-5.4 6-11a6 6 0 1 0-12 0c0 5.6 6 11 6 11Z" stroke="currentColor" stroke-width="1.8"/>
                                    <circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.8"/>
                                </svg>
                                <span>{{ $location ?: ($project->location ?: 'Location not updated') }}</span>
                            </div>

                            <div class="project-card-progress">
                                <div class="project-card-progress-top">
                                    <span>Completion</span>
                                    <span>{{ $progress }}%</span>
                                </div>
                                <div class="project-card-progress-bar">
                                    <span style="width: {{ $progress }}%;"></span>
                                </div>
                            </div>

                            <div class="project-card-footer">
                                <div class="project-card-person">
                                    <span class="project-card-person-badge">{{ $personInitials ?: 'PT' }}</span>
                                    <div>
                                        <strong>{{ $personName }}</strong>
                                        <span>{{ $personRole }}</span>
                                    </div>
                                </div>

                                <div class="project-card-deadline">
                                    <strong>{{ $deadline }}</strong>
                                    <span>Deadline</span>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="project-empty">No projects are available in this workspace yet.</div>
        @endif

        @if ($projects->hasPages())
            <div class="project-pagination">
                <div>Showing {{ $projects->firstItem() }} to {{ $projects->lastItem() }} of {{ $projects->total() }} projects</div>

                <div class="project-pagination-links">
                    @if ($projects->onFirstPage())
                        <span class="project-page-link">Prev</span>
                    @else
                        <a href="{{ $projects->previousPageUrl() }}" class="project-page-link">Prev</a>
                    @endif

                    @foreach ($projects->getUrlRange(1, $projects->lastPage()) as $page => $url)
                        @if ($page === $projects->currentPage())
                            <span class="project-page-current">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="project-page-link">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($projects->hasMorePages())
                        <a href="{{ $projects->nextPageUrl() }}" class="project-page-link">Next</a>
                    @else
                        <span class="project-page-link">Next</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection
