import { icons } from './icons';
import { isValidCoordinate } from './helpers';
import { initMap } from './map';
import { mapAsset, uiIcon } from '../map-assets';

const initialView = {
    center: [4.47, 101.04],
    zoom: 12
};

let map;
let allAssets = [];
let visibleAssets = [];
let currentPage = 1;
let itemsPerPage = 5;
let editingAsset = null;
let pendingDeleteAsset = null;
let editMap = null;
let editMarker = null;
// Angular displays records in the original API order.
// Sorting hanya diaktifkan selepas pengguna menekan tajuk lajur.
let sortState = null;

const layerGroups = {};
const wmsLayers = {};
const defaultTamanOptions = [
    'Anjung Bemban Maju',
    'Bandar Baru Puspa',
    'Bandar Baru Siputeh',
    'Bandar Pulai Jaya',
    'Bandar Sri Pengkalan',
    'Bandar Tasik Idaman',
    'Dataran Bemban Jaya',
    'Desa Changkal',
    'Desa Sri Murni',
    'Desa Tronoh',
    'Desa Tronoh Indah',
    'Desa Tronoh Jaya',
    'Desa Tronoh Mewah',
    'Estate Perindustrian Bemban 3',
    'FELCRA Sungai Durian',
    'Gerbang Siputeh Sari',
    'Haji Mohammad',
    'Halaman Sri Rahmat',
    'Jalan Kampar',
    'Jalan Kelab',
    'Jalan Pasar',
    'Jalan Pusing',
    'Kampung Air Mati',
    'Kampung Air Papan',
    'Kampung Ara Payung',
    'Kampung Bali',
    'Kampung Baru Bali',
    'Kampung Baru Bemban',
    'Kampung Baru Chenderong',
    'Kampung Baru Gunung Hijau',
    'Kampung Baru Papan',
    'Kampung Baru Pusing',
    'Kampung Baru Sungai Durian',
    'Kampung Batu 1/Kampung Bakap',
    'Kampung Batu 2 Jalan Tanjung Tualang',
    'Kampung Batu 3',
    'Kampung Batu 3 1/2',
    'Kampung Batu 7',
    'Kampung Batu 8',
    'Kampung Belakang Klinik',
    'Kampung Bendera',
    'Kampung Changkat',
    'Kampung Changkat Belengkor',
    'Kampung Changkat Larang',
    'Kampung Changkat Tin',
    'Kampung Chenderong',
    'Kampung Dhobi',
    'Kampung Harewood',
    'Kampung Kinta Valley',
    'Kampung Kurnia',
    'Kampung Malai Perumal',
    'Kampung Melayu',
    'Kampung Muhibbah',
    'Kampung Nalia',
    'Kampung Papan Baru',
    'Kampung Pasir'
];

document.addEventListener('DOMContentLoaded', () => {
    lucide.createIcons();

    map = initMap();
    L.control.scale({ metric: true, imperial: false }).addTo(map);

    if (!map.getPane('statusPane')) {
        map.createPane('statusPane');
        map.getPane('statusPane').style.zIndex = 450;
        map.getPane('statusPane').style.pointerEvents = 'none';
    }

    const sources = readSources();
    createLayerGroups();
    createWmsLayers();
    allAssets = buildAssets(sources);
    populateTamanDropdown();
    populateLayers(allAssets);
    bindMapTools();
    bindLegend();
    bindTableControls();
    bindEditModal();
    bindDeleteModal();
    updateCoordinateCard();
    renderAssetTable();

    // Sewaan layer always comes from EPBT JSON (default source).
    loadSewaanFromJson().catch(() => null);
});

function readSources() {
    return {
        facilityData: window.facilityData || {},
        publicLocation: window.publicLocation || {},
        marrisRecords: window.marrisFacilityRecords || {},
        papanTanda: window.papanTanda || {},
        lampu: window.lampu || {},
        harta: window.harta || {},
        sewaan: window.sewaan || {},
        sewaanStatusGis: window.sewaanStatusGis || []
    };
}

function createLayerGroups() {
    [
        'parking',
        'bonggol',
        'lampu_lysaght',
        'lampu_konkrit',
        'papan_amaran',
        'papan_arah',
        'papan_jalan_marker',
        'papan_taman_marker',
        'harta',
        'sewaan',
        'sewaan_bil',
        'sewaan_resit',
        'sewaan_tertunggak',
        'sewaan_jurnal'
    ].forEach((key) => {
        layerGroups[key] = L.layerGroup();
    });
}

