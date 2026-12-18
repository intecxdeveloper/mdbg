<div class="absolute top-5 left-5 z-[999]">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
        <button id="mapLayerButton" class="gis-tool-btn" type="button" title="Jenis peta" aria-expanded="false" aria-controls="gisBasemapMenu">
            <i data-lucide="map"></i>
        </button>

        <button id="mapHomeButton" class="gis-tool-btn" type="button" title="Paparan asal">
            <i data-lucide="home"></i>
        </button>

        <button id="mapZoomInButton" class="gis-tool-btn" type="button" title="Zoom masuk">
            <i data-lucide="zoom-in"></i>
        </button>

        <button id="mapZoomOutButton" class="gis-tool-btn" type="button" title="Zoom keluar">
            <i data-lucide="zoom-out"></i>
        </button>

        <button id="mapSearchButton" class="gis-tool-btn" type="button" title="Fokus carian">
            <i data-lucide="search"></i>
        </button>

        <button id="mapLocateButton" class="gis-tool-btn" type="button" title="Lokasi semasa">
            <i data-lucide="map-pin"></i>
        </button>
    </div>

    <div id="gisBasemapMenu" class="gis-basemap-menu hidden" role="radiogroup" aria-label="Jenis peta">
        <label>
            <input type="radio" name="gisBasemap" value="osm">
            <span>OSM</span>
        </label>

        <label>
            <input type="radio" name="gisBasemap" value="terrain">
            <span>Google Terrain</span>
        </label>

        <label>
            <input type="radio" name="gisBasemap" value="satellite" checked>
            <span>Google Satellite</span>
        </label>
    </div>
</div>
