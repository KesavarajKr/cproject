@extends('layouts.dashboard')

@section('content')
    <style>
        .project-create-page {
            display: grid;
            gap: 22px;
            padding: 26px;
        }

        .project-create-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .project-create-head h3 {
            margin: 0;
            font-size: 1.4rem;
        }

        .project-create-head p {
            margin: 10px 0 0;
            color: rgba(63, 42, 24, 0.72);
            line-height: 1.7;
        }

        .project-create-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border-radius: 16px;
            background: rgba(109, 71, 38, 0.1);
            color: #6d4726;
            text-decoration: none;
            font-weight: 800;
        }

        .project-create-alert {
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(181, 53, 53, 0.1);
            color: #8f1f1f;
            font-weight: 700;
        }

        .project-create-form {
            display: grid;
            gap: 20px;
        }

        .project-create-card {
            padding: 22px;
            border-radius: 24px;
            border: 1px solid rgba(124, 81, 35, 0.14);
            background: linear-gradient(180deg, rgba(255, 251, 244, 0.96), rgba(255, 246, 230, 0.92));
        }

        .project-create-card h4 {
            margin: 0 0 16px;
            font-size: 1.05rem;
        }

        .project-create-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .project-create-field {
            display: grid;
            gap: 6px;
        }

        .project-create-field.full {
            grid-column: 1 / -1;
        }

        .project-create-field label {
            color: rgba(63, 42, 24, 0.64);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .project-create-field input,
        .project-create-field select,
        .project-create-field textarea {
            width: 100%;
            border: 1px solid rgba(124, 81, 35, 0.16);
            border-radius: 14px;
            padding: 12px 14px;
            background: #fffdf8;
            color: #4f3824;
            font: inherit;
        }

        .project-create-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        .project-create-button {
            border: 0;
            border-radius: 14px;
            padding: 10px 16px;
            background: linear-gradient(135deg, #ffd95a, #e8b420);
            color: #4d2f08;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
        }

        @media (max-width: 720px) {
            .project-create-page {
                padding: 18px;
            }

            .project-create-head,
            .project-create-actions {
                flex-direction: column;
                align-items: flex-start;
            }

            .project-create-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="project-create-page">
        <div class="project-create-head">
            <div>
                <h3>Create Project for {{ $client->name }}</h3>
                <p>Add core construction and site details for this client project.</p>
            </div>

            <a href="{{ route('dashboard.clients.projects', $client) }}" class="project-create-back">Back to Projects</a>
        </div>

        @if ($errors->any())
            <div class="project-create-alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('dashboard.projects.store', $client) }}" class="project-create-form">
            @csrf

            <section class="project-create-card">
                <h4>Project Basics</h4>
                <div class="project-create-grid">
                    <div class="project-create-field">
                        <label for="name">Project Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required>
                    </div>
                    <div class="project-create-field">
                        <label for="project_code">Project Code</label>
                        <input id="project_code" name="project_code" type="text" value="{{ old('project_code') }}">
                    </div>
                    <div class="project-create-field">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            @foreach (['Planning', 'Survey', 'Foundation', 'Structural Work', 'Finishing', 'Completed'] as $status)
                                <option value="{{ $status }}" {{ old('status') === $status ? 'selected' : '' }}>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="project-create-field">
                        <label for="project_type">Project Type</label>
                        <input id="project_type" name="project_type" type="text" value="{{ old('project_type') }}" placeholder="Residential / Commercial">
                    </div>
                </div>
            </section>

            <section class="project-create-card">
                <h4>Location Details</h4>
                <div class="project-create-grid">
                    <div class="project-create-field">
                        <label for="location">Location</label>
                        <input id="location" name="location" type="text" value="{{ old('location') }}" required>
                    </div>
                    <div class="project-create-field">
                        <label for="state">State</label>
                        <input id="state" name="state" type="text" value="{{ old('state') }}" required>
                    </div>
                    <div class="project-create-field">
                        <label for="city">City</label>
                        <input id="city" name="city" type="text" value="{{ old('city') }}" required>
                    </div>
                    <div class="project-create-field">
                        <label for="soil_type">Soil Type</label>
                        <input id="soil_type" name="soil_type" type="text" value="{{ old('soil_type') }}" placeholder="Clay / Sand / Mixed">
                    </div>
                </div>
            </section>

            <section class="project-create-card">
                <h4>Construction Details</h4>
                <div class="project-create-grid">
                    <div class="project-create-field">
                        <label for="area_sqft">Area Sqft</label>
                        <input id="area_sqft" name="area_sqft" type="number" step="0.01" min="0" value="{{ old('area_sqft') }}">
                    </div>
                    <div class="project-create-field">
                        <label for="construction_sqft">Construction Sqft</label>
                        <input id="construction_sqft" name="construction_sqft" type="number" step="0.01" min="0" value="{{ old('construction_sqft') }}">
                    </div>
                    <div class="project-create-field">
                        <label for="floors">Floors</label>
                        <input id="floors" name="floors" type="number" min="0" value="{{ old('floors') }}">
                    </div>
                    <div class="project-create-field">
                        <label for="construction_stage">Construction Stage</label>
                        <input id="construction_stage" name="construction_stage" type="text" value="{{ old('construction_stage') }}" placeholder="Initial / Mid / Final">
                    </div>
                    <div class="project-create-field">
                        <label for="budget">Budget</label>
                        <input id="budget" name="budget" type="number" step="0.01" min="0" value="{{ old('budget') }}">
                    </div>
                    <div class="project-create-field">
                        <label for="start_date">Start Date</label>
                        <input id="start_date" name="start_date" type="date" value="{{ old('start_date') }}">
                    </div>
                    <div class="project-create-field">
                        <label for="end_date">End Date</label>
                        <input id="end_date" name="end_date" type="date" value="{{ old('end_date') }}">
                    </div>
                    <div class="project-create-field full">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4" placeholder="Project scope, site notes, material expectations, timeline remarks...">{{ old('description') }}</textarea>
                    </div>
                </div>
            </section>

            <div class="project-create-actions">
                <button type="submit" class="project-create-button">Create Project</button>
            </div>
        </form>
    </div>
@endsection