function createWmsLayers() {
    // Layer names + styles mirrored from smartcity-web-angular map-layer.ts
    const url = window.geoserverURL || 'http://175.139.242.50/geoserver/MDBG/wms';
    const options = window.MdbgLeafletWms
        ? window.MdbgLeafletWms.baseTileWmsOptions()
        : {
            format: 'image/png',
            transparent: true,
            version: '1.1.1',
            tiled: true,
            uppercase: true,
            maxZoom: 24,
            maxNativeZoom: 24
        };

    const definitions = {
        harta: { layers: 'MDBG:harta', styles: 'Harta_Icon' },
        sewaan: { layers: 'MDBG:sewaan', styles: 'Sewaan_Icon' },
        papan_amaran: { layers: 'MDBG:Pt_Amaran', styles: 'papan_tanda_amaran' },
        papan_arah: { layers: 'MDBG:Pt_Arah', styles: 'papan_tanda_arah' },
        papan_jalan: { layers: 'MDBG:Pt_Nm_Jln', styles: 'papan_tanda_jalan' },
        papan_taman: { layers: 'MDBG:Pt_Nm_Tmn', styles: 'papan_tanda_taman' },
        padang: {
            layers: 'MDBG:tanah_lapang_shp',
            styles: '',
            cql_filter: "aktiviti ILIKE '%padang%' OR aktiviti2 ILIKE '%padang%'"
        },
        tanah_warta: {
            layers: 'MDBG:tanah_lapang_shp',
            styles: '',
            cql_filter: "sts_warta ILIKE 'Telah warta'"
        },
        tanah_tidak_warta: {
            layers: 'MDBG:tanah_lapang_shp',
            styles: '',
            cql_filter: "sts_warta ILIKE '%nyah%'"
        },
        tanah_lulus: {
            layers: 'MDBG:tanah_lapang_shp',
            styles: '',
            cql_filter: "sts_warta ILIKE '%proses%'"
        },
        tanah_belum: {
            layers: 'MDBG:tanah_lapang_shp',
            styles: '',
            cql_filter: "sts_warta ILIKE 'Belum dipohon'"
        },
        tanah_ditolak: {
            layers: 'MDBG:tanah_lapang_shp',
            styles: '',
            cql_filter: "sts_warta ILIKE '%ditolak%'"
        },
        jalan_mdbg: { layers: 'MDBG:Jalan_MDBG', styles: '' },
        sungai: { layers: 'MDBG:Sungai_MDBG', styles: 'MDBG_Sungai' },
        negeri: { layers: 'MDBG:Daerah_Perak', styles: 'MDBG:Sempadan_negeri' },
        daerah: { layers: 'MDBG:Daerah_MDBG', styles: '' },
        mukim: { layers: 'MDBG:Mukim_MDBG', styles: '' },
        kawasan_operasi: { layers: 'MDBG:kaw_oper_shp', styles: '' },
        taman: { layers: 'MDBG:Taman_MDBG', styles: '' },
        guna_semasa: { layers: 'MDBG:Gunatanah_Semasa', styles: 'gunatanah_semasa' },
        guna_zoning: { layers: 'MDBG:gunatanah_zoning_shp', styles: '' },
        lot_ndcdb: { layers: 'MDBG:LOT_NDCDB_MDBG', styles: '' },
    };

    Object.entries(definitions).forEach(([key, def]) => {
        if (key === 'lot_ndcdb' && window.MdbgLeafletWms && map) {
            wmsLayers[key] = window.MdbgLeafletWms.createNdcdbLayer(map, url, {
                layers: def.layers,
                styles: def.styles || ''
            });
            return;
        }

        const layerOptions = {
            ...options,
            layers: def.layers,
            styles: def.styles || ''
        };
        if (def.cql_filter) {
            layerOptions.cql_filter = def.cql_filter;
        }
        wmsLayers[key] = L.tileLayer.wms(url, layerOptions);
    });
}

function buildAssets(sources) {
    const assets = [];

    const publicLocations = [
        ...asArray(sources.publicLocation.awam),
        ...asArray(sources.publicLocation.parking)
    ];

    publicLocations.forEach((item) => {
        const isParking = (item.category || '').toString().toLowerCase() === 'parking'
            || Boolean(item.no_petak)
            || (item.obj_id || '').toString().toUpperCase().startsWith('TLK');

        pushAsset(assets, {
            layer: 'parking',
            type: isParking ? 'Parking' : (item.category || item.jenis || 'Kemudahan Awam'),
            name: item.nam_jln || item.nama || item.name || '-',
            // Jadual Angular tidak memetakan NAM_TMN untuk rekod public location.
            taman: item.taman || 'N/A',
            category: isParking ? 'Parking' : (item.category || 'Kemudahan Awam'),
            lat: item.latitude,
            lng: item.longitude,
            icon: isParking ? icons.parking : createDotIcon('#2563eb'),
            raw: item
        });
    });

    asArray(sources.marrisRecords.bonggol_list).forEach((item) => {
        pushAsset(assets, {
            layer: 'bonggol',
            type: 'Bonggol',
            name: pick(item, ['nama_jalan', 'nam_jln', 'name']) || 'Bonggol',
            taman: item.taman || 'N/A',
            category: 'Bonggol',
            lat: item.latitude,
            lng: item.longitude,
            icon: icons.bonggol,
            raw: item
        });
    });

    const lampuItems = asArray(sources.marrisRecords.street_Lamp).length
        ? asArray(sources.marrisRecords.street_Lamp)
        : asArray(sources.facilityData.facilityMerge);

    lampuItems.forEach((item) => {
        const jenis = pick(item, ['JNS_LAMPU', 'jns_lampu', 'jenis_lampu', 'jenis']) || 'Lampu Jalan';
        const isKonkrit = jenis.toString().toLowerCase().includes('konkrit');

        pushAsset(assets, {
            layer: isKonkrit ? 'lampu_konkrit' : 'lampu_lysaght',
            type: isKonkrit ? 'Konkrit' : 'Lysaght',
            name: pick(item, ['nama_jalan', 'NAM_JLN', 'OBJ_ID', 'obj_id']) || 'Lampu Jalan',
            taman: item.taman || 'N/A',
            category: 'Lampu Jalan',
            lat: pick(item, ['latitude', 'ILLAT', 'lat']),
            lng: pick(item, ['longitude', 'ILLON', 'long']),
            icon: isKonkrit ? createImageIcon(mapAsset('street_light.png')) : icons.lampu,
            raw: item
        });
    });

    const papanTandaItems = asArray(sources.marrisRecords.papan_tanda_list).length
        ? asArray(sources.marrisRecords.papan_tanda_list)
        : asArray(sources.papanTanda.papan_tanda_list);

    papanTandaItems.forEach((item) => {
        const jenis = pick(item, ['jenis_papan_tanda', 'Jenis_Papan_Tanda', 'jenis', 'kategori']) || 'Amaran';
        const normalizedJenis = jenis.toString().toLowerCase();
        const layer = normalizedJenis.includes('arah') || normalizedJenis.includes('direction') ? 'papan_arah'
            : normalizedJenis.includes('jalan') || normalizedJenis.includes('road') ? 'papan_jalan_marker'
                : normalizedJenis.includes('taman') || normalizedJenis.includes('park') ? 'papan_taman_marker'
                    : 'papan_amaran';
        // Icons match Angular assets/img/pt-*.png
        const markerIcon = layer === 'papan_arah'
            ? createImageIcon(mapAsset('pt-arah.png'))
            : layer === 'papan_jalan_marker'
                ? createImageIcon(mapAsset('pt-jalan.png'))
                : layer === 'papan_taman_marker'
                    ? createImageIcon(mapAsset('pt-taman.png'))
                    : createImageIcon(mapAsset('pt-amaran.png'));

        pushAsset(assets, {
            layer,
            type: jenis,
            name: pick(item, ['nama_jalan', 'nam_jln', 'nama']) || 'Papan Tanda',
            taman: item.taman || 'N/A',
            category: 'Papan Tanda',
            lat: item.latitude,
            lng: item.longitude,
            icon: markerIcon,
            raw: item
        });
    });

    // Sewaan markers are loaded asynchronously from EPBT JSON (see loadSewaanFromJson).
    return assets;
}

