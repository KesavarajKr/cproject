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

        $totalEstimateValue = $project->estimates->sum(fn ($estimate) => $estimateAmount($estimate));
        $totalCollectedAmount = (float) $payments->sum('amount');
        $totalPendingValue = max(0, $totalEstimateValue - $totalCollectedAmount);
    @endphp

    <style>
        .payments-page {
            display: grid;
            gap: 22px;
            padding: 22px;
        }

        .payments-alert {
            padding: 14px 16px;
            border-radius: 14px;
            background: #ecfdf3;
            border: 1px solid #ccebd8;
            color: #166534;
            font-weight: 700;
        }

        .payments-error {
            padding: 14px 16px;
            border-radius: 14px;
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            font-weight: 700;
        }

        .payments-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .payments-head h3 {
            margin: 0;
            font-size: 2rem;
            color: #0f172a;
            font-weight: 500;
            letter-spacing: -0.03em;
        }

        .payments-head p {
            margin: 10px 0 0;
            color: #64748b;
            line-height: 1.7;
            font-size: 0.94rem;
        }

        .payments-head-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .payments-back,
        .payments-button {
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
            cursor: pointer;
        }

        .payments-back {
            background: #ffffff;
            color: #334155;
        }

        .payments-button {
            background: #b45309;
            color: #ffffff;
            border-color: #b45309;
            box-shadow: 0 12px 24px rgba(180, 83, 9, 0.18);
        }

        .payments-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .payments-summary-card {
            display: grid;
            gap: 16px;
            padding: 18px 18px 16px;
            border: 1px solid #dbe3ee;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.04);
        }

        .payments-summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .payments-summary-label {
            color: #374151;
            font-size: 0.73rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .payments-summary-code {
            color: #111827;
            font-size: 1rem;
            font-weight: 500;
        }

        .payments-summary-value {
            display: block;
            color: #111827;
            font-size: 1.9rem;
            font-weight: 500;
            line-height: 1.25;
        }

        .payments-summary-note {
            color: #5f6b7a;
            font-size: 0.82rem;
        }

        .payments-summary-note.positive {
            color: #16a34a;
        }

        .payments-summary-note.warning {
            color: #c2410c;
        }

        .payments-index-shell {
            display: grid;
            gap: 0;
            border-radius: 12px;
            border: 1px solid #dde4ee;
            background: #ffffff;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .payments-table-wrap {
            overflow-x: auto;
        }

        .payments-table {
            width: 100%;
            min-width: 920px;
            border-collapse: collapse;
        }

        .payments-table thead th {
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

        .payments-table tbody tr {
            border-bottom: 1px solid #edf1f5;
        }

        .payments-table tbody tr:hover {
            background: #fcfdff;
        }

        .payments-table td {
            padding: 14px 18px;
            vertical-align: middle;
            color: #111827;
        }

        .payment-primary {
            display: block;
            color: #111827;
            font-size: 0.95rem;
            font-weight: 500;
            line-height: 1.35;
        }

        .payment-secondary {
            display: block;
            margin-top: 4px;
            color: #5f6b7a;
            font-size: 0.79rem;
            line-height: 1.45;
        }

        .payment-amount {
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

        .payment-status {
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

        .payment-status::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: currentColor;
            opacity: 0.9;
        }

        .payments-empty {
            padding: 30px 22px;
            text-align: center;
            color: #64748b;
        }

        .payments-modal {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.48);
            z-index: 80;
        }

        .payments-modal.is-open {
            display: flex;
        }

        .payments-modal-dialog {
            width: min(100%, 560px);
            display: grid;
            gap: 18px;
            padding: 24px;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 30px 60px rgba(15, 23, 42, 0.2);
        }

        .payments-modal-head,
        .payments-modal-actions {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .payments-modal-head h4 {
            margin: 0;
            color: #0f172a;
        }

        .payments-modal-head p {
            margin: 10px 0 0;
            color: #64748b;
            line-height: 1.7;
        }

        .payments-modal-close {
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

        .payments-modal-form,
        .payments-modal-field {
            display: grid;
            gap: 8px;
        }

        .payments-modal-field label {
            color: #475569;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .payments-modal-field input,
        .payments-modal-field textarea {
            width: 100%;
            border: 1px solid #d7dee8;
            border-radius: 12px;
            padding: 12px 14px;
            background: #ffffff;
            color: #0f172a;
            font: inherit;
        }

        .payments-modal-field textarea {
            min-height: 110px;
            resize: vertical;
        }

        .payments-modal-cancel,
        .payments-modal-submit {
            border: 0;
            border-radius: 12px;
            padding: 11px 16px;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
        }

        .payments-modal-cancel {
            background: #f1f5f9;
            color: #475569;
        }

        .payments-modal-submit {
            background: #b45309;
            color: #ffffff;
        }

        @media (max-width: 960px) {
            .payments-summary-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 720px) {
            .payments-page {
                padding: 18px;
            }

            .payments-head,
            .payments-modal-head,
            .payments-modal-actions {
                flex-direction: column;
                align-items: flex-start;
            }

            .payments-table {
                min-width: 100%;
            }
        }
    </style>

    <div class="payments-page">
        @if (session('status'))
            <div class="payments-alert">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="payments-error">{{ $errors->first() }}</div>
        @endif

        <div class="payments-head">
            <div>
                <h3>{{ $project->name }} Payment History</h3>
                <p>Track collected payments, estimate progress, and pending balance for this project in one place.</p>
            </div>

            <div class="payments-head-actions">
                <button type="button" class="payments-button" data-open-modal="payment-add-modal">Add Payment</button>
                <a href="{{ $backUrl }}" class="payments-back">Back to Project</a>
            </div>
        </div>

        <section class="payments-summary-grid">
            <article class="payments-summary-card">
                <div class="payments-summary-top">
                    <span class="payments-summary-label">Total Estimate Value</span>
                    <span class="payments-summary-code">TE</span>
                </div>
                <div>
                    <span class="payments-summary-value">Rs. {{ number_format((float) $totalEstimateValue, 2) }}</span>
                    <span class="payments-summary-note positive">Combined amount from all saved estimate sheets</span>
                </div>
            </article>

            <article class="payments-summary-card">
                <div class="payments-summary-top">
                    <span class="payments-summary-label">Total Collected Amount</span>
                    <span class="payments-summary-code">TC</span>
                </div>
                <div>
                    <span class="payments-summary-value">Rs. {{ number_format((float) $totalCollectedAmount, 2) }}</span>
                    <span class="payments-summary-note">All collected payments recorded for this project</span>
                </div>
            </article>

            <article class="payments-summary-card">
                <div class="payments-summary-top">
                    <span class="payments-summary-label">Total Pending Value</span>
                    <span class="payments-summary-code">PV</span>
                </div>
                <div>
                    <span class="payments-summary-value">Rs. {{ number_format((float) $totalPendingValue, 2) }}</span>
                    <span class="payments-summary-note warning">Pending balance after collected amount deduction</span>
                </div>
            </article>
        </section>

        <section class="payments-index-shell">
            @if ($payments->count())
                <div class="payments-table-wrap">
                    <table class="payments-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                <tr>
                                    <td>
                                        <span class="payment-primary">{{ $payment->payment_date?->format('d M Y') }}</span>
                                        <span class="payment-secondary">{{ $payment->payment_date?->format('l') }}</span>
                                    </td>
                                    <td>
                                        <span class="payment-primary">{{ $payment->description }}</span>
                                        <span class="payment-secondary">Payment #{{ $payment->id }}</span>
                                    </td>
                                    <td>
                                        <span class="payment-amount">Rs. {{ number_format((float) $payment->amount, 2) }}</span>
                                    </td>
                                    <td>
                                        <span class="payment-status">Received</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="payments-empty">No payment entries added yet. Click `Add Payment` to store the first collection detail.</div>
            @endif
        </section>
    </div>

    <div id="payment-add-modal" class="payments-modal" aria-hidden="true">
        <div class="payments-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="payment-add-title">
            <div class="payments-modal-head">
                <div>
                    <h4 id="payment-add-title">Add Payment</h4>
                    <p>Enter payment date, description, and collected amount for this project.</p>
                </div>

                <button type="button" class="payments-modal-close" data-close-modal="payment-add-modal">X</button>
            </div>

            <form method="POST" action="{{ route('dashboard.projects.payments.store', $project) }}" class="payments-modal-form">
                @csrf

                <div class="payments-modal-field">
                    <label for="payment_date">Payment Date</label>
                    <input id="payment_date" name="payment_date" type="date" value="{{ old('payment_date') }}" required>
                </div>

                <div class="payments-modal-field">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Advance payment, slab work collection, finishing installment..." required>{{ old('description') }}</textarea>
                </div>

                <div class="payments-modal-field">
                    <label for="amount">Payment Amount</label>
                    <input id="amount" name="amount" type="number" step="0.01" min="0" value="{{ old('amount') }}" placeholder="0.00" required>
                </div>

                <div class="payments-modal-actions">
                    <button type="button" class="payments-modal-cancel" data-close-modal="payment-add-modal">Cancel</button>
                    <button type="submit" class="payments-modal-submit">Save Payment</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('payment-add-modal');

            function openModal() {
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
            }

            function closeModal() {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
            }

            document.querySelectorAll('[data-open-modal]').forEach(function (button) {
                button.addEventListener('click', openModal);
            });

            document.querySelectorAll('[data-close-modal]').forEach(function (button) {
                button.addEventListener('click', closeModal);
            });

            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeModal();
                }
            });

            @if ($errors->any())
                openModal();
            @endif
        });
    </script>
@endsection
