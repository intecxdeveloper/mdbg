(function (window) {
    'use strict';

    if (!window.L || !window.MdbgBasemap) {
        return;
    }

    window.MdbgLegendMap = {
        init(mapId, mapConfig, mapData, defaultBasemap = 'osm') {
            const map = L.map(mapId).setView(
                [mapConfig.center.lat, mapConfig.center.lng],
                mapConfig.zoom,
            );

            MdbgBasemap.init(map, defaultBasemap);

            const wmsRegistry = {};

            (mapData.legend || []).forEach((item) => {
                if (item.type !== 'wms' || ! item.wms?.wmsName) {
                    return;
                }

                const wmsLayer = L.tileLayer.wms(mapConfig.wmsUrl, {
                    layers: item.wms.wmsName,
                    styles: item.wms.style || '',
                    format: 'image/png',
                    transparent: true,
                    version: '1.1.0',
                    tiled: true,
                    opacity: 0.92,
                });

                wmsRegistry[item.key] = wmsLayer;
            });

            function setLayerVisible(key, visible) {
                const wms = wmsRegistry[key];

                if (! wms) {
                    return;
                }

                if (visible) {
                    wms.addTo(map);
                } else {
                    map.removeLayer(wms);
                }
            }

            document.querySelectorAll(`[data-legend-key][data-legend-map="${mapId}"]`).forEach((input) => {
                const key = input.dataset.legendKey;
                setLayerVisible(key, input.checked);

                input.addEventListener('change', () => {
                    setLayerVisible(key, input.checked);
                });
            });

            const legendEl = document.querySelector(`[data-legend-panel="${mapId}"]`);

            if (legendEl) {
                const toggleBtn = legendEl.querySelector('[data-legend-toggle]');

                if (toggleBtn) {
                    toggleBtn.addEventListener('click', () => {
                        const collapsed = legendEl.classList.toggle('eis-map-legend--collapsed');
                        toggleBtn.textContent = collapsed ? '+' : '−';
                        toggleBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                        toggleBtn.setAttribute('title', collapsed ? 'Expand legend' : 'Minimize legend');
                    });
                }
            }

            return map;
        },
    };

    window.MdbgEisMap = window.MdbgLegendMap;
})(window);
