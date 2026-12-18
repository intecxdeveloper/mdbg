@php
    $mapAssetConfig = \App\Support\MapAssets::config();
@endphp
<script>
    window.mapAssetBase = @json($mapAssetConfig['mapAssetBase']);
    window.uiIconBase = @json($mapAssetConfig['uiIconBase']);
</script>
