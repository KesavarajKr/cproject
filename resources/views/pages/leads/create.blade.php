@extends('layouts.dashboard')

@section('content')
    @include('pages.leads._form', [
        'title' => 'Add Lead',
        'description' => 'Create a new lead profile and start tracking follow-ups, quotations, and conversion progress.',
        'action' => route('dashboard.leads.store'),
        'backUrl' => route('dashboard.leads'),
        'submitLabel' => 'Save Lead',
    ])
@endsection