async function loadSewaanFromJson() {
    let items = [];
    const endpoint = window.sewaanStatusGisUrl || '/facility/data/sewaan-status-gis';

    // Default source: Laravel proxy of EPBT sewaan GIS JSON.
    try {
        const response = await fetch(`${endpoint}?ts=${Date.now()}`, {
            headers: { Accept: 'application/json' },
            credentials: 'same-origin'
        });

        if (response.ok) {
            const payload = await response.json();
            items = asList(payload.items ?? payload);
        }
    } catch (error) {
        items = [];
    }

    if (!items.length) {
        items = asList(window.sewaanStatusGis);
    }

    if (!items.length && window.epbtURL) {
        try {
            const response = await fetch(
                `${String(window.epbtURL).replace(/\/$/, '')}/get_status_bayaran_sewaan_gis.json?ts=${Date.now()}`,
                { headers: { Accept: 'application/json' } }
            );

            if (response.ok) {
                items = asList(await response.json());
            }
        } catch (error) {
            items = [];
        }
    }

    applySewaanMarkers(items);
}

function applySewaanMarkers(items) {
    ['sewaan', 'sewaan_bil', 'sewaan_resit', 'sewaan_tertunggak', 'sewaan_jurnal'].forEach((key) => {
        layerGroups[key]?.clearLayers();
    });

    allAssets = allAssets.filter((asset) => !String(asset.layer || '').startsWith('sewaan'));

    const sewaanStatusMap = {
        B: { layer: 'sewaan_bil', type: 'Bil' },
        R: { layer: 'sewaan_resit', type: 'Resit' },
        T: { layer: 'sewaan_tertunggak', type: 'Tertunggak' },
        J: { layer: 'sewaan_jurnal', type: 'Jurnal' }
    };
    const sewaanPinIcon = createSewaanPinIcon();
    const seenSewaan = new Set();
    const sewaanAssets = [];

    asList(items).forEach((item) => {
        const lat = parseFloat(item.latitude ?? item.lat);
        const lng = parseFloat(item.longitude ?? item.long ?? item.lng);

        if (!isValidCoordinate(lat, lng)) {
            return;
        }

        const akaun = String(pick(item, ['no_akaun', 'akaun', 'nama', 'name']) || '').trim();
        const status = (item.status || '').toString().trim().toUpperCase();
        const statusMeta = sewaanStatusMap[status];
        const sewaanKey = akaun
            ? akaun.toUpperCase().replace(/\s+/g, '')
            : `${lat.toFixed(6)},${lng.toFixed(6)}`;

        if (sewaanKey && !seenSewaan.has(sewaanKey)) {
            seenSewaan.add(sewaanKey);
            pushAsset(sewaanAssets, {
                layer: 'sewaan',
                type: 'Sewaan',
                name: akaun || 'Sewaan',
                taman: pick(item, ['taman', 'nama_tmn']) || 'N/A',
                category: 'Sewaan',
                lat,
                lng,
                icon: sewaanPinIcon,
                pane: 'markerPane',
                zIndexOffset: 2000,
                statusLabel: statusMeta?.type || status || '-',
                raw: item
            });
        }

        if (!statusMeta) {
            return;
        }

        pushAsset(sewaanAssets, {
            layer: statusMeta.layer,
            type: statusMeta.type,
            name: akaun || `Sewaan ${statusMeta.type}`,
            taman: pick(item, ['taman', 'nama_tmn']) || 'N/A',
            category: 'Sewaan',
            lat,
            lng,
            icon: createStatusCircleIcon(statusColor(statusMeta.layer)),
            pane: 'statusPane',
            zIndexOffset: 0,
            interactive: false,
            statusLabel: statusMeta.type,
            raw: item
        });
    });

    sewaanAssets.forEach((asset) => {
        allAssets.push(asset);
    });

    populateLayers(sewaanAssets);
    renderAssetTable();

    // Respect legend checkbox — do not auto-enable Sewaan.
    const sewaanToggle = document.getElementById('sewaanLayerToggle');
    if (sewaanToggle?.checked) {
        if (layerGroups.sewaan && !map.hasLayer(layerGroups.sewaan)) {
            map.addLayer(layerGroups.sewaan);
        }
        bringSewaanPinsToFront();
    }
}

