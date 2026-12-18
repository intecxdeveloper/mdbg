<?php

namespace App\Support;

class MapAssets
{
    public static function map(string $file): string
    {
        return asset('images/map/'.ltrim($file, '/'));
    }

    public static function uiIcon(string $file): string
    {
        return asset('images/icon/'.ltrim($file, '/'));
    }

    public static function config(): array
    {
        return [
            'mapAssetBase' => rtrim(asset('images/map'), '/'),
            'uiIconBase' => rtrim(asset('images/icon'), '/'),
        ];
    }
}
