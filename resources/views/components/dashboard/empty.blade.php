@props(['icon' => 'calendar'])

<div class="dash-empty">
    <x-siakad-icon :name="$icon" />
    <p>{{ $slot }}</p>
</div>
