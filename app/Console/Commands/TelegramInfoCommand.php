<?php

namespace App\Console\Commands;

use App\Services\Telegram\TelegramBotService;
use Illuminate\Console\Command;

class TelegramInfoCommand extends Command
{
    protected $signature = 'telegram:info';

    protected $description = 'Show Telegram bot identity and webhook status';

    public function handle(TelegramBotService $bot): int
    {
        if (! filled(config('telegram.bot_token'))) {
            $this->error('TELEGRAM_BOT_TOKEN is empty.');

            return self::FAILURE;
        }

        $this->table(['Key', 'Value'], [
            ['enabled', config('telegram.enabled') ? 'yes' : 'no'],
            ['allowed_chat_ids', implode(', ', config('telegram.allowed_chat_ids', [])) ?: '(none)'],
            ['deploy_branch', config('telegram.deploy_branch')],
            ['webhook_secret_set', filled(config('telegram.webhook_secret')) ? 'yes' : 'no'],
        ]);

        $me = $bot->getMe();
        $this->newLine();
        $this->info('getMe:');
        $this->line(json_encode($me, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) ?: 'null');

        $info = $bot->getWebhookInfo();
        $this->newLine();
        $this->info('getWebhookInfo:');
        $this->line(json_encode($info, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) ?: 'null');

        return self::SUCCESS;
    }
}
