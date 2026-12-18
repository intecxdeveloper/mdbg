{{-- Shared Leaflet WMS helpers: keep cadastral/WMS overlays visible at max zoom. --}}
<script>
window.MdbgLeafletWms = (function () {
    // Map/basemap can go past what GeoServer usefully renders per-tile.
    const DEFAULT_MAX_ZOOM = 24;
    // Request NDCDB tiles only up to this zoom, then let Leaflet scale them
    // for the last scroll steps (tiny native GetMap BBOXes often return blank).
    const NDCDB_NATIVE_ZOOM = 20;
    const NDCDB_MAX_ZOOM = 28;

    function baseTileWmsOptions(extra) {
        return Object.assign({
            format: 'image/png',
            transparent: true,
            version: '1.1.1',
            tiled: true,
            uppercase: true,
            maxZoom: DEFAULT_MAX_ZOOM,
            maxNativeZoom: DEFAULT_MAX_ZOOM,
            minZoom: 0,
            updateWhenIdle: false,
            updateWhenZooming: true,
            keepBuffer: 6
        }, extra || {});
    }

    function createTileWms(url, layerName, styles, extra) {
        return L.tileLayer.wms(url, Object.assign(baseTileWmsOptions(extra), {
            layers: layerName,
            styles: styles || ''
        }));
    }

    /**
     * Viewport GetMap image (no Leaflet tile matrix) — redraws on every move/zoom.
     */
    function createViewportWmsLayer(map, url, layerName, styles, options) {
        const opts = options || {};
        const group = L.layerGroup();
        let overlay = null;
        let requestId = 0;
        let debounceTimer = null;
        let attached = false;
        const opacity = opts.opacity == null ? 0.95 : opts.opacity;

        function projectedBbox(bounds) {
            const crs = map.options.crs || L.CRS.EPSG3857;
            const sw = crs.project(bounds.getSouthWest());
            const ne = crs.project(bounds.getNorthEast());
            const minX = Math.min(sw.x, ne.x);
            const maxX = Math.max(sw.x, ne.x);
            const minY = Math.min(sw.y, ne.y);
            const maxY = Math.max(sw.y, ne.y);
            return [minX, minY, maxX, maxY].join(',');
        }

        function refresh() {
            if (!attached || !map) {
                return;
            }

            const size = map.getSize();
            const bounds = map.getBounds();
            if (!size.x || !size.y || !bounds.isValid()) {
                return;
            }

            const id = ++requestId;
            // Cap pixel size; full viewport BBOX stays valid even at extreme zoom.
            const width = Math.min(2048, Math.max(512, Math.round(size.x)));
            const height = Math.min(2048, Math.max(512, Math.round(size.y)));
            const params = new URLSearchParams({
                SERVICE: 'WMS',
                VERSION: '1.1.1',
                REQUEST: 'GetMap',
                FORMAT: 'image/png',
                TRANSPARENT: 'TRUE',
                LAYERS: layerName,
                STYLES: styles || '',
                SRS: 'EPSG:3857',
                WIDTH: String(width),
                HEIGHT: String(height),
                BBOX: projectedBbox(bounds)
            });

            if (opts.params) {
                Object.keys(opts.params).forEach(function (key) {
                    params.set(key, String(opts.params[key]));
                });
            }

            const separator = String(url).includes('?') ? '&' : '?';
            const imageUrl = `${url}${separator}${params.toString()}&_=${Date.now()}`;
            const next = L.imageOverlay(imageUrl, bounds, {
                opacity: opacity,
                interactive: false,
                className: opts.className || 'mdbg-viewport-wms',
                pane: opts.pane || 'overlayPane',
                zIndex: opts.zIndex || 450
            });

            const settle = function () {
                if (id !== requestId || !attached) {
                    try { group.removeLayer(next); } catch (e) {}
                    return;
                }

                if (overlay && overlay !== next) {
                    try { group.removeLayer(overlay); } catch (e) {}
                }
                overlay = next;
            };

            next.once('load', settle);
            next.once('error', function () {
                try { group.removeLayer(next); } catch (e) {}
            });
            group.addLayer(next);
            window.setTimeout(settle, 3000);
        }

        function scheduleRefresh() {
            window.clearTimeout(debounceTimer);
            debounceTimer = window.setTimeout(refresh, opts.debounceMs || 80);
        }

        group.on('add', function () {
            attached = true;
            map.on('moveend', scheduleRefresh);
            map.on('zoomend', scheduleRefresh);
            map.on('resize', scheduleRefresh);
            refresh();
        });

        group.on('remove', function () {
            attached = false;
            map.off('moveend', scheduleRefresh);
            map.off('zoomend', scheduleRefresh);
            map.off('resize', scheduleRefresh);
            window.clearTimeout(debounceTimer);
            overlay = null;
            requestId += 1;
        });

        group.redraw = refresh;
        return group;
    }

    /**
     * Lot NDCDB — prefer viewport GetMap (immune to tile maxZoom / tiny-tile blanking).
     * Fallback: untiled tiles with maxNativeZoom cap + scale-up for the last zooms.
     */
    function createNdcdbLayer(map, url, options) {
        const opts = options || {};
        const layerName = opts.layers || 'MDBG:LOT_NDCDB_MDBG';
        const styles = opts.styles || '';

        // Default: viewport overlay — never drops out on the final max-zoom scroll.
        if (opts.useViewport !== false) {
            return createViewportWmsLayer(map, url, layerName, styles, opts);
        }

        return L.tileLayer.wms(url, baseTileWmsOptions(Object.assign({
            layers: layerName,
            styles: styles,
            opacity: opts.opacity == null ? 0.95 : opts.opacity,
            tiled: false,
            maxZoom: NDCDB_MAX_ZOOM,
            // Scale tiles past native zoom instead of requesting blank micro-tiles.
            maxNativeZoom: opts.maxNativeZoom != null ? opts.maxNativeZoom : NDCDB_NATIVE_ZOOM,
            className: opts.className || 'mdbg-ndcdb-wms',
            zIndex: opts.zIndex || 450,
            errorTileUrl: opts.errorTileUrl || undefined
        }, opts.params || {})));
    }

    function applyMapMaxZoom(map, maxZoom) {
        const zoom = maxZoom || DEFAULT_MAX_ZOOM;
        if (map && map.setMaxZoom) {
            map.setMaxZoom(zoom);
        }
        if (map && map.options) {
            map.options.maxZoom = zoom;
        }
        return zoom;
    }

    return {
        DEFAULT_MAX_ZOOM: DEFAULT_MAX_ZOOM,
        NDCDB_MAX_ZOOM: NDCDB_MAX_ZOOM,
        NDCDB_NATIVE_ZOOM: NDCDB_NATIVE_ZOOM,
        baseTileWmsOptions: baseTileWmsOptions,
        createTileWms: createTileWms,
        createViewportWmsLayer: createViewportWmsLayer,
        createNdcdbLayer: createNdcdbLayer,
        applyMapMaxZoom: applyMapMaxZoom
    };
})();

