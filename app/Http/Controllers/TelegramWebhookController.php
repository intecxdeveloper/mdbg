<?php

namespace App\Http\Controllers;

use App\Services\Telegram\TelegramBotService;
use App\Services\Telegram\TelegramOpsService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class TelegramWebhookController extends Controller
{
    public function __invoke(
        Request $request,
        TelegramBotService $bot,
        TelegramOpsService $ops
    ): Response {
        if (! $bot->enabled()) {
            return response('disabled', 503);
        }

        $secret = (string) config('telegram.webhook_secret');
        if ($secret !== '') {
            $header = (string) $request->header('X-Telegram-Bot-Api-Secret-Token', '');
            if (! hash_equals($secret, $header)) {
                return response('unauthorized', 401);
            }
        }

        $message = $request->input('message');
        if (! is_array($message)) {
            return response('ok');
        }

        $chatId = data_get($message, 'chat.id');
        $text = trim((string) data_get($message, 'text', ''));
        $messageId = data_get($message, 'message_id');

        if (! $chatId || $text === '') {
            return response('ok');
        }

        $parsed = $ops->parseMessage($text);

        if ($parsed['whoami']) {
            $bot->sendMessage(
                $chatId,
                "Your Telegram chat id:\n{$chatId}\n\nAdd to .env:\nTELEGRAM_ALLOWED_CHAT_IDS={$chatId}",
                is_numeric($messageId) ? (int) $messageId : null
            );

            return response('ok');
        }

        if ($parsed['help'] && $parsed['command'] === null) {
            if (! $bot->isAllowedChat($chatId)) {
                $bot->sendMessage(
                    $chatId,
                    "Unauthorized chat.\nSend whoami to get your chat id, then add it to TELEGRAM_ALLOWED_CHAT_IDS.",
                    is_numeric($messageId) ? (int) $messageId : null
                );

                return response('ok');
            }

            $bot->sendMessage($chatId, $ops->helpText(), is_numeric($messageId) ? (int) $messageId : null);

            return response('ok');
        }

        if (! $bot->isAllowedChat($chatId)) {
            $bot->sendMessage(
                $chatId,
                "⛔ Not authorized.\nSend whoami → copy chat id → set TELEGRAM_ALLOWED_CHAT_IDS in .env",
                is_numeric($messageId) ? (int) $messageId : null
            );

            return response('ok');
        }

        $command = $parsed['command'];
        if ($command === null) {
            $bot->sendMessage($chatId, $ops->helpText(), is_numeric($messageId) ? (int) $messageId : null);

            return response('ok');
        }

        $bot->sendMessage(
            $chatId,
            "⏳ Running «{$command}»…",
            is_numeric($messageId) ? (int) $messageId : null
        );

        $replyTo = is_numeric($messageId) ? (int) $messageId : null;

        dispatch(function () use ($bot, $ops, $chatId, $command, $replyTo) {
            try {
                $result = $ops->run($command);
                $bot->sendMessage($chatId, $result, $replyTo);
            } catch (\Throwable $exception) {
                Log::error('Telegram ops failed', [
                    'command' => $command,
                    'error' => $exception->getMessage(),
                ]);
                $bot->sendMessage($chatId, '❌ Failed: '.$exception->getMessage(), $replyTo);
            }
        })->afterResponse();

        return response('ok');
    }
}
