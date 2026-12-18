{{-- Lock browser page zoom; Leaflet map wheel/pinch zoom still works. --}}
<style>
    html {
        -ms-touch-action: manipulation;
        touch-action: manipulation;
    }
</style>
<script>
(function () {
    function isZoomKey(event) {
        const key = event.key;
        return key === '+' || key === '-' || key === '=' || key === '_' || key === '0';
    }

    // Block Ctrl/Cmd + wheel page zoom (trackpad pinch on desktop).
    // preventDefault stops browser zoom; Leaflet still receives the event on the map.
    window.addEventListener('wheel', function (event) {
        if (event.ctrlKey || event.metaKey) {
            event.preventDefault();
        }
    }, { passive: false });

    window.addEventListener('keydown', function (event) {
        if ((event.ctrlKey || event.metaKey) && isZoomKey(event)) {
            event.preventDefault();
        }
    }, { passive: false });

    // Safari pinch-zoom gestures on the document.
    ['gesturestart', 'gesturechange', 'gestureend'].forEach(function (name) {
        document.addEventListener(name, function (event) {
            event.preventDefault();
        });
    });
})();
</script>
