<?php

return [

  'api_url' => rtrim(env('SMARTCITY_API_URL', 'http://175.139.242.50/web-serviceMDBG/public/api'), '/'),

  'epbt_url' => rtrim(env('SMARTCITY_EPBT_URL', 'http://175.139.242.50/epbtMDBG'), '/'),

  'geoserver_url' => rtrim(env('SMARTCITY_GEOSERVER_URL', 'http://175.139.242.50:8090'), '/'),

  'geoserver_workspace' => env('SMARTCITY_GEOSERVER_WORKSPACE', 'MDBG'),

  'image_url' => rtrim(env('SMARTCITY_IMAGE_URL', 'http://175.139.242.50/smartx_mdbg_img'), '/'),

  'icon_url' => rtrim(env('SMARTCITY_ICON_URL', 'http://175.139.242.50/mdbg_icon'), '/'),

  'timeout' => (int) env('SMARTCITY_API_TIMEOUT', 30),

  'activity_logging' => filter_var(env('SMARTCITY_ACTIVITY_LOGGING', true), FILTER_VALIDATE_BOOL),

  'activity_timeout' => (int) env('SMARTCITY_ACTIVITY_TIMEOUT', 3),

  /*
  | Emails hidden from /admin Log Audit (warm-cache / monitoring / superadmin noise).
  | Comma-separated. WARM_EMAIL is always included when set.
  */
  'audit_hidden_emails' => array_values(array_unique(array_filter(array_map(
      static fn (string $email): string => strtolower(trim($email)),
      array_merge(
          explode(',', (string) env('AUDIT_HIDDEN_EMAILS', 'adminMDBG4@gmail.com')),
          [env('WARM_EMAIL', '')]
      )
  )))),

  'map_marker_limit' => (int) env('SMARTCITY_MAP_MARKER_LIMIT', 200),

  'eis_map_marker_limit' => (int) env('SMARTCITY_EIS_MAP_MARKER_LIMIT', 150),

  /*
  | Fallback when GET /kwsan_operasi is unavailable (official projection values).
  */
  'mdbg_summary' => [
      'kinta_daerah_ha' => env('SMARTCITY_KINTA_DAERAH_HA', 112805),
      'mdbg_kawasan_ha' => env('SMARTCITY_MDBG_KAWASAN_HA', 66119),
      'population' => env('SMARTCITY_MDBG_POPULATION', 144988),
      'population_source' => env('SMARTCITY_MDBG_POPULATION_SOURCE', 'Unjuran RT MDBG 2025'),
      'exclude_mukim_codes' => ['03'],
  ],

];
