<?php

namespace App\Console\Commands;

use App\Services\Telegram\TelegramBotService;
use App\Services\Telegram\TelegramOpsService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class TelegramPollCommand extends Command
{
    protected $signature = 'telegram:poll
                            {--once : Process one getUpdates cycle then exit}';

    protected $description = 'Long-poll Telegram for ops commands (local / no public HTTPS webhook)';

    public function handle(TelegramBotService $bot, TelegramOpsService $ops): int
    {
        if (! $bot->enabled()) {
            $this->error('Enable the bot first: TELEGRAM_OPS_ENABLED=true and TELEGRAM_BOT_TOKEN=...');

            return self::FAILURE;
        }

        // Polling conflicts with an active webhook.
        $bot->deleteWebhook();

        $me = $bot->getMe();
        $this->info('Polling as @'.($me['username'] ?? 'unknown').' — Ctrl+C to stop');
        $this->line('Send whoami in Telegram to get your chat id.');

        $offset = 0;

        do {
            $updates = $bot->getUpdates($offset, 25);

            foreach ($updates as $update) {
                $offset = max($offset, ((int) ($update['update_id'] ?? 0)) + 1);
                $message = $update['message'] ?? null;
                if (! is_array($message)) {
                    continue;
                }

                $chatId = data_get($message, 'chat.id');
                $text = trim((string) data_get($message, 'text', ''));
                $messageId = data_get($message, 'message_id');

                if (! $chatId || $text === '') {
                    continue;
                }

                $this->line("[{$chatId}] {$text}");
                $parsed = $ops->parseMessage($text);

                if ($parsed['whoami']) {
                    $bot->sendMessage(
                        $chatId,
                        "Your Telegram chat id:\n{$chatId}\n\nAdd to .env:\nTELEGRAM_ALLOWED_CHAT_IDS={$chatId}",
                        is_numeric($messageId) ? (int) $messageId : null
                    );
                    continue;
                }

                if (! $bot->isAllowedChat($chatId)) {
                    $bot->sendMessage(
                        $chatId,
                        "⛔ Not authorized. Send whoami and set TELEGRAM_ALLOWED_CHAT_IDS.",
                        is_numeric($messageId) ? (int) $messageId : null
                    );
                    continue;
                }

                if ($parsed['help'] || $parsed['command'] === null) {
                    $bot->sendMessage($chatId, $ops->helpText(), is_numeric($messageId) ? (int) $messageId : null);
                    continue;
                }

                $command = $parsed['command'];
                $bot->sendMessage($chatId, "⏳ Running «{$command}»…", is_numeric($messageId) ? (int) $messageId : null);

                try {
                    $result = $ops->run($command);
                    $bot->sendMessage($chatId, $result, is_numeric($messageId) ? (int) $messageId : null);
                } catch (\Throwable $exception) {
                    Log::error('Telegram poll ops failed', ['error' => $exception->getMessage()]);
                    $bot->sendMessage($chatId, '❌ Failed: '.$exception->getMessage());
                }
            }
        } while (! $this->option('once'));

        return self::SUCCESS;
    }
}
