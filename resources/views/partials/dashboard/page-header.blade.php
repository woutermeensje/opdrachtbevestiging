{{-- Paginakop: titel + één zin uitleg, rechts max. één actie (styles.md § 5). --}}
<header class="dashboard-page-header">
    <div class="dashboard-page-header-text">
        <h1>{{ $title }}</h1>
        @isset($text)
            <p class="dashboard-page-text">{{ $text }}</p>
        @endisset
    </div>

    @isset($actions)
        <div class="dashboard-page-header-actions">
            {!! $actions !!}
        </div>
    @endisset
</header>
