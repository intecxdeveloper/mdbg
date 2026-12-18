import { isValidCoordinate } from './helpers';

/* Parking Marker */

export function createParkingMarker(item, icons) {

    const lat = parseFloat(item.latitude);
    const lng = parseFloat(item.longitude);

    if (!isValidCoordinate(lat, lng)) {

        return null;

    }

    return L.marker(
        [lat, lng],
        {
            icon: icons.parking
        }
    ).bindPopup(`

        <div class="min-w-[220px]">

            <h3 class="font-bold text-base mb-2">

                ${item.nam_jln ?? '-'}

            </h3>

            <hr class="my-2">

            <table class="w-full text-sm">

                <tr>

                    <td class="font-semibold pr-3">

                        Kategori

                    </td>

                    <td>

                        ${item.category ?? '-'}

                    </td>

                </tr>

                <tr>

                    <td class="font-semibold pr-3">

                        Taman

                    </td>

                    <td>

                        ${item.nam_tmn ?? '-'}

                    </td>

                </tr>

                <tr>

                    <td class="font-semibold pr-3">

                        Daerah

                    </td>

                    <td>

                        ${item.daerah ?? '-'}

                    </td>

                </tr>

            </table>

        </div>

    `);

}

/* Lampu Marker */

export function createLampuMarker(item, icons) {

    const lat = parseFloat(item.ILLAT);
    const lng = parseFloat(item.ILLON);

    if (!isValidCoordinate(lat, lng)) {

        return null;

    }

    return L.marker(
        [lat, lng],
        {
            icon: icons.lampu
        }
    ).bindPopup(`

        <div class="min-w-[240px]">

            <h3 class="font-bold text-base mb-3">

                Lampu Jalan

            </h3>

            <table class="w-full text-sm">

                <tr>

                    <td class="font-semibold">

                        ID

                    </td>

                    <td>

                        ${item.OBJ_ID ?? '-'}

                    </td>

                </tr>

                <tr>

                    <td class="font-semibold">

                        Jenis

                    </td>

                    <td>

                        ${item.JNS_LAMPU ?? '-'}

                    </td>

                </tr>

                <tr>

                    <td class="font-semibold">

                        Bil Lampu

                    </td>

                    <td>

                        ${item.BIL_LAMPU ?? '-'}

                    </td>

                </tr>

                <tr>

                    <td class="font-semibold">

                        Daerah

                    </td>

                    <td>

                        ${item.DAERAH ?? '-'}

                    </td>

                </tr>

            </table>

        </div>

    `);

}

/* Papan Tanda Marker */

export function createPapanTandaMarker(item, icons) {

    const lat = parseFloat(item.latitude);
    const lng = parseFloat(item.longitude);

    if (!isValidCoordinate(lat, lng)) {

        return null;

    }

    return L.marker(
        [lat, lng],
        {
            icon: icons.papanTanda
        }
    ).bindPopup(`

        <div class="min-w-[220px]">

            <h3 class="font-bold text-base mb-2">

                Papan Tanda

            </h3>

            <hr class="my-2">

            <table class="w-full text-sm">

                <tr>

                    <td class="font-semibold pr-3">

                        Nama Jalan

                    </td>

                    <td>

                        ${item.nam_jln ?? '-'}

                    </td>

                </tr>

                <tr>

                    <td class="font-semibold pr-3">

                        Jenis

                    </td>

                    <td>

                        ${item.jenis ?? '-'}

                    </td>

                </tr>

                <tr>

                    <td class="font-semibold pr-3">

                        Taman

                    </td>

                    <td>

                        ${item.nam_tmn ?? '-'}

                    </td>

                </tr>

            </table>

        </div>

    `);

}