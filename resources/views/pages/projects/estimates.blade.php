@extends('layouts.dashboard')

@section('content')
    @php
        $builderState = $importedEstimateState ?? $estimate?->data;
        $builderSheetName = $importedEstimateState['sheetName'] ?? $estimate?->sheet_name ?? 'Estimate Sheet';
        $builderCurrencyLabel = $importedEstimateState['currencyLabel'] ?? $estimate?->currency_label ?? 'INR';
        $builderTotalColumn = $importedEstimateState['totalColumnId'] ?? $estimate?->total_column_id ?? 'amount';
        $hasImportedState = ! empty($importedEstimateState);
    @endphp

    <style>
        .estimates-page {
            display: grid;
            gap: 14px;
            padding: 16px;
            background: #f4f7f8;
        }

        .estimates-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .estimates-alert {
            padding: 14px 16px;
            border-radius: 18px;
            background: rgba(72, 160, 117, 0.12);
            border: 1px solid rgba(72, 160, 117, 0.22);
            color: #1c6a46;
            font-weight: 700;
        }

        .estimates-error {
            padding: 14px 16px;
            border-radius: 18px;
            background: rgba(181, 53, 53, 0.08);
            border: 1px solid rgba(181, 53, 53, 0.16);
            color: #8f1f1f;
            font-weight: 700;
        }

        .estimates-head h3 {
            margin: 0;
            font-size: 1.3rem;
            color: #17313a;
        }

        .estimates-head p {
            margin: 4px 0 0;
            color: #5b6f76;
            line-height: 1.35;
            font-size: 0.82rem;
        }

        .estimates-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border-radius: 12px;
            background: #ffffff;
            color: #214653;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 700;
            white-space: nowrap;
            border: 1px solid rgba(33, 70, 83, 0.12);
        }

        .estimates-shell {
            display: grid;
            gap: 12px;
            padding: 14px;
            border: 1px solid rgba(35, 62, 73, 0.1);
            border-radius: 22px;
            background: #ffffff;
            box-shadow: 0 14px 34px rgba(23, 49, 58, 0.08);
        }

        .estimates-shell.is-fullscreen {
            position: fixed;
            inset: 0;
            z-index: 120;
            border-radius: 0;
            padding: 16px;
            gap: 14px;
            overflow: auto;
        }

        .estimates-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(35, 62, 73, 0.08);
        }

        .estimates-toolbar-title {
            display: grid;
            gap: 4px;
        }

        .estimates-toolbar-title h4 {
            margin: 0;
            font-size: 0.92rem;
            color: #17313a;
        }

        .estimates-toolbar-title p {
            margin: 0;
            color: #6b7d84;
            font-size: 0.76rem;
        }

        .estimates-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .estimates-button,
        .estimates-button-secondary {
            border: 0;
            border-radius: 10px;
            padding: 7px 10px;
            font: inherit;
            font-weight: 700;
            font-size: 0.78rem;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
            text-decoration: none;
        }

        .estimates-button {
            background: #1f6170;
            color: #f8fdfe;
            box-shadow: 0 8px 18px rgba(31, 97, 112, 0.18);
        }

        .estimates-button-secondary {
            background: #ffffff;
            color: #214653;
            border: 1px solid rgba(33, 70, 83, 0.14);
        }

        .estimates-settings {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .estimates-import-card {
            display: grid;
            gap: 10px;
            padding: 12px;
            border-radius: 16px;
            border: 1px dashed rgba(31, 97, 112, 0.24);
            background: #f4f9fa;
        }

        .estimates-import-card h5 {
            margin: 0;
            color: #17313a;
            font-size: 0.88rem;
        }

        .estimates-import-card p {
            margin: 0;
            color: #5b6f76;
            font-size: 0.76rem;
            line-height: 1.55;
        }

        .estimates-import-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .estimates-import-note {
            color: #5b6f76;
            font-size: 0.74rem;
            line-height: 1.5;
        }

        .estimates-setting-card {
            display: grid;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 14px;
            border: 1px solid rgba(35, 62, 73, 0.1);
            background: #f9fbfb;
        }

        .estimates-setting-card label,
        .estimates-summary-label {
            color: #60737a;
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .estimates-setting-card input,
        .estimates-setting-card select {
            width: 100%;
            border: 1px solid rgba(33, 70, 83, 0.14);
            border-radius: 10px;
            padding: 8px 10px;
            background: #ffffff;
            color: #214653;
            font: inherit;
            font-size: 0.8rem;
        }

        .estimates-sheet {
            display: grid;
            gap: 10px;
            padding: 12px;
            border-radius: 16px;
            background: #f8fbfb;
            border: 1px solid rgba(35, 62, 73, 0.08);
        }

        .estimates-sheet-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .estimates-sheet-head h5 {
            margin: 0;
            font-size: 0.9rem;
            color: #17313a;
        }

        .estimates-table-wrap {
            overflow-x: auto;
            max-height: 70vh;
            border-radius: 16px;
            border: 1px solid rgba(35, 62, 73, 0.08);
            background: #ffffff;
        }

        .estimates-shell.is-fullscreen .estimates-table-wrap {
            max-height: calc(100vh - 230px);
        }

        .estimates-table {
            width: 100%;
            min-width: 980px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .estimates-table th,
        .estimates-table td {
            padding: 6px;
            border-bottom: 1px solid rgba(35, 62, 73, 0.08);
            vertical-align: top;
            background: #ffffff;
        }

        .estimates-table th {
            position: sticky;
            top: 0;
            z-index: 1;
            background: #eef4f5;
        }

        .estimates-table input,
        .estimates-table select {
            width: 100%;
            border: 1px solid rgba(33, 70, 83, 0.12);
            border-radius: 8px;
            padding: 6px 8px;
            background: #fff;
            color: #214653;
            font: inherit;
            font-size: 0.78rem;
        }

        .estimates-table th.estimates-row-label,
        .estimates-table td.estimates-row-label {
            min-width: 74px;
            text-align: center;
            background: #edf3f4;
            color: #214653;
            font-weight: 700;
        }

        .estimates-table th.estimates-row-actions,
        .estimates-table td.estimates-row-actions {
            min-width: 128px;
            text-align: center;
            background: #f3f7f8;
        }

        .column-header {
            display: grid;
            gap: 6px;
        }

        .column-header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .column-meta {
            color: #73858b;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .icon-button {
            border: 0;
            width: 26px;
            height: 26px;
            border-radius: 8px;
            background: #edf3f4;
            color: #214653;
            font: inherit;
            font-size: 0.76rem;
            font-weight: 900;
            cursor: pointer;
        }

        .icon-button-danger {
            background: rgba(184, 72, 72, 0.12);
            color: #9e3030;
        }

        .icon-button-add {
            background: rgba(44, 133, 92, 0.14);
            color: #1f7a53;
        }

        .row-action-group {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .estimates-footer {
            position: sticky;
            bottom: 0;
            z-index: 20;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 12px;
            border-radius: 14px;
            border: 1px solid rgba(35, 62, 73, 0.12);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 20px rgba(23, 49, 58, 0.08);
        }

        .estimates-footer-actions,
        .estimates-footer-summary {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .estimates-footer .estimates-button,
        .estimates-footer .estimates-button-secondary {
            box-shadow: none;
            padding: 8px 12px;
            font-size: 0.9rem;
        }

        .estimates-footer .estimates-button-secondary {
            background: #ffffff;
            color: #214653;
            border-color: rgba(33, 70, 83, 0.14);
        }

        .estimates-footer .estimates-button {
            background: #1f6170;
            color: #f8fdfe;
        }

        .estimates-summary-chip {
            display: grid;
            gap: 2px;
            padding: 6px 10px;
            border-radius: 12px;
            background: #f3f7f8;
            color: #214653;
            min-width: 160px;
        }

        .estimates-summary-chip-label {
            color: #73858b;
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .estimates-summary-value {
            font-size: 0.88rem;
            font-weight: 800;
            letter-spacing: 0.02em;
        }

        .estimates-summary-note {
            color: #6b7d84;
            font-size: 0.72rem;
        }

        .estimates-empty {
            padding: 18px;
            border-radius: 16px;
            border: 1px dashed rgba(33, 70, 83, 0.18);
            background: #ffffff;
            text-align: center;
            color: #5b6f76;
            font-size: 0.78rem;
        }

        @media (max-width: 1080px) {
            .estimates-settings {
                grid-template-columns: 1fr;
            }

            .estimates-footer {
                flex-direction: column;
                align-items: stretch;
            }
        }

        @media (max-width: 720px) {
            .estimates-page {
                padding: 14px;
            }

            .estimates-head,
            .estimates-toolbar,
            .estimates-sheet-head {
                flex-direction: column;
                align-items: flex-start;
            }

            .estimates-actions,
            .estimates-footer-actions,
            .estimates-footer-summary {
                width: 100%;
            }
        }
    </style>

    <div class="estimates-page">
        @if (session('status'))
            <div class="estimates-alert">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="estimates-error">{{ $errors->first() }}</div>
        @endif

        <div class="estimates-head">
            <div>
                <h3>{{ $project->name }} Estimates</h3>
                <p>Estimate builder</p>
            </div>

            <a href="{{ $backUrl }}" class="estimates-back">Back to Project</a>
        </div>

        <section
            class="estimates-shell"
            data-estimate-builder
            data-project-id="{{ $project->id }}"
            data-estimate-id="{{ $estimate?->id ?? 'draft' }}"
            data-server-sheet-name="{{ $builderSheetName }}"
            data-server-currency="{{ $builderCurrencyLabel }}"
            data-server-total-column="{{ $builderTotalColumn }}"
            data-has-imported-state="{{ $hasImportedState ? '1' : '0' }}"
        >
            <script type="application/json" data-estimate-server-state>@json($builderState)</script>

            <div class="estimates-toolbar">
                <div class="estimates-toolbar-title">
                    <h4>{{ $estimate ? 'Edit Estimate' : 'New Estimate' }}</h4>
                </div>

                <div class="estimates-actions">
                    <a href="{{ route('dashboard.projects.estimate.builder', $project) }}" class="estimates-button-secondary">New Estimate</a>
                    <button type="button" class="estimates-button-secondary" data-toggle-fullscreen>Full Screen</button>
                    <button type="button" class="estimates-button-secondary" data-reset-sheet>Reset Sheet</button>
                    <button type="button" class="estimates-button" data-add-column>Add Column</button>
                    <button type="button" class="estimates-button" data-add-row>Add Row</button>
                </div>
            </div>

            <form method="POST" action="{{ route('dashboard.projects.estimates.import', $project) }}" enctype="multipart/form-data" data-import-form>
                @csrf
                <input type="hidden" name="estimate_id" value="{{ $estimate?->id }}">
                <input type="file" name="estimate_import_file" accept=".xlsx,.csv,.txt" hidden data-import-input>

                <div class="estimates-import-card">
                    <div>
                        <h5>Import Excel Estimate</h5>
                        <p>Upload `.xlsx` or `.csv` with the first row as headers. After import, choose the final amount column and save to generate the estimate PDF.</p>
                    </div>

                    <div class="estimates-import-actions">
                        <button type="button" class="estimates-button-secondary" data-import-trigger>Import Sheet</button>
                        @if (! empty($importedEstimateMeta['file_name']))
                            <span class="estimates-import-note">Last imported: {{ $importedEstimateMeta['file_name'] }}</span>
                        @else
                            <span class="estimates-import-note">Imported headers will automatically become estimate columns.</span>
                        @endif
                    </div>
                </div>
            </form>

            <form method="POST" action="{{ route('dashboard.projects.estimates.store', $project) }}" data-estimate-form hidden>
                @csrf
                <input type="hidden" name="estimate_id" value="{{ $estimate?->id }}" data-estimate-id>
                <input type="hidden" name="sheet_name" data-save-sheet-name>
                <input type="hidden" name="currency_label" data-save-currency-label>
                <input type="hidden" name="total_column_id" data-save-total-column>
                <input type="hidden" name="estimate_data" data-save-estimate-json>
            </form>

            <div class="estimates-settings">
                <div class="estimates-setting-card">
                    <label for="estimate-sheet-name">Sheet Name</label>
                    <input id="estimate-sheet-name" type="text" value="Estimate Sheet" data-sheet-name>
                </div>

                <div class="estimates-setting-card">
                    <label for="estimate-currency-label">Currency Label</label>
                    <input id="estimate-currency-label" type="text" value="INR" data-currency-label>
                </div>

                <div class="estimates-setting-card">
                    <label for="estimate-total-column">Total Uses Column</label>
                    <select id="estimate-total-column" data-total-column></select>
                </div>
            </div>

            <div class="estimates-sheet">
                <div class="estimates-sheet-head">
                    <h5 data-sheet-title>Estimate Sheet</h5>
                </div>

                <div class="estimates-table-wrap">
                    <table class="estimates-table">
                        <thead data-estimate-head></thead>
                        <tbody data-estimate-body></tbody>
                    </table>
                </div>

                <div class="estimates-empty" data-empty-state hidden>
                    No rows added yet. Click <strong>Add Row</strong> to start entering estimate values.
                </div>
            </div>

            <div class="estimates-footer">
                <div class="estimates-footer-summary">
                    <div class="estimates-summary-chip">
                        <span class="estimates-summary-chip-label">Final Amount</span>
                        <div class="estimates-summary-value" data-final-total>INR 0.00</div>
                    </div>
                    <div class="estimates-summary-note" data-total-note>
                        Select the column that should be treated as the estimate total.
                    </div>
                </div>

                <div class="estimates-footer-actions">
                    @if ($estimate)
                        <a href="{{ route('dashboard.projects.estimates.pdf', [$project, $estimate]) }}" class="estimates-button-secondary" target="_blank" rel="noopener">View PDF</a>
                    @else
                        <button type="button" class="estimates-button-secondary" disabled>View PDF</button>
                    @endif
                    <button type="button" class="estimates-button" data-save-sheet>{{ $estimate ? 'Update Estimate' : 'Save Estimate' }}</button>
                </div>
            </div>

        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const builder = document.querySelector('[data-estimate-builder]');

            if (!builder) {
                return;
            }

            const storageKey = 'project-estimate-sheet-' + builder.dataset.projectId + '-' + builder.dataset.estimateId;
            const serverState = readServerState();
            const hasImportedState = builder.dataset.hasImportedState === '1';
            const defaultState = {
                sheetName: builder.dataset.serverSheetName || 'Estimate Sheet',
                currencyLabel: builder.dataset.serverCurrency || 'INR',
                totalColumnId: builder.dataset.serverTotalColumn || 'amount',
                columns: serverState && Array.isArray(serverState.columns) && serverState.columns.length
                    ? serverState.columns
                    : [
                        { id: 'item', label: 'Item' },
                        { id: 'unit', label: 'Unit' },
                        { id: 'qty', label: 'Qty' },
                        { id: 'rate', label: 'Rate' },
                        { id: 'amount', label: 'Amount' }
                    ],
                rows: serverState && Array.isArray(serverState.rows) && serverState.rows.length
                    ? serverState.rows
                    : [
                        { id: createId('row'), cells: { item: '', unit: '', qty: '', rate: '', amount: '' } }
                    ]
            };

            let state = loadState();

            const head = builder.querySelector('[data-estimate-head]');
            const body = builder.querySelector('[data-estimate-body]');
            const totalColumnSelect = builder.querySelector('[data-total-column]');
            const sheetNameInput = builder.querySelector('[data-sheet-name]');
            const currencyInput = builder.querySelector('[data-currency-label]');
            const sheetTitle = builder.querySelector('[data-sheet-title]');
            const finalTotal = builder.querySelector('[data-final-total]');
            const totalNote = builder.querySelector('[data-total-note]');
            const emptyState = builder.querySelector('[data-empty-state]');
            const fullscreenButton = builder.querySelector('[data-toggle-fullscreen]');
            const saveButton = builder.querySelector('[data-save-sheet]');
            const estimateForm = builder.querySelector('[data-estimate-form]');
            const importForm = builder.querySelector('[data-import-form]');
            const importInput = importForm ? importForm.querySelector('[data-import-input]') : null;
            const importTrigger = importForm ? importForm.querySelector('[data-import-trigger]') : null;
            const saveSheetName = builder.querySelector('[data-save-sheet-name]');
            const saveCurrencyLabel = builder.querySelector('[data-save-currency-label]');
            const saveTotalColumn = builder.querySelector('[data-save-total-column]');
            const saveEstimateJson = builder.querySelector('[data-save-estimate-json]');

            if (importTrigger && importInput) {
                importTrigger.addEventListener('click', function () {
                    importInput.click();
                });

                importInput.addEventListener('change', function () {
                    if (importInput.files && importInput.files.length > 0) {
                        importForm.submit();
                    }
                });
            }

            saveButton.addEventListener('click', function () {
                saveSheetName.value = state.sheetName || 'Estimate Sheet';
                saveCurrencyLabel.value = state.currencyLabel || 'INR';
                saveTotalColumn.value = state.totalColumnId || '';
                saveEstimateJson.value = JSON.stringify(state);
                estimateForm.submit();
            });

            fullscreenButton.addEventListener('click', function () {
                const isFullscreen = builder.classList.toggle('is-fullscreen');
                fullscreenButton.textContent = isFullscreen ? 'Exit Full Screen' : 'Full Screen';
                document.body.style.overflow = isFullscreen ? 'hidden' : '';
            });

            builder.querySelector('[data-add-column]').addEventListener('click', function () {
                const nextIndex = state.columns.length + 1;
                const columnId = createId('col');

                state.columns.push({
                    id: columnId,
                    label: 'Column ' + nextIndex
                });

                state.rows = state.rows.map(function (row) {
                    row.cells[columnId] = '';
                    return row;
                });

                if (!state.totalColumnId) {
                    state.totalColumnId = columnId;
                }

                persistAndRender();
            });

            builder.querySelector('[data-add-row]').addEventListener('click', function () {
                state.rows.push(createEmptyRow());
                persistAndRender();
            });

            builder.querySelector('[data-reset-sheet]').addEventListener('click', function () {
                state = cloneState(defaultState);
                persistAndRender();
            });

            sheetNameInput.addEventListener('input', function () {
                state.sheetName = sheetNameInput.value || 'Estimate Sheet';
                sheetTitle.textContent = state.sheetName || 'Estimate Sheet';
                saveState();
            });

            currencyInput.addEventListener('input', function () {
                state.currencyLabel = currencyInput.value || 'INR';
                renderSummary();
                saveState();
            });

            totalColumnSelect.addEventListener('change', function () {
                state.totalColumnId = totalColumnSelect.value;
                renderSummary();
                saveState();
            });

            function render() {
                sheetNameInput.value = state.sheetName;
                currencyInput.value = state.currencyLabel;
                sheetTitle.textContent = state.sheetName || 'Estimate Sheet';

                renderTotalColumnOptions();
                renderTable();
                renderSummary();
                emptyState.hidden = state.rows.length > 0;
            }

            function renderTotalColumnOptions() {
                totalColumnSelect.innerHTML = '';

                state.columns.forEach(function (column) {
                    const option = document.createElement('option');
                    option.value = column.id;
                    option.textContent = column.label || 'Untitled Column';
                    totalColumnSelect.appendChild(option);
                });

                if (!state.columns.some(function (column) { return column.id === state.totalColumnId; })) {
                    state.totalColumnId = state.columns[0] ? state.columns[0].id : '';
                }

                totalColumnSelect.value = state.totalColumnId;
            }

            function updateTotalColumnOptionLabels() {
                Array.from(totalColumnSelect.options).forEach(function (option) {
                    const matchingColumn = state.columns.find(function (column) {
                        return column.id === option.value;
                    });

                    if (matchingColumn) {
                        option.textContent = matchingColumn.label || 'Untitled Column';
                    }
                });
            }

            function renderTable() {
                head.innerHTML = '';
                body.innerHTML = '';

                const headRow = document.createElement('tr');

                headRow.appendChild(createStaticHeadCell('#', 'estimates-row-label'));

                state.columns.forEach(function (column, index) {
                    const th = document.createElement('th');
                    const wrapper = document.createElement('div');
                    wrapper.className = 'column-header';

                    const top = document.createElement('div');
                    top.className = 'column-header-top';

                    const meta = document.createElement('span');
                    meta.className = 'column-meta';
                    meta.textContent = 'Column ' + (index + 1);

                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.className = 'icon-button icon-button-danger';
                    removeButton.textContent = 'X';
                    removeButton.title = 'Remove column';
                    removeButton.addEventListener('click', function () {
                        removeColumn(column.id);
                    });

                    const input = document.createElement('input');
                    input.type = 'text';
                    input.value = column.label;
                    input.placeholder = 'Header name';
                    input.addEventListener('input', function () {
                        column.label = input.value;
                        updateTotalColumnOptionLabels();
                        renderSummary();
                        saveState();
                    });

                    top.appendChild(meta);
                    top.appendChild(removeButton);
                    wrapper.appendChild(top);
                    wrapper.appendChild(input);
                    th.appendChild(wrapper);
                    headRow.appendChild(th);
                });

                headRow.appendChild(createStaticHeadCell('Row', 'estimates-row-actions'));
                head.appendChild(headRow);

                state.rows.forEach(function (row, rowIndex) {
                    const tr = document.createElement('tr');

                    const rowNumber = document.createElement('td');
                    rowNumber.className = 'estimates-row-label';
                    rowNumber.textContent = rowIndex + 1;
                    tr.appendChild(rowNumber);

                    state.columns.forEach(function (column) {
                        const td = document.createElement('td');
                        const input = document.createElement('input');
                        input.type = 'text';
                        input.value = row.cells[column.id] || '';
                        input.placeholder = 'Enter value';
                        input.addEventListener('input', function () {
                            row.cells[column.id] = input.value;
                            renderSummary();
                            saveState();
                        });
                        td.appendChild(input);
                        tr.appendChild(td);
                    });

                    const actions = document.createElement('td');
                    actions.className = 'estimates-row-actions';

                    const actionGroup = document.createElement('div');
                    actionGroup.className = 'row-action-group';

                    const addButton = document.createElement('button');
                    addButton.type = 'button';
                    addButton.className = 'icon-button icon-button-add';
                    addButton.textContent = '+';
                    addButton.title = 'Add row below';
                    addButton.addEventListener('click', function () {
                        state.rows.splice(rowIndex + 1, 0, createEmptyRow());
                        persistAndRender();
                    });

                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.className = 'icon-button icon-button-danger';
                    removeButton.textContent = 'X';
                    removeButton.title = 'Remove row';
                    removeButton.addEventListener('click', function () {
                        state.rows = state.rows.filter(function (entry) {
                            return entry.id !== row.id;
                        });
                        persistAndRender();
                    });

                    actionGroup.appendChild(addButton);
                    actionGroup.appendChild(removeButton);
                    actions.appendChild(actionGroup);
                    tr.appendChild(actions);
                    body.appendChild(tr);
                });
            }

            function renderSummary() {
                const totalColumn = state.columns.find(function (column) {
                    return column.id === state.totalColumnId;
                });

                const total = state.rows.reduce(function (sum, row) {
                    return sum + parseNumber(row.cells[state.totalColumnId]);
                }, 0);

                finalTotal.textContent = (state.currencyLabel || 'INR') + ' ' + total.toLocaleString('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });

                totalNote.textContent = totalColumn
                    ? 'Current total is calculated from "' + (totalColumn.label || 'Untitled Column') + '" column.'
                    : 'Select the column that should be treated as the estimate total.';
            }

            function removeColumn(columnId) {
                if (state.columns.length === 1) {
                    return;
                }

                state.columns = state.columns.filter(function (column) {
                    return column.id !== columnId;
                });

                state.rows = state.rows.map(function (row) {
                    delete row.cells[columnId];
                    return row;
                });

                if (state.totalColumnId === columnId) {
                    state.totalColumnId = state.columns[0] ? state.columns[0].id : '';
                }

                persistAndRender();
            }

            function createEmptyRow() {
                const cells = {};

                state.columns.forEach(function (column) {
                    cells[column.id] = '';
                });

                return { id: createId('row'), cells: cells };
            }

            function createStaticHeadCell(label, className) {
                const th = document.createElement('th');
                th.className = className;
                th.textContent = label;
                return th;
            }

            function persistAndRender() {
                saveState();
                render();
            }

            function saveState() {
                localStorage.setItem(storageKey, JSON.stringify(state));
            }

            function loadState() {
                if (hasImportedState && serverState && Array.isArray(serverState.columns) && Array.isArray(serverState.rows)) {
                    const importedState = normalizeState(serverState);
                    localStorage.setItem(storageKey, JSON.stringify(importedState));
                    return importedState;
                }

                try {
                    const saved = JSON.parse(localStorage.getItem(storageKey));

                    if (!saved || !Array.isArray(saved.columns) || !Array.isArray(saved.rows)) {
                        return cloneState(defaultState);
                    }

                    return normalizeState(saved);
                } catch (error) {
                    return cloneState(defaultState);
                }
            }

            function normalizeState(saved) {
                const normalized = {
                    sheetName: saved.sheetName || defaultState.sheetName,
                    currencyLabel: saved.currencyLabel || defaultState.currencyLabel,
                    totalColumnId: saved.totalColumnId || defaultState.totalColumnId,
                    columns: saved.columns.length ? saved.columns : cloneState(defaultState.columns),
                    rows: saved.rows.length ? saved.rows : cloneState(defaultState.rows)
                };

                normalized.rows = normalized.rows.map(function (row) {
                    const cells = {};

                    normalized.columns.forEach(function (column) {
                        cells[column.id] = row.cells && Object.prototype.hasOwnProperty.call(row.cells, column.id)
                            ? row.cells[column.id]
                            : '';
                    });

                    return {
                        id: row.id || createId('row'),
                        cells: cells
                    };
                });

                return normalized;
            }

            function parseNumber(value) {
                if (typeof value !== 'string' && typeof value !== 'number') {
                    return 0;
                }

                const cleaned = String(value).replace(/[^0-9.-]/g, '');
                const parsed = Number(cleaned);

                return Number.isFinite(parsed) ? parsed : 0;
            }

            function createId(prefix) {
                return prefix + '-' + Math.random().toString(36).slice(2, 10);
            }

            function cloneState(value) {
                return JSON.parse(JSON.stringify(value));
            }

            function readServerState() {
                const stateNode = builder.querySelector('[data-estimate-server-state]');

                if (!stateNode) {
                    return null;
                }

                try {
                    return JSON.parse(stateNode.textContent || 'null');
                } catch (error) {
                    return null;
                }
            }

            render();
        });
    </script>
@endsection