function createSewaanPinIcon() {
    const url = window.sewaanIconUrl
        || mapAsset('sewaan.png')
        || '/images/map/sewaan.png';

    // Slightly smaller than status circle so the colour ring remains visible behind.
    return L.divIcon({
        className: 'sewaan-pin-icon',
        html: `<img src="${url}" alt="Sewaan" width="24" height="30" draggable="false">`,
        iconSize: [24, 30],
        iconAnchor: [12, 30],
        popupAnchor: [0, -28]
    });
}

function pushAsset(assets, asset) {
    const lat = parseFloat(asset.lat);
    const lng = parseFloat(asset.lng);

    assets.push({
        ...asset,
        id: assets.length + 1,
        lat: isValidCoordinate(lat, lng) ? lat : (asset.lat || 'N/A'),
        lng: isValidCoordinate(lat, lng) ? lng : (asset.lng || 'N/A'),
        hasValidCoordinate: isValidCoordinate(lat, lng),
        marker: null
    });
}

function populateLayers(assets) {
    assets.forEach((asset) => {
        if (!asset.hasValidCoordinate) {
            return;
        }

        const marker = L.marker([asset.lat, asset.lng], {
            icon: asset.icon,
            pane: asset.pane || 'markerPane',
            keyboard: asset.interactive !== false,
            interactive: asset.interactive !== false,
            zIndexOffset: Number(asset.zIndexOffset || 0)
        });

        if (asset.interactive !== false) {
            marker.bindPopup(createAssetPopup(asset), { maxWidth: 320 });
        }

        asset.marker = marker;
        layerGroups[asset.layer]?.addLayer(marker);
    });
}

function bindLegend() {
    const legend = document.getElementById('gisLegend');
    const legendBody = document.getElementById('legendBody');
    const legendArrow = document.getElementById('legendArrow');
    const toggleLegend = document.getElementById('toggleLegend');
    const layerToggle = document.getElementById('layerToggle');

    toggleLegend?.addEventListener('click', () => {
        legendBody.classList.toggle('hidden');
        legendArrow.classList.toggle('rotate-180');
    });

    layerToggle?.addEventListener('change', function () {
        legend.classList.toggle('hidden', !this.checked);
    });

    // Point / marker layers
    bindLayerToggle('parkingLayerToggle', ['parking']);
    bindLayerToggle('bonggolLayerToggle', ['bonggol']);
    bindLayerToggle('lampuLysaghtToggle', ['lampu_lysaght']);
    bindLayerToggle('lampuKonkritToggle', ['lampu_konkrit']);

    // Harta = WMS. Sewaan = EPBT JSON pins (same as legend). Status = circles behind pins.
    bindWmsToggle('hartaLayerToggle', 'harta');
    bindSewaanToggle();
    bindSewaanStatusToggle('sewaanBilToggle', ['sewaan_bil']);
    bindSewaanStatusToggle('sewaanResitToggle', ['sewaan_resit']);
    bindSewaanStatusToggle('sewaanTertunggakToggle', ['sewaan_tertunggak']);
    bindSewaanStatusToggle('sewaanJurnalToggle', ['sewaan_jurnal']);

    // Papan Tanda: WMS + API markers together (Angular selectedLayer ppn_*)
    bindLayerToggle('papanAmaranToggle', ['papan_amaran']);
    bindLayerToggle('papanArahToggle', ['papan_arah']);
    bindLayerToggle('papanJalanToggle', ['papan_jalan_marker']);
    bindLayerToggle('papanTamanToggle', ['papan_taman_marker']);
    bindWmsToggle('papanAmaranToggle', 'papan_amaran');
    bindWmsToggle('papanArahToggle', 'papan_arah');
    bindWmsToggle('papanJalanToggle', 'papan_jalan');
    bindWmsToggle('papanTamanToggle', 'papan_taman');

    // Tanah lapang / Padang: live tanah_lapang_shp (padang_shp is empty)
    bindWmsToggle('padangLayerToggle', 'padang');
    bindWmsToggle('tanahWartaToggle', 'tanah_warta');
    bindWmsToggle('tanahTidakWartaToggle', 'tanah_tidak_warta');
    bindWmsToggle('tanahLulusToggle', 'tanah_lulus');
    bindWmsToggle('tanahBelumToggle', 'tanah_belum');
    bindWmsToggle('tanahDitolakToggle', 'tanah_ditolak');

    // Single Jalan_MDBG layer (Angular "road"); subtypes are legend-only
    bindWmsToggle('jalanLayerToggle', 'jalan_mdbg');
    bindWmsToggle('sungaiLayerToggle', 'sungai');
    bindWmsToggle('negeriLayerToggle', 'negeri');
    bindWmsToggle('daerahLayerToggle', 'daerah');
    bindWmsToggle('mukimLayerToggle', 'mukim');
    bindWmsToggle('kawasanOperasiLayerToggle', 'kawasan_operasi');
    bindWmsToggle('tamanLayerToggle', 'taman');
    bindWmsToggle('gunaSemasaLayerToggle', 'guna_semasa');
    bindWmsToggle('gunaZoningLayerToggle', 'guna_zoning');
    bindWmsToggle('lotNdcdLayerToggle', 'lot_ndcdb');

    applyInitialCheckedLayers();
}

