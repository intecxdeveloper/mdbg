(function (window) {
    'use strict';

    if (!window.L) {
        return;
    }

    const BASEMAPS = {
        osm: {
            label: 'Peta Asas (OSM)',
            create: () => L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap',
                maxZoom: 19,
            }),
        },
        esriSatellite: {
            label: 'Satelit (ESRI)',
            create: () => L.tileLayer(
                'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
                {
                    attribution: '© Esri, Maxar, Earthstar Geographics',
                    maxZoom: 19,
                },
            ),
        },
        esriTopo: {
            label: 'Topo (ESRI)',
            create: () => L.tileLayer(
                'https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}',
                {
                    attribution: '© Esri',
                    maxZoom: 19,
                },
            ),
        },
    };

    window.MdbgBasemap = {
        init(map, defaultKey = 'osm') {
            const controlLayers = {};
            const instances = {};

            Object.entries(BASEMAPS).forEach(([key, def]) => {
                instances[key] = def.create();
                controlLayers[def.label] = instances[key];
            });

            const active = instances[defaultKey] || instances.osm;
            active.addTo(map);

            L.control.layers(controlLayers, null, {
                position: 'topright',
                collapsed: true,
            }).addTo(map);

            return active;
        },
    };
})(window);
