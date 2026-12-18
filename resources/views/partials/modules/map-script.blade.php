@push('scripts')
<script>
const mapConfig = @json($mapConfig);
const pageMarkers = @json($pageData['mapMarkers'] ?? []);
const mapAssetBase = @json(rtrim(asset('images/map'), '/'));

const map = L.map('{{ $mapId ?? 'map' }}').setView(
    [mapConfig.center.lat, mapConfig.center.lng],
    mapConfig.zoom
);

MdbgBasemap.init(map, @json($basemap ?? 'osm'));

const defaultVisible = @json($defaultLayers ?? []);

(mapConfig.layers || []).forEach((layer) => {
    const visible = defaultVisible.length
        ? defaultVisible.includes(layer.layer)
        : layer.visible;

    const wmsLayer = L.tileLayer.wms(mapConfig.wmsUrl, {
        layers: layer.wmsName,
        styles: layer.style || '',
        format: 'image/png',
        transparent: true,
        version: '1.1.0',
        tiled: true,
        opacity: visible ? 0.9 : 0.65,
    });

    if (visible) {
        wmsLayer.addTo(map);
    }
});

const markerIcons = {
    facility: L.icon({ iconUrl: `${mapAssetBase}/parking.png`, iconSize: [26, 26], iconAnchor: [12, 26] }),
    pelesenan: L.icon({ iconUrl: `${mapAssetBase}/pelesenan.png`, iconSize: [24, 30], iconAnchor: [12, 36] }),
    penilaian: L.icon({ iconUrl: `${mapAssetBase}/penilaian.png`, iconSize: [24, 30], iconAnchor: [12, 36] }),
    sewaan: L.icon({ iconUrl: `${mapAssetBase}/sewaan.png`, iconSize: [24, 30], iconAnchor: [12, 36] }),
    marris: L.icon({ iconUrl: `${mapAssetBase}/parking.png`, iconSize: [24, 30], iconAnchor: [12, 36] }),
    drone: L.icon({ iconUrl: `${mapAssetBase}/penilaian.png`, iconSize: [24, 30], iconAnchor: [12, 36] }),
};

Object.entries(pageMarkers).forEach(([type, points]) => {
    const cluster = L.markerClusterGroup();
    (points || []).forEach((point) => {
        cluster.addLayer(L.marker([point.lat, point.lng], { icon: markerIcons[type] || markerIcons.facility }));
    });
    if ((points || []).length) {
        map.addLayer(cluster);
    }
});
</script>
@endpush
