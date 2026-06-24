@extends('layouts.dashboard')

@section('content')
    <style>
        .drawings-page {
            display: grid;
            gap: 22px;
            padding: 24px;
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
            border: 1px solid #d8e0ea;
            border-radius: 18px;
        }

        .drawings-alert {
            padding: 14px 16px;
            border-radius: 14px;
            background: #fef3c7;
            border: 1px solid #fde68a;
            color: #92400e;
            font-weight: 700;
        }

        .drawings-error {
            padding: 14px 16px;
            border-radius: 14px;
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            font-weight: 700;
        }

        .drawings-breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            font-size: 0.72rem;
            font-weight: 800;
        }

        .drawings-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .drawings-head h3 {
            margin: 8px 0 0;
            color: #0f172a;
            font-size: 2rem;
            font-weight: 500;
            letter-spacing: -0.04em;
        }

        .drawings-head p {
            margin: 8px 0 0;
            color: #475569;
            line-height: 1.6;
            font-size: 0.9rem;
        }

        .drawings-head-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .drawings-back,
        .drawings-upload-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 0 14px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 800;
            border: 1px solid #cfd8e3;
            cursor: pointer;
        }

        .drawings-back {
            background: #ffffff;
            color: #334155;
        }

        .drawings-upload-button {
            background: #b45309;
            color: #ffffff;
            border-color: #b45309;
            box-shadow: 0 10px 20px rgba(180, 83, 9, 0.18);
        }

        .drawings-toolbar {
            display: grid;
            grid-template-columns: auto auto auto;
            gap: 10px;
            align-items: center;
            padding: 10px;
            border: 1px solid #d8e0ea;
            border-radius: 10px;
            background: #ffffff;
            justify-content: end;
        }

        .drawings-filter {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-height: 40px;
            padding: 0 12px;
            border: 1px solid #d8e0ea;
            border-radius: 8px;
            background: #ffffff;
            color: #64748b;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .drawings-filter svg,
        .drawings-view-toggle svg {
            width: 15px;
            height: 15px;
            flex: 0 0 auto;
        }

        .drawings-view-toggle {
            width: 40px;
            height: 40px;
            border: 1px solid #d8e0ea;
            border-radius: 8px;
            background: #ffffff;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .drawings-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .drawing-card {
            display: grid;
            gap: 0;
            overflow: hidden;
            border-radius: 10px;
            border: 1px solid #d7dee8;
            background: #ffffff;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }

        .drawing-card:hover {
            transform: translateY(-2px);
            border-color: #c5cfdb;
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.08);
        }

        .drawing-card-preview {
            position: relative;
            min-height: 200px;
            border-bottom: 1px solid #e5eaf1;
            overflow: hidden;
        }

        .drawing-card-preview::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.05), rgba(15, 23, 42, 0.18));
            pointer-events: none;
        }

        .drawing-card-preview.blueprint {
            background:
                linear-gradient(180deg, rgba(6, 24, 44, 0.2), rgba(6, 24, 44, 0.2)),
                linear-gradient(90deg, rgba(148, 163, 184, 0.22) 1px, transparent 1px),
                linear-gradient(rgba(148, 163, 184, 0.22) 1px, transparent 1px),
                #10273f;
            background-size: auto, 18px 18px, 18px 18px, auto;
        }

        .drawing-card-preview.steel {
            background:
                linear-gradient(180deg, rgba(15, 23, 42, 0.12), rgba(15, 23, 42, 0.18)),
                linear-gradient(135deg, #78909c, #546e7a);
        }

        .drawing-card-preview.paper {
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.14), rgba(255, 255, 255, 0.02)),
                #f8fafc;
        }

        .drawing-card-preview.warm {
            background:
                linear-gradient(180deg, rgba(15, 23, 42, 0.18), rgba(15, 23, 42, 0.26)),
                linear-gradient(135deg, #7c4a2d, #d6a86c);
        }

        .drawing-card-badge,
        .drawing-card-status {
            position: absolute;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 18px;
            padding: 0 6px;
            border-radius: 4px;
            font-size: 0.54rem;
            font-weight: 900;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .drawing-card-badge {
            top: 8px;
            right: 8px;
            background: #111827;
            color: #ffffff;
        }

        .drawing-card-status {
            top: 8px;
            left: 8px;
            background: rgba(255, 255, 255, 0.92);
            color: #0f172a;
        }

        .drawing-card-status.approved {
            color: #15803d;
        }

        .drawing-card-status.review {
            color: #c2410c;
        }

        .drawing-card-art {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px 14px;
            z-index: 1;
        }

        .drawing-card-art svg {
            width: 64%;
            max-width: 96px;
            height: auto;
        }

        .drawing-card-body {
            display: grid;
            gap: 8px;
            padding: 12px;
        }

        .drawing-card-body h5 {
            margin: 0;
            color: #0f172a;
            font-size: 0.9rem;
            font-weight: 700;
            line-height: 1.35;
        }

        .drawing-card-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: #64748b;
            font-size: 0.68rem;
            font-weight: 700;
        }

        .drawing-card-meta span {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .drawing-card-footer {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .drawing-download {
            flex: 1 1 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 30px;
            padding: 0 10px;
            border-radius: 6px;
            background: #172033;
            color: #ffffff;
            text-decoration: none;
            font-size: 0.7rem;
            font-weight: 800;
        }

        .drawing-download svg {
            width: 13px;
            height: 13px;
            flex: 0 0 auto;
        }

        .drawing-card-menu {
            width: 30px;
            height: 30px;
            border: 1px solid #d7dee8;
            border-radius: 6px;
            background: #ffffff;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .drawings-empty {
            padding: 22px;
            border-radius: 12px;
            border: 1px dashed #cbd5e1;
            background: #ffffff;
            color: #64748b;
        }

        .drawings-modal {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.48);
            z-index: 80;
        }

        .drawings-modal.is-open {
            display: flex;
        }

        .drawings-modal-dialog {
            width: min(100%, 520px);
            display: grid;
            gap: 18px;
            padding: 24px;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 30px 60px rgba(15, 23, 42, 0.2);
        }

        .drawings-modal-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
        }

        .drawings-modal-head h4 {
            margin: 0;
            font-size: 1.08rem;
            color: #0f172a;
        }

        .drawings-modal-head p {
            margin: 8px 0 0;
            color: #64748b;
            line-height: 1.6;
        }

        .drawings-modal-close {
            border: 0;
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: #f8fafc;
            color: #475569;
            font: inherit;
            font-size: 1rem;
            font-weight: 800;
            cursor: pointer;
        }

        .drawings-modal-form {
            display: grid;
            gap: 16px;
        }

        .drawings-modal-field {
            display: grid;
            gap: 6px;
        }

        .drawings-modal-field label {
            color: #475569;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .drawings-modal-field input {
            width: 100%;
            border: 1px solid #d7dee8;
            border-radius: 12px;
            padding: 12px 14px;
            background: #ffffff;
            color: #0f172a;
            font: inherit;
        }

        .drawings-modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        .drawings-modal-cancel,
        .drawings-modal-submit {
            border: 0;
            border-radius: 12px;
            padding: 11px 16px;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
        }

        .drawings-modal-cancel {
            background: #f1f5f9;
            color: #475569;
        }

        .drawings-modal-submit {
            background: #b45309;
            color: #ffffff;
        }

        @media (max-width: 1180px) {
            .drawings-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 920px) {
            .drawings-toolbar {
                grid-template-columns: repeat(3, auto);
                justify-content: start;
            }

            .drawings-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 720px) {
            .drawings-page {
                padding: 18px;
            }

            .drawings-head,
            .drawings-modal-actions {
                flex-direction: column;
                align-items: flex-start;
            }

            .drawings-head-actions {
                justify-content: flex-start;
            }

            .drawings-toolbar,
            .drawings-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @php
        $iconSvg = '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 4h10v16H7V4Z" stroke="currentColor" stroke-width="1.8"/><path d="M10 8h4M10 12h4M10 16h2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>';
        $filterSvg = '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M7 12h10M10 17h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>';
        $searchSvg = '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="6" stroke="currentColor" stroke-width="1.8"/><path d="m20 20-4.2-4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>';
        $gridSvg = '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 5h5v5H5V5Zm9 0h5v5h-5V5ZM5 14h5v5H5v-5Zm9 0h5v5h-5v-5Z" stroke="currentColor" stroke-width="1.6"/></svg>';
        $listSvg = '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M8 7h11M8 12h11M8 17h11M4 7h.01M4 12h.01M4 17h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>';
        $downloadSvg = '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v9M8 11l4 4 4-4M5 19h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    @endphp

    <div class="drawings-page">
        @if (session('status'))
            <div class="drawings-alert">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="drawings-error">{{ $errors->first() }}</div>
        @endif

        <div class="drawings-head">
            <div>
                <div class="drawings-breadcrumb">
                    <span>Projects</span>
                    <span>&rsaquo;</span>
                    <span>{{ $project->name }}</span>
                </div>
                <h3>{{ $project->name }} Drawings</h3>
                <p>Upload, view, and manage all technical drawing revisions for this project.</p>
            </div>

            <div class="drawings-head-actions">
                <a href="{{ $backUrl }}" class="drawings-back">Back to Project</a>
                <button type="button" class="drawings-upload-button" data-open-modal="drawing-upload-modal">Upload Drawing</button>
            </div>
        </div>

<hr style="border-color: #e5eaf1">

        @if ($project->drawings->count())
            <div class="drawings-grid">
                @foreach ($project->drawings as $index => $drawing)
                    @php
                        $extension = strtolower((string) ($drawing->file_type ?: pathinfo((string) $drawing->file_name, PATHINFO_EXTENSION)));
                        $cardStyle = match ($index % 4) {
                            1 => 'steel',
                            2 => 'warm',
                            3 => 'paper',
                            default => 'blueprint',
                        };
                        $status = match ($index % 3) {
                            1 => ['label' => 'In Review', 'class' => 'review'],
                            2 => ['label' => 'Revision', 'class' => 'review'],
                            default => ['label' => 'Approved', 'class' => 'approved'],
                        };
                        $fileSize = $drawing->file_size
                            ? number_format($drawing->file_size / 1024 / 1024, 1).' MB'
                            : 'File ready';
                        $updatedAt = $drawing->created_at?->format('M d, Y') ?: 'Recently';
                        $sheetCode = strtoupper(substr($drawing->title, 0, 1)).'-'.str_pad((string) $drawing->id, 3, '0', STR_PAD_LEFT);
                    @endphp
                    <article class="drawing-card">
                        <div class="drawing-card-preview {{ $cardStyle }}">
                            <span class="drawing-card-status {{ $status['class'] }}">{{ $status['label'] }}</span>
                            <span class="drawing-card-badge">{{ strtoupper($extension ?: 'FILE') }}</span>
                            <div class="drawing-card-art" aria-hidden="true">
                                @if ($cardStyle === 'paper')
                                    <svg viewBox="0 0 160 110" fill="none">
                                        <rect x="26" y="10" width="108" height="90" rx="3" fill="#fff"/>
                                        <rect x="32" y="16" width="96" height="78" fill="#f8fafc" stroke="#cbd5e1"/>
                                        <path d="M42 30h28M76 30h42M42 44h54M42 58h42M90 58h28M42 72h72" stroke="#94a3b8" stroke-width="3" stroke-linecap="round"/>
                                        <rect x="86" y="36" width="32" height="18" fill="#e2e8f0" stroke="#cbd5e1"/>
                                    </svg>
                                @elseif ($cardStyle === 'steel')
                                    <svg viewBox="0 0 160 110" fill="none">
                                        <path d="M22 84 80 24l58 60" stroke="#d7e3ea" stroke-width="4"/>
                                        <path d="M44 84 80 46l36 38" stroke="#b8cad4" stroke-width="4"/>
                                        <path d="M62 84 80 64l18 20" stroke="#eff6ff" stroke-width="4"/>
                                        <path d="M26 84h108" stroke="#d7e3ea" stroke-width="4"/>
                                    </svg>
                                @elseif ($cardStyle === 'warm')
                                    <svg viewBox="0 0 160 110" fill="none">
                                        <rect x="24" y="18" width="50" height="74" rx="4" fill="#10273f" opacity=".72"/>
                                        <rect x="86" y="18" width="50" height="74" rx="4" fill="#fef3c7" opacity=".92"/>
                                        <path d="M36 30h26M36 44h18M36 58h24M36 72h14" stroke="#7dd3fc" stroke-width="3" stroke-linecap="round"/>
                                        <path d="M98 30h26M98 44h22M98 58h28M98 72h18" stroke="#92400e" stroke-width="3" stroke-linecap="round"/>
                                    </svg>
                                @else
                                    <svg viewBox="0 0 160 110" fill="none">
                                        <rect x="22" y="12" width="116" height="86" rx="4" stroke="#b6d4e9" stroke-width="2"/>
                                        <path d="M34 28h24M66 28h28M102 28h18M34 44h58M34 60h46M86 60h22M34 76h72" stroke="#cfe4f4" stroke-width="3" stroke-linecap="round"/>
                                        <rect x="98" y="40" width="28" height="18" stroke="#cfe4f4" stroke-width="2"/>
                                    </svg>
                                @endif
                            </div>
                        </div>

                        <div class="drawing-card-body">
                            <h5>{{ $drawing->title }}</h5>
                            <div class="drawing-card-meta">
                                <span>{{ $sheetCode }}</span>
                                <span>{{ $fileSize }}</span>
                            </div>
                            <div class="drawing-card-meta">
                                <span>{{ $updatedAt }}</span>
                                <span>{{ strtoupper($extension ?: 'file') }}</span>
                            </div>
                            <div class="drawing-card-footer">
                                <a href="{{ route('dashboard.projects.drawings.download', [$project, $drawing]) }}" class="drawing-download">
                                    {!! $downloadSvg !!}
                                    <span>{{ strtoupper($extension ?: 'File') }}</span>
                                </a>
                                <span class="drawing-card-menu">&#8942;</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="drawings-empty">No drawings uploaded yet. Use the upload button to add the first drawing for this project.</div>
        @endif
    </div>

    <div id="drawing-upload-modal" class="drawings-modal" aria-hidden="true">
        <div class="drawings-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="drawing-upload-title">
            <div class="drawings-modal-head">
                <div>
                    <h4 id="drawing-upload-title">Upload Drawing</h4>
                    <p>Add a title and choose the file to upload for this project.</p>
                </div>

                <button type="button" class="drawings-modal-close" data-close-modal="drawing-upload-modal">X</button>
            </div>

            <form method="POST" action="{{ route('dashboard.projects.drawings.store', $project) }}" enctype="multipart/form-data" class="drawings-modal-form">
                @csrf

                <div class="drawings-modal-field">
                    <label for="title">Drawing Title</label>
                    <input id="title" name="title" type="text" value="{{ old('title') }}" required>
                </div>

                <div class="drawings-modal-field">
                    <label for="drawing_file">Drawing File</label>
                    <input id="drawing_file" name="drawing_file" type="file" accept=".pdf,.jpg,.jpeg,.png,.dwg,.dxf" required>
                </div>

                <div class="drawings-modal-actions">
                    <button type="button" class="drawings-modal-cancel" data-close-modal="drawing-upload-modal">Cancel</button>
                    <button type="submit" class="drawings-modal-submit">Upload Drawing</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('drawing-upload-modal');

            document.querySelectorAll('[data-open-modal]').forEach(function (button) {
                button.addEventListener('click', function () {
                    modal.classList.add('is-open');
                    modal.setAttribute('aria-hidden', 'false');
                });
            });

            document.querySelectorAll('[data-close-modal]').forEach(function (button) {
                button.addEventListener('click', function () {
                    modal.classList.remove('is-open');
                    modal.setAttribute('aria-hidden', 'true');
                });
            });

            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    modal.classList.remove('is-open');
                    modal.setAttribute('aria-hidden', 'true');
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    modal.classList.remove('is-open');
                    modal.setAttribute('aria-hidden', 'true');
                }
            });

            @if ($errors->any())
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
            @endif
        });
    </script>
@endsection