function bindLayerToggle(id, layerKeys) {
    const toggle = document.getElementById(id);

    toggle?.addEventListener('change', function () {
        layerKeys.forEach((key) => {
            if (this.checked) {
                map.addLayer(layerGroups[key]);
            } else {
                map.removeLayer(layerGroups[key]);
            }
        });
    });
}

function bindSewaanToggle() {
    const toggle = document.getElementById('sewaanLayerToggle');

    toggle?.addEventListener('change', function () {
        if (this.checked) {
            map.addLayer(layerGroups.sewaan);
            bringSewaanPinsToFront();
        } else {
            map.removeLayer(layerGroups.sewaan);
        }
    });
}

function bindSewaanStatusToggle(id, layerKeys) {
    const toggle = document.getElementById(id);

    toggle?.addEventListener('change', function () {
        layerKeys.forEach((key) => {
            if (this.checked) {
                map.addLayer(layerGroups[key]);
            } else {
                map.removeLayer(layerGroups[key]);
            }
        });

        // Keep sewaan pin in front of any visible status circles.
        bringSewaanPinsToFront();
    });
}

function bringSewaanPinsToFront() {
    if (map.hasLayer(layerGroups.sewaan) && typeof layerGroups.sewaan.bringToFront === 'function') {
        layerGroups.sewaan.bringToFront();
    }
}

function bindWmsToggle(id, layerKey) {
    const toggle = document.getElementById(id);

    toggle?.addEventListener('change', () => {
        updateWmsVisibility(layerKey, toggle.checked);
    });
}

function updateWmsVisibility(layerKey, visible) {
    const layer = wmsLayers[layerKey];

    if (!layer) {
        return;
    }

    if (visible) {
        map.addLayer(layer);
    } else {
        map.removeLayer(layer);
    }
}

function applyInitialCheckedLayers() {
    document.querySelectorAll('.legend-checkbox:checked').forEach((toggle) => {
        toggle.dispatchEvent(new Event('change'));
    });
}

function bindMapTools() {
    const basemapButton = document.getElementById('mapLayerButton');
    const basemapMenu = document.getElementById('gisBasemapMenu');

    basemapButton?.addEventListener('click', (event) => {
        event.stopPropagation();
        basemapMenu?.classList.toggle('hidden');
        basemapButton.setAttribute('aria-expanded', basemapMenu?.classList.contains('hidden') ? 'false' : 'true');
    });

    basemapMenu?.addEventListener('click', (event) => {
        event.stopPropagation();
    });

    document.querySelectorAll('input[name="gisBasemap"]').forEach((input) => {
        input.addEventListener('change', () => {
            if (input.checked) {
                switchBaseLayer(input.value);
            }
        });
    });

    document.addEventListener('click', () => {
        basemapMenu?.classList.add('hidden');
        basemapButton?.setAttribute('aria-expanded', 'false');
    });

    document.getElementById('mapHomeButton')?.addEventListener('click', () => {
        map.setView(initialView.center, initialView.zoom);
    });

    document.getElementById('mapZoomInButton')?.addEventListener('click', () => map.zoomIn());
    document.getElementById('mapZoomOutButton')?.addEventListener('click', () => map.zoomOut());

    document.getElementById('mapSearchButton')?.addEventListener('click', () => {
        document.getElementById('assetSearch')?.focus();
    });

    document.getElementById('mapLocateButton')?.addEventListener('click', () => {
        map.locate({ setView: true, maxZoom: 16 });
    });

    map.on('locationerror', () => {
        alert('Lokasi semasa tidak dapat dikesan.');
    });
}

function switchBaseLayer(key) {
    const nextLayer = map.baseLayers?.[key];

    if (!nextLayer || map.currentBaseLayer === nextLayer) {
        return;
    }

    if (map.currentBaseLayer) {
        map.removeLayer(map.currentBaseLayer);
    }

    nextLayer.addTo(map);
    nextLayer.bringToBack();
    map.currentBaseLayer = nextLayer;
}

