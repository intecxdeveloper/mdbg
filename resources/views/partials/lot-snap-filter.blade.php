<script>
    window.MdbgLotSnap = window.MdbgLotSnap || (function () {
        const index = { enabled: false, points: {}, lots: {}, akaun: {}, edits: {} };

        function akaunKeys(akaun) {
            const raw = String(akaun || '').trim();
            if (!raw) return [];
            const compact = raw.toUpperCase().replace(/\s+/g, '');
            const head = raw.split('-')[0] || raw;
            const parts = head.split('T');
            const digits = String(parts[1] || head).replace(/\D/g, '');
            return [raw, compact, digits].filter(Boolean);
        }

        function lotRecord(upi) {
            if (!upi) return null;
            const lot = index.lots[upi];
            if (!lot) return null;
            return {
                lat: Number(lot.lat),
                lng: Number(lot.lng),
                lot: lot.lot || '',
                upi: lot.upi || upi,
                primary: true
            };
        }

        function lookup(akaun) {
            if (!index.enabled) return null;
            // Prefer per-akaun point coords (includes overlap offset), not blank lot centre.
            for (const key of akaunKeys(akaun)) {
                if (index.points[key]) {
                    const point = index.points[key];
                    return {
                        lat: Number(point.lat),
                        lng: Number(point.lng),
                        lot: point.lot || '',
                        upi: point.upi || '',
                        primary: point.primary !== false
                    };
                }
            }
            for (const key of akaunKeys(akaun)) {
                if (index.akaun[key]) {
                    const row = lotRecord(index.akaun[key]);
                    if (row) return row;
                }
            }
            return null;
        }

        function lotKey(row, lat, lng) {
            if (row?.upi) return `upi:${row.upi}`;
            if (row?.lot) return `lot:${row.lot}:${Number(row.lat).toFixed(5)},${Number(row.lng).toFixed(5)}`;
            return `xy:${Number(lat).toFixed(5)},${Number(lng).toFixed(5)}`;
        }

        function accountKey(feature) {
            const raw = String(feature?.properties?.no_akaun || feature?.no_akaun || '').trim();
            const keys = akaunKeys(raw);
            return keys[0] || raw;
        }

        function keepOnePerAccount(features) {
            const seen = new Map();
            features.forEach((feature) => {
                const key = accountKey(feature) || `row:${seen.size}`;
                if (!seen.has(key)) {
                    seen.set(key, feature);
                }
            });
            return Array.from(seen.values());
        }

        function lookupEdit(akaun) {
            for (const key of akaunKeys(akaun)) {
                const row = index.edits[key];
                if (!row) continue;
                const lat = Number(row.lat);
                const lng = Number(row.lng);
                if (Number.isFinite(lat) && Number.isFinite(lng)) {
                    return { lat, lng };
                }
            }
            return null;
        }

        function rememberEdit(akaun, lat, lng) {
            const record = { lat: Number(lat), lng: Number(lng) };
            akaunKeys(akaun).forEach((key) => {
                index.edits[key] = record;
            });
        }

        function applyFeature(feature) {
            if (!feature) return feature;
            const edit = lookupEdit(feature.properties?.no_akaun || feature.no_akaun);
            if (edit) {
                feature.lat = edit.lat;
                feature.lng = edit.lng;
                feature.latitude = edit.lat;
                feature.longitude = edit.lng;
                feature.lotSnapKey = `edit:${accountKey(feature) || 'akaun'}`;
                feature.manualEdit = true;
                return feature;
            }
            const row = lookup(feature.properties?.no_akaun || feature.no_akaun);
            if (!row) {
                feature.lotSnapPrimary = true;
                return feature;
            }

            feature.lat = Number(row.lat);
            feature.lng = Number(row.lng);
            feature.latitude = feature.lat;
            feature.longitude = feature.lng;
            feature.lotSnapKey = lotKey(row, feature.lat, feature.lng);
            feature.lotSnapPrimary = row.primary !== false;
            if (feature.properties) {
                feature.properties.lot_snap = row.lot || '';
            }
            return feature;
        }

        function includeAllSnappedAkaun(features) {
            const present = new Set();
            features.forEach((feature) => {
                akaunKeys(feature.properties?.no_akaun || feature.no_akaun).forEach((key) => present.add(key));
            });

            const extras = [];
            Object.keys(index.points || {}).forEach((key) => {
                if (!key.startsWith('T') || present.has(key)) {
                    return;
                }
                const row = lookup(key);
                if (!row || !Number.isFinite(row.lat) || !Number.isFinite(row.lng)) {
                    return;
                }
                extras.push({
                    lat: row.lat,
                    lng: row.lng,
                    latitude: row.lat,
                    longitude: row.lng,
                    no_akaun: key,
                    properties: {
                        no_akaun: key,
                        alamat: '',
                        kategori: '-',
                        status_cbk: '',
                        nama_pemilik: ''
                    }
                });
                akaunKeys(key).forEach((alias) => present.add(alias));
            });

            return extras.length ? features.concat(extras) : features;
        }

        function overlapOffset(lat, lng, index) {
            const angle = ((index - 1) % 8) * (Math.PI / 4);
            const ring = Math.floor((index - 1) / 8);
            const radius = 0.000028 + (ring * 0.000018);
            return {
                lat: lat + (radius * Math.sin(angle)),
                lng: lng + (radius * Math.cos(angle))
            };
        }

        function spreadOverlapping(features) {
            const buckets = new Map();
            features.forEach((feature) => {
                const lat = Number(feature.lat ?? feature.latitude);
                const lng = Number(feature.lng ?? feature.longitude ?? feature.long);
                if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;
                const key = `${lat.toFixed(5)},${lng.toFixed(5)}`;
                if (!buckets.has(key)) buckets.set(key, []);
                buckets.get(key).push(feature);
            });

            buckets.forEach((group) => {
                if (group.length < 2) return;
                group.forEach((feature, index) => {
                    if (index === 0) return;
                    const baseLat = Number(feature.lat ?? feature.latitude);
                    const baseLng = Number(feature.lng ?? feature.longitude ?? feature.long);
                    const offset = overlapOffset(baseLat, baseLng, index);
                    feature.lat = offset.lat;
                    feature.lng = offset.lng;
                    feature.latitude = offset.lat;
                    feature.longitude = offset.lng;
                });
            });

            return features;
        }

        function snapAccounts(features) {
            const snapped = keepOnePerAccount(includeAllSnappedAkaun(features).map(applyFeature))
                .filter((feature) => {
                    if (!window.MdbgKawasanOperasi || typeof window.MdbgKawasanOperasi.isWithin !== 'function') {
                        return true;
                    }
                    return window.MdbgKawasanOperasi.isWithin(feature.lat, feature.lng);
                });
            return spreadOverlapping(snapped);
        }

        async function load(url) {
            try {
                const response = await fetch(url, {
                    cache: 'no-store',
                    headers: { Accept: 'application/json' }
                });
                if (!response.ok) {
                    throw new Error('lot snap fetch failed');
                }
                const payload = await response.json();
                index.enabled = Boolean(payload.enabled);
                index.points = payload.points && typeof payload.points === 'object' ? payload.points : {};
                index.lots = payload.lots && typeof payload.lots === 'object' ? payload.lots : {};
                index.akaun = payload.akaun && typeof payload.akaun === 'object' ? payload.akaun : {};
                index.edits = payload.edits && typeof payload.edits === 'object' ? payload.edits : {};
            } catch (error) {
                index.enabled = false;
                index.points = {};
                index.lots = {};
                index.akaun = {};
                index.edits = {};
            }

            return index.enabled;
        }

        return { load, lookup, applyFeature, snapAccounts, spreadOverlapping, lotKey, rememberEdit, index };
    })();
</script>
