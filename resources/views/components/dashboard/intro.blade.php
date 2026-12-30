@props(['role', 'heading', 'term' => null])

<header class="dash-intro">
    <div class="dash-intro-copy">
        <p class="dash-kicker">{{ $role }}</p>
        <h1>{{ $heading }}</h1>
        <div class="dash-intro-description">{{ $slot }}</div>
    </div>
    @if($term || isset($actions))
        <div class="dash-intro-aside">
            @if($term)
                <p class="dash-term"><x-siakad-icon name="calendar" /> {{ $term }}</p>
            @endif
            @if(isset($actions))
                <div class="dash-intro-actions">{{ $actions }}</div>
            @endif
        </div>
    @endif
</header>