function bindTableControls() {
    document.getElementById('assetSearch')?.addEventListener('input', () => {
        currentPage = 1;
        renderAssetTable();
    });

    document.getElementById('clearSearchButton')?.addEventListener('click', () => {
        document.getElementById('assetSearch').value = '';
        currentPage = 1;
        renderAssetTable();
    });

    document.getElementById('itemsPerPageSelect')?.addEventListener('change', function () {
        itemsPerPage = parseInt(this.value, 10);
        currentPage = 1;
        renderAssetTable();
    });

    document.getElementById('previousPageButton')?.addEventListener('click', () => {
        if (currentPage > 1) {
            currentPage -= 1;
            renderAssetTable();
        }
    });

    document.getElementById('nextPageButton')?.addEventListener('click', () => {
        const maxPage = Math.max(1, Math.ceil(visibleAssets.length / itemsPerPage));

        if (currentPage < maxPage) {
            currentPage += 1;
            renderAssetTable();
        }
    });

    document.querySelectorAll('[data-sort-key]').forEach((button) => {
        button.addEventListener('click', () => {
            const key = button.dataset.sortKey;

            if (sortState?.key === key) {
                sortState.direction = sortState.direction === 'asc' ? 'desc' : 'asc';
            } else {
                sortState = { key, direction: 'asc' };
            }

            renderAssetTable();
        });
    });

    document.getElementById('addAssetBtn')?.addEventListener('click', () => {
        alert('Fungsi Tambah aset tersedia di butang ini. Sambungkan kepada borang aset apabila route/form sudah disediakan.');
    });
}

function renderAssetTable() {
    const tbody = document.getElementById('assetTableBody');
    const result = document.getElementById('assetResultText');
    const previous = document.getElementById('previousPageButton');
    const next = document.getElementById('nextPageButton');

    if (!tbody || !result) {
        return;
    }

    const query = (document.getElementById('assetSearch')?.value || '').toLowerCase().trim();

    visibleAssets = allAssets
        .filter((asset) => `${asset.name} ${asset.type} ${asset.taman} ${asset.category}`.toLowerCase().includes(query));

    if (sortState) {
        visibleAssets.sort((a, b) => compareAssets(a, b));
    }

    const total = visibleAssets.length;
    const maxPage = Math.max(1, Math.ceil(total / itemsPerPage));
    currentPage = Math.min(currentPage, maxPage);

    const start = total === 0 ? 0 : (currentPage - 1) * itemsPerPage + 1;
    const end = Math.min(total, currentPage * itemsPerPage);
    const pageRows = visibleAssets.slice(start - 1, end);

    tbody.innerHTML = pageRows.map((asset) => `
        <tr>
            <td>${escapeHtml(asset.name)}</td>
            <td>${escapeHtml(asset.category === 'Lampu Jalan' || asset.category === 'Papan Tanda' ? asset.category : asset.type)}</td>
            <td>${escapeHtml(asset.taman)}</td>
            <td>${asset.lat}</td>
            <td>${asset.lng}</td>
            <td>
                <div class="gis-row-actions">
                    <button type="button" data-action="edit" data-id="${asset.id}" title="Edit">
                        <img src="${uiIcon('edit.png')}" alt="Edit">
                    </button>
                    <button type="button" data-action="delete" data-id="${asset.id}" title="Padam">
                        <img src="${uiIcon('trash.png')}" alt="Padam">
                    </button>
                    <button type="button" data-action="zoom" data-id="${asset.id}" title="Zoom">
                        <img src="${uiIcon('zoom-in.png')}" alt="Zoom">
                    </button>
                </div>
            </td>
        </tr>
    `).join('');

    result.textContent = `${start} - ${end} daripada ${total}`;
    previous.disabled = currentPage <= 1;
    next.disabled = currentPage >= maxPage;

    tbody.querySelectorAll('[data-action]').forEach((button) => {
        button.addEventListener('click', () => handleRowAction(button.dataset.action, parseInt(button.dataset.id, 10)));
    });

    lucide.createIcons();
}

function handleRowAction(action, id) {
    const asset = allAssets.find((item) => item.id === id);

    if (!asset) {
        return;
    }

    if (action === 'zoom') {
        if (!asset.hasValidCoordinate) {
            return;
        }
        document.querySelector('.gis-map-card')?.scrollIntoView({
            behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
            block: 'start'
        });
        map.setView([asset.lat, asset.lng], 18);
        asset.marker?.openPopup();
        window.setTimeout(() => {
            map.invalidateSize();
            map.setView([asset.lat, asset.lng], 18);
            asset.marker?.openPopup();
        }, 450);
        return;
    }

    if (action === 'delete') {
        openDeleteModal(asset);
        return;
    }

    if (action === 'edit') {
        openEditModal(asset);
    }
}

function bindEditModal() {
    const modal = document.getElementById('facilityEditModal');
    const form = document.getElementById('facilityEditForm');

    if (!modal || !form) {
        return;
    }

    modal.querySelectorAll('[data-edit-close]').forEach((button) => {
        button.addEventListener('click', closeEditModal);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeEditModal();
        }
    });

    ['editAssetLat', 'editAssetLng'].forEach((fieldId) => {
        document.getElementById(fieldId)?.addEventListener('change', syncEditMapFromFields);
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        submitEditModal();
    });
}

function bindDeleteModal() {
    const modal = document.getElementById('facilityDeleteModal');
    const confirmButton = document.getElementById('confirmDeleteAssetBtn');

    if (!modal || !confirmButton) {
        return;
    }

    modal.querySelectorAll('[data-delete-close]').forEach((button) => {
        button.addEventListener('click', closeDeleteModal);
    });

    confirmButton.addEventListener('click', () => {
        if (!pendingDeleteAsset) {
            return;
        }

        layerGroups[pendingDeleteAsset.layer]?.removeLayer(pendingDeleteAsset.marker);
        allAssets = allAssets.filter((item) => item.id !== pendingDeleteAsset.id);
        renderAssetTable();
        closeDeleteModal();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeDeleteModal();
        }
    });
}

