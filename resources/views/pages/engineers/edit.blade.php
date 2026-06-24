@extends('layouts.dashboard')

@section('content')
    <style>
        .engineer-edit-page {
            display: grid;
            gap: 22px;
            padding: 26px;
        }

        .engineer-edit-head h3 {
            margin: 0;
            font-size: 1.4rem;
        }

        .engineer-edit-head p {
            margin: 10px 0 0;
            color: rgba(63, 42, 24, 0.72);
            line-height: 1.7;
        }

        .engineer-edit-alert {
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(181, 53, 53, 0.1);
            color: #8f1f1f;
            font-weight: 700;
        }

        .engineer-edit-form {
            display: grid;
            gap: 20px;
        }

        .engineer-edit-card {
            padding: 22px;
            border-radius: 24px;
            border: 1px solid rgba(124, 81, 35, 0.14);
            background: linear-gradient(180deg, rgba(255, 251, 244, 0.96), rgba(255, 246, 230, 0.92));
        }

        .engineer-edit-card h4 {
            margin: 0 0 16px;
            font-size: 1.05rem;
        }

        .engineer-edit-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .engineer-edit-field {
            display: grid;
            gap: 6px;
        }

        .engineer-edit-field.full {
            grid-column: 1 / -1;
        }

        .engineer-edit-field label {
            color: rgba(63, 42, 24, 0.64);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .engineer-edit-field input,
        .engineer-edit-field textarea {
            width: 100%;
            border: 1px solid rgba(124, 81, 35, 0.16);
            border-radius: 14px;
            padding: 12px 14px;
            background: #fffdf8;
            color: #4f3824;
            font: inherit;
        }

        .engineer-edit-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        .engineer-edit-link,
        .engineer-edit-button {
            border: 0;
            border-radius: 14px;
            padding: 10px 16px;
            font: inherit;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
        }

        .engineer-edit-link {
            background: rgba(109, 71, 38, 0.1);
            color: #6d4726;
        }

        .engineer-edit-button {
            background: linear-gradient(135deg, #ffd95a, #e8b420);
            color: #4d2f08;
        }

        @media (max-width: 720px) {
            .engineer-edit-page {
                padding: 18px;
            }

            .engineer-edit-grid {
                grid-template-columns: 1fr;
            }

            .engineer-edit-actions {
                flex-direction: column;
            }
        }
    </style>

    <div class="engineer-edit-page">
        <div class="engineer-edit-head">
            <h3>Edit Engineer</h3>
            <p>Update engineer basic, company, and tax details from this page.</p>
        </div>

        @if ($errors->any())
            <div class="engineer-edit-alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('dashboard.engineers.update', $engineer) }}" class="engineer-edit-form">
            @csrf

            <section class="engineer-edit-card">
                <h4>Basic Details</h4>
                <div class="engineer-edit-grid">
                    <div class="engineer-edit-field">
                        <label for="name">Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $engineer->name) }}" required>
                    </div>
                    <div class="engineer-edit-field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $engineer->email) }}" required>
                    </div>
                    <div class="engineer-edit-field">
                        <label for="mobile_number">Mobile Number</label>
                        <input id="mobile_number" name="mobile_number" type="text" value="{{ old('mobile_number', $engineer->mobile_number) }}" required>
                    </div>
                </div>
            </section>

            <section class="engineer-edit-card">
                <h4>Company Details</h4>
                <div class="engineer-edit-grid">
                    <div class="engineer-edit-field">
                        <label for="company_name">Company Name</label>
                        <input id="company_name" name="company_name" type="text" value="{{ old('company_name', $engineer->company_name) }}">
                    </div>
                    <div class="engineer-edit-field">
                        <label for="company_email">Company Email</label>
                        <input id="company_email" name="company_email" type="email" value="{{ old('company_email', $engineer->company_email) }}">
                    </div>
                    <div class="engineer-edit-field">
                        <label for="company_phone">Company Phone</label>
                        <input id="company_phone" name="company_phone" type="text" value="{{ old('company_phone', $engineer->company_phone) }}">
                    </div>
                    <div class="engineer-edit-field">
                        <label for="company_city">City</label>
                        <input id="company_city" name="company_city" type="text" value="{{ old('company_city', $engineer->company_city) }}">
                    </div>
                    <div class="engineer-edit-field">
                        <label for="company_state">State</label>
                        <input id="company_state" name="company_state" type="text" value="{{ old('company_state', $engineer->company_state) }}">
                    </div>
                    <div class="engineer-edit-field">
                        <label for="company_pincode">Pincode</label>
                        <input id="company_pincode" name="company_pincode" type="text" value="{{ old('company_pincode', $engineer->company_pincode) }}">
                    </div>
                    <div class="engineer-edit-field full">
                        <label for="company_address">Company Address</label>
                        <textarea id="company_address" name="company_address" rows="4">{{ old('company_address', $engineer->company_address) }}</textarea>
                    </div>
                </div>
            </section>

            <section class="engineer-edit-card">
                <h4>Tax Details</h4>
                <div class="engineer-edit-grid">
                    <div class="engineer-edit-field">
                        <label for="aadhaar_card_number">Aadhaar Card Number</label>
                        <input id="aadhaar_card_number" name="aadhaar_card_number" type="text" value="{{ old('aadhaar_card_number', $engineer->aadhaar_card_number) }}">
                    </div>
                    <div class="engineer-edit-field">
                        <label for="pan_number">PAN Number</label>
                        <input id="pan_number" name="pan_number" type="text" value="{{ old('pan_number', $engineer->pan_number) }}">
                    </div>
                    <div class="engineer-edit-field">
                        <label for="gst_number">GST Number</label>
                        <input id="gst_number" name="gst_number" type="text" value="{{ old('gst_number', $engineer->gst_number) }}">
                    </div>
                </div>
            </section>

            <div class="engineer-edit-actions">
                <a href="{{ route('dashboard.engineers') }}" class="engineer-edit-link">Back</a>
                <button type="submit" class="engineer-edit-button">Update Engineer</button>
            </div>
        </form>
    </div>
@endsection
