<script>
    window.MdbgKawasanOperasi = window.MdbgKawasanOperasi || (function () {
        let geometries = [];
        let ready = false;

        function pointInRing(lng, lat, ring) {
            let inside = false;

            for (let index = 0, previous = ring.length - 1; index < ring.length; previous = index++) {
                const xi = Number(ring[index][0]);
                const yi = Number(ring[index][1]);
                const xj = Number(ring[previous][0]);
                const yj = Number(ring[previous][1]);
                const intersects = ((yi > lat) !== (yj > lat))
                    && (lng < ((xj - xi) * (lat - yi) / ((yj - yi) || 1e-12)) + xi);

                if (intersects) {
                    inside = !inside;
                }
            }

            return inside;
        }

        function pointInPolygonCoordinates(lng, lat, rings) {
            if (!rings.length || !pointInRing(lng, lat, rings[0])) {
                return false;
            }

            for (let index = 1; index < rings.length; index++) {
                if (pointInRing(lng, lat, rings[index])) {
                    return false;
                }
            }

            return true;
        }

        function pointInGeometry(lng, lat, geometry) {
            if (!geometry) {
                return false;
            }

            if (geometry.type === 'Polygon') {
                return pointInPolygonCoordinates(lng, lat, geometry.coordinates || []);
            }

            if (geometry.type === 'MultiPolygon') {
                return (geometry.coordinates || []).some((polygon) => pointInPolygonCoordinates(lng, lat, polygon));
            }

            return false;
        }

        function isWithin(lat, lng) {
            if (!ready) {
                return true;
            }

            return geometries.some((geometry) => pointInGeometry(lng, lat, geometry));
        }

        async function load(url) {
            try {
                const response = await fetch(url, {
                    cache: 'no-store',
                    headers: { Accept: 'application/json' }
                });

                if (!response.ok) {
                    throw new Error('boundary fetch failed');
                }

                const geojson = await response.json();
                geometries = (geojson.features || [])
                    .map((feature) => feature.geometry)
                    .filter(Boolean);
                ready = geometries.length > 0;
            } catch (error) {
                geometries = [];
                ready = false;
            }

            return ready;
        }

        return { load, isWithin };
    })();
</script>
