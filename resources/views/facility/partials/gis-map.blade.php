<div class="gis-map-card bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">

    {{-- Header --}}
    <div class="gis-map-card-header flex items-center justify-between px-6 py-5 border-b border-slate-100">

        <div>

            <h2 class="text-2xl font-bold text-slate-900">

                Peta Taburan Fasiliti

            </h2>

            <p class="mt-1 text-slate-500">

                Terokai dan urus aset fasiliti di seluruh daerah.

            </p>

        </div>

        {{-- Toggle --}}
        <div class="gis-layer-toggle flex items-center gap-3">

            <label class="relative inline-flex items-center cursor-pointer">

                <input
                    id="layerToggle"
                    type="checkbox"
                    class="sr-only peer"
                    checked>

                <div
                    class="w-11 h-6 rounded-full bg-slate-300 transition peer-checked:bg-[#0F4C81]">
                </div>

                <div
                    class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition-all peer-checked:translate-x-5">
                </div>

            </label>

            <span class="font-medium text-slate-700">

                Map Layers

            </span>

        </div>

    </div>

    {{-- Map --}}
    <div class="gis-map-stage relative">

        {{-- Floating Toolbar --}}
        @include('facility.partials.gis-sidebar')

        {{-- Floating Layer Panel --}}
        @include('facility.partials.gis-legend')

        {{-- Leaflet Map --}}
        <div
            id="facilityGISMap"
            class="gis-leaflet-map w-full h-[650px] bg-slate-100">
        </div>

        <div class="gis-coordinate-card">
            <div>Longitud : <span id="mapLongitude">-</span></div>
            <div>Latitud : <span id="mapLatitude">-</span></div>
        </div>

    </div>

</div>
