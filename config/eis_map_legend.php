<?php

return [

    /*
    |--------------------------------------------------------------------------
    | EIS dashboard map legend — all layers via GeoServer WMS + styles
    |--------------------------------------------------------------------------
    */
    'items' => [
        ['key' => 'taksiran', 'label' => 'Taksiran', 'type' => 'wms', 'layer' => 'Penilaian', 'color' => '#1D4ED8'],
        ['key' => 'harta', 'label' => 'Harta', 'type' => 'wms', 'layer' => 'harta', 'color' => '#7C3AED'],
        ['key' => 'sewaan', 'label' => 'Sewaan', 'type' => 'wms', 'layer' => 'sewaan', 'color' => '#059669'],
        ['key' => 'cbk', 'label' => 'CBK', 'type' => 'wms', 'layer' => 'CBK', 'color' => '#D97706'],
        ['key' => 'perniagaan', 'label' => 'Perniagaan', 'type' => 'wms', 'layer' => 'pelesenan', 'color' => '#DC2626'],
        ['key' => 'parking', 'label' => 'Parking', 'type' => 'wms', 'layer' => 'parking', 'color' => '#0891B2'],
        ['key' => 'bonggol', 'label' => 'Bonggol', 'type' => 'wms', 'layer' => 'bonggol', 'color' => '#B45309'],
        ['key' => 'lampu', 'label' => 'Lampu', 'type' => 'wms', 'layer' => 'lampu_jalan', 'style' => 'MDBG_lampuJln', 'color' => '#F59E0B'],
        ['key' => 'lysaght', 'label' => 'Lysaght', 'type' => 'wms', 'layer' => 'lampu_jalan', 'style' => 'MDBG_Lampu_lysaght', 'color' => '#CA8A04'],
        ['key' => 'konkrit', 'label' => 'Konkrit', 'type' => 'wms', 'layer' => 'lampu_jalan', 'style' => 'MDBG_Lampu_konkrit', 'color' => '#78716C'],
        ['key' => 'papan_amaran', 'label' => 'Amaran', 'type' => 'wms', 'layer' => 'Pt_Amaran', 'color' => '#EF4444', 'group' => 'Papan Tanda'],
        ['key' => 'papan_arah', 'label' => 'Arah', 'type' => 'wms', 'layer' => 'Pt_Arah', 'color' => '#F97316', 'group' => 'Papan Tanda'],
        ['key' => 'papan_jalan', 'label' => 'Jalan', 'type' => 'wms', 'layer' => 'PT_Nm_Jln', 'color' => '#EAB308', 'group' => 'Papan Tanda'],
        ['key' => 'papan_taman', 'label' => 'Taman', 'type' => 'wms', 'layer' => 'PT_Nm_Tmn', 'color' => '#84CC16', 'group' => 'Papan Tanda'],
        ['key' => 'point_mula_jrb', 'label' => 'Point Mula JRB', 'type' => 'wms', 'layer' => 'Pt_Mula_JRB', 'color' => '#22C55E'],
        ['key' => 'point_mula_plb', 'label' => 'Point Mula PLB', 'type' => 'wms', 'layer' => 'Pt_Mula_PLB', 'color' => '#14B8A6'],
        ['key' => 'point_akhir_jrb', 'label' => 'Point Akhir JRB', 'type' => 'wms', 'layer' => 'Pt_Akhir_JRB', 'color' => '#06B6D4'],
        ['key' => 'point_akhir_plb', 'label' => 'Point Akhir PLB', 'type' => 'wms', 'layer' => 'Pt_Akhir_PLB', 'color' => '#0EA5E9'],
        ['key' => 'jalan_marris_jrb', 'label' => 'Jalan Marris JRB', 'type' => 'wms', 'layer' => 'Jln_marris_JRB', 'color' => '#0F4C81', 'default' => true],
        ['key' => 'jalan_marris_plb', 'label' => 'Jalan Marris PLB', 'type' => 'wms', 'layer' => 'Jln_marris_PLB', 'color' => '#1D70B8', 'default' => true],
    ],

];
