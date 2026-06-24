@extends('layouts.dashboard')

@section('content')
    @php
        $totalExpenseAmount = (float) $expenses->sum('amount');
        $todayExpenseAmount = (float) $expenses->filter(fn ($expense) => $expense->expense_date?->isToday())->sum('amount');
    @endphp

    <style>
        .expenses-page {
            display: grid;
            gap: 22px;
            padding: 22px;
        }

        .expenses-alert {
            padding: 14px 16px;
            border-radius: 14px;
            background: #ecfdf3;
            border: 1px solid #ccebd8;
            color: #166534;
            font-weight: 700;
        }

        .expenses-error {
            padding: 14px 16px;
            border-radius: 14px;
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            font-weight: 700;
        }

        .expenses-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .expenses-head h3 {
            margin: 0;
            font-size: 2rem;
            color: #0f172a;
            font-weight: 500;
            letter-spacing: -0.03em;
        }

        .expenses-head p {
            margin: 10px 0 0;
            color: #64748b;
            line-height: 1.7;
            font-size: 0.94rem;
        }

        .expenses-head-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .expenses-back,
        .expenses-button {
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

        .expenses-back {
            background: #ffffff;
            color: #334155;
        }

        .expenses-button {
            background: #b45309;
            color: #ffffff;
            border-color: #b45309;
            box-shadow: 0 12px 24px rgba(180, 83, 9, 0.18);
        }

        .expenses-summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .expenses-summary-card {
            display: grid;
            gap: 16px;
            padding: 18px 18px 16px;
            border: 1px solid #dbe3ee;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.04);
        }

        .expenses-summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .expenses-summary-label {
            color: #374151;
            font-size: 0.73rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .expenses-summary-value {
            display: block;
            color: #111827;
            font-size: 1.9rem;
            font-weight: 500;
            line-height: 1.25;
        }

        .expenses-summary-note {
            color: #5f6b7a;
            font-size: 0.82rem;
        }

        .expenses-summary-note.positive {
            color: #16a34a;
        }

        .expenses-index-shell {
            display: grid;
            gap: 0;
            border-radius: 12px;
            border: 1px solid #dde4ee;
            background: #ffffff;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .expenses-table-wrap {
            overflow-x: auto;
        }

        .expenses-table {
            width: 100%;
            min-width: 980px;
            border-collapse: collapse;
        }

        .expenses-table thead th {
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

        .expenses-table tbody tr {
            border-bottom: 1px solid #edf1f5;
        }

        .expenses-table tbody tr:hover {
            background: #fcfdff;
        }

        .expenses-table td {
            padding: 14px 18px;
            vertical-align: middle;
            color: #111827;
        }

        .expense-primary {
            display: block;
            color: #111827;
            font-size: 0.95rem;
            font-weight: 500;
            line-height: 1.35;
        }

        .expense-secondary {
            display: block;
            margin-top: 4px;
            color: #5f6b7a;
            font-size: 0.79rem;
            line-height: 1.45;
        }

        .expense-amount {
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

        .expenses-attachment-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 32px;
            padding: 0 12px;
            border-radius: 8px;
            background: #eff6ff;
            color: #1d4ed8;
            text-decoration: none;
            font-size: 0.76rem;
            font-weight: 800;
            border: 1px solid #bfdbfe;
        }

        .expenses-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .expenses-row-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 32px;
            padding: 0 12px;
            border-radius: 8px;
            font: inherit;
            font-size: 0.76rem;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #d7dee8;
            background: #ffffff;
            color: #334155;
        }

        .expenses-row-button.edit {
            background: #eff6ff;
            color: #1d4ed8;
            border-color: #bfdbfe;
        }

        .expenses-row-button.delete {
            background: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }

        .expenses-empty {
            padding: 30px 22px;
            text-align: center;
            color: #64748b;
        }

        .expenses-modal {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.48);
            z-index: 80;
        }

        .expenses-modal.is-open {
            display: flex;
        }

        .expenses-modal-dialog {
            width: min(100%, 560px);
            display: grid;
            gap: 18px;
            padding: 24px;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 30px 60px rgba(15, 23, 42, 0.2);
        }

        .expenses-modal-head,
        .expenses-modal-actions {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .expenses-modal-head h4 {
            margin: 0;
            color: #0f172a;
        }

        .expenses-modal-head p {
            margin: 10px 0 0;
            color: #64748b;
            line-height: 1.7;
        }

        .expenses-modal-close {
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

        .expenses-modal-form,
        .expenses-modal-field {
            display: grid;
            gap: 8px;
        }

        .expenses-modal-field label {
            color: #475569;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .expenses-modal-field input,
        .expenses-modal-field textarea {
            width: 100%;
            border: 1px solid #d7dee8;
            border-radius: 12px;
            padding: 12px 14px;
            background: #ffffff;
            color: #0f172a;
            font: inherit;
        }

        .expenses-modal-field textarea {
            min-height: 110px;
            resize: vertical;
        }

        .expenses-modal-cancel,
        .expenses-modal-submit {
            border: 0;
            border-radius: 12px;
            padding: 11px 16px;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
        }

        .expenses-modal-cancel {
            background: #f1f5f9;
            color: #475569;
        }

        .expenses-modal-submit {
            background: #b45309;
            color: #ffffff;
        }

        @media (max-width: 960px) {
            .expenses-summary-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 720px) {
            .expenses-page {
                padding: 18px;
            }

            .expenses-head,
            .expenses-modal-head,
            .expenses-modal-actions {
                flex-direction: column;
                align-items: flex-start;
            }

            .expenses-table {
                min-width: 100%;
            }
        }
    </style>

    <div class="expenses-page">
        @if (session('status'))
            <div class="expenses-alert">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="expenses-error">{{ $errors->first() }}</div>
        @endif

        <div class="expenses-head">
            <div>
                <h3>{{ $project->name }} Expenses</h3>
                <p>Track project expense entries with date, amount, description, and supporting attachments.</p>
            </div>

            <div class="expenses-head-actions">
                <button type="button" class="expenses-button" data-open-modal="expense-add-modal">Add Expense</button>
                <a href="{{ $backUrl }}" class="expenses-back">Back to Project</a>
            </div>
        </div>

        <section class="expenses-summary-grid">
            <article class="expenses-summary-card">
                <div class="expenses-summary-top">
                    <span class="expenses-summary-label">Total Expense Amount</span>
                    <span>TE</span>
                </div>
                <div>
                    <span class="expenses-summary-value">Rs. {{ number_format($totalExpenseAmount, 2) }}</span>
                    <span class="expenses-summary-note positive">Combined amount from all expense entries</span>
                </div>
            </article>

            <article class="expenses-summary-card">
                <div class="expenses-summary-top">
                    <span class="expenses-summary-label">Today Expense</span>
                    <span>TD</span>
                </div>
                <div>
                    <span class="expenses-summary-value">Rs. {{ number_format($todayExpenseAmount, 2) }}</span>
                    <span class="expenses-summary-note">Expenses recorded for today</span>
                </div>
            </article>
        </section>

        <section class="expenses-index-shell">
            @if ($expenses->count())
                <div class="expenses-table-wrap">
                    <table class="expenses-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Attachment</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($expenses as $expense)
                                <tr>
                                    <td>
                                        <span class="expense-primary">{{ $expense->expense_date?->format('d M Y') }}</span>
                                        <span class="expense-secondary">{{ $expense->expense_date?->format('l') }}</span>
                                    </td>
                                    <td>
                                        <span class="expense-primary">{{ $expense->description }}</span>
                                        <span class="expense-secondary">Expense #{{ $expense->id }}</span>
                                    </td>
                                    <td>
                                        <span class="expense-amount">Rs. {{ number_format((float) $expense->amount, 2) }}</span>
                                    </td>
                                    <td>
                                        @if ($expense->hasAttachment())
                                            <a
                                                href="{{ route('dashboard.projects.expenses.attachment', [$project, $expense]) }}"
                                                class="expenses-attachment-link"
                                                target="_blank"
                                                rel="noopener"
                                            >
                                                View Attachment
                                            </a>
                                        @else
                                            <span class="expense-secondary">No attachment</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="expenses-actions">
                                            <button
                                                type="button"
                                                class="expenses-row-button edit"
                                                data-edit-expense
                                                data-expense-id="{{ $expense->id }}"
                                                data-expense-date="{{ $expense->expense_date?->format('Y-m-d') }}"
                                                data-expense-description="{{ $expense->description }}"
                                                data-expense-amount="{{ number_format((float) $expense->amount, 2, '.', '') }}"
                                            >
                                                Edit
                                            </button>
                                            <form method="POST" action="{{ route('dashboard.projects.expenses.delete', [$project, $expense]) }}">
                                                @csrf
                                                <button type="submit" class="expenses-row-button delete" onclick="return confirm('Delete this expense entry?')">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="expenses-empty">No expense entries added yet. Click `Add Expense` to store the first expense record.</div>
            @endif
        </section>
    </div>

    <div id="expense-add-modal" class="expenses-modal" aria-hidden="true">
        <div class="expenses-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="expense-add-title">
            <div class="expenses-modal-head">
                <div>
                    <h4 id="expense-add-title">Add Expense</h4>
                    <p>Enter the expense amount, description, date, and upload one attachment file.</p>
                </div>

                <button type="button" class="expenses-modal-close" data-close-modal="expense-add-modal">X</button>
            </div>

            <form method="POST" action="{{ route('dashboard.projects.expenses.store', $project) }}" enctype="multipart/form-data" class="expenses-modal-form" id="expense-form">
                @csrf

                <div class="expenses-modal-field">
                    <label for="expense_date">Expense Date</label>
                    <input id="expense_date" name="expense_date" type="date" value="{{ old('expense_date') }}" required>
                </div>

                <div class="expenses-modal-field">
                    <label for="amount">Amount</label>
                    <input id="amount" name="amount" type="number" step="0.01" min="0" value="{{ old('amount') }}" required>
                </div>

                <div class="expenses-modal-field">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Cement purchase, labor advance, transport charge..." required>{{ old('description') }}</textarea>
                </div>

                <div class="expenses-modal-field">
                    <label for="attachment">Attachment</label>
                    <input id="attachment" name="attachment" type="file" accept=".pdf,.jpg,.jpeg,.png,.webp">
                    <small style="color: #64748b;">Optional. Leave empty if no attachment is needed.</small>
                </div>

                <div class="expenses-modal-actions">
                    <button type="button" class="expenses-modal-cancel" data-close-modal="expense-add-modal">Cancel</button>
                    <button type="submit" class="expenses-modal-submit" id="expense-submit-button">Save Expense</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('expense-add-modal');
            const form = document.getElementById('expense-form');
            const title = document.getElementById('expense-add-title');
            const description = modal.querySelector('.expenses-modal-head p');
            const expenseDateInput = document.getElementById('expense_date');
            const expenseAmountInput = document.getElementById('amount');
            const expenseDescriptionInput = document.getElementById('description');
            const attachmentInput = document.getElementById('attachment');
            const submitButton = document.getElementById('expense-submit-button');

            function openModal() {
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
            }

            function closeModal() {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
            }

            function resetForm() {
                form.action = '{{ route('dashboard.projects.expenses.store', $project) }}';
                title.textContent = 'Add Expense';
                description.textContent = 'Enter the expense amount, description, date, and upload one attachment file.';
                submitButton.textContent = 'Save Expense';
                expenseDateInput.value = '{{ old('expense_date') }}';
                expenseAmountInput.value = '{{ old('amount') }}';
                expenseDescriptionInput.value = @json(old('description', ''));
                attachmentInput.value = '';
            }

            document.querySelectorAll('[data-open-modal]').forEach(function (button) {
                button.addEventListener('click', function () {
                    resetForm();
                    openModal();
                });
            });

            document.querySelectorAll('[data-close-modal]').forEach(function (button) {
                button.addEventListener('click', closeModal);
            });

            document.querySelectorAll('[data-edit-expense]').forEach(function (button) {
                button.addEventListener('click', function () {
                    form.action = '{{ url('/dashboard/projects/'.$project->id.'/expenses') }}/' + button.dataset.expenseId;
                    title.textContent = 'Edit Expense';
                    description.textContent = 'Update the expense amount, date, description, and optionally replace the attachment.';
                    submitButton.textContent = 'Update Expense';
                    expenseDateInput.value = button.dataset.expenseDate || '';
                    expenseAmountInput.value = button.dataset.expenseAmount || '';
                    expenseDescriptionInput.value = button.dataset.expenseDescription || '';
                    attachmentInput.value = '';
                    openModal();
                });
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
            @else
                resetForm();
            @endif
        });
    </script>
@endsection
