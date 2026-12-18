<?php

return [

    'facility' => [
        'key' => 'facility',
        'title' => 'Smart Facility',
        'subtitle' => 'Facility & Asset Management',
        'icon' => 'building-2',
        'route_prefix' => 'facility',
        'tabs' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'route' => 'facility.dashboard'],
            ['key' => 'gis', 'label' => 'GIS', 'route' => 'facility.gis'],
            ['key' => 'report', 'label' => 'Laporan', 'route' => 'facility.report'],
            ['key' => 'statistic', 'label' => 'Statistik', 'route' => 'facility.statistic'],
        ],
    ],

    'license' => [
        'key' => 'license',
        'title' => 'Smart License',
        'subtitle' => 'Licensing & Permit Services',
        'icon' => 'file-check',
        'route_prefix' => 'license',
        'tabs' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'route' => 'license.dashboard'],
            ['key' => 'gis', 'label' => 'GIS', 'route' => 'license.gis'],
            ['key' => 'report', 'label' => 'Laporan', 'route' => 'license.report'],
            ['key' => 'statistic', 'label' => 'Statistik', 'route' => 'license.statistic'],
        ],
    ],

    'assessment' => [
        'key' => 'assessment',
        'title' => 'Smart Assessment',
        'subtitle' => 'Property Assessment & Valuation',
        'icon' => 'bar-chart-3',
        'route_prefix' => 'assessment',
        'tabs' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'route' => 'assessment.dashboard'],
            ['key' => 'gis', 'label' => 'GIS', 'route' => 'assessment.gis'],
            ['key' => 'report', 'label' => 'Laporan', 'route' => 'assessment.report'],
            ['key' => 'statistic', 'label' => 'Statistik', 'route' => 'assessment.statistic'],
        ],
    ],

    'marris' => [
        'key' => 'marris',
        'title' => 'eMARRIS',
        'subtitle' => 'Road & Infrastructure Monitoring',
        'icon' => 'map',
        'route_prefix' => 'marris',
        'tabs' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'route' => 'marris.dashboard'],
            ['key' => 'gis', 'label' => 'GIS', 'route' => 'marris.gis'],
            ['key' => 'bonggol', 'label' => 'Bonggol', 'route' => 'marris.bonggol'],
            ['key' => 'papan-tanda', 'label' => 'Papan Tanda', 'route' => 'marris.papan-tanda'],
            ['key' => 'tiang-lampu', 'label' => 'Tiang Lampu', 'route' => 'marris.tiang-lampu'],
            ['key' => 'report', 'label' => 'Laporan', 'route' => 'marris.report'],
            ['key' => 'statistic', 'label' => 'Statistik', 'route' => 'marris.statistic'],
        ],
    ],

    'drone' => [
        'key' => 'drone',
        'title' => 'Drone Data',
        'subtitle' => 'Aerial Survey & Mapping',
        'icon' => 'plane',
        'route_prefix' => 'drone',
        'tabs' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'route' => 'drone.dashboard'],
        ],
    ],

];