window.mdbgGisGeojsonUrl = @json(url('/gis/geojson'));
window.mdbgMapIconBase = @json(asset('images/map'));

/**
 * PostGIS GeoJSON renderer that copies GeoServer SLD colours / icons
 * (read from MDBG workspace styles — GeoServer itself is not used for tiles).
 */
(function installPostgisWms() {
    if (!window.L || window.__mdbgPostgisWms) {
        return;
    }
    window.__mdbgPostgisWms = true;

    const ICON_BASE = String(window.mdbgMapIconBase || '/images/map').replace(/\/$/, '');
    const iconCache = {};

    function prop(feature, keys) {
        const props = (feature && feature.properties) || {};
        for (let i = 0; i < keys.length; i++) {
            const key = keys[i];
            if (props[key] != null && props[key] !== '') {
                return String(props[key]);
            }
            const lower = key.toLowerCase();
            for (const pk in props) {
                if (Object.prototype.hasOwnProperty.call(props, pk) && pk.toLowerCase() === lower && props[pk] != null && props[pk] !== '') {
                    return String(props[pk]);
                }
            }
        }
        return '';
    }

    function normalizeLayer(name) {
        return String(name || '')
            .replace(/^MDBG:/i, '')
            .trim()
            .toLowerCase();
    }

    function mapIcon(file, size) {
        const key = file + ':' + (size || 32);
        if (!iconCache[key]) {
            const s = size || 32;
            iconCache[key] = L.icon({
                iconUrl: ICON_BASE + '/' + file,
                iconSize: [s, s],
                iconAnchor: [s / 2, s / 2],
                popupAnchor: [0, -s / 2]
            });
        }
        return iconCache[key];
    }

    // GeoServer mukim_mdbg_shp / Mukim_MDBG colours by KOD_MUK
    const MUKIM_FILL = {
        '01': '#00E5D4',
        '02': '#F6B1FF',
        '03': '#D9B2FF',
        '04': '#FFC04D',
        '05': '#C7E76A',
        '06': '#8AA8FF',
        '07': '#BFBFBF'
    };

    // GeoServer gunatanah_semasa colours by gtn1
    const GUNA_FILL = {
        'Perumahan': '#e98564',
        'Komersial': '#0000ff',
        'Industri': '#ae22ae',
        'Institusi dan Kemudahan Masyarakat': '#f76b61',
        'Tanah Lapang dan Rekreasi': '#82e600',
        'Tanah Pembangunan': '#6a6a00',
        'Pengangkutan': '#ffff00',
        'Infrastruktur dan Utiliti': '#ffffff',
        'Pertanian': '#70c066',
        'Penternakan': '#365e3b',
        'Hutan': '#007d00',
        'Badan Air': '#00ffff',
        'Pembangunan Bercampur': '#ffcdcd'
    };

    // Tanah lapang status colours used in Facility legend (GeoServer default is grey;
    // status filters are applied client-side via CQL — keep readable fills).
    const TANAH_STATUS = {
        padang: { color: '#166534', fillColor: '#22C55E', fillOpacity: 0.45 },
        warta: { color: '#0e7490', fillColor: '#bfe9f3', fillOpacity: 0.55 },
        tidak: { color: '#a16207', fillColor: '#f8c965', fillOpacity: 0.55 },
        proses: { color: '#1d4ed8', fillColor: '#2863e6', fillOpacity: 0.35 },
        belum: { color: '#c2410c', fillColor: '#f18518', fillOpacity: 0.45 },
        ditolak: { color: '#a16207', fillColor: '#f9eb2f', fillOpacity: 0.5 }
    };

    function poly(fill, opts) {
        opts = opts || {};
        const fillOpacity = opts.fillOpacity != null ? opts.fillOpacity : (opts.fillOp != null ? Number(opts.fillOp) : 0.55);
        return {
            color: opts.stroke || '#000000',
            weight: opts.weight != null ? opts.weight : 0.8,
            fillColor: fill || '#94a3b8',
            fillOpacity: fillOpacity,
            opacity: opts.opacity != null ? opts.opacity : 1
        };
    }

    function line(stroke, weight) {
        return {
            color: stroke || '#0000FF',
            weight: weight != null ? weight : 2,
            fillOpacity: 0,
            opacity: 1
        };
    }

    function styleForFeature(layerName, styleName, feature, options) {
        const layer = normalizeLayer(layerName);
        const style = String(styleName || '').toLowerCase();
        const cql = String((options && (options.cql_filter || options.CQL_FILTER)) || '').toLowerCase();

        if (layer === 'mukim_mdbg' || layer === 'mukim') {
            const kod = prop(feature, ['kod_muk', 'KOD_MUK']).padStart(2, '0');
            const fill = MUKIM_FILL[kod] || '#94a3b8';
            const fillOp = kod === '07' ? 0 : 0.45;
            return poly(fill, { stroke: '#000000', weight: 0.8, fillOpacity: fillOp });
        }

        if (layer === 'gunatanah_semasa' || layer === 'gunatanah_semasa_shp' || layer === 'guna_semasa'
            || layer === 'gunatanah_zoning_shp' || layer === 'guna_zoning'
            || style === 'gunatanah_semasa') {
            const gtn = prop(feature, ['gtn1', 'GTN1']);
            const fill = GUNA_FILL[gtn] || '#cccccc';
            if (gtn === 'Infrastruktur dan Utiliti') {
                return poly(fill, { stroke: '#ff0000', weight: 0.5, fillOpacity: 0.7 });
            }
            return poly(fill, { stroke: fill, weight: 0.4, fillOpacity: 0.65 });
        }

        if (layer === 'sungai_mdbg' || layer === 'sungai' || style === 'mdbg_sungai') {
            return line('#0099cc', 2);
        }

        if (layer === 'jalan_mdbg' || layer === 'jln_marris_jrb' || layer === 'jln_marris_plb'
            || layer === 'jalan_jrb' || layer === 'jalan_plb') {
            return line('#0000FF', 2.2);
        }

        if (layer === 'daerah_mdbg' || layer === 'daerah' || layer === 'kaw_oper_shp' || layer === 'kawasan_operasi') {
            return poly('#ffffff', { stroke: '#ff0000', weight: 2, fillOpacity: 0 });
        }

        if (layer === 'daerah_perak' || style.indexOf('sempadan') !== -1) {
            return poly('#ffffff', { stroke: '#7c2d12', weight: 2, fillOpacity: 0 });
        }

        if (layer === 'taman_mdbg' || layer === 'taman') {
            return poly('#FFFF00', { stroke: '#00FF00', weight: 0.5, fillOpacity: 0 });
        }

        if (layer === 'lot_ndcdb_mdbg' || layer === 'lot_ndcdb') {
            return poly('#ffffff', { stroke: '#64748b', weight: 0.5, fillOpacity: 0 });
        }

        if (layer === 'tanah_lapang' || layer === 'tanah_lapang_shp' || layer === 'tanahlapang_mdbg' || layer === 'padang' || layer === 'padang_shp') {
            if (cql.indexOf('padang') !== -1) return Object.assign({ weight: 1.2 }, TANAH_STATUS.padang);
            if (cql.indexOf('telah warta') !== -1) return Object.assign({ weight: 1 }, TANAH_STATUS.warta);
            if (cql.indexOf('nyah') !== -1) return Object.assign({ weight: 1 }, TANAH_STATUS.tidak);
            if (cql.indexOf('proses') !== -1) return Object.assign({ weight: 1 }, TANAH_STATUS.proses);
            if (cql.indexOf('belum') !== -1) return Object.assign({ weight: 1 }, TANAH_STATUS.belum);
            if (cql.indexOf('ditolak') !== -1) return Object.assign({ weight: 1 }, TANAH_STATUS.ditolak);
            return poly('#AAAAAA', { stroke: '#666666', weight: 1, fillOpacity: 0.45 });
        }

        // Default polygon/line fallback (matches previous generic blue only when unknown)
        return { color: '#0F4C81', weight: 2, fillOpacity: 0.22, fillColor: '#38bdf8' };
    }

    function pointLayer(layerName, styleName, feature, latlng) {
        const layer = normalizeLayer(layerName);
        const style = String(styleName || '').toLowerCase();

        // ExternalGraphic icons from GeoServer SLDs → local /images/map copies
        if (layer === 'harta' || style === 'harta_icon') {
            return L.marker(latlng, { icon: mapIcon('harta.png', 28) });
        }
        if (layer === 'parking' || layer === 'letak_kenderaan_shp' || style.indexOf('parking') !== -1 || style === 'letak_kenderaan_shp') {
            return L.marker(latlng, { icon: mapIcon('parking.png', 28) });
        }
        if (layer === 'pt_amaran' || layer === 'papan_amaran' || style === 'papan_tanda_amaran') {
            return L.marker(latlng, { icon: mapIcon('pt-amaran.png', 28) });
        }
        if (layer === 'pt_arah' || layer === 'papan_arah' || style === 'papan_tanda_arah') {
            return L.marker(latlng, { icon: mapIcon('pt-arah.png', 28) });
        }
        if (layer === 'pt_nm_jln' || layer === 'papan_jalan' || style === 'papan_tanda_jalan') {
            return L.marker(latlng, { icon: mapIcon('pt-jalan.png', 28) });
        }
        if (layer === 'pt_nm_tmn' || layer === 'papan_taman' || style === 'papan_tanda_taman') {
            return L.marker(latlng, { icon: mapIcon('pt-taman.png', 28) });
        }
        if (layer === 'bonggol' || style === 'bonggol') {
            return L.marker(latlng, { icon: mapIcon('bonggol.png', 28) });
        }
        if (layer === 'penilaian' || style === 'penilaian_icon') {
            return L.marker(latlng, { icon: mapIcon('penilaian.png', 28) });
        }
        if (layer === 'pelesenan' || style === 'pelesenan_icon') {
            return L.marker(latlng, { icon: mapIcon('pelesenan.png', 28) });
        }
        if (layer === 'sewaan' || style === 'sewaan_icon') {
            return L.marker(latlng, { icon: mapIcon('sewaan.png', 28) });
        }
        if (layer === 'cbk' || style === 'cbk_icon') {
            return L.marker(latlng, { icon: mapIcon('cbk.png', 28) });
        }

        // point_mula_jrb_plb → green circle; point_akhir_jrb_plb → red circle
        if (layer.indexOf('mula') !== -1 || style.indexOf('mula') !== -1) {
            return L.circleMarker(latlng, {
                radius: 6,
                color: '#000000',
                weight: 1,
                fillColor: '#00cc33',
                fillOpacity: 1
            });
        }
        if (layer.indexOf('akhir') !== -1 || style.indexOf('akhir') !== -1) {
            return L.circleMarker(latlng, {
                radius: 6,
                color: '#000000',
                weight: 1,
                fillColor: '#ff0000',
                fillOpacity: 1
            });
        }

        // MDBG_lampuJln → violet square (size 6)
        if (layer === 'lampu_jalan' || layer === 'lampu' || style.indexOf('lampu') !== -1) {
            return L.marker(latlng, {
                icon: L.divIcon({
                    className: 'mdbg-lampu-mark',
                    html: '<span style="display:block;width:8px;height:8px;background:#3300ff;border:1px solid #000;"></span>',
                    iconSize: [8, 8],
                    iconAnchor: [4, 4]
                })
            });
        }

        return L.circleMarker(latlng, {
            radius: 5,
            color: '#0F4C81',
            weight: 1,
            fillColor: '#38bdf8',
            fillOpacity: 0.9
        });
    }

    function geoJsonLayer(layerName, options) {
        const group = L.layerGroup();
        const opts = options || {};
        const styles = opts.styles || opts.style || '';
        let attachedMap = null;
        let requestId = 0;

        function refresh() {
            if (!attachedMap || !layerName) {
                return;
            }
            const bounds = attachedMap.getBounds();
            if (!bounds || !bounds.isValid()) {
                return;
            }
            const id = ++requestId;
            const bbox = [bounds.getWest(), bounds.getSouth(), bounds.getEast(), bounds.getNorth()].join(',');
            const params = new URLSearchParams({
                layers: layerName,
                bbox: bbox,
                cql: opts.cql_filter || opts.CQL_FILTER || '',
                limit: String(opts.maxFeatures || 4000)
            });
            fetch(window.mdbgGisGeojsonUrl + '?' + params.toString(), { credentials: 'same-origin' })
                .then(function (response) { return response.json(); })
                .then(function (geojson) {
                    if (id !== requestId) {
                        return;
                    }
                    group.clearLayers();
                    L.geoJSON(geojson, {
                        style: function (feature) {
                            return styleForFeature(layerName, styles, feature, opts);
                        },
                        pointToLayer: function (feature, latlng) {
                            return pointLayer(layerName, styles, feature, latlng);
                        }
                    }).addTo(group);
                })
                .catch(function () {});
        }

        group.onAdd = function (map) {
            L.LayerGroup.prototype.onAdd.call(this, map);
            attachedMap = map;
            refresh();
            map.on('moveend zoomend', refresh);
        };
        group.onRemove = function (map) {
            map.off('moveend zoomend', refresh);
            L.LayerGroup.prototype.onRemove.call(this, map);
            attachedMap = null;
            requestId += 1;
        };
        group.redraw = refresh;

        return group;
    }

    L.tileLayer.wms = function (_url, options) {
        options = options || {};
        return geoJsonLayer(options.layers || '', options);
    };

    if (window.MdbgLeafletWms) {
        window.MdbgLeafletWms.createTileWms = function (_url, layerName, styles, extra) {
            return geoJsonLayer(layerName, Object.assign({ styles: styles || '' }, extra || {}));
        };
        window.MdbgLeafletWms.createViewportWmsLayer = function (_map, _url, layerName, styles, options) {
            return geoJsonLayer(layerName, Object.assign({ styles: styles || '' }, options || {}));
        };
        window.MdbgLeafletWms.createNdcdbLayer = function (_map, _url, extra) {
            return geoJsonLayer('MDBG:LOT_NDCDB_MDBG', extra || {});
        };
    }
})();
</script>
