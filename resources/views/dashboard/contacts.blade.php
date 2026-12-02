@extends('layouts.dashboard', [
    'title' => 'Opdrachtgevers',
])

@section('content')
    @include('partials.dashboard.page-header', [
        'title' => 'Opdrachtgevers en contactpersonen',
        'text' => 'Overzicht van de opdrachtgevers die je hebt toegevoegd.',
        'actions' => '<a href="'.e(route('dashboard.contacts.create')).'" class="btn btn-primary">Opdrachtgever toevoegen</a>',
    ])

    @if (session('status'))
        <div class="dashboard-notice">{{ session('status') }}</div>
    @endif

    @include('partials.dashboard.panel', [
        'title' => 'Opdrachtgevers',
        'class' => 'dashboard-panel-wide',
        'slot' => $contacts->isEmpty()
            ? '<p>Er zijn nog geen opdrachtgevers toegevoegd.</p>'
            : view('partials.dashboard.contacts-table', ['contacts' => $contacts])->render(),
    ])
@endsection
