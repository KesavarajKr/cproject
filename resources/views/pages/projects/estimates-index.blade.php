@extends('layouts.dashboard')

@section('content')
    @php
        $estimateAmount = function ($estimate) {
            $state = $estimate->data ?? [];
            $rows = collect($state['rows'] ?? []);
            $totalColumnId = $estimate->total_column_id ?: data_get($state, 'totalColumnId');

            return $rows->reduce(function (float $sum, array $row) use ($totalColumnId) {
                $value = data_get($row, 'cells.'.$totalColumnId, 0);
                $normalized = preg_replace('/[^\d.\-]/', '', (string) $value);

                return $sum + (float) ($normalized !== '' ? $normalized : 0);
            }, 0.0);
        };

        $estimateRows = $savedEstimates->map(function ($estimate) use ($estimateAmount) {
            $estimate->computed_total = $estimateAmount($estimate);

            return $estimate;
        });

        $totalEstimateValue = $estimateRows->sum('computed_total');
        $totalReceivedCost = (float) $project->payments->sum('amount');
        $pendingCost = max(0, $totalEstimateValue - $totalReceivedCost);
    @endphp

    <style>
        .estimates-index-page {
            display: grid;
            gap: 22px;
            padding: 22px;
        }

        .estimates-index-alert {
            padding: 14px 16px;
            border-radius: 14px;
            background: #ecfdf3;
            border: 1px solid #ccebd8;
            color: #166534;
            font-weight: 700;
        }

        .estimates-index-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .estimates-index-head h3 {
            margin: 0;
            font-size: 2rem;
            color: #0f172a;
            font-weight: 500;
            letter-spacing: -0.03em;
        }

        .estimates-index-head p {
            margin: 10px 0 0;
            color: #64748b;
            line-height: 1.7;
            font-size: 0.94rem;
        }

        .estimates-index-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .estimates-index-back,
        .estimates-index-create {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 16px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 800;
            border: 1px solid #d7dee8;
        }

        .estimates-index-back {
            background: #ffffff;
            color: #334155;
        }

        .estimates-index-create {
            background: #b45309;
            color: #ffffff;
            border-color: #b45309;
            box-shadow: 0 12px 24px rgba(180, 83, 9, 0.18);
        }

        .estimates-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .estimates-import-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 20px;
            border-radius: 12px;
            border: 1px dashed #d6dce7;
            background: linear-gradient(135deg, #fffaf2 0%, #ffffff 100%);
        }

        .estimates-import-banner h4 {
            margin: 0;
            color: #0f172a;
            font-size: 1rem;
            font-weight: 700;
        }

        .estimates-import-banner p {
            margin: 8px 0 0;
            color: #64748b;
            font-size: 0.84rem;
            line-height: 1.6;
        }

        .estimates-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 120;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.52);
            backdrop-filter: blur(4px);
        }

        .estimates-modal-backdrop.is-open {
            display: flex;
        }

        .estimates-modal {
            width: min(100%, 480px);
            padding: 22px;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 28px 60px rgba(15, 23, 42, 0.22);
        }

        .estimates-modal-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .estimates-modal-head h4 {
            margin: 0;
            color: #0f172a;
            font-size: 1.1rem;
            font-weight: 700;
        }

        .estimates-modal-head p {
            margin: 8px 0 0;
            color: #64748b;
            font-size: 0.84rem;
            line-height: 1.6;
        }

        .estimates-modal-close {
            border: 0;
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: #f3f4f6;
            color: #334155;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
        }

        .estimates-modal-form {
            display: grid;
            gap: 14px;
            margin-top: 18px;
        }

        .estimates-modal-form label {
            display: block;
            margin-bottom: 8px;
            color: #475569;
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .estimates-modal-form input[type="file"] {
            width: 100%;
            border: 1px solid #d7dee8;
            border-radius: 12px;
            padding: 12px;
            background: #f8fafc;
            color: #334155;
            font: inherit;
        }

        .estimates-modal-note {
            color: #64748b;
            font-size: 0.8rem;
            line-height: 1.6;
        }

        .estimates-modal-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .estimates-summary-card {
            display: grid;
            gap: 14px;
            padding: 18px 18px 16px;
            border-radius: 10px;
            border: 1px solid #dbe3ee;
            background: #ffffff;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.04);
        }

        .estimates-summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .estimates-summary-label {
            color: #374151;
            font-size: 0.73rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .estimates-summary-value {
            display: block;
            color: #0f172a;
            font-size: 1.9rem;
            font-weight: 500;
            line-height: 1.25;
        }

        .estimates-summary-note {
            color: #5f6b7a;
            font-size: 0.82rem;
            line-height: 1.5;
        }

        .estimates-summary-note.positive {
            color: #16a34a;
        }

        .estimates-summary-note.warning {
            color: #c2410c;
        }

        .estimates-summary-code {
            color: #111827;
            font-size: 1rem;
            font-weight: 500;
        }

        .estimates-index-shell {
            display: grid;
            gap: 0;
            border-radius: 12px;
            border: 1px solid #dde4ee;
            background: #ffffff;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .estimates-table-wrap {
            overflow-x: auto;
        }

        .estimates-table {
            width: 100%;
            min-width: 980px;
            border-collapse: collapse;
        }

        .estimates-table thead th {
            padding: 16px 18px;
            border-bottom: 1px solid #e5eaf1;
            background: #f9fbfd;
            color: #5f6b7a;
            text-align: left;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .estimates-table tbody tr {
            border-bottom: 1px solid #edf1f5;
        }

        .estimates-table tbody tr:hover {
            background: #fcfdff;
        }

        .estimates-table td {
            padding: 14px 18px;
            vertical-align: middle;
            color: #111827;
        }

        .estimate-primary {
            display: block;
            color: #111827;
            font-size: 0.95rem;
            font-weight: 500;
            line-height: 1.35;
        }

        .estimate-secondary {
            display: block;
            margin-top: 4px;
            color: #64748b;
            font-size: 0.79rem;
            line-height: 1.45;
        }

        .estimate-total {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 12px;
            border-radius: 999px;
            background: #f8fafc;
            border: 1px solid #dbe3ee;
            color: #0f172a;
            font-size: 0.82rem;
            font-weight: 800;
        }

        .estimate-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            white-space: nowrap;
            background: #eef4ff;
            color: #2563eb;
        }

        .estimate-status::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: currentColor;
            opacity: 0.9;
        }

        .estimates-list-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .estimates-list-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 32px;
            padding: 0 12px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.76rem;
            font-weight: 800;
            border: 1px solid #d7dee8;
            background: #ffffff;
            color: #334155;
        }

        .estimates-list-link.edit {
            background: #eff6ff;
            color: #1d4ed8;
            border-color: #bfdbfe;
        }

        .estimates-list-link.pdf {
            background: #fff7ed;
            color: #c2410c;
            border-color: #fed7aa;
        }

        .estimates-index-empty {
            padding: 30px 22px;
            text-align: center;
            color: #64748b;
        }

        @media (max-width: 960px) {
            .estimates-summary-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 720px) {
            .estimates-index-page {
                padding: 18px;
            }

            .estimates-index-head {
                flex-direction: column;
                align-items: flex-start;
            }

            .estimates-import-banner {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <div class="estimates-index-page">
        @if (session('status'))
            <div class="estimates-index-alert">{{ session('status') }}</div>
        @endif

        <div class="estimates-index-head">
            <div>
                <h3>{{ $project->name }} Estimates</h3>
                <p>Track estimate sheets, total values, received payments, and pending balance in one clean workspace.</p>
            </div>

            <div class="estimates-index-actions">
                <a href="{{ route('dashboard.projects.estimate.builder', $project) }}" class="estimates-index-create">Create Estimate</a>
                <a href="{{ $backUrl }}" class="estimates-index-back">Back to Project</a>
            </div>
        </div>

        <section class="estimates-summary-grid">
            <article class="estimates-summary-card total">
                <div class="estimates-summary-top">
                    <span class="estimates-summary-label">Total Estimates Value</span>
                    <span class="estimates-summary-code">TE</span>
                </div>
                <div>
                    <span class="estimates-summary-value">Rs. {{ number_format((float) $totalEstimateValue, 2) }}</span>
                    <span class="estimates-summary-note positive">Combined total from all saved estimate sheets</span>
                </div>
            </article>

            <article class="estimates-summary-card received">
                <div class="estimates-summary-top">
                    <span class="estimates-summary-label">Total Received Cost</span>
                    <span class="estimates-summary-code">RC</span>
                </div>
                <div>
                    <span class="estimates-summary-value">Rs. {{ number_format((float) $totalReceivedCost, 2) }}</span>
                    <span class="estimates-summary-note">Total amount collected from recorded project payments</span>
                </div>
            </article>

            <article class="estimates-summary-card pending">
                <div class="estimates-summary-top">
                    <span class="estimates-summary-label">Pending Cost</span>
                    <span class="estimates-summary-code">PC</span>
                </div>
                <div>
                    <span class="estimates-summary-value">Rs. {{ number_format((float) $pendingCost, 2) }}</span>
                    <span class="estimates-summary-note warning">Outstanding balance after received cost deduction</span>
                </div>
            </article>
        </section>

        <section class="estimates-import-banner">
            <div>
                <h4>Import Estimate Sheet</h4>
                <p>Already prepared the estimate in Excel? Open the builder import flow and upload `.xlsx` or `.csv`, then choose the final amount column before saving.</p>
            </div>

            <button type="button" class="estimates-index-create" data-open-import-modal>Import Sheet</button>
        </section>

        <section class="estimates-index-shell">
            @if ($estimateRows->count())
                <div class="estimates-table-wrap">
                    <table class="estimates-table">
                        <thead>
                            <tr>
                                <th>Estimate Name</th>
                                <th>Currency</th>
                                <th>Total Value</th>
                                <th>Status</th>
                                <th>Total Column</th>
                                <th>Last Updated</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($estimateRows as $savedEstimate)
                                <tr>
                                    <td>
                                        <span class="estimate-primary">{{ $savedEstimate->sheet_name }}</span>
                                        <span class="estimate-secondary">Estimate #{{ $savedEstimate->id }}</span>
                                    </td>
                                    <td>
                                        <span class="estimate-primary">{{ $savedEstimate->currency_label }}</span>
                                        <span class="estimate-secondary">Saved currency</span>
                                    </td>
                                    <td>
                                        <span class="estimate-total">{{ $savedEstimate->currency_label }} {{ number_format((float) $savedEstimate->computed_total, 2) }}</span>
                                    </td>
                                    <td>
                                        <span class="estimate-status">Saved</span>
                                    </td>
                                    <td>
                                        <span class="estimate-primary">{{ $savedEstimate->total_column_id ?: 'Not set' }}</span>
                                        <span class="estimate-secondary">Configured total column</span>
                                    </td>
                                    <td>
                                        <span class="estimate-primary">{{ $savedEstimate->updated_at->format('d M Y') }}</span>
                                        <span class="estimate-secondary">{{ $savedEstimate->updated_at->format('h:i A') }}</span>
                                    </td>
                                    <td>
                                        <div class="estimates-list-actions" style="justify-content: flex-end;">
                                            <a href="{{ route('dashboard.projects.estimate.builder.edit', [$project, $savedEstimate]) }}" class="estimates-list-link edit">Edit</a>
                                            <a href="{{ route('dashboard.projects.estimates.pdf', [$project, $savedEstimate]) }}" class="estimates-list-link pdf" target="_blank" rel="noopener">View PDF</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="estimates-index-empty">No estimates created yet. Click `Create Estimate` to save the first estimate sheet for this project.</div>
            @endif
        </section>
    </div>

    <div class="estimates-modal-backdrop" data-import-modal hidden>
        <div class="estimates-modal">
            <div class="estimates-modal-head">
                <div>
                    <h4>Import Estimate Sheet</h4>
                    <p>Upload an Excel or CSV file. The first row will be treated as headers, then you can choose the final amount column in the builder before saving.</p>
                </div>

                <button type="button" class="estimates-modal-close" data-close-import-modal>×</button>
            </div>

            <form method="POST" action="{{ route('dashboard.projects.estimates.import', $project) }}" enctype="multipart/form-data" class="estimates-modal-form">
                @csrf
                <div>
                    <label for="estimate-import-file">Estimate File</label>
                    <input id="estimate-import-file" type="file" name="estimate_import_file" accept=".xlsx,.csv,.txt" required>
                </div>

                <div class="estimates-modal-note">
                    Supported formats: `.xlsx`, `.csv`. After import, review the sheet and select the total amount column before generating the PDF.
                </div>

                <div class="estimates-modal-actions">
                    <button type="button" class="estimates-index-back" data-close-import-modal>Cancel</button>
                    <button type="submit" class="estimates-index-create">Continue Import</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.querySelector('[data-import-modal]');
            const openButton = document.querySelector('[data-open-import-modal]');
            const closeButtons = document.querySelectorAll('[data-close-import-modal]');

            if (!modal || !openButton) {
                return;
            }

            function closeModal() {
                modal.hidden = true;
                modal.classList.remove('is-open');
                document.body.style.overflow = '';
            }

            function openModal() {
                modal.hidden = false;
                modal.classList.add('is-open');
                document.body.style.overflow = 'hidden';
            }

            openButton.addEventListener('click', openModal);

            closeButtons.forEach(function (button) {
                button.addEventListener('click', closeModal);
            });

            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !modal.hidden) {
                    closeModal();
                }
            });
        });
    </script>
@endsection
