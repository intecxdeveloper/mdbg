@include('emarris-module.partials.gis-asset-page', [
    'title' => 'Taburan Tiang Lampu',
    'groupTitle' => 'Tiang Lampu',
    'vectorAsset' => 'lampu',
    'assetLayers' => [
        [
            'key' => 'lampu',
            'label' => 'Semua Tiang Lampu',
            'icon' => 'images/lampu_jalan.png',
            'checked' => true,
        ],
    ],
])
