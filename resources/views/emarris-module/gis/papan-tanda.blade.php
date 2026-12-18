@include('emarris-module.partials.gis-asset-page', [
    'title' => 'Taburan Papan Tanda',
    'groupTitle' => 'Papan Tanda',
    'assetLayers' => [
        [
            'key' => 'papan_amaran',
            'label' => 'Amaran',
            'icon' => 'images/pt-amaran.png',
            'checked' => true,
        ],
        [
            'key' => 'papan_arah',
            'label' => 'Arah',
            'icon' => 'images/pt-arah.png',
            'checked' => true,
        ],
        [
            'key' => 'papan_jalan',
            'label' => 'Nama Jalan',
            'icon' => 'images/pt-jalan.png',
            'checked' => true,
        ],
        [
            'key' => 'papan_taman',
            'label' => 'Nama Taman',
            'icon' => 'images/pt-taman.png',
            'checked' => true,
        ],
    ],
])
