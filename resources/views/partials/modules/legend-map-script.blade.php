@push('scripts')
<script>
MdbgLegendMap.init('{{ $mapId ?? 'map' }}', @json($mapConfig), @json($mapData), @json($basemap ?? 'osm'));
</script>
@endpush
