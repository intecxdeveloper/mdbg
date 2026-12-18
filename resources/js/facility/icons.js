import { mapAsset } from '../map-assets';

let cachedIcons = null;

function buildIcons() {
    return {
        parking: L.icon({
            iconUrl: mapAsset('parking.png'),
            iconSize: [20, 20],
            iconAnchor: [10, 20],
            popupAnchor: [0, -20]
        }),

        lampu: L.icon({
            iconUrl: mapAsset('lampu_jalan.png'),
            iconSize: [20, 20],
            iconAnchor: [10, 20],
            popupAnchor: [0, -20]
        }),

        papanAmaran: L.icon({
            iconUrl: mapAsset('pt-amaran.png'),
            iconSize: [20, 20],
            iconAnchor: [10, 20],
            popupAnchor: [0, -20]
        }),

        papanArah: L.icon({
            iconUrl: mapAsset('pt-arah.png'),
            iconSize: [20, 20],
            iconAnchor: [10, 20],
            popupAnchor: [0, -20]
        }),

        papanJalan: L.icon({
            iconUrl: mapAsset('pt-jalan.png'),
            iconSize: [20, 20],
            iconAnchor: [10, 20],
            popupAnchor: [0, -20]
        }),

        papanTaman: L.icon({
            iconUrl: mapAsset('pt-taman.png'),
            iconSize: [20, 20],
            iconAnchor: [10, 20],
            popupAnchor: [0, -20]
        }),

        // Backward-compatible alias
        papanTanda: L.icon({
            iconUrl: mapAsset('pt-amaran.png'),
            iconSize: [20, 20],
            iconAnchor: [10, 20],
            popupAnchor: [0, -20]
        }),

        bonggol: L.icon({
            iconUrl: mapAsset('bonggol.png'),
            iconSize: [20, 20],
            iconAnchor: [10, 20],
            popupAnchor: [0, -20]
        })
    };
}

export function getIcons() {
    if (!cachedIcons) {
        cachedIcons = buildIcons();
    }

    return cachedIcons;
}

export const icons = new Proxy({}, {
    get(_target, property) {
        return getIcons()[property];
    }
});
