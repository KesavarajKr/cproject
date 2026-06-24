@extends('layouts.dashboard')

@section('content')
    <style>
        .engineers-page {
            display: grid;
            gap: 22px;
        }

        .engineers-intro h3 {
            margin: 0;
            font-size: 1.45rem;
        }

        .engineers-intro p {
            margin: 10px 0 0;
            color: rgba(63, 42, 24, 0.72);
            line-height: 1.7;
        }

        .engineers-alert {
            padding: 14px 16px;
            border-radius: 18px;
            background: rgba(88, 142, 63, 0.12);
            color: #406321;
            font-weight: 700;
            border: 1px solid rgba(88, 142, 63, 0.16);
        }

        .engineers-shell {
            border: 1px solid rgba(124, 81, 35, 0.14);
            border-radius: 28px;
            background: linear-gradient(180deg, rgba(255, 251, 244, 0.96), rgba(255, 246, 230, 0.92));
            box-shadow: 0 20px 40px rgba(109, 71, 38, 0.08);
            overflow: hidden;
        }

        .engineers-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 22px 24px 18px;
            border-bottom: 1px solid rgba(124, 81, 35, 0.12);
        }

        .engineers-toolbar h4 {
            margin: 0;
            font-size: 1.05rem;
        }

        .engineers-toolbar span {
            color: rgba(63, 42, 24, 0.66);
            font-size: 0.9rem;
        }

        .engineers-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 48px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(255, 217, 90, 0.24);
            color: #6d4726;
            font-weight: 800;
        }

        .engineers-table-wrap {
            padding: 16px 18px 18px;
        }

        .engineers-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 14px;
        }

        .engineers-table-head {
            display: grid;
            grid-template-columns: 1.15fr 1.3fr 1fr 1.15fr 0.8fr 0.95fr;
            gap: 16px;
            margin-bottom: 14px;
            padding: 14px 18px;
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(255, 217, 90, 0.26), rgba(232, 180, 32, 0.14));
            border: 1px solid rgba(232, 180, 32, 0.18);
        }

        .engineers-table-head span {
            color: #7a5324;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .engineer-row {
            display: grid;
            grid-template-columns: 1.15fr 1.3fr 1fr 1.15fr 0.8fr 0.95fr;
            align-items: stretch;
            gap: 16px;
            padding: 18px;
            border: 1px solid rgba(124, 81, 35, 0.14);
            border-radius: 22px;
            background: rgba(255, 250, 240, 0.96);
            box-shadow: 0 14px 28px rgba(109, 71, 38, 0.06);
        }

        .engineer-row.is-inactive {
            background: rgba(223, 214, 199, 0.5);
        }

        .engineer-cell {
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            gap: 6px;
        }

        .engineer-label {
            display: block;
            color: rgba(63, 42, 24, 0.58);
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .engineer-name {
            display: block;
            font-size: 0.94rem;
            font-weight: 800;
            color: #3f2a18;
        }

        .engineer-id {
            display: none;
        }

        .engineer-text {
            color: #4f3824;
            line-height: 1.45;
            word-break: break-word;
            font-size: 0.86rem;
        }

        .engineer-muted {
            color: rgba(63, 42, 24, 0.54);
        }

        .engineer-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .engineer-status.is-active {
            background: rgba(88, 142, 63, 0.14);
            color: #406321;
        }

        .engineer-status.is-inactive {
            background: rgba(181, 53, 53, 0.12);
            color: #8f1f1f;
        }

        .engineer-action {
            border: 0;
            border-radius: 14px;
            padding: 8px 12px;
            width: 100%;
            background: linear-gradient(135deg, #ffd95a, #e8b420);
            color: #4d2f08;
            font: inherit;
            font-size: 0.82rem;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 12px 22px rgba(232, 180, 32, 0.2);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .engineer-action:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 28px rgba(232, 180, 32, 0.28);
        }

        .engineer-action-menu {
            position: relative;
        }

        .engineer-action-trigger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 0;
            border-radius: 14px;
            padding: 8px 12px;
            min-width: 108px;
            background: linear-gradient(135deg, #ffd95a, #e8b420);
            color: #4d2f08;
            font: inherit;
            font-size: 0.82rem;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 12px 22px rgba(232, 180, 32, 0.2);
        }

        .engineer-action-trigger span:last-child {
            font-size: 0.72rem;
        }

        .engineer-action-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            display: none;
            min-width: 180px;
            padding: 8px;
            border-radius: 16px;
            border: 1px solid rgba(124, 81, 35, 0.14);
            background: #fffaf0;
            box-shadow: 0 18px 32px rgba(63, 42, 24, 0.14);
            z-index: 20;
        }

        .engineer-action-menu.is-open .engineer-action-dropdown {
            display: block;
        }

        .engineer-dropdown-link,
        .engineer-dropdown-button {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            border: 0;
            border-radius: 12px;
            padding: 10px 12px;
            background: transparent;
            color: #4f3824;
            text-decoration: none;
            font: inherit;
            font-size: 0.84rem;
            font-weight: 700;
            cursor: pointer;
        }

        .engineer-dropdown-link:hover,
        .engineer-dropdown-button:hover {
            background: rgba(255, 217, 90, 0.18);
        }

        .engineers-empty {
            padding: 30px 18px;
            text-align: center;
            border: 1px dashed rgba(124, 81, 35, 0.2);
            border-radius: 22px;
            background: rgba(255, 248, 235, 0.86);
            color: rgba(63, 42, 24, 0.7);
        }

        .engineers-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 0 24px 22px;
            border-top: 1px solid rgba(124, 81, 35, 0.1);
        }

        .engineers-pagination-text {
            color: rgba(63, 42, 24, 0.66);
            font-size: 0.9rem;
        }

        .engineers-pagination-links {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .page-link,
        .page-link-current {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 42px;
            padding: 10px 14px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 800;
            font-size: 0.9rem;
        }

        .page-link {
            background: rgba(109, 71, 38, 0.08);
            color: #6d4726;
        }

        .page-link-current {
            background: linear-gradient(135deg, #ffd95a, #e8b420);
            color: #4d2f08;
            box-shadow: 0 10px 22px rgba(232, 180, 32, 0.18);
        }

        .confirm-overlay {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(54, 35, 16, 0.45);
            backdrop-filter: blur(6px);
            z-index: 60;
        }

        .confirm-overlay.is-open {
            display: flex;
        }

        .confirm-dialog {
            width: min(100%, 420px);
            padding: 24px;
            border-radius: 26px;
            background: linear-gradient(180deg, #fffaf0 0%, #f8ebcf 100%);
            border: 1px solid rgba(124, 81, 35, 0.16);
            box-shadow: 0 28px 60px rgba(63, 42, 24, 0.22);
        }

        .confirm-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(255, 217, 90, 0.24);
            color: #6d4726;
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .confirm-dialog h4 {
            margin: 16px 0 10px;
            font-size: 1.35rem;
            line-height: 1.15;
            color: #3f2a18;
        }

        .confirm-dialog p {
            margin: 0;
            color: rgba(63, 42, 24, 0.72);
            line-height: 1.7;
        }

        .confirm-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 22px;
        }

        .confirm-cancel,
        .confirm-submit {
            border: 0;
            border-radius: 14px;
            padding: 11px 18px;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .confirm-cancel {
            background: rgba(109, 71, 38, 0.1);
            color: #6d4726;
        }

        .confirm-submit {
            background: linear-gradient(135deg, #ffd95a, #e8b420);
            color: #4d2f08;
            box-shadow: 0 12px 22px rgba(232, 180, 32, 0.2);
        }

        .confirm-cancel:hover,
        .confirm-submit:hover {
            transform: translateY(-1px);
        }

        @media (max-width: 860px) {
            .engineers-toolbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .engineers-table-head {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .engineer-row {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .engineer-cell.is-name,
            .engineer-cell.is-action {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 760px) {
            .engineers-table-wrap {
                padding: 14px;
            }

            .engineers-table-head {
                display: none;
            }

            .engineers-table,
            .engineers-table tbody,
            .engineers-table tr,
            .engineers-table td {
                display: block;
                width: 100%;
            }

            .engineers-table tr {
                margin-bottom: 14px;
            }

            .engineer-row {
                grid-template-columns: 1fr;
                gap: 16px;
                padding: 18px 16px;
            }

            .engineers-pagination {
                flex-direction: column;
                align-items: flex-start;
                padding: 0 18px 18px;
            }
        }

        @media (max-width: 520px) {
            .engineers-shell {
                border-radius: 22px;
            }

            .engineers-toolbar {
                padding: 18px 18px 16px;
            }

            .engineers-pagination-links {
                width: 100%;
            }
        }
    </style>

    <div class="engineers-page">


        @if (session('status'))
            <div class="engineers-alert">{{ session('status') }}</div>
        @endif

        <section class="engineers-shell">
            <div class="engineers-toolbar">
                <div>
                    <h4>Engineers Directory</h4>
                    <span>Responsive list with account status control and quick visibility for profile details.</span>
                </div>
                <div class="engineers-count">{{ $engineers->total() }}</div>
            </div>

            <div class="engineers-table-wrap">
                <div class="engineers-table-head">
                    <span>Name</span>
                    <span>Email</span>
                    <span>Mobile</span>
                    <span>Company</span>
                    <span>Status</span>
                    <span>Action</span>
                </div>

                <table class="engineers-table">
                    <tbody>
                        @forelse ($engineers as $engineer)
                            <tr>
                                <td colspan="6" style="padding: 0;">
                                    <div class="engineer-row {{ $engineer->is_active ? '' : 'is-inactive' }}">
                                        <div class="engineer-cell is-name">
                                            <strong class="engineer-name">{{ $engineer->name }}</strong>
                                        </div>

                                        <div class="engineer-cell">

                                            <div class="engineer-text">{{ $engineer->email }}</div>
                                        </div>

                                        <div class="engineer-cell">

                                            <div class="engineer-text">{{ $engineer->mobile_number }}</div>
                                        </div>

                                        <div class="engineer-cell">

                                            <div class="engineer-text {{ $engineer->company_name ? '' : 'engineer-muted' }}">
                                                {{ $engineer->company_name ?: 'Not updated' }}
                                            </div>
                                        </div>

                                        <div class="engineer-cell">

                                            <span class="engineer-status {{ $engineer->is_active ? 'is-active' : 'is-inactive' }}">
                                                {{ $engineer->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>

                                        <div class="engineer-cell is-action">
                                            <div class="engineer-action-menu">
                                                <button type="button" class="engineer-action-trigger js-action-trigger">
                                                    <span>Actions</span>
                                                    <span>▼</span>
                                                </button>

                                                <div class="engineer-action-dropdown">
                                                    <a href="{{ route('dashboard.engineers.edit', $engineer) }}" class="engineer-dropdown-link">
                                                        <span>Edit</span>
                                                        <span>✎</span>
                                                    </a>

                                                    <form method="POST" action="{{ route('dashboard.engineers.toggle-status', $engineer) }}" class="engineer-toggle-form">
                                                        @csrf
                                                        <button
                                                            type="button"
                                                            class="engineer-dropdown-button js-confirm-trigger"
                                                            data-engineer-name="{{ $engineer->name }}"
                                                            data-next-status="{{ $engineer->is_active ? 'inactive' : 'active' }}"
                                                        >
                                                            <span>{{ $engineer->is_active ? 'Set Inactive' : 'Set Active' }}</span>
                                                            <span>{{ $engineer->is_active ? '○' : '●' }}</span>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="engineers-empty">No engineers found yet.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($engineers->hasPages())
                <div class="engineers-pagination">
                    <div class="engineers-pagination-text">
                        Showing {{ $engineers->firstItem() }} to {{ $engineers->lastItem() }} of {{ $engineers->total() }} engineers
                    </div>

                    <div class="engineers-pagination-links">
                        @if ($engineers->onFirstPage())
                            <span class="page-link">Prev</span>
                        @else
                            <a href="{{ $engineers->previousPageUrl() }}" class="page-link">Prev</a>
                        @endif

                        @foreach ($engineers->getUrlRange(1, $engineers->lastPage()) as $page => $url)
                            @if ($page === $engineers->currentPage())
                                <span class="page-link-current">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($engineers->hasMorePages())
                            <a href="{{ $engineers->nextPageUrl() }}" class="page-link">Next</a>
                        @else
                            <span class="page-link">Next</span>
                        @endif
                    </div>
                </div>
            @endif
        </section>
    </div>

    <div class="confirm-overlay" id="statusConfirmOverlay">
        <div class="confirm-dialog">
            <span class="confirm-badge">Confirm Action</span>
            <h4 id="statusConfirmTitle">Change engineer status?</h4>
            <p id="statusConfirmText">Please confirm this status change.</p>

            <div class="confirm-actions">
                <button type="button" class="confirm-cancel" id="statusConfirmCancel">Cancel</button>
                <button type="button" class="confirm-submit" id="statusConfirmSubmit">Yes, Continue</button>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const overlay = document.getElementById('statusConfirmOverlay');
            const title = document.getElementById('statusConfirmTitle');
            const text = document.getElementById('statusConfirmText');
            const cancelButton = document.getElementById('statusConfirmCancel');
            const submitButton = document.getElementById('statusConfirmSubmit');
            let activeForm = null;

            const closeDialog = () => {
                overlay.classList.remove('is-open');
                activeForm = null;
            };

            document.querySelectorAll('.js-confirm-trigger').forEach((button) => {
                button.addEventListener('click', () => {
                    activeForm = button.closest('form');

                    const engineerName = button.dataset.engineerName;
                    const nextStatus = button.dataset.nextStatus;
                    const actionText = nextStatus === 'inactive' ? 'set inactive' : 'set active';
                    const effectText = nextStatus === 'inactive'
                        ? 'This engineer will not be able to log in after this change.'
                        : 'This engineer will be allowed to log in again after this change.';

                    title.textContent = `Do you want to ${actionText}?`;
                    text.textContent = `${engineerName} status will be changed. ${effectText}`;
                    overlay.classList.add('is-open');
                });
            });

            document.querySelectorAll('.js-action-trigger').forEach((button) => {
                button.addEventListener('click', (event) => {
                    event.stopPropagation();
                    const menu = button.closest('.engineer-action-menu');
                    document.querySelectorAll('.engineer-action-menu').forEach((item) => {
                        if (item !== menu) {
                            item.classList.remove('is-open');
                        }
                    });
                    menu.classList.toggle('is-open');
                });
            });

            cancelButton.addEventListener('click', closeDialog);

            submitButton.addEventListener('click', () => {
                if (activeForm) {
                    activeForm.submit();
                }
            });

            overlay.addEventListener('click', (event) => {
                if (event.target === overlay) {
                    closeDialog();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && overlay.classList.contains('is-open')) {
                    closeDialog();
                }
            });

            document.addEventListener('click', () => {
                document.querySelectorAll('.engineer-action-menu').forEach((item) => {
                    item.classList.remove('is-open');
                });
            });
        })();
    </script>
@endsection