function openDeleteModal(asset) {
    const modal = document.getElementById('facilityDeleteModal');

    if (!modal) {
        return;
    }

    pendingDeleteAsset = asset;
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('facility-edit-lock');
    lucide.createIcons();
}

function closeDeleteModal() {
    const modal = document.getElementById('facilityDeleteModal');

    if (!modal) {
        return;
    }

    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    pendingDeleteAsset = null;

    if (!document.getElementById('facilityEditModal')?.classList.contains('is-open')) {
        document.body.classList.remove('facility-edit-lock');
    }
}

function openEditModal(asset) {
    const modal = document.getElementById('facilityEditModal');

    if (!modal) {
        return;
    }

    editingAsset = asset;

    setFieldValue('editAssetId', asset.id);
    setFieldValue('editAssetType', normaliseEditType(asset));
    setFieldValue('editAssetName', asset.name);
    setFieldValue('editAssetAddress', pick(asset.raw, ['alamat', 'ALAMAT', 'address']) || asset.name);
    setFieldValue('editAssetTaman', asset.taman === 'N/A' ? '' : asset.taman);
    setFieldValue('editAssetOwner', pick(asset.raw, ['milik', 'MILIK', 'owner', 'pemilik']) || 'MDBG');
    setFieldValue('editAssetArea', pick(asset.raw, ['luas', 'LUAS', 'area']) || '');
    setFieldValue('editAssetRoad', pick(asset.raw, ['nam_jln', 'NAM_JLN', 'nama_jalan']) || asset.name);
    setFieldValue('editAssetLampType', asset.category === 'Lampu Jalan' ? asset.type : '');
    setFieldValue('editAssetLat', asset.lat);
    setFieldValue('editAssetLng', asset.lng);

    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('facility-edit-lock');
    lucide.createIcons();

    setTimeout(() => initialiseEditMap(asset), 120);
}

function closeEditModal() {
    const modal = document.getElementById('facilityEditModal');

    if (!modal) {
        return;
    }

    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('facility-edit-lock');
    editingAsset = null;
}

function submitEditModal() {
    if (!editingAsset) {
        return;
    }

    const lat = parseFloat(getFieldValue('editAssetLat'));
    const lng = parseFloat(getFieldValue('editAssetLng'));

    if (!isValidCoordinate(lat, lng)) {
        alert('Sila masukkan koordinat yang sah.');
        return;
    }

    const selectedType = getFieldValue('editAssetType');

    editingAsset.name = getFieldValue('editAssetName') || editingAsset.name;
    editingAsset.category = selectedType || editingAsset.category;
    editingAsset.type = selectedType === 'Lampu Jalan'
        ? (getFieldValue('editAssetLampType') || editingAsset.type)
        : selectedType || editingAsset.type;
    editingAsset.taman = getFieldValue('editAssetTaman') || 'N/A';
    editingAsset.lat = lat;
    editingAsset.lng = lng;
    editingAsset.raw = {
        ...editingAsset.raw,
        alamat: getFieldValue('editAssetAddress'),
        milik: getFieldValue('editAssetOwner'),
        luas: getFieldValue('editAssetArea'),
        nam_jln: getFieldValue('editAssetRoad')
    };

    editingAsset.marker?.setLatLng([lat, lng]);
    editingAsset.marker?.setPopupContent(createAssetPopup(editingAsset));
    renderAssetTable();
    closeEditModal();
}

