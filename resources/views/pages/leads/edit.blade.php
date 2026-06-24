@extends('layouts.dashboard')

@section('content')
    @include('pages.leads._form', [
        'title' => 'Edit Lead',
        'description' => 'Update lead details, pipeline status, and planning notes from one clean workspace.',
        'action' => route('dashboard.leads.update', $lead),
        'backUrl' => route('dashboard.leads.show', $lead),
        'submitLabel' => 'Update Lead',
        'lead' => $lead,
    ])
@endsection
