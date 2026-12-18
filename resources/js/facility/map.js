export function initMap() {
    const mapMaxZoom = window.MdbgLeafletWms?.DEFAULT_MAX_ZOOM || 24;
    const map = L.map('facilityGISMap', {
        zoomControl: false,
        maxZoom: mapMaxZoom
    }).setView([4.47, 101.04], 12);
    window.MdbgLeafletWms?.applyMapMaxZoom(map);

    const baseLayers = {
        osm: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: mapMaxZoom,
            maxNativeZoom: 19
        }),
        terrain: L.tileLayer('https://{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}', {
            attribution: '&copy; Google',
            maxZoom: mapMaxZoom,
            maxNativeZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
        }),
        satellite: L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
            attribution: '&copy; Google',
            maxZoom: mapMaxZoom,
            maxNativeZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
        })
    };

    baseLayers.satellite.addTo(map);
    map.baseLayers = baseLayers;
    map.currentBaseLayer = baseLayers.satellite;

    L.control.zoom({
        position: 'bottomright'
    }).addTo(map);

    return map;
}
