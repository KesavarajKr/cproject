@extends('layouts.dashboard')

@section('content')
    @php
        $leadCollection = $leads->getCollection();
        $newLeads = $leadCollection->where('status', 'new')->count();
        $quotationLeads = $leadCollection->filter(fn ($lead) => in_array($lead->status, ['quotation shared', 'negotiation'], true))->count();
        $wonLeads = $leadCollection->where('status', 'won')->count();
    @endphp

    <style>
        .leads-page {
            display: grid;
            gap: 18px;
        }

        .leads-alert {
            padding: 12px 16px;
            border-radius: 12px;
            background: #eefaf2;
            color: #147a3f;
            font-weight: 700;
            border: 1px solid #d8efdf;
        }

        .leads-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .leads-head h3 {
            margin: 0;
            color: #0f172a;
            font-size: 1.95rem;
        }

        .leads-head p {
            margin: 8px 0 0;
            color: #64748b;
            line-height: 1.7;
        }

        .leads-add-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 16px;
            border-radius: 10px;
            background: #b45309;
            color: #ffffff;
            text-decoration: none;
            font-size: 0.84rem;
            font-weight: 800;
            box-shadow: 0 12px 24px rgba(180, 83, 9, 0.16);
        }

        .leads-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .leads-summary-card {
            display: grid;
            gap: 14px;
            padding: 18px;
            border: 1px solid #dbe3ee;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.05);
        }

        .leads-summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .leads-summary-label {
            color: #334155;
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .leads-summary-card strong {
            color: #0f172a;
            font-size: 1.9rem;
            font-weight: 600;
        }

        .leads-summary-note {
            color: #64748b;
            font-size: 0.84rem;
        }

        .leads-summary-note.positive {
            color: #16a34a;
        }

        .leads-shell {
            border: 1px solid #dde4ee;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .leads-table-wrap {
            overflow-x: auto;
        }

        .leads-table {
            width: 100%;
            min-width: 1180px;
            border-collapse: collapse;
        }

        .leads-table thead th {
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

        .leads-table tbody tr {
            border-bottom: 1px solid #edf1f5;
        }

        .leads-table tbody tr:hover {
            background: #fcfdff;
        }

        .leads-table td {
            padding: 14px 18px;
            vertical-align: middle;
            color: #111827;
        }

        .lead-name {
            display: block;
            color: #111827;
            font-size: 0.95rem;
            font-weight: 600;
            line-height: 1.35;
        }

        .lead-text {
            display: block;
            margin-top: 4px;
            color: #64748b;
            font-size: 0.81rem;
            line-height: 1.45;
        }

        .lead-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 800;
            background: #f8fafc;
            border: 1px solid #dbe3ee;
            color: #0f172a;
            text-transform: capitalize;
        }

        .lead-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: wrap;
        }

        .lead-action-button,
        .lead-action-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 32px;
            padding: 0 12px;
            border-radius: 8px;
            border: 1px solid #d7dee8;
            background: #ffffff;
            color: #334155;
            text-decoration: none;
            font-size: 0.76rem;
            font-weight: 800;
            cursor: pointer;
        }

        .lead-action-delete {
            border-color: #fecaca;
            color: #dc2626;
        }

        .leads-empty {
            padding: 30px 24px;
            color: #64748b;
            text-align: center;
        }
    </style>

    <div class="leads-page">
        @if (session('status'))
            <div class="leads-alert">{{ session('status') }}</div>
        @endif

        <div class="leads-head">
            <div>
                <h3>Lead Management</h3>
                <p>Track incoming prospects, follow-up actions, and quotation progress from one organized workspace.</p>
            </div>

            <a href="{{ route('dashboard.leads.create') }}" class="leads-add-button">Add Lead</a>
        </div>

        <section class="leads-summary-grid">
            <article class="leads-summary-card">
                <div class="leads-summary-top">
                    <span class="leads-summary-label">Total Leads</span>
                    <span>TL</span>
                </div>
                <strong>{{ $leads->total() }}</strong>
                <span class="leads-summary-note">All tracked lead records</span>
            </article>
            <article class="leads-summary-card">
                <div class="leads-summary-top">
                    <span class="leads-summary-label">New Leads</span>
                    <span>NL</span>
                </div>
                <strong>{{ $newLeads }}</strong>
                <span class="leads-summary-note">Fresh enquiries to contact</span>
            </article>
            <article class="leads-summary-card">
                <div class="leads-summary-top">
                    <span class="leads-summary-label">Quotation Stage</span>
                    <span>QS</span>
                </div>
                <strong>{{ $quotationLeads }}</strong>
                <span class="leads-summary-note">Shared quote or active negotiation</span>
            </article>
            <article class="leads-summary-card">
                <div class="leads-summary-top">
                    <span class="leads-summary-label">Won Leads</span>
                    <span>WL</span>
                </div>
                <strong>{{ $wonLeads }}</strong>
                <span class="leads-summary-note positive">Successful conversions</span>
            </article>
        </section>

        <section class="leads-shell">
            <div class="leads-table-wrap">
                <table class="leads-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile Number</th>
                            <th>Address</th>
                            <th>Type of Project</th>
                            <th>Status</th>
                            <th>Next Follow-up</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($leads as $lead)
                            <tr>
                                <td><span class="lead-name">{{ $lead->name }}</span><span class="lead-text">{{ $lead->source ?: 'Lead source not added' }}</span></td>
                                <td><span class="lead-name">{{ $lead->email ?: 'Not added' }}</span></td>
                                <td><span class="lead-name">{{ $lead->mobile_number }}</span></td>
                                <td><span class="lead-text">{{ $lead->address ?: 'Address not added' }}</span></td>
                                <td><span class="lead-name">{{ $lead->project_type }}</span></td>
                                <td><span class="lead-status">{{ $lead->status }}</span></td>
                                <td><span class="lead-name">{{ optional($lead->next_follow_up_date)->format('M d, Y') ?: 'Not scheduled' }}</span></td>
                                <td>
                                    <div class="lead-actions">
                                        <a href="{{ route('dashboard.leads.show', $lead) }}" class="lead-action-button">View</a>
                                        <a href="{{ route('dashboard.leads.edit', $lead) }}" class="lead-action-button">Edit</a>
                                        <form method="POST" action="{{ route('dashboard.leads.delete', $lead) }}" onsubmit="return confirm('Delete this lead?')">
                                            @csrf
                                            <button type="submit" class="lead-action-delete">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="leads-empty">No leads added yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
