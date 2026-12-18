<?php

return [

    'items' => [
        ['key' => 'harta', 'label' => 'Harta', 'type' => 'wms', 'layer' => 'harta', 'color' => '#7C3AED'],
        ['key' => 'sewaan', 'label' => 'Sewaan', 'type' => 'wms', 'layer' => 'sewaan', 'color' => '#059669'],
        ['key' => 'papan_amaran', 'label' => 'Papan Tanda Amaran', 'type' => 'wms', 'layer' => 'Pt_Amaran', 'color' => '#EF4444'],
        ['key' => 'papan_arah', 'label' => 'Papan Tanda Arah', 'type' => 'wms', 'layer' => 'Pt_Arah', 'color' => '#F97316'],
        ['key' => 'papan_jalan', 'label' => 'Papan Tanda Jalan', 'type' => 'wms', 'layer' => 'PT_Nm_Jln', 'color' => '#EAB308'],
        ['key' => 'papan_taman', 'label' => 'Papan Tanda Taman', 'type' => 'wms', 'layer' => 'PT_Nm_Tmn', 'color' => '#84CC16'],
        ['key' => 'lampu_konkrit', 'label' => 'Lampu Konkrit', 'type' => 'wms', 'layer' => 'lampu_jalan', 'style' => 'MDBG_Lampu_konkrit', 'color' => '#78716C'],
        ['key' => 'lampu_lysaght', 'label' => 'Lampu Lysaght', 'type' => 'wms', 'layer' => 'lampu_jalan', 'style' => 'MDBG_Lampu_lysaght', 'color' => '#CA8A04'],
        ['key' => 'parking', 'label' => 'Parking', 'type' => 'wms', 'layer' => 'parking', 'color' => '#0891B2'],
        ['key' => 'padang', 'label' => 'Padang', 'type' => 'wms', 'layer' => 'tanah_lapang_shp', 'cql' => "aktiviti ILIKE '%padang%' OR aktiviti2 ILIKE '%padang%'", 'color' => '#22C55E'],
        ['key' => 'warta_tl', 'label' => 'Warta (TL)', 'type' => 'wms', 'layer' => 'tanah_lapang_shp', 'cql' => "sts_warta ILIKE 'Telah warta'", 'color' => '#16A34A'],
        ['key' => 'tidak_warta_tl', 'label' => 'Tidak Warta (TL)', 'type' => 'wms', 'layer' => 'tanah_lapang_shp', 'cql' => "sts_warta ILIKE '%nyah%'", 'color' => '#DC2626'],
    ],

];
