@php
    $parkingCount = (int) ($data['parking_count'] ?? count($publicLocation['parking'] ?? []));
    $lampuCount = (int) ($data['lampu_jalan'] ?? count($data['facilityMerge'] ?? []));
    $papanCount = (int) ($marris['total_papan'] ?? count($papanTanda['papan_tanda_list'] ?? []));
    $tanahCount = (int) ($data['tanah_lapang'] ?? 0);
    $padangCount = (int) ($data['padang'] ?? 0);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-5">

    <div class="bg-white rounded-3xl shadow-sm p-5">
        <h3 class="text-sm text-slate-500">Parking</h3>

        <p class="text-3xl font-bold text-teal-700 mt-2">
            {{ number_format($parkingCount) }}
        </p>
    </div>

    <div class="bg-white rounded-3xl shadow-sm p-5">
        <h3 class="text-sm text-slate-500">Lampu Jalan</h3>

        <p class="text-3xl font-bold text-amber-600 mt-2">
            {{ number_format($lampuCount) }}
        </p>
    </div>

    <div class="bg-white rounded-3xl shadow-sm p-5">
        <h3 class="text-sm text-slate-500">Papan Tanda</h3>

        <p class="text-3xl font-bold text-blue-600 mt-2">
            {{ number_format($papanCount) }}
        </p>
    </div>

    <div class="bg-white rounded-3xl shadow-sm p-5">
        <h3 class="text-sm text-slate-500">Tanah Lapang</h3>

        <p class="text-3xl font-bold text-emerald-600 mt-2">
            {{ number_format($tanahCount) }}
        </p>
    </div>

    <div class="bg-white rounded-3xl shadow-sm p-5">
        <h3 class="text-sm text-slate-500">Padang</h3>

        <p class="text-3xl font-bold text-purple-600 mt-2">
            {{ number_format($padangCount) }}
        </p>
    </div>

</div>
