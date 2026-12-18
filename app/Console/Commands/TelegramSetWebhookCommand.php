<?php

namespace App\Console\Commands;

use App\Services\Telegram\TelegramBotService;
use Illuminate\Console\Command;

class TelegramSetWebhookCommand extends Command
{
    protected $signature = 'telegram:set-webhook
                            {--url= : Override webhook URL (default: APP_URL/telegram/webhook)}
                            {--delete : Remove the webhook instead}';

    protected $description = 'Register or delete the Telegram ops bot webhook using APP_URL';

    public function handle(TelegramBotService $bot): int
    {
        if (! filled(config('telegram.bot_token'))) {
            $this->error('TELEGRAM_BOT_TOKEN is empty. Put the @BotFather token there (not in WEBHOOK_SECRET).');

            return self::FAILURE;
        }

        if ($this->option('delete')) {
            $result = $bot->deleteWebhook();
            $this->line(json_encode($result['body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

            return ($result['ok'] ?? false) ? self::SUCCESS : self::FAILURE;
        }

        $appUrl = rtrim((string) config('app.url'), '/');
        $configured = trim((string) config('telegram.webhook_url'));
        $url = $this->option('url')
            ?: ($configured !== '' ? $configured : $appUrl.'/telegram/webhook');

        $this->info('APP_URL          : '.$appUrl);
        $this->info('Webhook will be  : '.$url);

        $secret = (string) config('telegram.webhook_secret');
        if ($secret !== '') {
            if (str_contains($secret, ':')) {
                $this->error('TELEGRAM_WEBHOOK_SECRET looks like a bot token (contains ":").');
                $this->error('That value belongs in TELEGRAM_BOT_TOKEN only.');
                $this->line('Generate a secret instead:');
                $this->line('  php -r "echo bin2hex(random_bytes(24)), PHP_EOL;"');

                return self::FAILURE;
            }

            if (! preg_match('/^[A-Za-z0-9_-]{1,256}$/', $secret)) {
                $this->error('TELEGRAM_WEBHOOK_SECRET must be 1–256 chars of A-Z a-z 0-9 _ - only.');

                return self::FAILURE;
            }
        } else {
            $this->warn('TELEGRAM_WEBHOOK_SECRET is empty — webhook will work but is less secure.');
        }

        if (! str_starts_with($url, 'https://')) {
            $this->error('Telegram requires an HTTPS webhook URL.');
            $this->error('Set APP_URL in prod .env to your public HTTPS site, e.g.');
            $this->line('  APP_URL=https://your-domain.com');
            $this->line('Then: php artisan config:clear && php artisan telegram:set-webhook');

            return self::FAILURE;
        }

        $result = $bot->setWebhook($url);
        $this->newLine();
        $this->line(json_encode($result['body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        $info = $bot->getWebhookInfo();
        if ($info) {
            $this->newLine();
            $this->info('getWebhookInfo:');
            $this->line(json_encode($info, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }

        if (! ($result['ok'] ?? false)) {
            $this->error('setWebhook failed. Fix APP_URL / token / secret, then retry.');

            return self::FAILURE;
        }

        $this->info('OK — message the bot (help / whoami / deploy).');

        return self::SUCCESS;
    }
}
