<?php

return [

    /*
    |--------------------------------------------------------------------------
    | EIS dashboard map — WMS overlay layers (section 16.2)
    | Layer names and styles are resolved from public/map-layers.txt
    |--------------------------------------------------------------------------
    */
    'eis_dashboard' => [
        'Penilaian',
        'harta',
        'sewaan',
        'CBK',
        'pelesenan',
        'parking',
        'lampu_jalan',
        'bonggol',
        'Pt_Amaran',
        'Pt_Arah',
        'PT_Nm_Jln',
        'PT_Nm_Tmn',
        'Pt_Mula_JRB',
        'Pt_Mula_PLB',
        'Pt_Akhir_JRB',
        'Pt_Akhir_PLB',
        'Jln_marris_JRB',
        'Jln_marris_PLB',
    ],

    /*
    |--------------------------------------------------------------------------
    | Map defaults (SYSTEM_REFERENCE section 16.2)
    |--------------------------------------------------------------------------
    */
    'center' => [
        'lat' => 4.51000,
        'lng' => 101.14000,
    ],

    'zoom' => 10.5,

    'facility' => [
        'harta',
        'sewaan',
        'parking',
        'lampu_jalan',
        'Pt_Amaran',
        'Pt_Arah',
        'PT_Nm_Jln',
        'PT_Nm_Tmn',
        'tanah_lapang_shp',
    ],

    'license' => [
        'pelesenan', 'Mukim_MDBG', 'Jalan_MDBG',
    ],

    'assessment' => [
        'Penilaian', 'CBK', 'sewaan', 'Mukim_MDBG',
    ],

    'marris' => [
        'Jln_marris_JRB', 'Jln_marris_PLB',
        'Pt_Mula_JRB', 'Pt_Mula_PLB', 'Pt_Akhir_JRB', 'Pt_Akhir_PLB',
        'bonggol', 'lampu_jalan',
        'Pt_Arah', 'PT_Nm_Jln', 'PT_Nm_Tmn', 'Pt_Amaran',
    ],

    'drone' => [
        // Aerial View is driven by Google API + Mukim_MDBG on the dashboard map.
    ],

];
