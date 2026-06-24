@extends('layouts.dashboard')

@section('content')
    <style>
        body {
            position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: 0;
            background-image: url('{{ asset('images/construction_bg.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.12;
            pointer-events: none;
        }

        .dashboard-shell {
            position: relative;
            z-index: 1;
        }

        .client-projects-page {
            display: grid;
            gap: 24px;
            padding: 26px;
        }

        .client-projects-hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 8px 2px 0;
        }

        .client-projects-title {
            margin: 0;
            color: #0f172a;
            font-size: 1.9rem;
            font-weight: 500;
            letter-spacing: -0.03em;
        }

        .client-projects-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .client-projects-back,
        .client-projects-create {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 16px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.84rem;
            font-weight: 800;
            border: 1px solid #d7dee8;
        }

        .client-projects-back {
            background: #ffffff;
            color: #334155;
        }

        .client-projects-create {
            background: #b45309;
            color: #ffffff;
            border-color: #b45309;
            box-shadow: 0 12px 24px rgba(180, 83, 9, 0.2);
        }

        .client-projects-grid {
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
            padding-top: 2px;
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
            width: 34px;
            height: 34px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f172a, #475569);
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 900;
            flex: 0 0 auto;
        }

        .project-card-person strong,
        .project-card-deadline strong {
            display: block;
            color: #0f172a;
            font-size: 0.84rem;
            font-weight: 800;
            line-height: 1.3;
        }

        .project-card-person span,
        .project-card-deadline span {
            display: block;
            margin-top: 2px;
            color: #64748b;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .project-card-deadline {
            text-align: right;
            flex: 0 0 auto;
        }

        .project-empty {
            padding: 36px 24px;
            border-radius: 24px;
            border: 1px dashed #cbd5e1;
            background: #ffffff;
            text-align: center;
            color: #64748b;
            box-shadow: 0 18px 34px rgba(15, 23, 42, 0.06);
        }

        .project-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 0 2px;
        }

        .project-pagination > div:first-child {
            color: #475569;
            font-size: 0.88rem;
            font-weight: 600;
        }

        .project-pagination-links {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .project-page-link,
        .project-page-current {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 800;
            font-size: 0.84rem;
            border: 1px solid #d7dee8;
        }

        .project-page-link {
            background: #ffffff;
            color: #475569;
        }

        .project-page-current {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }

        @media (max-width: 1100px) {
            .client-projects-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 820px) {
            .client-projects-hero,
            .project-pagination {
                flex-direction: column;
                align-items: flex-start;
            }

            .client-projects-actions {
                justify-content: flex-start;
            }
        }

        @media (max-width: 720px) {
            .client-projects-page {
                padding: 18px;
            }

            .client-projects-grid {
                grid-template-columns: 1fr;
            }

            .project-card-media {
                min-height: 200px;
            }
        }
    </style>

    <div class="client-projects-page">
        <div class="client-projects-hero">
            <h3 class="client-projects-title">{{ $client->name }}</h3>

            <div class="client-projects-actions">
                <a href="{{ route('dashboard.clients') }}" class="client-projects-back">Back to Clients</a>
                <a href="{{ route('dashboard.projects.create', $client) }}" class="client-projects-create">New Project</a>
            </div>
        </div>

        @if ($projects->count())
            <div class="client-projects-grid">
                @foreach ($projects as $index => $project)
                    @php
                        $coverImage = 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D';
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
                        $engineerName = $project->engineer?->name ?: 'Project Team';
                        $engineerInitials = collect(explode(' ', trim($engineerName)))
                            ->filter()
                            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                            ->take(2)
                            ->implode('');
                        $location = collect([$project->city, $project->state])
                            ->filter()
                            ->implode(', ');
                        $deadline = $project->end_date?->format('M d, Y') ?: 'TBD';
                        $projectCode = $project->project_code ?: 'CP-'.str_pad((string) $project->id, 3, '0', STR_PAD_LEFT);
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
                                    <span class="project-card-person-badge">{{ $engineerInitials ?: 'PT' }}</span>
                                    <div>
                                        <strong>{{ $engineerName }}</strong>
                                        <span>{{ $project->engineer ? 'Lead Engineer' : 'Project Team' }}</span>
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
            <div class="project-empty">No projects are available for this client yet.</div>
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
