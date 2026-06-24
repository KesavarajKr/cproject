@php
    $lead = $lead ?? null;
@endphp

<style>
    .lead-form-page {
        display: grid;
        gap: 22px;
        padding: 26px;
    }

    .lead-form-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .lead-form-head h3 {
        margin: 0;
        color: #0f172a;
        font-size: 1.9rem;
        font-weight: 500;
        letter-spacing: -0.03em;
    }

    .lead-form-head p {
        margin: 8px 0 0;
        color: #64748b;
        line-height: 1.7;
    }

    .lead-form-back,
    .lead-form-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: 0 16px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 0.84rem;
        font-weight: 800;
        border: 1px solid #d7dee8;
    }

    .lead-form-back {
        background: #ffffff;
        color: #334155;
    }

    .lead-form-alert {
        padding: 14px 16px;
        border-radius: 14px;
        background: #fee2e2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        font-weight: 700;
    }

    .lead-form-shell {
        display: grid;
        gap: 20px;
    }

    .lead-form-card {
        padding: 22px;
        border-radius: 16px;
        border: 1px solid #dde4ee;
        background: #ffffff;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.05);
    }

    .lead-form-card h4 {
        margin: 0 0 16px;
        color: #0f172a;
        font-size: 1rem;
    }

    .lead-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .lead-form-field {
        display: grid;
        gap: 8px;
    }

    .lead-form-field.full {
        grid-column: 1 / -1;
    }

    .lead-form-field label {
        color: #475569;
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .lead-form-field input,
    .lead-form-field select,
    .lead-form-field textarea {
        width: 100%;
        border: 1px solid #d7dee8;
        border-radius: 12px;
        padding: 12px 14px;
        background: #ffffff;
        color: #0f172a;
        font: inherit;
    }

    .lead-form-field textarea {
        min-height: 120px;
        resize: vertical;
    }

    .lead-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .lead-form-submit {
        background: #b45309;
        color: #ffffff;
        border-color: #b45309;
        cursor: pointer;
        box-shadow: 0 12px 24px rgba(180, 83, 9, 0.18);
    }

    @media (max-width: 760px) {
        .lead-form-page {
            padding: 18px;
        }

        .lead-form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="lead-form-page">
    <div class="lead-form-head">
        <div>
            <h3>{{ $title }}</h3>
            <p>{{ $description }}</p>
        </div>

        <a href="{{ $backUrl }}" class="lead-form-back">Back to Leads</a>
    </div>

    @if ($errors->any())
        <div class="lead-form-alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ $action }}" class="lead-form-shell">
        @csrf

        <section class="lead-form-card">
            <h4>Lead Basics</h4>
            <div class="lead-form-grid">
                <div class="lead-form-field">
                    <label for="name">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $lead?->name) }}" required>
                </div>
                <div class="lead-form-field">
                    <label for="project_type">Type of Project</label>
                    <input id="project_type" name="project_type" type="text" value="{{ old('project_type', $lead?->project_type) }}" placeholder="Residential / Commercial / Interior" required>
                </div>
                <div class="lead-form-field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $lead?->email) }}">
                </div>
                <div class="lead-form-field">
                    <label for="mobile_number">Mobile Number</label>
                    <input id="mobile_number" name="mobile_number" type="text" value="{{ old('mobile_number', $lead?->mobile_number) }}" required>
                </div>
                <div class="lead-form-field">
                    <label for="status">Lead Status</label>
                    <select id="status" name="status" required>
                        @foreach (['new', 'contacted', 'qualified', 'quotation shared', 'negotiation', 'won', 'lost'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $lead?->status ?? 'new') === $status)>{{ ucwords($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lead-form-field">
                    <label for="source">Lead Source</label>
                    <input id="source" name="source" type="text" value="{{ old('source', $lead?->source) }}" placeholder="Reference / Website / Walk-in">
                </div>
                <div class="lead-form-field">
                    <label for="budget_estimate">Budget Estimate</label>
                    <input id="budget_estimate" name="budget_estimate" type="number" step="0.01" min="0" value="{{ old('budget_estimate', $lead?->budget_estimate) }}">
                </div>
                <div class="lead-form-field">
                    <label for="next_follow_up_date">Next Follow-up Date</label>
                    <input id="next_follow_up_date" name="next_follow_up_date" type="date" value="{{ old('next_follow_up_date', optional($lead?->next_follow_up_date)->format('Y-m-d')) }}">
                </div>
                <div class="lead-form-field full">
                    <label for="address">Address</label>
                    <textarea id="address" name="address">{{ old('address', $lead?->address) }}</textarea>
                </div>
                <div class="lead-form-field full">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes">{{ old('notes', $lead?->notes) }}</textarea>
                </div>
            </div>
        </section>

        <div class="lead-form-actions">
            <button type="submit" class="lead-form-submit">{{ $submitLabel }}</button>
        </div>
    </form>
</div>
