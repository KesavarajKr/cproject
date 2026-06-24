@extends('layouts.dashboard')

@section('content')
    @php
        $activeTab = request('tab', 'details');
        $quotationTotal = (float) $lead->quotations->sum('amount');
        $latestCall = $lead->callUpdates->first();
    @endphp

    <style>
        .lead-show-page { display:grid; gap:22px; padding:26px; }
        .lead-show-alert { padding:14px 16px; border-radius:14px; background:#ecfdf3; border:1px solid #ccebd8; color:#166534; font-weight:700; }
        .lead-show-head { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; }
        .lead-show-title { margin:0; color:#0f172a; font-size:1.95rem; font-weight:500; }
        .lead-show-subtitle { margin:8px 0 0; color:#64748b; line-height:1.7; }
        .lead-show-actions { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
        .lead-show-back, .lead-show-edit { display:inline-flex; align-items:center; justify-content:center; min-height:42px; padding:0 16px; border-radius:10px; text-decoration:none; font-size:0.84rem; font-weight:800; border:1px solid #d7dee8; }
        .lead-show-back { background:#ffffff; color:#334155; }
        .lead-show-edit { background:#b45309; color:#ffffff; border-color:#b45309; }
        .lead-show-summary { display:grid; grid-template-columns:repeat(4, minmax(0,1fr)); gap:16px; }
        .lead-show-card { padding:18px; border:1px solid #dbe3ee; border-radius:12px; background:#ffffff; box-shadow:0 14px 30px rgba(15,23,42,0.05); }
        .lead-show-card strong { display:block; margin-bottom:10px; color:#334155; font-size:0.74rem; font-weight:800; letter-spacing:0.05em; text-transform:uppercase; }
        .lead-show-card span { color:#0f172a; font-size:1.05rem; font-weight:600; }
        .lead-show-shell { display:grid; gap:18px; padding:20px; border:1px solid #dde4ee; border-radius:14px; background:#ffffff; box-shadow:0 18px 40px rgba(15,23,42,0.05); }
        .lead-tabs { display:flex; align-items:center; gap:10px; flex-wrap:wrap; border-bottom:1px solid #e5eaf1; padding-bottom:14px; }
        .lead-tab { display:inline-flex; align-items:center; justify-content:center; min-height:38px; padding:0 16px; border-radius:999px; border:1px solid #d7dee8; background:#ffffff; color:#475569; text-decoration:none; font-size:0.8rem; font-weight:800; }
        .lead-tab.active { background:#0f172a; color:#ffffff; border-color:#0f172a; }
        .lead-panel { display:grid; gap:18px; }
        .lead-detail-grid { display:grid; grid-template-columns:repeat(2, minmax(0,1fr)); gap:16px; }
        .lead-detail-card, .lead-panel-card { padding:18px; border:1px solid #e5eaf1; border-radius:14px; background:#f8fafc; }
        .lead-detail-card strong, .lead-panel-card h4 { display:block; margin:0 0 8px; color:#334155; font-size:0.76rem; font-weight:800; letter-spacing:0.05em; text-transform:uppercase; }
        .lead-detail-card span { color:#0f172a; line-height:1.7; }
        .lead-panel-layout { display:grid; grid-template-columns:minmax(0, 1.15fr) minmax(320px, 0.85fr); gap:18px; }
        .lead-log-list { display:grid; gap:12px; }
        .lead-log-item { padding:14px; border-radius:12px; border:1px solid #e5eaf1; background:#ffffff; }
        .lead-log-top { display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; margin-bottom:8px; }
        .lead-log-badge { display:inline-flex; align-items:center; justify-content:center; padding:6px 10px; border-radius:999px; background:#eff6ff; color:#1d4ed8; font-size:0.74rem; font-weight:800; text-transform:uppercase; }
        .lead-log-item p { margin:0; color:#475569; line-height:1.7; }
        .lead-inline-form, .lead-inline-field { display:grid; gap:8px; }
        .lead-inline-field label { color:#475569; font-size:0.76rem; font-weight:800; letter-spacing:0.05em; text-transform:uppercase; }
        .lead-inline-field input, .lead-inline-field select, .lead-inline-field textarea { width:100%; border:1px solid #d7dee8; border-radius:12px; padding:12px 14px; background:#ffffff; color:#0f172a; font:inherit; }
        .lead-inline-field textarea { min-height:100px; resize:vertical; }
        .lead-inline-submit { display:inline-flex; align-items:center; justify-content:center; min-height:42px; padding:0 16px; border-radius:10px; border:1px solid #b45309; background:#b45309; color:#ffffff; font:inherit; font-weight:800; cursor:pointer; }
        @media (max-width: 980px) { .lead-show-summary, .lead-detail-grid, .lead-panel-layout { grid-template-columns:1fr; } }
        @media (max-width: 760px) { .lead-show-page { padding:18px; } }
    </style>

    <div class="lead-show-page">
        @if (session('status'))
            <div class="lead-show-alert">{{ session('status') }}</div>
        @endif

        <div class="lead-show-head">
            <div>
                <h3 class="lead-show-title">{{ $lead->name }}</h3>
                <p class="lead-show-subtitle">Professional lead workspace with details, call updates, and quotation tracking in one place.</p>
            </div>

            <div class="lead-show-actions">
                <a href="{{ route('dashboard.leads') }}" class="lead-show-back">Back to Leads</a>
                <a href="{{ route('dashboard.leads.edit', $lead) }}" class="lead-show-edit">Edit Lead</a>
            </div>
        </div>

        <section class="lead-show-summary">
            <article class="lead-show-card"><strong>Status</strong><span>{{ ucwords($lead->status) }}</span></article>
            <article class="lead-show-card"><strong>Project Type</strong><span>{{ $lead->project_type }}</span></article>
            <article class="lead-show-card"><strong>Next Follow-up</strong><span>{{ optional($lead->next_follow_up_date)->format('M d, Y') ?: 'Not scheduled' }}</span></article>
            <article class="lead-show-card"><strong>Total Quotation Value</strong><span>Rs. {{ number_format($quotationTotal, 2) }}</span></article>
        </section>

        <section class="lead-show-shell">
            <div class="lead-tabs">
                <a href="{{ route('dashboard.leads.show', ['lead' => $lead, 'tab' => 'details']) }}" class="lead-tab {{ $activeTab === 'details' ? 'active' : '' }}">Lead Details</a>
                <a href="{{ route('dashboard.leads.show', ['lead' => $lead, 'tab' => 'calls']) }}" class="lead-tab {{ $activeTab === 'calls' ? 'active' : '' }}">Call Updates</a>
                <a href="{{ route('dashboard.leads.show', ['lead' => $lead, 'tab' => 'quotations']) }}" class="lead-tab {{ $activeTab === 'quotations' ? 'active' : '' }}">Quotation Creation</a>
            </div>

            @if ($activeTab === 'details')
                <div class="lead-panel">
                    <div class="lead-detail-grid">
                        <div class="lead-detail-card"><strong>Name</strong><span>{{ $lead->name }}</span></div>
                        <div class="lead-detail-card"><strong>Email</strong><span>{{ $lead->email ?: 'Not added' }}</span></div>
                        <div class="lead-detail-card"><strong>Mobile Number</strong><span>{{ $lead->mobile_number }}</span></div>
                        <div class="lead-detail-card"><strong>Lead Source</strong><span>{{ $lead->source ?: 'Not added' }}</span></div>
                        <div class="lead-detail-card"><strong>Budget Estimate</strong><span>{{ $lead->budget_estimate ? 'Rs. '.number_format((float) $lead->budget_estimate, 2) : 'Not added' }}</span></div>
                        <div class="lead-detail-card"><strong>Engineer</strong><span>{{ $lead->engineer?->name ?: 'N/A' }}</span></div>
                        <div class="lead-detail-card" style="grid-column:1 / -1;"><strong>Address</strong><span>{{ $lead->address ?: 'Address not added' }}</span></div>
                        <div class="lead-detail-card" style="grid-column:1 / -1;"><strong>Notes</strong><span>{{ $lead->notes ?: 'Notes not added' }}</span></div>
                    </div>
                </div>
            @elseif ($activeTab === 'calls')
                <div class="lead-panel-layout">
                    <div class="lead-panel-card">
                        <h4>Call Updates Timeline</h4>
                        <div class="lead-log-list">
                            @forelse ($lead->callUpdates as $update)
                                <article class="lead-log-item">
                                    <div class="lead-log-top">
                                        <span class="lead-log-badge">{{ $update->contact_mode }}</span>
                                        <strong>{{ optional($update->update_date)->format('M d, Y') ?: '-' }}</strong>
                                    </div>
                                    <p>{{ $update->summary }}</p>
                                    <p style="margin-top:8px;"><strong>Outcome:</strong> {{ $update->outcome ?: 'Not added' }}</p>
                                    <p style="margin-top:6px;"><strong>Next Follow-up:</strong> {{ optional($update->next_follow_up_date)->format('M d, Y') ?: 'Not scheduled' }}</p>
                                </article>
                            @empty
                                <article class="lead-log-item"><p>No call updates added yet.</p></article>
                            @endforelse
                        </div>
                    </div>

                    <div class="lead-panel-card">
                        <h4>Add Call Update</h4>
                        <form method="POST" action="{{ route('dashboard.leads.call-updates.store', $lead) }}" class="lead-inline-form">
                            @csrf
                            <div class="lead-inline-field">
                                <label for="update_date">Update Date</label>
                                <input id="update_date" type="date" name="update_date" value="{{ now()->toDateString() }}" required>
                            </div>
                            <div class="lead-inline-field">
                                <label for="contact_mode">Contact Mode</label>
                                <select id="contact_mode" name="contact_mode" required>
                                    <option value="call">Call</option>
                                    <option value="meeting">Meeting</option>
                                    <option value="whatsapp">WhatsApp</option>
                                    <option value="email">Email</option>
                                </select>
                            </div>
                            <div class="lead-inline-field">
                                <label for="outcome">Outcome</label>
                                <input id="outcome" type="text" name="outcome" placeholder="Interested / Follow-up / Not reachable">
                            </div>
                            <div class="lead-inline-field">
                                <label for="next_follow_up_date">Next Follow-up Date</label>
                                <input id="next_follow_up_date" type="date" name="next_follow_up_date">
                            </div>
                            <div class="lead-inline-field">
                                <label for="summary">Summary</label>
                                <textarea id="summary" name="summary" required></textarea>
                            </div>
                            <button type="submit" class="lead-inline-submit">Save Call Update</button>
                        </form>
                    </div>
                </div>
            @else
                <div class="lead-panel-layout">
                    <div class="lead-panel-card">
                        <h4>Quotation History</h4>
                        <div class="lead-log-list">
                            @forelse ($lead->quotations as $quotation)
                                <article class="lead-log-item">
                                    <div class="lead-log-top">
                                        <span class="lead-log-badge">{{ $quotation->status }}</span>
                                        <strong>{{ optional($quotation->quotation_date)->format('M d, Y') ?: '-' }}</strong>
                                    </div>
                                    <p><strong>{{ $quotation->quotation_title }}</strong></p>
                                    <p style="margin-top:8px;">Quotation No: {{ $quotation->quotation_number ?: 'Not added' }}</p>
                                    <p style="margin-top:6px;">Amount: Rs. {{ number_format((float) $quotation->amount, 2) }}</p>
                                    <p style="margin-top:6px;">{{ $quotation->notes ?: 'No extra notes.' }}</p>
                                </article>
                            @empty
                                <article class="lead-log-item"><p>No quotations created yet.</p></article>
                            @endforelse
                        </div>
                    </div>

                    <div class="lead-panel-card">
                        <h4>Create Quotation</h4>
                        <form method="POST" action="{{ route('dashboard.leads.quotations.store', $lead) }}" class="lead-inline-form">
                            @csrf
                            <div class="lead-inline-field">
                                <label for="quotation_title">Quotation Title</label>
                                <input id="quotation_title" type="text" name="quotation_title" required>
                            </div>
                            <div class="lead-inline-field">
                                <label for="quotation_number">Quotation Number</label>
                                <input id="quotation_number" type="text" name="quotation_number" placeholder="QT-001">
                            </div>
                            <div class="lead-inline-field">
                                <label for="amount">Amount</label>
                                <input id="amount" type="number" step="0.01" min="0" name="amount" required>
                            </div>
                            <div class="lead-inline-field">
                                <label for="quotation_status">Status</label>
                                <select id="quotation_status" name="status" required>
                                    <option value="draft">Draft</option>
                                    <option value="shared">Shared</option>
                                    <option value="approved">Approved</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>
                            <div class="lead-inline-field">
                                <label for="quotation_date">Quotation Date</label>
                                <input id="quotation_date" type="date" name="quotation_date" value="{{ now()->toDateString() }}" required>
                            </div>
                            <div class="lead-inline-field">
                                <label for="quotation_notes">Notes</label>
                                <textarea id="quotation_notes" name="notes"></textarea>
                            </div>
                            <button type="submit" class="lead-inline-submit">Save Quotation</button>
                        </form>
                    </div>
                </div>
            @endif
        </section>
    </div>
@endsection
