@extends('layouts.dashboard')

@section('content')
    <style>
        .dashboard-home {
            display: grid;
            gap: 26px;
            padding: 0;
            background: transparent;
        }

        .dashboard-hero p {
            margin: 8px 0 0;
            color: #5f6b7a;
            font-size: 0.98rem;
        }

        .dashboard-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }

        .dashboard-kpi-card {
            display: grid;
            gap: 18px;
            padding: 28px 26px;
            border: 1px solid #dbe3ee;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.04);
        }

        .dashboard-kpi-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .dashboard-kpi-icon {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            background: #f3f6f9;
            color: #111827;
            font-size: 1.3rem;
        }

        .dashboard-kpi-badge {
            font-size: 0.82rem;
            font-weight: 500;
        }

        .dashboard-kpi-badge.positive {
            color: #16a34a;
        }

        .dashboard-kpi-badge.warning {
            color: #ff7a1a;
        }

        .dashboard-kpi-badge.danger {
            color: #dc2626;
        }

        .dashboard-kpi-card h4 {
            margin: 0;
            color: #374151;
            font-size: 0.84rem;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .dashboard-kpi-card strong {
            display: block;
            margin-top: 8px;
            font-size: 2rem;
            font-weight: 500;
            color: #111827;
        }

        .dashboard-main-grid {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(320px, 0.95fr);
            gap: 26px;
        }

        .dashboard-panel {
            border: 1px solid #dbe3ee;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .dashboard-panel-inner {
            padding: 28px;
        }

        .dashboard-panel-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 22px;
        }

        .dashboard-panel-head h3 {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 600;
            color: #111827;
        }

        .dashboard-panel-head p {
            margin: 6px 0 0;
            color: #5f6b7a;
            font-size: 0.95rem;
        }

        .dashboard-select {
            min-width: 176px;
            border: 1px solid #cdd6e1;
            border-radius: 8px;
            padding: 10px 14px;
            background: #f8fafc;
            color: #111827;
            font: inherit;
        }

        .dashboard-chart {
            position: relative;
            height: 360px;
            border-radius: 8px;
            overflow: hidden;
            background: linear-gradient(180deg, #ffffff 0%, #fcfdff 100%);
        }

        .dashboard-chart svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .dashboard-activity-list {
            display: grid;
            gap: 26px;
        }

        .dashboard-activity-item {
            display: grid;
            grid-template-columns: 10px 1fr;
            gap: 18px;
            align-items: start;
        }

        .dashboard-activity-bar {
            width: 10px;
            min-height: 54px;
            border-radius: 999px;
            background: #dbe3ee;
        }

        .dashboard-activity-bar.orange {
            background: #ff7a1a;
        }

        .dashboard-activity-bar.black {
            background: #111827;
        }

        .dashboard-activity-bar.red {
            background: #dc2626;
        }

        .dashboard-activity-copy h4 {
            margin: 0;
            font-size: 0.95rem;
            color: #111827;
        }

        .dashboard-activity-copy p {
            margin: 4px 0 0;
            color: #5f6b7a;
            font-size: 0.92rem;
            line-height: 1.55;
        }

        .dashboard-tag {
            display: inline-flex;
            align-items: center;
            margin-top: 10px;
            padding: 6px 10px;
            border-radius: 4px;
            background: #fff1e6;
            color: #8a4a18;
            font-size: 0.76rem;
            font-weight: 700;
        }

        .dashboard-outline-button {
            display: inline-flex;
            justify-content: center;
            width: 100%;
            margin-top: 26px;
            padding: 12px 18px;
            border-radius: 8px;
            border: 1px solid #cfd8e3;
            background: #ffffff;
            color: #111827;
            text-decoration: none;
            font-weight: 500;
        }

        .dashboard-table-panel-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding: 28px;
            border-bottom: 1px solid #e5eaf1;
        }

        .dashboard-table-panel-head h3 {
            margin: 0;
            font-size: 1.05rem;
            color: #111827;
        }

        .dashboard-table-panel-head p {
            margin: 6px 0 0;
            color: #5f6b7a;
            font-size: 0.95rem;
        }

        .dashboard-primary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: 0;
            border-radius: 8px;
            padding: 12px 18px;
            background: #0b0b0d;
            color: #ffffff;
            font: inherit;
            font-weight: 500;
            text-decoration: none;
        }

        .dashboard-stock-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 92px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .dashboard-stock-pill.optimal {
            color: #2563eb;
            background: #eff6ff;
            border: 1px solid #dbeafe;
        }

        .dashboard-stock-pill.low {
            color: #c2410c;
            background: #fff7ed;
            border: 1px solid #fed7aa;
        }

        .dashboard-stock-pill.critical {
            color: #dc2626;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .dashboard-row-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 999px;
            color: #111827;
            text-decoration: none;
        }

        .dashboard-table-footer-link {
            display: block;
            padding: 18px 28px 24px;
            text-align: center;
            color: #111827;
            text-decoration: none;
            font-weight: 500;
            border-top: 1px solid #e5eaf1;
        }

        @media (max-width: 1180px) {
            .dashboard-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-main-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 720px) {
            .dashboard-kpi-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-panel-inner,
            .dashboard-table-panel-head {
                padding: 20px;
            }

            .dashboard-panel-head,
            .dashboard-table-panel-head {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <div class="dashboard-home">
        <section class="dashboard-hero">
            <h3 style="margin: 0; font-size: 1.8rem; color: #111827;">Executive Dashboard</h3>
            <p>Operational overview for {{ now()->format('l, M d, Y') }}</p>
        </section>

        <section class="dashboard-kpi-grid">
            <article class="dashboard-kpi-card">
                <div class="dashboard-kpi-top">
                    <span class="dashboard-kpi-icon">â—”</span>
                    <span class="dashboard-kpi-badge positive">â†— +12%</span>
                </div>
                <div>
                    <h4>Total Clients</h4>
                    <strong>1,284</strong>
                </div>
            </article>

            <article class="dashboard-kpi-card">
                <div class="dashboard-kpi-top">
                    <span class="dashboard-kpi-icon">âŒ‚</span>
                    <span class="dashboard-kpi-badge">Stable</span>
                </div>
                <div>
                    <h4>Active Projects</h4>
                    <strong>42</strong>
                </div>
            </article>

            <article class="dashboard-kpi-card">
                <div class="dashboard-kpi-top">
                    <span class="dashboard-kpi-icon">âž¤</span>
                    <span class="dashboard-kpi-badge warning">âš¡ Hot</span>
                </div>
                <div>
                    <h4>New Leads</h4>
                    <strong>158</strong>
                </div>
            </article>

            <article class="dashboard-kpi-card">
                <div class="dashboard-kpi-top">
                    <span class="dashboard-kpi-icon">â–£</span>
                    <span class="dashboard-kpi-badge danger">â–³ Due</span>
                </div>
                <div>
                    <h4>Pending Payments</h4>
                    <strong>$42.8k</strong>
                </div>
            </article>
        </section>

        <section class="dashboard-main-grid">
            <article class="dashboard-panel">
                <div class="dashboard-panel-inner">
                    <div class="dashboard-panel-head">
                        <div>
                            <h3>Project Progress Analytics</h3>
                            <p>Efficiency tracking across active construction sites</p>
                        </div>

                        <select class="dashboard-select">
                            <option>Last 6 Months</option>
                        </select>
                    </div>

                    <div class="dashboard-chart">
                        <svg viewBox="0 0 760 360" fill="none" aria-hidden="true">
                            <path d="M20 262C92 241 158 240 219 254C279 268 341 228 402 166C448 120 507 97 558 115C610 133 639 219 691 239C724 252 748 226 740 238"
                                stroke="#cbd7e6" stroke-width="2.4" stroke-dasharray="8 6" stroke-linecap="round"/>
                            <path d="M20 231C88 209 161 207 227 223C302 241 361 195 419 125C463 72 522 55 572 79C624 103 643 190 688 207C733 223 760 142 760 110"
                                stroke="#0f172a" stroke-width="3.2" stroke-linecap="round"/>
                            <circle cx="391" cy="151" r="5.5" fill="#ff7a1a"/>
                            <rect x="430" y="120" width="156" height="30" rx="3" fill="#0b0b0d"/>
                            <text x="442" y="140" fill="#ffffff" font-size="13" font-weight="500">OCT: 84% Efficiency</text>
                            <text x="22" y="330" fill="#374151" font-size="12">MAY</text>
                            <text x="148" y="330" fill="#374151" font-size="12">JUN</text>
                            <text x="292" y="330" fill="#374151" font-size="12">JUL</text>
                            <text x="448" y="330" fill="#374151" font-size="12">AUG</text>
                            <text x="592" y="330" fill="#374151" font-size="12">SEP</text>
                            <text x="720" y="330" fill="#374151" font-size="12">OCT</text>
                        </svg>
                    </div>
                </div>
            </article>

            <aside class="dashboard-panel">
                <div class="dashboard-panel-inner">
                    <div class="dashboard-panel-head" style="margin-bottom: 28px;">
                        <div>
                            <h3>Recent Activity</h3>
                        </div>
                    </div>

                    <div class="dashboard-activity-list">
                        <article class="dashboard-activity-item">
                            <span class="dashboard-activity-bar orange"></span>
                            <div class="dashboard-activity-copy">
                                <h4>Bid Submitted: Oak Ridge Heights</h4>
                                <p>Awaiting client review â€¢ 2h ago</p>
                                <span class="dashboard-tag">PHASE 1</span>
                            </div>
                        </article>

                        <article class="dashboard-activity-item">
                            <span class="dashboard-activity-bar black"></span>
                            <div class="dashboard-activity-copy">
                                <h4>Vendor Payment Processed</h4>
                                <p>To: Northstar Steel Co. â€¢ 5h ago</p>
                            </div>
                        </article>

                        <article class="dashboard-activity-item">
                            <span class="dashboard-activity-bar"></span>
                            <div class="dashboard-activity-copy">
                                <h4>New Lead Generated</h4>
                                <p>Direct Inquiry - Marina Plaza â€¢ 8h ago</p>
                            </div>
                        </article>

                        <article class="dashboard-activity-item">
                            <span class="dashboard-activity-bar red"></span>
                            <div class="dashboard-activity-copy">
                                <h4>Delay Alert: Site B-12</h4>
                                <p>Weather advisory impacting foundation â€¢ 1d ago</p>
                            </div>
                        </article>
                    </div>

                    <a href="{{ route('dashboard.index') }}" class="dashboard-outline-button">View All Audit Logs</a>
                </div>
            </aside>
        </section>

        <section class="dashboard-panel">
            <div class="dashboard-table-panel-head">
                <div>
                    <h3>Material Stock Summary</h3>
                    <p>Inventory health across regional warehouses</p>
                </div>

                <a href="{{ route('dashboard.section', 'materials') }}" class="dashboard-primary-button">ï¼‹ Create Requisition</a>
            </div>

            <div class="dashboard-table-wrap" style="border: 0; border-radius: 0; box-shadow: none;">
                <table>
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Warehouse ID</th>
                            <th>Current Qty</th>
                            <th>Unit Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Structural Steel Beam H-30</td>
                            <td>WH-NORTH-01</td>
                            <td>420 Units</td>
                            <td>$154.00</td>
                            <td><span class="dashboard-stock-pill optimal">OPTIMAL</span></td>
                            <td><a href="#" class="dashboard-row-action">â‹®</a></td>
                        </tr>
                        <tr>
                            <td>Portland Cement Type I</td>
                            <td>WH-SOUTH-04</td>
                            <td>12 Pallets</td>
                            <td>$62.50</td>
                            <td><span class="dashboard-stock-pill low">LOW STOCK</span></td>
                            <td><a href="#" class="dashboard-row-action">â‹®</a></td>
                        </tr>
                        <tr>
                            <td>Electrical Conduit 3/4"</td>
                            <td>WH-WEST-02</td>
                            <td>45 Units</td>
                            <td>$12.20</td>
                            <td><span class="dashboard-stock-pill critical">CRITICAL</span></td>
                            <td><a href="#" class="dashboard-row-action">â‹®</a></td>
                        </tr>
                        <tr>
                            <td>Copper Wiring 12/2 ROMEX</td>
                            <td>WH-NORTH-01</td>
                            <td>1,200 ft</td>
                            <td>$0.85</td>
                            <td><span class="dashboard-stock-pill optimal">OPTIMAL</span></td>
                            <td><a href="#" class="dashboard-row-action">â‹®</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <a href="{{ route('dashboard.section', 'materials') }}" class="dashboard-table-footer-link">View Full Inventory Management System</a>
        </section>
    </div>
@endsection
