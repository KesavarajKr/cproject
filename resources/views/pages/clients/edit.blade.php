@extends('layouts.dashboard')

@section('content')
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

        .client-create-page {
            display: grid;
            gap: 22px;
            padding: 26px;
        }

        .client-create-head h3 {
            margin: 0;
            font-size: 1.4rem;
        }

        .client-create-head p {
            margin: 10px 0 0;
            color: rgba(63, 42, 24, 0.72);
            line-height: 1.7;
        }

        .client-create-alert {
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(181, 53, 53, 0.1);
            color: #8f1f1f;
            font-weight: 700;
        }

        .client-create-form {
            display: grid;
            gap: 20px;
        }

        .client-create-card {
            padding: 22px;
            border-radius: 24px;
            border: 1px solid rgba(124, 81, 35, 0.14);
            background: linear-gradient(180deg, rgba(255, 251, 244, 0.96), rgba(255, 246, 230, 0.92));
        }

        .client-create-card h4 {
            margin: 0 0 16px;
            font-size: 1.05rem;
        }

        .client-create-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .client-create-field {
            display: grid;
            gap: 6px;
        }

        .client-create-field.full {
            grid-column: 1 / -1;
        }

        .client-create-field label {
            color: rgba(63, 42, 24, 0.64);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .client-create-field input {
            width: 100%;
            border: 1px solid rgba(124, 81, 35, 0.16);
            border-radius: 14px;
            padding: 12px 14px;
            background: #fffdf8;
            color: #4f3824;
            font: inherit;
        }

        .client-create-checkbox {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #4f3824;
            font-weight: 700;
        }

        .client-create-checkbox input {
            width: 18px;
            height: 18px;
        }

        .client-create-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        .client-create-link,
        .client-create-button {
            border: 0;
            border-radius: 14px;
            padding: 10px 16px;
            font: inherit;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
        }

        .client-create-link {
            background: rgba(109, 71, 38, 0.1);
            color: #6d4726;
        }

        .client-create-button {
            background: linear-gradient(135deg, #ffd95a, #e8b420);
            color: #4d2f08;
        }

        @media (max-width: 720px) {
            .client-create-page {
                padding: 18px;
            }

            .client-create-grid {
                grid-template-columns: 1fr;
            }

            .client-create-actions {
                flex-direction: column;
            }
        }
    </style>

    <div class="client-create-page">
        <div class="client-create-head">
            <h3>Edit Client</h3>
            <p>Client details update panna intha form use pannunga.</p>
        </div>

        @if ($errors->any())
            <div class="client-create-alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('dashboard.clients.update', $client) }}" class="client-create-form">
            @csrf

            <section class="client-create-card">
                <h4>Basic Details</h4>
                <div class="client-create-grid">
                    <div class="client-create-field">
                        <label for="name">Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $client->name) }}" required>
                    </div>
                    <div class="client-create-field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $client->email) }}" required>
                    </div>
                    <div class="client-create-field">
                        <label for="mobile_number">Mobile Number</label>
                        <input id="mobile_number" name="mobile_number" type="text" value="{{ old('mobile_number', $client->mobile_number) }}" required>
                    </div>
                    <div class="client-create-field">
                        <label for="password">New Password</label>
                        <input id="password" name="password" type="password" placeholder="Leave blank to keep current password">
                    </div>
                    <div class="client-create-field full">
                        <label class="client-create-checkbox" for="is_active">
                            <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', $client->is_active) ? 'checked' : '' }}>
                            <span>Client active status</span>
                        </label>
                    </div>
                </div>
            </section>

            <div class="client-create-actions">
                <a href="{{ route('dashboard.clients') }}" class="client-create-link">Back</a>
                <button type="submit" class="client-create-button">Update Client</button>
            </div>
        </form>
    </div>
@endsection
