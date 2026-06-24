@extends('layouts.dashboard')

@section('content')
    @php
        $sectionRoutes = [
            'Drawings' => route('dashboard.projects.drawings', $project),
            'Estimates' => route('dashboard.projects.estimates', $project),
            'Completed Images' => route('dashboard.projects.completed-images', $project),
            'Payment History' => route('dashboard.projects.payments', $project),
            'Documents' => route('dashboard.projects.documents', $project),
            'Expenses' => route('dashboard.projects.expenses', $project),
            'Materials' => route('dashboard.projects.materials', $project),
        ];
        $sectionIcons = [
            'Drawings' => 'drawings',
            'Estimates' => 'estimates',
            'Completed Images' => 'images',
            'Payment History' => 'payments',
            'Documents' => 'documents',
            'Expenses' => 'expenses',
            'Materials' => 'materials',
        ];
    @endphp

    <style>
        .project-show-page {
            display: grid;
            gap: 24px;
            padding: 26px;
        }

        .project-show-hero {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            padding: 4px 2px 0;
        }

        .project-show-breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #6b7280;
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .project-show-breadcrumb span:last-child {
            color: #0f172a;
        }

        .project-show-head-copy {
            display: grid;
            gap: 12px;
        }

        .project-show-head-copy h3 {
            margin: 0;
            color: #0f172a;
            font-size: 2rem;
            font-weight: 500;
            letter-spacing: -0.03em;
        }

        .project-show-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .project-show-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 16px;
            border-radius: 10px;
            border: 1px solid #d7dee8;
            background: #ffffff;
            color: #334155;
            text-decoration: none;
            font-size: 0.84rem;
            font-weight: 800;
        }

        .project-sections {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }

        .project-section-card {
            position: relative;
            overflow: hidden;
            border-radius: 14px;
            border: 1px solid #d7dee8;
            background: #ffffff;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.05);
            display: grid;
            gap: 0;
            padding: 0;
            text-decoration: none;
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        }

        .project-section-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.08), transparent 58%);
            pointer-events: none;
        }

        .project-section-card:hover {
            transform: translateY(-3px);
            border-color: #bfc9d8;
            box-shadow: 0 16px 30px rgba(15, 23, 42, 0.08);
        }

        .project-section-preview {
            position: relative;
            min-height: 180px;
            padding: 20px;
            background: #e2e8f0;
            border-bottom: 1px solid #e5eaf1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .project-section-preview::after {
            content: '';
            position: absolute;
            inset: 12px;
            border: 1px dashed #cfd8e3;
            border-radius: 10px;
            pointer-events: none;
        }

        .project-section-doc {
            position: absolute;
            inset: 14px 14px auto auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 20px;
            padding: 0 6px;
            border-radius: 6px;
            background: #111827;
            color: #ffffff;
            font-size: 0.58rem;
            font-weight: 900;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .project-section-card.module-drawings .project-section-preview {
            background: #dbeafe;
        }

        .project-section-card.module-estimates .project-section-preview {
            background: #fde68a;
        }

        .project-section-card.module-images .project-section-preview {
            background: #fecdd3;
        }

        .project-section-card.module-payments .project-section-preview {
            background: #bfdbfe;
        }

        .project-section-card.module-documents .project-section-preview {
            background: #ddd6fe;
        }

        .project-section-card.module-expenses .project-section-preview {
            background: #bbf7d0;
        }

        .project-section-card.module-materials .project-section-preview {
            background: #fed7aa;
        }

        .project-section-icon {
            width: 96px;
            height: 96px;
            border-radius: 24px;
            color: #64748b;
            border: 1px solid #dbe3ee;
            background: #ffffff;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
        }

        .project-section-icon svg {
            width: 48px;
            height: 48px;
        }

        .project-section-body {
            display: grid;
            gap: 6px;
            padding: 16px 16px 12px;
            position: relative;
            z-index: 1;
        }

        .project-section-card h4 {
            margin: 0;
            color: #0f172a;
            font-size: 1rem;
            font-weight: 700;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .project-section-card p {
            margin: 0;
            color: #64748b;
            font-size: 0.74rem;
            line-height: 1.45;
            position: relative;
            z-index: 1;
        }

        .project-section-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            padding: 0 14px 14px;
            position: relative;
            z-index: 1;
        }

        .project-section-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 78px;
            height: 28px;
            padding: 0 12px;
            border-radius: 4px;
            background: #ffffff;
            color: #0f172a;
            font-size: 0.72rem;
            font-weight: 800;
            border: 1px solid #cfd8e3;
        }

        @media (max-width: 1100px) {
            .project-sections {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 820px) {
            .project-show-hero {
                flex-direction: column;
                align-items: flex-start;
            }

            .project-show-actions {
                justify-content: flex-start;
            }
        }

        @media (max-width: 720px) {
            .project-show-page {
                padding: 18px;
            }

            .project-sections {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @php
        $renderIcon = function (string $icon): string {
            return match ($icon) {
                'client' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" stroke="currentColor" stroke-width="1.8"/><path d="M5 20a7 7 0 0 1 14 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
                'engineer' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3 4 7l8 4 8-4-8-4Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M7 10v4c0 1.8 2.2 3 5 3s5-1.2 5-3v-4" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>',
                'budget' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="6" width="18" height="12" rx="2" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.8"/><path d="M7 12h.01M17 12h.01" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>',
                'drawings' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 4h10l4 4v12H5V4Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M15 4v4h4M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
                'estimates' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 4h10v16H7V4Z" stroke="currentColor" stroke-width="1.8"/><path d="M10 8h4M10 12h4M10 16h2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
                'images' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/><circle cx="9" cy="10" r="1.7" stroke="currentColor" stroke-width="1.8"/><path d="m21 16-5.5-5.5L7 19" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>',
                'payments' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16v10H4V7Z" stroke="currentColor" stroke-width="1.8"/><path d="M4 10h16" stroke="currentColor" stroke-width="1.8"/><path d="M8 14h3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
                'documents' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3h7l5 5v13H7V3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M14 3v5h5M9 13h6M9 17h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
                'expenses' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 4h12l-1 16H7L6 4Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 4V2h6v2M9 9h6M9 13h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
                'materials' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 9.5 12 4l8 5.5-8 5-8-5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M4 14.5 12 20l8-5.5M12 14.5V20" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>',
                default => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.8"/></svg>',
            };
        };
    @endphp

    <div class="project-show-page">
        <div class="project-show-hero">
            <div class="project-show-head-copy">
                <div class="project-show-breadcrumb"></div>
                <h3>{{ $project->name }}</h3>
            </div>

            <div class="project-show-actions">
                <a href="{{ $backUrl }}" class="project-show-back">Back to Projects</a>
            </div>
        </div>

        <section class="project-sections">
            @foreach ($projectSections as $section)
                @php
                    $href = $sectionRoutes[$section['title']] ?? null;
                    $icon = $sectionIcons[$section['title']] ?? 'default';
                    $moduleType = match ($icon) {
                        'drawings' => 'DWG',
                        'estimates' => 'XLS',
                        'images' => 'IMG',
                        'payments' => 'PAY',
                        'documents' => 'PDF',
                        'expenses' => 'LOG',
                        'materials' => 'MAT',
                        default => 'MOD',
                    };
                @endphp
                @if ($href)
                    <a href="{{ $href }}" class="project-section-card module-{{ $icon }}">
                        <div class="project-section-preview">
                            <span class="project-section-icon">{!! $renderIcon($icon) !!}</span>
                            <span class="project-section-doc">{{ $moduleType }}</span>
                        </div>
                        <div class="project-section-body">
                            <h4>{{ $section['title'] }}</h4>
                            <p>{{ $section['description'] }}</p>
                        </div>
                        <div class="project-section-footer">
                            <span class="project-section-action">View</span>
                        </div>
                    </a>
                @else
                    <section class="project-section-card module-{{ $icon }}">
                        <div class="project-section-preview">
                            <span class="project-section-icon">{!! $renderIcon($icon) !!}</span>
                            <span class="project-section-doc">{{ $moduleType }}</span>
                        </div>
                        <div class="project-section-body">
                            <h4>{{ $section['title'] }}</h4>
                            <p>{{ $section['description'] }}</p>
                        </div>
                        <div class="project-section-footer">
                            <span class="project-section-action">View</span>
                        </div>
                    </section>
                @endif
            @endforeach
        </section>
    </div>
@endsection
