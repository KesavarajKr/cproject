@extends('layouts.dashboard')

@section('content')
    @php
        $totalMaterialValue = (float) $materials->sum('price');
        $todayMaterialValue = (float) $materials->filter(fn ($material) => $material->purchase_date?->isToday())->sum('price');
    @endphp

    <style>
        .materials-page {
            display: grid;
            gap: 22px;
            padding: 22px;
        }

        .materials-alert {
            padding: 14px 16px;
            border-radius: 14px;
            background: #ecfdf3;
            border: 1px solid #ccebd8;
            color: #166534;
            font-weight: 700;
        }

        .materials-error {
            padding: 14px 16px;
            border-radius: 14px;
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            font-weight: 700;
        }

        .materials-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .materials-head h3 {
            margin: 0;
            font-size: 2rem;
            color: #0f172a;
            font-weight: 500;
            letter-spacing: -0.03em;
        }

        .materials-head p {
            margin: 10px 0 0;
            color: #64748b;
            line-height: 1.7;
            font-size: 0.94rem;
        }

        .materials-head-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .materials-back,
        .materials-button {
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

        .materials-back {
            background: #ffffff;
            color: #334155;
        }

        .materials-button {
            background: #b45309;
            color: #ffffff;
            border-color: #b45309;
            box-shadow: 0 12px 24px rgba(180, 83, 9, 0.18);
        }

        .materials-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .materials-summary-card {
            display: grid;
            gap: 16px;
            padding: 18px 18px 16px;
            border: 1px solid #dbe3ee;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.04);
        }

        .materials-summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .materials-summary-label {
            color: #374151;
            font-size: 0.73rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .materials-summary-value {
            display: block;
            color: #111827;
            font-size: 1.9rem;
            font-weight: 500;
            line-height: 1.25;
        }

        .materials-summary-note {
            color: #5f6b7a;
            font-size: 0.82rem;
        }

        .materials-summary-note.positive {
            color: #16a34a;
        }

        .materials-index-shell {
            display: grid;
            gap: 0;
            border-radius: 12px;
            border: 1px solid #dde4ee;
            background: #ffffff;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .materials-table-wrap {
            overflow-x: auto;
        }

        .materials-table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        .materials-table thead th {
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

        .materials-table tbody tr {
            border-bottom: 1px solid #edf1f5;
        }

        .materials-table tbody tr:hover {
            background: #fcfdff;
        }

        .materials-table td {
            padding: 14px 18px;
            vertical-align: middle;
            color: #111827;
        }

        .material-primary {
            display: block;
            color: #111827;
            font-size: 0.95rem;
            font-weight: 500;
            line-height: 1.35;
        }

        .material-secondary {
            display: block;
            margin-top: 4px;
            color: #5f6b7a;
            font-size: 0.79rem;
            line-height: 1.45;
        }

        .material-amount {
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

        .materials-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .materials-row-button {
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

        .materials-row-button.edit {
            background: #eff6ff;
            color: #1d4ed8;
            border-color: #bfdbfe;
        }

        .materials-row-button.delete {
            background: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }

        .materials-empty {
            padding: 30px 22px;
            text-align: center;
            color: #64748b;
        }

        .materials-modal {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.48);
            z-index: 80;
        }

        .materials-modal.is-open {
            display: flex;
        }

        .materials-modal-dialog {
            width: min(100%, 560px);
            display: grid;
            gap: 18px;
            padding: 24px;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 30px 60px rgba(15, 23, 42, 0.2);
        }

        .materials-modal-head,
        .materials-modal-actions {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .materials-modal-head h4 {
            margin: 0;
            color: #0f172a;
        }

        .materials-modal-head p {
            margin: 10px 0 0;
            color: #64748b;
            line-height: 1.7;
        }

        .materials-modal-close {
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

        .materials-modal-form,
        .materials-modal-field {
            display: grid;
            gap: 8px;
        }

        .materials-modal-field label {
            color: #475569;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .materials-modal-field input {
            width: 100%;
            border: 1px solid #d7dee8;
            border-radius: 12px;
            padding: 12px 14px;
            background: #ffffff;
            color: #0f172a;
            font: inherit;
        }

        .materials-modal-cancel,
        .materials-modal-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 16px;
            border-radius: 10px;
            border: 1px solid #d7dee8;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
        }

        .materials-modal-cancel {
            background: #ffffff;
            color: #334155;
        }

        .materials-modal-submit {
            background: #b45309;
            color: #ffffff;
            border-color: #b45309;
        }

        @media (max-width: 920px) {
            .materials-summary-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 720px) {
            .materials-page {
                padding: 18px;
            }

            .materials-head,
            .materials-modal-head,
            .materials-modal-actions {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <div class="materials-page">
        @if (session('status'))
            <div class="materials-alert">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="materials-error">{{ $errors->first() }}</div>
        @endif

        <div class="materials-head">
            <div>
                <h3>{{ $project->name }} Materials</h3>
                <p>Store purchased materials for this project and keep track of the total purchase value.</p>
            </div>

            <div class="materials-head-actions">
                <a href="{{ $backUrl }}" class="materials-back">Back to Project</a>
                <button type="button" class="materials-button" data-open-modal="materials-create-modal">Add Material</button>
            </div>
        </div>

        <section class="materials-summary-grid">
            <article class="materials-summary-card">
                <div class="materials-summary-top">
                    <span class="materials-summary-label">Total Value</span>
                    <span>TV</span>
                </div>
                <strong class="materials-summary-value">Rs. {{ number_format($totalMaterialValue, 2) }}</strong>
                <span class="materials-summary-note positive">All purchased material value</span>
            </article>

            <article class="materials-summary-card">
                <div class="materials-summary-top">
                    <span class="materials-summary-label">Today Purchase</span>
                    <span>TD</span>
                </div>
                <strong class="materials-summary-value">Rs. {{ number_format($todayMaterialValue, 2) }}</strong>
                <span class="materials-summary-note">Today added material entries</span>
            </article>

            <article class="materials-summary-card">
                <div class="materials-summary-top">
                    <span class="materials-summary-label">Material Entries</span>
                    <span>ME</span>
                </div>
                <strong class="materials-summary-value">{{ $materials->count() }}</strong>
                <span class="materials-summary-note">Stored purchase records for this project</span>
            </article>
        </section>

        <section class="materials-index-shell">
            <div class="materials-table-wrap">
                <table class="materials-table">
                    <thead>
                        <tr>
                            <th>Material Name</th>
                            <th>Price</th>
                            <th>Purchase Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($materials as $material)
                            <tr>
                                <td>
                                    <span class="material-primary">{{ $material->material_name }}</span>
                                    <span class="material-secondary">Project purchase entry</span>
                                </td>
                                <td>
                                    <span class="material-amount">Rs. {{ number_format((float) $material->price, 2) }}</span>
                                </td>
                                <td>
                                    <span class="material-primary">{{ optional($material->purchase_date)->format('M d, Y') ?: '-' }}</span>
                                </td>
                                <td>
                                    <div class="materials-actions">
                                        <button
                                            type="button"
                                            class="materials-row-button edit js-material-edit"
                                            data-action="{{ route('dashboard.projects.materials.update', [$project, $material]) }}"
                                            data-material-name="{{ $material->material_name }}"
                                            data-price="{{ number_format((float) $material->price, 2, '.', '') }}"
                                            data-purchase-date="{{ optional($material->purchase_date)->format('Y-m-d') }}"
                                        >
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('dashboard.projects.materials.delete', [$project, $material]) }}" onsubmit="return confirm('Delete this material entry?')">
                                            @csrf
                                            <button type="submit" class="materials-row-button delete">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="materials-empty">No material purchases added for this project yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div class="materials-modal" id="materials-create-modal">
        <div class="materials-modal-dialog">
            <div class="materials-modal-head">
                <div>
                    <h4>Add Material</h4>
                    <p>Save a project material purchase with price and purchase date.</p>
                </div>
                <button type="button" class="materials-modal-close" data-close-modal="materials-create-modal">Close</button>
            </div>

            <form method="POST" action="{{ route('dashboard.projects.materials.store', $project) }}" class="materials-modal-form">
                @csrf
                <input type="hidden" name="form_mode" value="create">

                <div class="materials-modal-field">
                    <label for="create_material_name">Material Name</label>
                    <input id="create_material_name" type="text" name="material_name" value="{{ old('form_mode') === 'create' ? old('material_name') : '' }}" required>
                </div>

                <div class="materials-modal-field">
                    <label for="create_price">Price</label>
                    <input id="create_price" type="number" step="0.01" min="0" name="price" value="{{ old('form_mode') === 'create' ? old('price') : '' }}" required>
                </div>

                <div class="materials-modal-field">
                    <label for="create_purchase_date">Purchase Date</label>
                    <input id="create_purchase_date" type="date" name="purchase_date" value="{{ old('form_mode') === 'create' ? old('purchase_date') : now()->toDateString() }}" required>
                </div>

                <div class="materials-modal-actions">
                    <button type="button" class="materials-modal-cancel" data-close-modal="materials-create-modal">Cancel</button>
                    <button type="submit" class="materials-modal-submit">Save Material</button>
                </div>
            </form>
        </div>
    </div>

    <div class="materials-modal" id="materials-edit-modal">
        <div class="materials-modal-dialog">
            <div class="materials-modal-head">
                <div>
                    <h4>Edit Material</h4>
                    <p>Update the saved material purchase details.</p>
                </div>
                <button type="button" class="materials-modal-close" data-close-modal="materials-edit-modal">Close</button>
            </div>

            <form method="POST" action="#" class="materials-modal-form" id="materials-edit-form">
                @csrf
                <input type="hidden" name="form_mode" value="edit">

                <div class="materials-modal-field">
                    <label for="edit_material_name">Material Name</label>
                    <input id="edit_material_name" type="text" name="material_name" value="{{ old('form_mode') === 'edit' ? old('material_name') : '' }}" required>
                </div>

                <div class="materials-modal-field">
                    <label for="edit_price">Price</label>
                    <input id="edit_price" type="number" step="0.01" min="0" name="price" value="{{ old('form_mode') === 'edit' ? old('price') : '' }}" required>
                </div>

                <div class="materials-modal-field">
                    <label for="edit_purchase_date">Purchase Date</label>
                    <input id="edit_purchase_date" type="date" name="purchase_date" value="{{ old('form_mode') === 'edit' ? old('purchase_date') : now()->toDateString() }}" required>
                </div>

                <div class="materials-modal-actions">
                    <button type="button" class="materials-modal-cancel" data-close-modal="materials-edit-modal">Cancel</button>
                    <button type="submit" class="materials-modal-submit">Update Material</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const editForm = document.getElementById('materials-edit-form');

            const openModal = (modalId) => {
                const modal = document.getElementById(modalId);
                if (modal) {
                    modal.classList.add('is-open');
                }
            };

            const closeModal = (modalId) => {
                const modal = document.getElementById(modalId);
                if (modal) {
                    modal.classList.remove('is-open');
                }
            };

            document.querySelectorAll('[data-open-modal]').forEach((button) => {
                button.addEventListener('click', () => openModal(button.dataset.openModal));
            });

            document.querySelectorAll('[data-close-modal]').forEach((button) => {
                button.addEventListener('click', () => closeModal(button.dataset.closeModal));
            });

            document.querySelectorAll('.materials-modal').forEach((modal) => {
                modal.addEventListener('click', (event) => {
                    if (event.target === modal) {
                        modal.classList.remove('is-open');
                    }
                });
            });

            document.querySelectorAll('.js-material-edit').forEach((button) => {
                button.addEventListener('click', () => {
                    editForm.action = button.dataset.action;
                    document.getElementById('edit_material_name').value = button.dataset.materialName || '';
                    document.getElementById('edit_price').value = button.dataset.price || '';
                    document.getElementById('edit_purchase_date').value = button.dataset.purchaseDate || '';
                    openModal('materials-edit-modal');
                });
            });

            @if (old('form_mode') === 'create' && $errors->any())
                openModal('materials-create-modal');
            @endif

            @if (old('form_mode') === 'edit' && $errors->any())
                openModal('materials-edit-modal');
            @endif
        })();
    </script>
@endsection
