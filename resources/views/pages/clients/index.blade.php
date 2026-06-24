@extends('layouts.dashboard')

@section('content')
    @php
        $summaryCards = [
            [
                'label' => 'Total Clients',
                'value' => number_format($clientSummary['total_clients'] ?? 0),
                'note' => '',
                'code' => 'TC',
                'tone' => 'sun',
            ],
            [
                'label' => 'Active Projects',
                'value' => number_format($clientSummary['active_projects'] ?? 0),
                'note' => '',
                'code' => 'AP',
                'tone' => 'sky',
            ],
            [
                'label' => 'Total Project Value',
                'value' => 'Rs. '.number_format((float) ($clientSummary['total_project_value'] ?? 0), 2),
                'note' => '',
                'code' => 'PV',
                'tone' => 'violet',
            ],
            [
                'label' => 'Total Collected Amount',
                'value' => 'Rs. '.number_format((float) ($clientSummary['total_collected_amount'] ?? 0), 2),
                'note' => '',
                'code' => 'CA',
                'tone' => 'mint',
            ],
            [
                'label' => 'Total Pending Amount',
                'value' => 'Rs. '.number_format((float) ($clientSummary['total_pending_amount'] ?? 0), 2),
                'note' => '',
                'code' => 'PA',
                'tone' => 'coral',
            ],
        ];
    @endphp

    <style>
        body {
            position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: 0;
            background-image: url('{{ asset('images/construction_bg.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.12;
            pointer-events: none;
        }

        .dashboard-shell {
            position: relative;
            z-index: 1;
        }

        .clients-page {
            display: grid;
            gap: 18px;
            padding: 0;
        }

        .clients-alert {
            padding: 12px 16px;
            border-radius: 12px;
            background: #eefaf2;
            color: #147a3f;
            font-weight: 700;
            border: 1px solid #d8efdf;
        }

        .clients-summary-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 16px;
        }

        .clients-summary-card {
            display: grid;
            gap: 16px;
            padding: 18px 18px 16px;
            border: 1px solid #dbe3ee;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 16px 34px rgba(15, 23, 42, 0.06);
            overflow: hidden;
            position: relative;
            transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease;
        }

        .clients-summary-card::after {
            content: "";
            position: absolute;
            inset: auto 0 0;
            height: 4px;
            opacity: 0.95;
            transition: height 0.24s ease, opacity 0.24s ease;
        }

        .clients-summary-card::before {
            content: "";
            position: absolute;
            inset: -40% auto auto -20%;
            width: 140px;
            height: 140px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.46);
            filter: blur(10px);
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 0.24s ease, transform 0.24s ease;
            pointer-events: none;
        }

        .clients-summary-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 24px 40px rgba(15, 23, 42, 0.12);
        }

        .clients-summary-card:hover::after {
            height: 6px;
            opacity: 1;
        }

        .clients-summary-card:hover::before {
            opacity: 1;
            transform: translateY(0);
        }

        .clients-summary-card.tone-sun {
            background: linear-gradient(180deg, #fff8eb 0%, #ffffff 100%);
        }

        .clients-summary-card.tone-sun::after {
            background: linear-gradient(90deg, #f59e0b, #fcd34d);
        }

        .clients-summary-card.tone-sky {
            background: linear-gradient(180deg, #eff6ff 0%, #ffffff 100%);
        }

        .clients-summary-card.tone-sky::after {
            background: linear-gradient(90deg, #2563eb, #60a5fa);
        }

        .clients-summary-card.tone-violet {
            background: linear-gradient(180deg, #f5f3ff 0%, #ffffff 100%);
        }

        .clients-summary-card.tone-violet::after {
            background: linear-gradient(90deg, #7c3aed, #a78bfa);
        }

        .clients-summary-card.tone-mint {
            background: linear-gradient(180deg, #ecfdf5 0%, #ffffff 100%);
        }

        .clients-summary-card.tone-mint::after {
            background: linear-gradient(90deg, #059669, #34d399);
        }

        .clients-summary-card.tone-coral {
            background: linear-gradient(180deg, #fff1f2 0%, #ffffff 100%);
        }

        .clients-summary-card.tone-coral::after {
            background: linear-gradient(90deg, #e11d48, #fb7185);
        }

        .clients-summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .clients-summary-label {
            color: #374151;
            font-size: 12px !important;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .clients-summary-card strong {
            display: block;
            margin-top: 6px;
            color: #111827;
            font-size: 1.55rem;
            font-weight: 700;
            line-height: 1.3;
        }

        .clients-summary-note {
            color: #5f6b7a;
            font-size: 0.82rem;
        }

        .clients-shell {
            border: 1px solid #dde4ee;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .clients-table-wrap {
            overflow-x: auto;
        }

        .clients-table {
            width: 100%;
            min-width: 1180px;
            border-collapse: collapse;
        }

        .clients-table thead th {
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

        .clients-table tbody tr {
            border-bottom: 1px solid #edf1f5;
        }

        .clients-table tbody tr:hover {
            background: #fcfdff;
        }

        .clients-table td {
            padding: 14px 18px;
            vertical-align: middle;
            color: #111827;
        }

        .clients-table th:last-child,
        .clients-table td:last-child {
            width: 220px;
        }

        .clients-client-cell {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .clients-avatar {
            width: 34px;
            height: 34px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #1f2937;
            color: #ffffff;
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            flex: 0 0 auto;
        }

        .clients-avatar.alt {
            background: #b45309;
        }

        .clients-avatar.light {
            background: #e5e7eb;
            color: #111827;
        }

        .clients-primary {
            display: block;
            color: #111827;
            font-size: 0.95rem;
            font-weight: 500;
            line-height: 1.35;
        }

        .clients-secondary {
            display: block;
            margin-top: 3px;
            color: #5f6b7a;
            font-size: 0.81rem;
            line-height: 1.4;
        }

        .clients-project-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 54px;
            padding: 7px 12px;
            border-radius: 999px;
            background: #f8fafc;
            border: 1px solid #dbe3ee;
            color: #111827;
            font-size: 0.84rem;
            font-weight: 800;
        }

        .clients-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .clients-status::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: currentColor;
            opacity: 0.9;
        }

        .clients-status.is-active {
            background: #eef4ff;
            color: #2563eb;
        }

        .clients-status.is-complete {
            background: #eafaf0;
            color: #16a34a;
        }

        .clients-status.is-onhold {
            background: #fff7e8;
            color: #d97706;
        }

        .clients-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: wrap;
        }

        .client-action-button,
        .client-action-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 35px;
            height: 32px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1px solid #d7dee8;
            background: #ffffff;
            color: #334155;
            text-decoration: none;
            font-size: 0.78rem;
            font-weight: 800;
            cursor: pointer;
        }

        .client-action-icon {
            width: 15px;
            height: 15px;
            flex: 0 0 auto;
        }

        .client-action-button:hover,
        .client-action-delete:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        .client-action-button.view {
            color: #1d4ed8;
            border-color: #bfdbfe;
            background: #eff6ff;
        }

        .client-action-button.edit {
            color: #92400e;
            border-color: #fde68a;
            background: #fffbeb;
        }

        .client-action-delete {
            color: #b91c1c;
            border-color: #fecaca;
            background: #fef2f2;
        }

        .client-action-button.status {
            color: #166534;
            border-color: #bbf7d0;
            background: #f0fdf4;
        }

        .client-action-button.status.inactive {
            color: #9a3412;
            border-color: #fed7aa;
            background: #fff7ed;
        }

        .client-delete-form {
            margin: 0;
        }

        .clients-modal {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.45);
            z-index: 1000;
        }

        .clients-modal.is-open {
            display: flex;
        }

        .clients-modal-card {
            width: min(100%, 420px);
            padding: 24px;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.18);
            display: grid;
            gap: 14px;
        }

        .clients-modal-card h4 {
            margin: 0;
            color: #111827;
            font-size: 1.1rem;
        }

        .clients-modal-card p {
            margin: 0;
            color: #475569;
            line-height: 1.6;
        }

        .clients-modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 4px;
        }

        .clients-modal-cancel,
        .clients-modal-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 96px;
            height: 38px;
            padding: 0 16px;
            border-radius: 10px;
            border: 1px solid #d7dee8;
            background: #ffffff;
            color: #334155;
            font-size: 0.85rem;
            font-weight: 800;
            cursor: pointer;
        }

        .clients-modal-submit {
            border-color: #111827;
            background: #111827;
            color: #ffffff;
        }

        .clients-empty {
            padding: 30px 18px;
            text-align: center;
            border: 1px dashed #d6dee8;
            border-radius: 12px;
            background: #ffffff;
            color: #64748b;
            margin: 16px;
        }

        .clients-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 16px 16px;
            background: #ffffff;
        }

        .clients-pagination-text {
            color: #374151;
            font-size: 0.82rem;
        }

        .clients-pagination-links {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .clients-page-link,
        .clients-page-current {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.82rem;
        }

        .clients-page-link {
            border: 1px solid #d7dee8;
            background: #ffffff;
            color: #475569;
        }

        .clients-page-current {
            background: #0b0b0d;
            color: #ffffff;
            border: 1px solid #0b0b0d;
        }

        @media (max-width: 1300px) {
            .clients-summary-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 1100px) {
            .clients-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .clients-summary-grid {
                grid-template-columns: 1fr;
            }

            .clients-pagination {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
     <header class="topbar">
                <div>
                    <h2>{{ $title ?? 'Dashboard' }}</h2>
                    <p>Track your operations with a clean workspace built for daily construction management.</p>
                </div>

                <div class="topbar-actions">
                    <span class="status-chip">Active: {{ ucwords(str_replace('-', ' ', $activeNav ?? 'dashboard')) }}</span>
                </div>
            </header>
    <div class="clients-page">
        @if (session('status'))
            <div class="clients-alert">{{ session('status') }}</div>
        @endif

        <section class="clients-summary-grid">
            @foreach ($summaryCards as $card)
                <article class="clients-summary-card tone-{{ $card['tone'] }}">
                    <div class="clients-summary-top">
                        <span class="clients-summary-label">{{ $card['label'] }}</span>
                        <span>{{ $card['code'] }}</span>
                    </div>
                    <div>
                        <strong>{{ $card['value'] }}</strong>
                        <span class="clients-summary-note">{{ $card['note'] }}</span>
                    </div>
                </article>
            @endforeach
        </section>

        <section class="clients-shell">
            <div class="clients-table-wrap">
                <table class="clients-table">
                    <thead>
                        <tr>
                            <th>Client Name</th>
                            <th>Mobile Number</th>
                            <th>Email ID</th>
                            <th>Client ID</th>
                            <th>Project Count</th>
                            <th>Status</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($clients as $index => $client)
                            @php
                                $initials = collect(explode(' ', trim($client->name)))
                                    ->filter()
                                    ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                    ->take(2)
                                    ->implode('');
                                $statusClass = $client->is_active
                                    ? ($client->client_projects_count > 0 ? 'is-active' : 'is-onhold')
                                    : 'is-complete';
                                $statusLabel = $client->is_active
                                    ? ($client->client_projects_count > 0 ? 'Active' : 'On Hold')
                                    : 'Inactive';
                                $avatarClass = match ($index % 3) {
                                    1 => 'alt',
                                    2 => 'light',
                                    default => '',
                                };
                            @endphp
                            <tr>
                                <td>
                                    <div class="clients-client-cell">
                                        <span class="clients-avatar {{ $avatarClass }}">{{ $initials ?: 'CL' }}</span>
                                        <div>
                                            <span class="clients-primary">{{ $client->name }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="clients-primary">{{ $client->mobile_number ?: '-' }}</span>
                                </td>
                                <td>
                                    <span class="clients-primary">{{ $client->email ?: '-' }}</span>
                                </td>
                                <td>
                                    <span class="clients-primary">CL{{ str_pad((string) $client->id, 4, '0', STR_PAD_LEFT) }}</span>
                                </td>
                                <td>
                                    <span class="clients-project-count">{{ $client->client_projects_count }}</span>
                                </td>
                                <td>
                                    <span class="clients-status {{ $statusClass }}">{{ $statusLabel }}</span>
                                </td>
                                <td>
                                    <div class="clients-actions">
                                        <a href="{{ route('dashboard.clients.projects', $client) }}" class="client-action-button view">
                                            <svg class="client-action-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M1.5 12s3.75-6 10.5-6 10.5 6 10.5 6-3.75 6-10.5 6S1.5 12 1.5 12Z" stroke="currentColor" stroke-width="1.8"/>
                                                <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/>
                                            </svg>
                                        </a>
                                        <a href="{{ route('dashboard.clients.edit', $client) }}" class="client-action-button edit">
                                            <svg class="client-action-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M4 20h4l10-10-4-4L4 16v4Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                                <path d="m12.5 7.5 4 4" stroke="currentColor" stroke-width="1.8"/>
                                            </svg>
                                        </a>
                                        <button
                                            type="button"
                                            class="client-action-button status {{ $client->is_active ? '' : 'inactive' }} js-status-toggle"
                                            data-client-name="{{ $client->name }}"
                                            data-status-action="{{ $client->is_active ? 'Inactive' : 'Active' }}"
                                            data-action="{{ route('dashboard.clients.toggle-status', $client) }}"
                                        >
                                            <svg class="client-action-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M12 2v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                                <path d="M7.75 5.75a7 7 0 1 0 8.5 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                            </svg>
                                        </button>
                                        <form method="POST" action="{{ route('dashboard.clients.delete', $client) }}" class="client-delete-form" onsubmit="return confirm('Delete this client and all linked projects?');">
                                            @csrf
                                            <button type="submit" class="client-action-delete">
                                                <svg class="client-action-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                    <path d="M4 7h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                                    <path d="M10 11v6M14 11v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                                    <path d="M6 7l1 12h10l1-12" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                                    <path d="M9 7V4h6v3" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="clients-empty">No clients created yet.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($clients->hasPages())
                <div class="clients-pagination">
                    <div class="clients-pagination-text">
                        Showing {{ $clients->firstItem() }} - {{ $clients->lastItem() }} of {{ number_format($clients->total()) }} clients
                    </div>

                    <div class="clients-pagination-links">
                        @if ($clients->onFirstPage())
                            <span class="clients-page-link">&lsaquo;</span>
                        @else
                            <a href="{{ $clients->previousPageUrl() }}" class="clients-page-link">&lsaquo;</a>
                        @endif

                        @foreach ($clients->getUrlRange(1, $clients->lastPage()) as $page => $url)
                            @if ($page === $clients->currentPage())
                                <span class="clients-page-current">{{ $page }}</span>
                            @elseif ($page <= 3 || $page === $clients->lastPage() || abs($page - $clients->currentPage()) <= 1)
                                <a href="{{ $url }}" class="clients-page-link">{{ $page }}</a>
                            @elseif ($page === 4 || $page === $clients->lastPage() - 1)
                                <span class="clients-page-link">...</span>
                            @endif
                        @endforeach

                        @if ($clients->hasMorePages())
                            <a href="{{ $clients->nextPageUrl() }}" class="clients-page-link">&rsaquo;</a>
                        @else
                            <span class="clients-page-link">&rsaquo;</span>
                        @endif
                    </div>
                </div>
            @endif
        </section>
    </div>

    <div class="clients-modal" id="client-status-modal" aria-hidden="true">
        <div class="clients-modal-card" role="dialog" aria-modal="true" aria-labelledby="client-status-title">
            <h4 id="client-status-title">Change Client Status</h4>
            <p id="client-status-message">Are you sure you want to update this client status?</p>

            <form method="POST" id="client-status-form">
                @csrf
                <div class="clients-modal-actions">
                    <button type="button" class="clients-modal-cancel" id="client-status-cancel">Cancel</button>
                    <button type="submit" class="clients-modal-submit" id="client-status-submit">Confirm</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const modal = document.getElementById('client-status-modal');
            const form = document.getElementById('client-status-form');
            const message = document.getElementById('client-status-message');
            const submitButton = document.getElementById('client-status-submit');
            const cancelButton = document.getElementById('client-status-cancel');

            if (! modal || ! form || ! message || ! submitButton || ! cancelButton) {
                return;
            }

            const closeModal = () => {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                form.removeAttribute('action');
            };

            document.querySelectorAll('.js-status-toggle').forEach((button) => {
                button.addEventListener('click', () => {
                    const clientName = button.dataset.clientName || 'this client';
                    const statusAction = button.dataset.statusAction || 'update';
                    const action = button.dataset.action || '';

                    form.setAttribute('action', action);
                    message.textContent = `Are you sure you want to set ${clientName} as ${statusAction}?`;
                    submitButton.textContent = statusAction;
                    modal.classList.add('is-open');
                    modal.setAttribute('aria-hidden', 'false');
                });
            });

            cancelButton.addEventListener('click', closeModal);

            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeModal();
                }
            });
        })();
    </script>
@endsection
