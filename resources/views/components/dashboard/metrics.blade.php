@props(['items', 'label', 'featured' => false])

<div @class(['dash-metrics', 'dash-metrics-featured' => $featured])>
    <dl class="dash-metric-list" aria-label="{{ $label }}">
        @foreach($items as $item)
            <div @class(['dash-metric', 'dash-metric-alert' => $item['alert'] ?? false])>
                <dt>{{ $item['label'] }}</dt>
                <dd>{{ $item['value'] }}</dd>
                @isset($item['detail'])
                    <dd class="dash-metric-detail">{{ $item['detail'] }}</dd>
                @endisset
                @isset($item['href'])
                    <dd class="dash-metric-detail">
                        <a href="{{ $item['href'] }}">{{ $item['link'] }} <x-siakad-icon name="diagonal" /></a>
                    </dd>
                @endisset
            </div>
        @endforeach
    </dl>
</div>
