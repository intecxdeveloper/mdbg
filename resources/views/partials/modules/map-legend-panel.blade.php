<aside class="eis-map-legend" data-legend-panel="{{ $mapId ?? 'map' }}">
    <div class="eis-map-legend__header">
        <h4 class="eis-map-legend__title">Legend</h4>
        <button
            type="button"
            class="eis-map-legend__toggle"
            data-legend-toggle
            aria-expanded="true"
            title="Minimize legend"
        >−</button>
    </div>

    <div class="eis-map-legend__list">
        @foreach($mapData['legend'] as $item)
            <label class="eis-map-legend__item">
                <input
                    type="checkbox"
                    data-legend-key="{{ $item['key'] }}"
                    data-legend-map="{{ $mapId ?? 'map' }}"
                    @checked(!empty($item['default']))
                >
                <span class="eis-map-legend__swatch" style="background-color: {{ $item['color'] }}"></span>
                <span class="eis-map-legend__label">{{ $item['label'] }}</span>
            </label>
        @endforeach
    </div>
</aside>
