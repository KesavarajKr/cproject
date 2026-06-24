@extends('layouts.dashboard')

@section('content')
    <div>
        <h3 style="margin: 0; font-size: 1.4rem;">{{ $title }}</h3>
        <p style="margin: 10px 0 0; color: rgba(63, 42, 24, 0.72); line-height: 1.7;">
            {{ $description }}
        </p>
    </div>

    <div style="margin-top: 20px; display: grid; gap: 16px;">
        <div style="padding: 18px; border-radius: 22px; border: 1px solid rgba(124, 81, 35, 0.16); background: #fff8eb;">
            <h4 style="margin: 0 0 8px; font-size: 1.05rem;">Access Scope</h4>
            <p style="margin: 0; color: rgba(63, 42, 24, 0.72); line-height: 1.7;">
                This module is now role-aware. Super Admin can access everything, Engineers should see only their own
                records here, and Clients should only see their own project records.
            </p>
        </div>

        <div style="padding: 18px; border-radius: 22px; border: 1px solid rgba(124, 81, 35, 0.16); background: rgba(255, 250, 240, 0.88);">
            <strong style="display: block; margin-bottom: 8px;">Suggested next step</strong>
            <span style="color: rgba(63, 42, 24, 0.72); line-height: 1.7;">
                Add create, list, edit, and delete functionality for the {{ strtolower($title) }} module.
            </span>
        </div>
    </div>
@endsection
