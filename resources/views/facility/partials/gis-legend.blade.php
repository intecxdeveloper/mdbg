<div class="absolute top-5 right-5 z-[999]">
    <div id="gisLegend"
         class="gis-angular-legend bg-white/90 backdrop-blur-md rounded-2xl shadow-xl border border-slate-200 w-80 overflow-hidden">

        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <h3 class="font-bold text-slate-800 text-lg">
                Lapisan Data
            </h3>

            <button id="toggleLegend" type="button" class="rounded-lg p-1 hover:bg-slate-100">
                <i data-lucide="chevron-down"
                   id="legendArrow"
                   class="w-5 h-5 text-slate-500 transition duration-300"></i>
            </button>
        </div>

        <div id="legendBody" class="max-h-[520px] overflow-y-auto p-5 space-y-4">
            <label class="gis-layer-row">
                <input id="hartaLayerToggle" type="checkbox" class="legend-checkbox">
                <img src="{{ asset('images/map/harta.png') }}" class="w-7 h-7 object-contain" alt="">
                <span class="font-bold">Harta</span>
            </label>

            <div>
                <label class="gis-layer-row">
                    <input id="sewaanLayerToggle" type="checkbox" class="legend-checkbox">
                    <img src="{{ asset('images/map/sewaan.png') }}" class="w-7 h-7 object-contain" alt="">
                    <span class="font-bold">Sewaan</span>
                </label>

                <div class="ml-9 mt-2 space-y-3">
                    <label class="gis-layer-row compact">
                        <input id="sewaanBilToggle" type="checkbox" class="legend-checkbox" data-status-layer="Bil">
                        <img src="{{ asset('images/epbt_status_bil.png') }}" class="w-7 h-7 object-contain" alt="">
                        <span>Bil</span>
                    </label>

                    <label class="gis-layer-row compact">
                        <input id="sewaanResitToggle" type="checkbox" class="legend-checkbox" data-status-layer="Resit">
                        <img src="{{ asset('images/epbt_status_resit.png') }}" class="w-7 h-7 object-contain" alt="">
                        <span>Resit</span>
                    </label>

                    <label class="gis-layer-row compact">
                        <input id="sewaanTertunggakToggle" type="checkbox" class="legend-checkbox" data-status-layer="Tertunggak">
                        <img src="{{ asset('images/epbt_status_tertunggak.png') }}" class="w-7 h-7 object-contain" alt="">
                        <span>Tertunggak</span>
                    </label>

                    <label class="gis-layer-row compact">
                        <input id="sewaanJurnalToggle" type="checkbox" class="legend-checkbox" data-status-layer="Jurnal">
                        <img src="{{ asset('images/epbt_status_jurnal.png') }}" class="w-7 h-7 object-contain" alt="">
                        <span>Jurnal</span>
                    </label>
                </div>
            </div>

            <div>
                <p class="mb-2 text-sm font-bold text-slate-900">
                    Lampu Jalan
                </p>

                <div class="ml-4 space-y-3">
                    <label class="gis-layer-row compact">
                        <input id="lampuLysaghtToggle" type="checkbox" class="legend-checkbox" data-lampu-layer="Lysaght">
                        <img src="{{ asset('images/map/lampu_jalan.png') }}" class="w-7 h-7 object-contain" alt="">
                        <span>Lysaght</span>
                    </label>

                    <label class="gis-layer-row compact">
                        <input id="lampuKonkritToggle" type="checkbox" class="legend-checkbox" data-lampu-layer="Konkrit">
                        <img src="{{ asset('images/map/street_light.png') }}" class="w-7 h-7 object-contain" alt="">
                        <span>Konkrit</span>
                    </label>
                </div>
            </div>

            <label class="gis-layer-row">
                <input id="parkingLayerToggle" type="checkbox" class="legend-checkbox">
                <img src="{{ asset('images/map/parking.png') }}" class="w-7 h-7 object-contain" alt="">
                <span class="font-bold">Parking</span>
            </label>

            <label class="gis-layer-row">
                <input id="bonggolLayerToggle" type="checkbox" class="legend-checkbox">
                <img src="{{ asset('images/map/bonggol.png') }}" class="w-7 h-7 object-contain" alt="">
                <span class="font-bold">Bonggol</span>
            </label>

            <div>
                <p class="mb-2 text-sm font-bold text-slate-900">
                    Papan Tanda
                </p>

                <div class="ml-4 space-y-3">
                    <label class="gis-layer-row compact">
                        <input id="papanAmaranToggle" type="checkbox" class="legend-checkbox" data-papan-layer="Amaran">
                        <img src="{{ asset('images/map/pt-amaran.png') }}" class="w-7 h-7 object-contain" alt="">
                        <span>Amaran</span>
                    </label>

                    <label class="gis-layer-row compact">
                        <input id="papanArahToggle" type="checkbox" class="legend-checkbox" data-papan-layer="Arah">
                        <img src="{{ asset('images/map/pt-arah.png') }}" class="w-7 h-7 object-contain" alt="">
                        <span>Arah</span>
                    </label>

                    <label class="gis-layer-row compact">
                        <input id="papanJalanToggle" type="checkbox" class="legend-checkbox" data-papan-layer="Jalan">
                        <img src="{{ asset('images/map/pt-jalan.png') }}" class="w-7 h-7 object-contain" alt="">
                        <span>Jalan</span>
                    </label>

                    <label class="gis-layer-row compact">
                        <input id="papanTamanToggle" type="checkbox" class="legend-checkbox" data-papan-layer="Taman">
                        <img src="{{ asset('images/map/pt-taman.png') }}" class="w-7 h-7 object-contain" alt="">
                        <span>Taman</span>
                    </label>
                </div>
            </div>

            <label class="gis-layer-row">
                <input id="padangLayerToggle" type="checkbox" class="legend-checkbox">
                <span class="legend-square bg-[#22C55E] border-slate-500"></span>
                <span class="font-bold">Padang</span>
            </label>

            <div>
                <p class="mb-2 text-sm font-bold text-slate-900">
                    Tanah Lapang
                </p>

                <div class="ml-4 space-y-3">
                    <label class="gis-layer-row compact">
                        <input id="tanahWartaToggle" type="checkbox" class="legend-checkbox" data-shared-layer="tanah_lapang">
                        <span class="legend-square bg-[#bfe9f3] border-slate-500"></span>
                        <span>Warta</span>
                    </label>

                    <label class="gis-layer-row compact">
                        <input id="tanahTidakWartaToggle" type="checkbox" class="legend-checkbox" data-shared-layer="tanah_lapang">
                        <span class="legend-square bg-[#f8c965] border-slate-500"></span>
                        <span>Tidak Warta</span>
                    </label>

                    <label class="gis-layer-row compact">
                        <input id="tanahLulusToggle" type="checkbox" class="legend-checkbox" data-shared-layer="tanah_lapang">
                        <span class="legend-square bg-[#2863e6] border-slate-500"></span>
                        <span>Lulus PTG</span>
                    </label>

                    <label class="gis-layer-row compact">
                        <input id="tanahBelumToggle" type="checkbox" class="legend-checkbox" data-shared-layer="tanah_lapang">
                        <span class="legend-square bg-[#f18518] border-slate-500"></span>
                        <span>Belum Dipohon</span>
                    </label>

                    <label class="gis-layer-row compact">
                        <input id="tanahDitolakToggle" type="checkbox" class="legend-checkbox" data-shared-layer="tanah_lapang">
                        <span class="legend-square bg-[#f9eb2f] border-slate-500"></span>
                        <span>Ditolak</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="gis-layer-row">
                    <input id="jalanLayerToggle" type="checkbox" class="legend-checkbox">
                    <span class="font-bold">Jalan MDBG</span>
                </label>

                <div class="ml-9 mt-2 space-y-3">
                    {{-- Angular: road subtypes are legend swatches only; one WMS layer (Jalan_MDBG). --}}
                    <div class="gis-layer-row compact">
                        <img src="{{ asset('images/jln_plus.png') }}" class="w-7 h-7 object-contain" alt="">
                        <span>Lebuhraya PLUS</span>
                    </div>

                    <div class="gis-layer-row compact">
                        <img src="{{ asset('images/jln_raya.png') }}" class="w-7 h-7 object-contain" alt="">
                        <span>Jalanraya</span>
                    </div>

                    <div class="gis-layer-row compact">
                        <img src="{{ asset('images/jln_jkr.png') }}" class="w-7 h-7 object-contain" alt="">
                        <span>Jalan JKR</span>
                    </div>

                    <div class="gis-layer-row compact">
                        <img src="{{ asset('images/jln_bandaran.png') }}" class="w-7 h-7 object-contain" alt="">
                        <span>Jalan Majlis</span>
                    </div>
                </div>
            </div>

            <label class="gis-layer-row">
                <input id="sungaiLayerToggle" type="checkbox" class="legend-checkbox">
                <span class="legend-line bg-[#4c8de8]"></span>
                <span class="font-bold">Sungai</span>
            </label>

            <div>
                <p class="mb-2 text-sm font-bold text-slate-900">
                    Sempadan
                </p>

                <div class="ml-4 space-y-3">
                    <label class="gis-layer-row compact">
                        <input id="negeriLayerToggle" type="checkbox" class="legend-checkbox">
                        <span class="legend-outline border-dashed border-red-500"></span>
                        <span>Negeri</span>
                    </label>

                    <label class="gis-layer-row compact">
                        <input id="daerahLayerToggle" type="checkbox" class="legend-checkbox">
                        <span class="legend-outline border-orange-500"></span>
                        <span>Daerah</span>
                    </label>

                    <label class="gis-layer-row compact">
                        <input id="mukimLayerToggle" type="checkbox" class="legend-checkbox" checked>
                        <span>Mukim</span>
                    </label>

                    <div class="ml-9 space-y-2">
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#00E5D4]"></span><span>Belanja (Tronoh)</span></div>
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#F6B1FF]"></span><span>Ulu Kinta</span></div>
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#D9B2FF]"></span><span>Kampar</span></div>
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#FFC04D]"></span><span>Sungai Raia</span></div>
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#C7E76A]"></span><span>Sungai Terap</span></div>
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#8AA8FF]"></span><span>Tanjung Tualang</span></div>
                    </div>

                    <label class="gis-layer-row compact">
                        <input id="kawasanOperasiLayerToggle" type="checkbox" class="legend-checkbox" checked>
                        <span class="legend-outline border-orange-500"></span>
                        <span>Kawasan Operasi</span>
                    </label>

                    <label class="gis-layer-row compact">
                        <input id="tamanLayerToggle" type="checkbox" class="legend-checkbox">
                        <span class="legend-outline border-green-500"></span>
                        <span>Taman MDBG</span>
                    </label>
                </div>
            </div>

            <div>
                <p class="mb-2 text-sm font-bold text-slate-900">
                    Guna Tanah
                </p>

                <div class="ml-4 space-y-3">
                    <label class="gis-layer-row compact">
                        <input id="gunaSemasaLayerToggle" type="checkbox" class="legend-checkbox">
                        <span>Semasa</span>
                    </label>

                    <label class="gis-layer-row compact">
                        <input id="gunaZoningLayerToggle" type="checkbox" class="legend-checkbox">
                        <span>Zoning</span>
                    </label>

                    <div class="ml-9 space-y-2">
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#e98564]"></span><span>Perumahan</span></div>
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#0000ff]"></span><span>Komersial</span></div>
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#ae22ae]"></span><span>Industri</span></div>
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#f76b61]"></span><span>Institusi dan Kemudahan Masyarakat</span></div>
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#82e600]"></span><span>Tanah Lapang dan Rekreasi</span></div>
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#6a6a00]"></span><span>Tanah Pembangunan</span></div>
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#ffff00]"></span><span>Pengangkutan</span></div>
                        <div class="gis-layer-row compact"><span class="legend-square bg-white border border-red-500"></span><span>Infrastruktur dan Utiliti</span></div>
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#70c066]"></span><span>Pertanian</span></div>
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#365e3b]"></span><span>Penternakan</span></div>
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#007d00]"></span><span>Hutan</span></div>
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#00ffff]"></span><span>Badan Air</span></div>
                        <div class="gis-layer-row compact"><span class="legend-square bg-[#ffcdcd]"></span><span>Pembangunan Bercampur</span></div>
                    </div>

                    <label class="gis-layer-row compact">
                        <input id="lotNdcdLayerToggle" type="checkbox" class="legend-checkbox">
                        <span class="legend-outline border-slate-500"></span>
                        <span>Lot NDCDB</span>
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>
