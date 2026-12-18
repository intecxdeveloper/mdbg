export function resolveAssetBase(keys, fallback) {
    if (typeof window === 'undefined') {
        return fallback;
    }

    for (const key of keys) {
        const value = window[key];
        if (typeof value === 'string' && value !== '') {
            return value.replace(/\/$/, '');
        }
    }

    const gisConfig = window.gisConfig || {};
    for (const key of keys) {
        const value = gisConfig[key];
        if (typeof value === 'string' && value !== '') {
            return value.replace(/\/$/, '');
        }
    }

    return fallback;
}

export function mapAsset(file) {
    const base = resolveAssetBase(['mapAssetBase'], '/images/map');

    return `${base}/${String(file).replace(/^\//, '')}`;
}

export function uiIcon(file) {
    const base = resolveAssetBase(['uiIconBase'], '/images/icon');

    return `${base}/${String(file).replace(/^\//, '')}`;
}
