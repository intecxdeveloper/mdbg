<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Telegram Ops Bot
    |--------------------------------------------------------------------------
    |
    | TELEGRAM_BOT_TOKEN     = token from @BotFather (looks like 123456:AAE...)
    | TELEGRAM_WEBHOOK_SECRET = random string YOU invent (letters/numbers/_/- only)
    |                          NOT the bot token. Used to verify webhook POSTs.
    |
    | Webhook URL defaults to: rtrim(APP_URL,'/').'/telegram/webhook'
    |
    */

    'enabled' => (bool) env('TELEGRAM_OPS_ENABLED', false),

    'bot_token' => env('TELEGRAM_BOT_TOKEN', ''),

    // Sent as X-Telegram-Bot-Api-Secret-Token when setting the webhook.
    // Must match: [A-Za-z0-9_-]{1,256}  — do NOT put the bot token here.
    'webhook_secret' => env('TELEGRAM_WEBHOOK_SECRET', ''),

    // Optional full override. Empty = APP_URL + /telegram/webhook
    'webhook_url' => env('TELEGRAM_WEBHOOK_URL', ''),

    // Comma-separated Telegram chat IDs (private chat = your user id).
    'allowed_chat_ids' => array_values(array_filter(array_map(
        static fn ($id) => trim((string) $id),
        explode(',', (string) env('TELEGRAM_ALLOWED_CHAT_IDS', ''))
    ))),

    // git pull target
    'deploy_branch' => env('TELEGRAM_DEPLOY_BRANCH', 'main'),
    'deploy_remote' => env('TELEGRAM_DEPLOY_REMOTE', 'origin'),

    // Absolute path to warm-cache.sh (defaults to scripts/warm-cache.sh)
    'warm_cache_script' => env('TELEGRAM_WARM_CACHE_SCRIPT', ''),

    // Max seconds per shell step
    'command_timeout' => (int) env('TELEGRAM_COMMAND_TIMEOUT', 600),

];
