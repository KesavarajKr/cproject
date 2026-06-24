@extends('layouts.dashboard')

@section('content')
    @php
        $vendorCollection = $vendors->getCollection();
        $activeVendors = $vendorCollection->where('status', 'active')->count();
        $trackedProducts = $vendorCollection->sum(fn ($vendor) => count($vendor->products ?? []));
        $companiesCount = $vendorCollection->filter(fn ($vendor) => filled($vendor->company_name))->count();
        $isSuperAdmin = auth()->user()->isSuperAdmin();
        $oldProducts = old('products', [['name' => '', 'price' => '']]);
    @endphp

    <style>
        .vendors-page {
            display: grid;
            gap: 18px;
        }

        .vendors-alert,
        .vendors-error {
            padding: 12px 16px;
            border-radius: 12px;
            font-weight: 700;
            border: 1px solid transparent;
        }

        .vendors-alert {
            background: #eefaf2;
            color: #147a3f;
            border-color: #d8efdf;
        }

        .vendors-error {
            background: #fff1f2;
            color: #be123c;
            border-color: #fecdd3;
        }

        .vendors-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .vendors-head h3 {
            margin: 0;
            color: #0f172a;
            font-size: 1.95rem;
        }

        .vendors-head p {
            margin: 8px 0 0;
            color: #64748b;
            line-height: 1.7;
        }

        .vendors-add-button,
        .vendors-modal-close,
        .vendors-cancel-button,
        .vendors-submit-button,
        .vendor-action-button,
        .vendor-delete-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid transparent;
            border-radius: 10px;
            font: inherit;
            cursor: pointer;
            text-decoration: none;
        }

        .vendors-add-button,
        .vendors-submit-button {
            padding: 11px 16px;
            background: #b45309;
            color: #ffffff;
            font-weight: 800;
            box-shadow: 0 12px 24px rgba(180, 83, 9, 0.16);
        }

        .vendors-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .vendors-summary-card {
            display: grid;
            gap: 14px;
            padding: 18px;
            border: 1px solid #dbe3ee;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.05);
        }

        .vendors-summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .vendors-summary-label {
            color: #334155;
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .vendors-summary-code {
            color: #0f172a;
            font-size: 0.9rem;
            font-weight: 700;
        }

        .vendors-summary-card strong {
            color: #0f172a;
            font-size: 1.9rem;
            font-weight: 600;
        }

        .vendors-summary-note {
            color: #64748b;
            font-size: 0.84rem;
        }

        .vendors-summary-note.positive {
            color: #16a34a;
        }

        .vendors-summary-note.warning {
            color: #c2410c;
        }

        .vendors-shell {
            border: 1px solid #dde4ee;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .vendors-table-wrap {
            overflow-x: auto;
        }

        .vendors-table {
            width: 100%;
            min-width: 1220px;
            border-collapse: collapse;
        }

        .vendors-table thead th {
            padding: 16px 18px;
            background: #f9fbfd;
            border-bottom: 1px solid #e5eaf1;
            color: #64748b;
            text-align: left;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .vendors-table tbody tr {
            border-bottom: 1px solid #edf1f5;
        }

        .vendors-table tbody tr:hover {
            background: #fcfdff;
        }

        .vendors-table td {
            padding: 14px 18px;
            vertical-align: middle;
            color: #111827;
        }

        .vendor-person-cell {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .vendor-avatar {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #1f2937;
            color: #ffffff;
            font-size: 0.8rem;
            font-weight: 800;
            flex: 0 0 auto;
        }

        .vendor-primary {
            display: block;
            color: #111827;
            font-size: 0.95rem;
            font-weight: 600;
            line-height: 1.35;
        }

        .vendor-secondary {
            display: block;
            margin-top: 3px;
            color: #64748b;
            font-size: 0.82rem;
            line-height: 1.4;
        }

        .vendor-address {
            color: #475569;
            font-size: 0.84rem;
            line-height: 1.65;
            max-width: 240px;
        }

        .vendor-products-pill,
        .vendor-status-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .vendor-products-pill {
            background: #f8fafc;
            border: 1px solid #dbe3ee;
            color: #0f172a;
        }

        .vendor-status-pill.active {
            background: #eef4ff;
            color: #2563eb;
        }

        .vendor-status-pill.inactive {
            background: #fff1f2;
            color: #e11d48;
        }

        .vendor-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: wrap;
        }

        .vendor-action-button,
        .vendor-delete-button {
            min-width: 35px;
            height: 32px;
            padding: 0 10px;
            border-radius: 8px;
            background: #ffffff;
        }

        .vendor-action-button {
            border-color: #d7dee8;
            color: #334155;
        }

        .vendor-delete-button {
            border-color: #fecaca;
            color: #dc2626;
        }

        .vendor-action-button:hover {
            background: #f8fafc;
        }

        .vendor-delete-button:hover {
            background: #fff5f5;
        }

        .vendor-action-icon {
            width: 15px;
            height: 15px;
            flex: 0 0 auto;
        }

        .vendors-empty {
            padding: 30px 24px;
            color: #64748b;
            text-align: center;
        }

        .vendors-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 18px;
            background: #fcfdff;
            border-top: 1px solid #e8edf4;
            flex-wrap: wrap;
        }

        .vendors-pagination-text {
            color: #64748b;
            font-size: 0.86rem;
        }

        .vendors-pagination-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .vendors-pagination-links .page-link,
        .vendors-pagination-links .page-link-active {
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

        .vendors-pagination-links .page-link {
            border: 1px solid #dbe3ee;
            color: #334155;
            background: #ffffff;
        }

        .vendors-pagination-links .page-link-active {
            background: #0f172a;
            color: #ffffff;
        }

        .vendors-modal {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(15, 23, 42, 0.6);
            z-index: 90;
        }

        .vendors-modal.is-open {
            display: flex;
        }

        .vendors-modal-dialog {
            width: min(100%, 1320px);
            height: calc(100vh - 48px);
            max-height: calc(100vh - 48px);
            overflow-y: auto;
            display: grid;
            gap: 18px;
            padding: 26px;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 28px 60px rgba(15, 23, 42, 0.22);
        }

        .vendors-modal-head,
        .vendors-modal-actions,
        .vendor-products-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .vendors-modal-head h4,
        .vendor-products-head h5 {
            margin: 0;
        }

        .vendors-modal-head p {
            margin: 8px 0 0;
            color: #64748b;
            line-height: 1.6;
        }

        .vendors-modal-close,
        .vendors-cancel-button {
            padding: 10px 14px;
            border-color: #d7dee8;
            background: #ffffff;
            color: #334155;
            font-weight: 700;
        }

        .vendors-modal-form {
            display: grid;
            gap: 20px;
            min-height: 0;
        }

        .vendors-form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(380px, 0.85fr);
            gap: 22px;
            min-height: 0;
        }

        .vendors-form-panel,
        .vendor-products-shell {
            min-height: 0;
            padding: 18px;
            border: 1px solid #e5eaf1;
            border-radius: 16px;
            background: #fbfdff;
        }

        .vendors-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .vendors-form-field,
        .vendor-products-shell {
            display: grid;
            gap: 8px;
        }

        .vendors-form-field.full {
            grid-column: 1 / -1;
        }

        .vendors-form-field label,
        .vendor-products-shell label {
            color: #475569;
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .vendors-form-field input,
        .vendors-form-field select,
        .vendors-form-field textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d7dee8;
            border-radius: 12px;
            background: #ffffff;
            color: #0f172a;
            font: inherit;
        }

        .vendors-form-field textarea {
            min-height: 108px;
            resize: vertical;
        }

        .vendor-products-list {
            display: grid;
            gap: 10px;
            align-content: start;
        }

        .vendor-products-columns {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(0, 0.8fr) 48px;
            gap: 12px;
            padding: 0 2px;
            color: #475569;
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .vendor-product-row {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(0, 0.8fr) auto;
            gap: 12px;
            align-items: center;
            padding: 12px;
            border-radius: 14px;
            border: 1px solid #e5eaf1;
            background: #ffffff;
        }

        .vendor-product-input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d7dee8;
            border-radius: 12px;
            background: #ffffff;
            color: #0f172a;
            font: inherit;
        }

        .vendor-product-remove {
            min-width: 42px;
            height: 42px;
            border: 1px solid #fecaca;
            border-radius: 12px;
            background: #ffffff;
            color: #dc2626;
            font: inherit;
            font-size: 1rem;
            cursor: pointer;
        }

        .vendor-product-add {
            padding: 10px 14px;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            background: #ffffff;
            color: #0f172a;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .vendor-view-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .vendor-view-card {
            padding: 16px;
            border-radius: 14px;
            border: 1px solid #e5eaf1;
            background: #f8fafc;
        }

        .vendor-view-card strong,
        .vendor-view-products h5 {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .vendor-view-card span {
            color: #0f172a;
            line-height: 1.65;
        }

        .vendor-view-products {
            grid-column: 1 / -1;
        }

        .vendor-view-products-list {
            display: grid;
            gap: 10px;
        }

        .vendor-view-product {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid #e5eaf1;
            border-radius: 12px;
            background: #ffffff;
            color: #0f172a;
        }

        @media (max-width: 1100px) {
            .vendors-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 860px) {
            .vendors-form-layout,
            .vendors-form-grid,
            .vendor-view-grid,
            .vendor-product-row {
                grid-template-columns: 1fr;
            }

            .vendor-products-columns {
                display: none;
            }
        }

        @media (max-width: 720px) {
            .vendors-summary-grid {
                grid-template-columns: 1fr;
            }

            .vendors-modal {
                padding: 14px;
            }

            .vendors-modal-dialog {
                padding: 18px;
                height: calc(100vh - 28px);
                max-height: calc(100vh - 28px);
            }
        }
    </style>

    <div class="vendors-page">
        @if (session('status'))
            <div class="vendors-alert">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="vendors-error">{{ $errors->first() }}</div>
        @endif

        <div class="vendors-head">
            <div>
                <h3>Vendors</h3>
                <p>Store vendor contacts, company details, and multiple product pricing entries for the current engineer workspace.</p>
            </div>

            <button type="button" class="vendors-add-button" data-open-modal="vendor-create-modal">Add Vendor</button>
        </div>

        <section class="vendors-summary-grid">
            <article class="vendors-summary-card">
                <div class="vendors-summary-top">
                    <span class="vendors-summary-label">Total Vendors</span>
                    <span class="vendors-summary-code">TV</span>
                </div>
                <strong>{{ $vendors->total() }}</strong>
                <span class="vendors-summary-note positive">All stored vendor profiles</span>
            </article>

            <article class="vendors-summary-card">
                <div class="vendors-summary-top">
                    <span class="vendors-summary-label">Active Vendors</span>
                    <span class="vendors-summary-code">AV</span>
                </div>
                <strong>{{ $activeVendors }}</strong>
                <span class="vendors-summary-note">Currently available vendor contacts</span>
            </article>

            <article class="vendors-summary-card">
                <div class="vendors-summary-top">
                    <span class="vendors-summary-label">Products Tracked</span>
                    <span class="vendors-summary-code">PT</span>
                </div>
                <strong>{{ $trackedProducts }}</strong>
                <span class="vendors-summary-note positive">Multiple product prices saved</span>
            </article>

            <article class="vendors-summary-card">
                <div class="vendors-summary-top">
                    <span class="vendors-summary-label">Companies Added</span>
                    <span class="vendors-summary-code">CO</span>
                </div>
                <strong>{{ $companiesCount }}</strong>
                <span class="vendors-summary-note warning">Company details available</span>
            </article>
        </section>

        <section class="vendors-shell">
            <div class="vendors-table-wrap">
                <table class="vendors-table">
                    <thead>
                        <tr>
                            <th>Vendor Name</th>
                            <th>Company Name</th>
                            <th>Mobile Number</th>
                            <th>Address</th>
                            <th>Products</th>
                            <th>Status</th>
                            @if ($isSuperAdmin)
                                <th>Engineer</th>
                            @endif
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($vendors as $vendor)
                            @php
                                $initials = collect(explode(' ', trim($vendor->vendor_name)))
                                    ->filter()
                                    ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                    ->take(2)
                                    ->implode('');
                                $products = $vendor->products ?? [];
                            @endphp
                            <tr>
                                <td>
                                    <div class="vendor-person-cell">
                                        <span class="vendor-avatar">{{ $initials ?: 'VD' }}</span>
                                        <div>
                                            <span class="vendor-primary">{{ $vendor->vendor_name }}</span>
                                            <span class="vendor-secondary">{{ count($products) }} product{{ count($products) === 1 ? '' : 's' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="vendor-primary">{{ $vendor->company_name ?: 'Not added' }}</span>
                                </td>
                                <td>
                                    <span class="vendor-primary">{{ $vendor->mobile_number }}</span>
                                </td>
                                <td>
                                    <span class="vendor-address">{{ $vendor->address ?: 'Address not added' }}</span>
                                </td>
                                <td>
                                    <span class="vendor-products-pill">{{ count($products) }} entries</span>
                                </td>
                                <td>
                                    <span class="vendor-status-pill {{ $vendor->status === 'active' ? 'active' : 'inactive' }}">
                                        {{ ucfirst($vendor->status) }}
                                    </span>
                                </td>
                                @if ($isSuperAdmin)
                                    <td>
                                        <span class="vendor-primary">{{ $vendor->engineer?->name ?: 'N/A' }}</span>
                                    </td>
                                @endif
                                <td>
                                    <div class="vendor-actions">
                                        <button
                                            type="button"
                                            class="vendor-action-button js-vendor-view"
                                            data-vendor-name="{{ $vendor->vendor_name }}"
                                            data-company-name="{{ $vendor->company_name }}"
                                            data-mobile-number="{{ $vendor->mobile_number }}"
                                            data-address="{{ $vendor->address }}"
                                            data-status="{{ ucfirst($vendor->status) }}"
                                            data-engineer-name="{{ $vendor->engineer?->name }}"
                                            data-products='@json($products)'
                                            aria-label="View vendor"
                                        >
                                            <svg class="vendor-action-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/></svg>
                                        </button>
                                        <button
                                            type="button"
                                            class="vendor-action-button js-vendor-edit"
                                            data-action="{{ route('dashboard.vendors.update', $vendor) }}"
                                            data-vendor-id="{{ $vendor->id }}"
                                            data-vendor-name="{{ $vendor->vendor_name }}"
                                            data-company-name="{{ $vendor->company_name }}"
                                            data-mobile-number="{{ $vendor->mobile_number }}"
                                            data-address="{{ $vendor->address }}"
                                            data-status="{{ $vendor->status }}"
                                            data-products='@json($products)'
                                            aria-label="Edit vendor"
                                        >
                                            <svg class="vendor-action-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m4 20 4.5-1 9-9a2.1 2.1 0 1 0-3-3l-9 9L4 20Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="m13 7 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                        </button>
                                        <form method="POST" action="{{ route('dashboard.vendors.delete', $vendor) }}" onsubmit="return confirm('Delete this vendor?')">
                                            @csrf
                                            <button type="submit" class="vendor-delete-button" aria-label="Delete vendor">
                                                <svg class="vendor-action-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M9 7V5.8A1.8 1.8 0 0 1 10.8 4h2.4A1.8 1.8 0 0 1 15 5.8V7" stroke="currentColor" stroke-width="1.8"/><path d="M7 7l1 12a1.8 1.8 0 0 0 1.8 1.6h4.4A1.8 1.8 0 0 0 16 19L17 7" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isSuperAdmin ? 8 : 7 }}" class="vendors-empty">No vendors added yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($vendors->hasPages())
                <div class="vendors-pagination">
                    <div class="vendors-pagination-text">
                        Showing {{ $vendors->firstItem() }} to {{ $vendors->lastItem() }} of {{ $vendors->total() }} vendors
                    </div>

                    <div class="vendors-pagination-links">
                        @if ($vendors->onFirstPage())
                            <span class="page-link">Prev</span>
                        @else
                            <a href="{{ $vendors->previousPageUrl() }}" class="page-link">Prev</a>
                        @endif

                        @foreach ($vendors->getUrlRange(1, $vendors->lastPage()) as $page => $url)
                            @if ($page === $vendors->currentPage())
                                <span class="page-link-active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($vendors->hasMorePages())
                            <a href="{{ $vendors->nextPageUrl() }}" class="page-link">Next</a>
                        @else
                            <span class="page-link">Next</span>
                        @endif
                    </div>
                </div>
            @endif
        </section>
    </div>

    <div class="vendors-modal" id="vendor-create-modal">
        <div class="vendors-modal-dialog">
            <div class="vendors-modal-head">
                <div>
                    <h4>Add Vendor</h4>
                    <p>Save vendor contact details and add multiple product price entries in one popup.</p>
                </div>
                <button type="button" class="vendors-modal-close" data-close-modal="vendor-create-modal">Close</button>
            </div>

            <form method="POST" action="{{ route('dashboard.vendors.store') }}" class="vendors-modal-form" id="vendor-create-form">
                @csrf
                <input type="hidden" name="vendor_form_mode" value="create">

                <div class="vendors-form-layout">
                    <div class="vendors-form-panel">
                        <div class="vendors-form-grid">
                            <div class="vendors-form-field">
                                <label for="create_vendor_name">Vendor Name</label>
                                <input id="create_vendor_name" type="text" name="vendor_name" value="{{ old('vendor_form_mode') === 'create' ? old('vendor_name') : '' }}" required>
                            </div>

                            <div class="vendors-form-field">
                                <label for="create_company_name">Company Name</label>
                                <input id="create_company_name" type="text" name="company_name" value="{{ old('vendor_form_mode') === 'create' ? old('company_name') : '' }}">
                            </div>

                            <div class="vendors-form-field">
                                <label for="create_mobile_number">Mobile Number</label>
                                <input id="create_mobile_number" type="text" name="mobile_number" value="{{ old('vendor_form_mode') === 'create' ? old('mobile_number') : '' }}" required>
                            </div>

                            <div class="vendors-form-field">
                                <label for="create_status">Status</label>
                                <select id="create_status" name="status" required>
                                    <option value="active" @selected((old('vendor_form_mode') === 'create' ? old('status') : 'active') === 'active')>Active</option>
                                    <option value="inactive" @selected((old('vendor_form_mode') === 'create' ? old('status') : '') === 'inactive')>Inactive</option>
                                </select>
                            </div>

                            <div class="vendors-form-field full">
                                <label for="create_address">Address</label>
                                <textarea id="create_address" name="address">{{ old('vendor_form_mode') === 'create' ? old('address') : '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="vendor-products-shell">
                        <div class="vendor-products-head">
                            <div>
                                <label>Product Details</label>
                            </div>
                            <button type="button" class="vendor-product-add" data-add-product data-target="create-products-list">Add Product</button>
                        </div>
                        <div class="vendor-products-columns">
                            <span>Product Name</span>
                            <span>Product Price</span>
                            <span></span>
                        </div>
                        <div class="vendor-products-list" id="create-products-list" data-form-prefix="products">
                            @foreach (old('vendor_form_mode') === 'create' ? $oldProducts : [['name' => '', 'price' => '']] as $index => $product)
                                <div class="vendor-product-row">
                                    <input class="vendor-product-input" type="text" name="products[{{ $index }}][name]" value="{{ $product['name'] ?? '' }}" placeholder="Product name" required>
                                    <input class="vendor-product-input" type="number" step="0.01" min="0" name="products[{{ $index }}][price]" value="{{ $product['price'] ?? '' }}" placeholder="Price" required>
                                    <button type="button" class="vendor-product-remove" data-remove-product>&times;</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="vendors-modal-actions">
                    <button type="button" class="vendors-cancel-button" data-close-modal="vendor-create-modal">Cancel</button>
                    <button type="submit" class="vendors-submit-button">Save Vendor</button>
                </div>
            </form>
        </div>
    </div>

    <div class="vendors-modal" id="vendor-edit-modal">
        <div class="vendors-modal-dialog">
            <div class="vendors-modal-head">
                <div>
                    <h4>Edit Vendor</h4>
                    <p>Update vendor contact details and maintain product price entries from the same popup.</p>
                </div>
                <button type="button" class="vendors-modal-close" data-close-modal="vendor-edit-modal">Close</button>
            </div>

            <form method="POST" action="{{ old('vendor_form_mode') === 'edit' && old('vendor_id') ? route('dashboard.vendors.update', old('vendor_id')) : '#' }}" class="vendors-modal-form" id="vendor-edit-form">
                @csrf
                <input type="hidden" name="vendor_form_mode" value="edit">
                <input type="hidden" name="vendor_id" id="edit_vendor_id" value="{{ old('vendor_form_mode') === 'edit' ? old('vendor_id') : '' }}">

                <div class="vendors-form-layout">
                    <div class="vendors-form-panel">
                        <div class="vendors-form-grid">
                            <div class="vendors-form-field">
                                <label for="edit_vendor_name">Vendor Name</label>
                                <input id="edit_vendor_name" type="text" name="vendor_name" value="{{ old('vendor_form_mode') === 'edit' ? old('vendor_name') : '' }}" required>
                            </div>

                            <div class="vendors-form-field">
                                <label for="edit_company_name">Company Name</label>
                                <input id="edit_company_name" type="text" name="company_name" value="{{ old('vendor_form_mode') === 'edit' ? old('company_name') : '' }}">
                            </div>

                            <div class="vendors-form-field">
                                <label for="edit_mobile_number">Mobile Number</label>
                                <input id="edit_mobile_number" type="text" name="mobile_number" value="{{ old('vendor_form_mode') === 'edit' ? old('mobile_number') : '' }}" required>
                            </div>

                            <div class="vendors-form-field">
                                <label for="edit_status">Status</label>
                                <select id="edit_status" name="status" required>
                                    <option value="active" @selected((old('vendor_form_mode') === 'edit' ? old('status') : 'active') === 'active')>Active</option>
                                    <option value="inactive" @selected((old('vendor_form_mode') === 'edit' ? old('status') : '') === 'inactive')>Inactive</option>
                                </select>
                            </div>

                            <div class="vendors-form-field full">
                                <label for="edit_address">Address</label>
                                <textarea id="edit_address" name="address">{{ old('vendor_form_mode') === 'edit' ? old('address') : '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="vendor-products-shell">
                        <div class="vendor-products-head">
                            <div>
                                <label>Product Details</label>
                            </div>
                            <button type="button" class="vendor-product-add" data-add-product data-target="edit-products-list">Add Product</button>
                        </div>
                        <div class="vendor-products-columns">
                            <span>Product Name</span>
                            <span>Product Price</span>
                            <span></span>
                        </div>
                        <div class="vendor-products-list" id="edit-products-list" data-form-prefix="products">
                            @foreach (old('vendor_form_mode') === 'edit' ? $oldProducts : [['name' => '', 'price' => '']] as $index => $product)
                                <div class="vendor-product-row">
                                    <input class="vendor-product-input" type="text" name="products[{{ $index }}][name]" value="{{ $product['name'] ?? '' }}" placeholder="Product name" required>
                                    <input class="vendor-product-input" type="number" step="0.01" min="0" name="products[{{ $index }}][price]" value="{{ $product['price'] ?? '' }}" placeholder="Price" required>
                                    <button type="button" class="vendor-product-remove" data-remove-product>&times;</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="vendors-modal-actions">
                    <button type="button" class="vendors-cancel-button" data-close-modal="vendor-edit-modal">Cancel</button>
                    <button type="submit" class="vendors-submit-button">Update Vendor</button>
                </div>
            </form>
        </div>
    </div>

    <div class="vendors-modal" id="vendor-view-modal">
        <div class="vendors-modal-dialog">
            <div class="vendors-modal-head">
                <div>
                    <h4 id="vendorViewTitle">Vendor Details</h4>
                    <p>Review vendor profile and all linked product price entries.</p>
                </div>
                <button type="button" class="vendors-modal-close" data-close-modal="vendor-view-modal">Close</button>
            </div>

            <div class="vendor-view-grid">
                <div class="vendor-view-card">
                    <strong>Vendor Name</strong>
                    <span id="vendorViewName">-</span>
                </div>
                <div class="vendor-view-card">
                    <strong>Company Name</strong>
                    <span id="vendorViewCompany">-</span>
                </div>
                <div class="vendor-view-card">
                    <strong>Mobile Number</strong>
                    <span id="vendorViewMobile">-</span>
                </div>
                <div class="vendor-view-card">
                    <strong>Status</strong>
                    <span id="vendorViewStatus">-</span>
                </div>
                @if ($isSuperAdmin)
                    <div class="vendor-view-card">
                        <strong>Engineer</strong>
                        <span id="vendorViewEngineer">-</span>
                    </div>
                @endif
                <div class="vendor-view-card vendor-view-products">
                    <strong>Address</strong>
                    <span id="vendorViewAddress">-</span>
                </div>
                <div class="vendor-view-card vendor-view-products">
                    <h5>Product Details</h5>
                    <div class="vendor-view-products-list" id="vendorViewProducts"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const modals = document.querySelectorAll('.vendors-modal');
            const createProductsList = document.getElementById('create-products-list');
            const editProductsList = document.getElementById('edit-products-list');
            const editForm = document.getElementById('vendor-edit-form');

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

            const escapeHtml = (value) => String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');

            const renderProductRow = (list, product = {}) => {
                const row = document.createElement('div');
                const index = list.querySelectorAll('.vendor-product-row').length;
                row.className = 'vendor-product-row';
                row.innerHTML = `
                    <input class="vendor-product-input" type="text" name="products[${index}][name]" value="${escapeHtml(product.name ?? '')}" placeholder="Product name" required>
                    <input class="vendor-product-input" type="number" step="0.01" min="0" name="products[${index}][price]" value="${escapeHtml(product.price ?? '')}" placeholder="Price" required>
                    <button type="button" class="vendor-product-remove" data-remove-product>&times;</button>
                `;
                list.appendChild(row);
            };

            const resetProductsList = (list, products = [{ name: '', price: '' }]) => {
                list.innerHTML = '';
                (products.length ? products : [{ name: '', price: '' }]).forEach((product) => renderProductRow(list, product));
            };

            document.querySelectorAll('[data-open-modal]').forEach((button) => {
                button.addEventListener('click', () => openModal(button.dataset.openModal));
            });

            document.querySelectorAll('[data-close-modal]').forEach((button) => {
                button.addEventListener('click', () => closeModal(button.dataset.closeModal));
            });

            modals.forEach((modal) => {
                modal.addEventListener('click', (event) => {
                    if (event.target === modal) {
                        modal.classList.remove('is-open');
                    }
                });
            });

            document.addEventListener('click', (event) => {
                if (event.target.matches('[data-add-product]')) {
                    const targetId = event.target.dataset.target;
                    const list = document.getElementById(targetId);
                    if (list) {
                        renderProductRow(list);
                    }
                }

                if (event.target.matches('[data-remove-product]')) {
                    const list = event.target.closest('.vendor-products-list');
                    if (! list) {
                        return;
                    }

                    const rows = list.querySelectorAll('.vendor-product-row');
                    if (rows.length === 1) {
                        rows[0].querySelectorAll('input').forEach((input) => {
                            input.value = '';
                        });
                        return;
                    }

                    event.target.closest('.vendor-product-row')?.remove();
                }
            });

            document.querySelectorAll('.js-vendor-edit').forEach((button) => {
                button.addEventListener('click', () => {
                    if (! {{ old('vendor_form_mode') === 'edit' ? 'true' : 'false' }}) {
                        document.getElementById('edit_vendor_id').value = button.dataset.vendorId ?? '';
                        document.getElementById('edit_vendor_name').value = button.dataset.vendorName ?? '';
                        document.getElementById('edit_company_name').value = button.dataset.companyName ?? '';
                        document.getElementById('edit_mobile_number').value = button.dataset.mobileNumber ?? '';
                        document.getElementById('edit_address').value = button.dataset.address ?? '';
                        document.getElementById('edit_status').value = button.dataset.status ?? 'active';
                        editForm.action = button.dataset.action;
                        resetProductsList(editProductsList, JSON.parse(button.dataset.products || '[]'));
                    }

                    openModal('vendor-edit-modal');
                });
            });

            document.querySelectorAll('.js-vendor-view').forEach((button) => {
                button.addEventListener('click', () => {
                    document.getElementById('vendorViewTitle').textContent = `${button.dataset.vendorName || 'Vendor'} Details`;
                    document.getElementById('vendorViewName').textContent = button.dataset.vendorName || '-';
                    document.getElementById('vendorViewCompany').textContent = button.dataset.companyName || 'Not added';
                    document.getElementById('vendorViewMobile').textContent = button.dataset.mobileNumber || '-';
                    document.getElementById('vendorViewStatus').textContent = button.dataset.status || '-';
                    document.getElementById('vendorViewAddress').textContent = button.dataset.address || 'Address not added';

                    const engineerNode = document.getElementById('vendorViewEngineer');
                    if (engineerNode) {
                        engineerNode.textContent = button.dataset.engineerName || '-';
                    }

                    const products = JSON.parse(button.dataset.products || '[]');
                    const productsWrap = document.getElementById('vendorViewProducts');
                    productsWrap.innerHTML = '';

                    if (! products.length) {
                        productsWrap.innerHTML = '<div class="vendor-view-product"><span>No products added</span><span>-</span></div>';
                    } else {
                        products.forEach((product) => {
                            const item = document.createElement('div');
                            item.className = 'vendor-view-product';
                            item.innerHTML = `<span>${escapeHtml(product.name || '-')}</span><span>Rs. ${escapeHtml(product.price || '0.00')}</span>`;
                            productsWrap.appendChild(item);
                        });
                    }

                    openModal('vendor-view-modal');
                });
            });

            if (! {{ old('vendor_form_mode') === 'edit' ? 'true' : 'false' }}) {
                resetProductsList(createProductsList, Array.from(createProductsList.querySelectorAll('.vendor-product-row')).map((row) => ({
                    name: row.querySelector('input[name*="[name]"]')?.value || '',
                    price: row.querySelector('input[name*="[price]"]')?.value || '',
                })));
            }

            @if (old('vendor_form_mode') === 'create' && $errors->any())
                openModal('vendor-create-modal');
            @endif

            @if (old('vendor_form_mode') === 'edit' && $errors->any())
                openModal('vendor-edit-modal');
            @endif
        })();
    </script>
@endsection
