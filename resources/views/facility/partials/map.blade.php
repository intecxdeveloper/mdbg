<div class="bg-white rounded-3xl shadow-sm p-6">

    <div class="flex items-center justify-between mb-4">

        <h3 class="text-2xl font-bold">
            Peta Taburan Fasiliti
        </h3>

        <!-- <a href="{{ route('facility.gis') }}"
           class="px-4 py-2 rounded-xl bg-[#0F4C81] text-white text-sm hover:bg-[#0c3e67] transition">
            Buka GIS
        </a> -->

    </div>

    <div class="relative">

        <!-- HAMBURGER -->
        <div class="absolute top-4 left-4 z-[1000]">

            <!-- LEGEND -->
            <div
                id="facilityLegend"
                class="facility-dashboard-legend-panel hidden bg-white rounded-2xl shadow-xl p-4 w-60"
            >

                <div class="facility-dashboard-legend-header">
                    <button type="button" onclick="toggleFacilityLegend()" aria-label="Tutup petunjuk">
                        <i data-lucide="menu"></i>
                    </button>

                    <h4>Petunjuk</h4>
                </div>

                <div class="facility-dashboard-legend-list">
                    <div class="facility-dashboard-legend-item">
                        <img src="{{ asset('images/map/harta.png') }}" alt="">
                        <span>Harta</span>
                    </div>

                    <div class="facility-dashboard-legend-item">
                        <img src="{{ asset('images/map/sewaan.png') }}" alt="">
                        <span>Sewaan</span>
                    </div>

                    <div class="facility-dashboard-legend-item">
                        <img src="{{ asset('images/map/pt-amaran.png') }}" alt="">
                        <span>Papan Tanda Amaran</span>
                    </div>

                    <div class="facility-dashboard-legend-item">
                        <img src="{{ asset('images/map/pt-arah.png') }}" alt="">
                        <span>Papan Tanda Arah</span>
                    </div>

                    <div class="facility-dashboard-legend-item">
                        <img src="{{ asset('images/map/pt-jalan.png') }}" alt="">
                        <span>Papan Tanda Jalan</span>
                    </div>

                    <div class="facility-dashboard-legend-item">
                        <img src="{{ asset('images/map/pt-taman.png') }}" alt="">
                        <span>Papan Tanda Taman</span>
                    </div>

                    <div class="facility-dashboard-legend-item">
                        <img src="{{ asset('images/map/street_light.png') }}" alt="">
                        <span>Lampu Konkrit</span>
                    </div>

                    <div class="facility-dashboard-legend-item">
                        <img src="{{ asset('images/map/lampu_jalan.png') }}" alt="">
                        <span>Lampu Lysaght</span>
                    </div>

                    <div class="facility-dashboard-legend-item">
                        <img src="{{ asset('images/map/parking.png') }}" alt="">
                        <span>Parking</span>
                    </div>

                    <div class="facility-dashboard-legend-item">
                        <span class="facility-dashboard-legend-swatch padang"></span>
                        <span>Padang</span>
                    </div>

                    <div class="facility-dashboard-legend-item">
                        <span class="facility-dashboard-legend-swatch warta"></span>
                        <span>Warta (TL)</span>
                    </div>

                    <div class="facility-dashboard-legend-item">
                        <span class="facility-dashboard-legend-swatch tidak-warta"></span>
                        <span>Tidak Warta (TL)</span>
                    </div>
                </div>

            </div>

            <button
                id="facilityLegendToggle"
                onclick="toggleFacilityLegend()"
                class="facility-dashboard-legend-toggle"
                aria-label="Buka petunjuk"
            >
                <i data-lucide="menu"></i>
            </button>

        </div>

        <!-- MAP -->
        <div
            id="facilityMap"
            class="h-[500px] rounded-2xl overflow-hidden">
        </div>

    </div>

</div>