function initialiseEditMap(asset) {
    const mapElement = document.getElementById('facilityEditMap');

    if (!mapElement) {
        return;
    }

    const position = [asset.lat, asset.lng];

    if (!editMap) {
        editMap = L.map(mapElement, {
            zoomControl: true,
            attributionControl: true
        }).setView(position, 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(editMap);

        editMarker = L.marker(position, {
            draggable: true
        }).addTo(editMap);

        editMarker.on('dragend', () => {
            const point = editMarker.getLatLng();
            setFieldValue('editAssetLat', point.lat.toFixed(7));
            setFieldValue('editAssetLng', point.lng.toFixed(7));
        });

        editMap.on('click', (event) => {
            editMarker.setLatLng(event.latlng);
            setFieldValue('editAssetLat', event.latlng.lat.toFixed(7));
            setFieldValue('editAssetLng', event.latlng.lng.toFixed(7));
        });
    } else {
        editMarker.setLatLng(position);
        editMap.setView(position, 16);
    }

    editMap.invalidateSize();
}

function syncEditMapFromFields() {
    const lat = parseFloat(getFieldValue('editAssetLat'));
    const lng = parseFloat(getFieldValue('editAssetLng'));

    if (!editMap || !editMarker || !isValidCoordinate(lat, lng)) {
        return;
    }

    const position = [lat, lng];
    editMarker.setLatLng(position);
    editMap.setView(position, editMap.getZoom() || 16);
}

function setFieldValue(id, value) {
    const field = document.getElementById(id);

    if (field) {
        field.value = value ?? '';
    }
}

function getFieldValue(id) {
    return document.getElementById(id)?.value?.trim() || '';
}

function createAssetPopup(asset) {
    if (asset.category === 'Sewaan' || asset.layer === 'sewaan') {
        const status = asset.statusLabel
            || (asset.type && asset.type !== 'Sewaan' ? asset.type : null)
            || String(asset.raw?.status || '').toUpperCase()
            || '-';

        return `
            <div class="min-w-[220px]">
                <h3 class="font-bold text-base mb-2">Sewaan</h3>
                <table class="w-full text-sm">
                    <tr><td class="font-semibold pr-3">No. Akaun</td><td>${escapeHtml(asset.name)}</td></tr>
                    <tr><td class="font-semibold pr-3">Status Bayaran</td><td>${escapeHtml(status)}</td></tr>
                    <tr><td class="font-semibold pr-3">Taman</td><td>${escapeHtml(asset.taman)}</td></tr>
                    <tr><td class="font-semibold pr-3">Latitude</td><td>${asset.lat}</td></tr>
                    <tr><td class="font-semibold pr-3">Longitude</td><td>${asset.lng}</td></tr>
                </table>
            </div>
        `;
    }

    return `
        <div class="min-w-[220px]">
            <h3 class="font-bold text-base mb-2">${escapeHtml(asset.name)}</h3>
            <table class="w-full text-sm">
                <tr><td class="font-semibold pr-3">Jenis</td><td>${escapeHtml(asset.type)}</td></tr>
                <tr><td class="font-semibold pr-3">Kategori</td><td>${escapeHtml(asset.category)}</td></tr>
                <tr><td class="font-semibold pr-3">Taman</td><td>${escapeHtml(asset.taman)}</td></tr>
                <tr><td class="font-semibold pr-3">Koordinat</td><td>${asset.lat}, ${asset.lng}</td></tr>
            </table>
        </div>
    `;
}

function populateTamanDropdown() {
    const select = document.getElementById('editAssetTaman');

    if (!select) {
        return;
    }

    const apiTaman = allAssets
        .map((asset) => asset.taman)
        .filter((value) => value && value !== 'N/A');
    const options = [...new Set([...defaultTamanOptions, ...apiTaman])]
        .sort((a, b) => a.localeCompare(b));

    select.innerHTML = '<option value="">Pilih taman</option>' + options
        .map((name) => `<option value="${escapeHtml(name)}">${escapeHtml(name)}</option>`)
        .join('');
}

function normaliseEditType(asset) {
    const text = `${asset.category || ''} ${asset.type || ''}`.toLowerCase();

    if (text.includes('parking') || text.includes('letak')) {
        return 'Parking';
    }

    if (text.includes('lampu') || text.includes('konkrit') || text.includes('lysaght') || text.includes('street light') || text.includes('concrete')) {
        return 'Lampu Jalan';
    }

    if (text.includes('papan') || text.includes('signboard')) {
        return 'Papan Tanda';
    }

    if (text.includes('harta') || text.includes('property')) {
        return 'Harta';
    }

    if (text.includes('sewaan') || text.includes('rental')) {
        return 'Sewaan';
    }

    if (text.includes('bonggol') || text.includes('speed hump')) {
        return 'Bonggol';
    }

    if (text.includes('tanah') || text.includes('open space')) {
        return 'Tanah Lapang';
    }

    return asset.category || asset.type || 'Parking';
}

function compareAssets(a, b) {
    const direction = sortState.direction === 'asc' ? 1 : -1;
    const valueA = a[sortState.key];
    const valueB = b[sortState.key];

    if (typeof valueA === 'number' && typeof valueB === 'number') {
        return (valueA - valueB) * direction;
    }

    return String(valueA || '').localeCompare(String(valueB || '')) * direction;
}

function updateCoordinateCard() {
    const longitude = document.getElementById('mapLongitude');
    const latitude = document.getElementById('mapLatitude');

    map.on('mousemove', (event) => {
        longitude.textContent = event.latlng.lng.toFixed(6);
        latitude.textContent = event.latlng.lat.toFixed(6);
    });
}

function asArray(value) {
    return Array.isArray(value) ? value : [];
}

function asList(value) {
    if (Array.isArray(value)) {
        return value;
    }

    if (Array.isArray(value?.items)) {
        return value.items;
    }

    if (Array.isArray(value?.data)) {
        return value.data;
    }

    return [];
}

function pick(item, keys) {
    for (const key of keys) {
        if (item?.[key] !== undefined && item[key] !== null && item[key] !== '') {
            return item[key];
        }
    }

    return null;
}

function createImageIcon(url, size = [20, 20]) {
    const [width, height] = size;

    return L.icon({
        iconUrl: url,
        iconSize: [width, height],
        iconAnchor: [width / 2, height],
        popupAnchor: [0, -height]
    });
}

function createStatusCircleIcon(color) {
    return L.divIcon({
        className: 'sewaan-status-icon',
        html: `<div style="
                width:40px;
                height:40px;
                border-radius:999px;
                background:${color};
                border:3px solid #ffffff;
                box-shadow:0 3px 10px rgba(15,23,42,.35);
            "></div>`,
        iconSize: [40, 40],
        iconAnchor: [20, 32]
    });
}

function createDotIcon(color) {
    return L.divIcon({
        className: '',
        html: `<span style="display:block;width:18px;height:18px;border-radius:999px;background:${color};border:2px solid white;box-shadow:0 4px 10px rgba(0,0,0,.25)"></span>`,
        iconSize: [18, 18],
        iconAnchor: [9, 9]
    });
}

function statusColor(layer) {
    return {
        sewaan_bil: '#2563eb',
        sewaan_resit: '#22c55e',
        sewaan_tertunggak: '#ef1d16',
        sewaan_jurnal: '#67e8f9'
    }[layer] || '#2563eb';
}

function escapeHtml(value) {
    return String(value ?? '-')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}
