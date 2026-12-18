<?php

namespace App\Services\Telegram;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class TelegramBotService
{
    public function enabled(): bool
    {
        return (bool) config('telegram.enabled')
            && filled(config('telegram.bot_token'));
    }

    public function token(): string
    {
        return (string) config('telegram.bot_token');
    }

    public function apiUrl(string $method): string
    {
        return 'https://api.telegram.org/bot'.$this->token().'/'.$method;
    }

    public function isAllowedChat(int|string $chatId): bool
    {
        $allowed = config('telegram.allowed_chat_ids', []);

        if ($allowed === []) {
            return false;
        }

        $chatId = (string) $chatId;

        foreach ($allowed as $id) {
            if ((string) $id === $chatId) {
                return true;
            }
        }

        return false;
    }

    public function sendMessage(int|string $chatId, string $text, ?int $replyToMessageId = null): bool
    {
        if (! $this->enabled()) {
            return false;
        }

        $chunks = $this->chunkText($text);

        foreach ($chunks as $index => $chunk) {
            $payload = [
                'chat_id' => $chatId,
                'text' => $chunk,
                'disable_web_page_preview' => true,
            ];

            if ($index === 0 && $replyToMessageId) {
                $payload['reply_to_message_id'] = $replyToMessageId;
            }

            try {
                $response = Http::timeout(30)
                    ->asJson()
                    ->post($this->apiUrl('sendMessage'), $payload);

                if (! $response->successful()) {
                    Log::warning('Telegram sendMessage failed', [
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);

                    return false;
                }
            } catch (Throwable $exception) {
                Log::warning('Telegram sendMessage exception', [
                    'message' => $exception->getMessage(),
                ]);

                return false;
            }
        }

        return true;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getMe(): ?array
    {
        try {
            $response = Http::timeout(20)->get($this->apiUrl('getMe'));

            return $response->successful() ? $response->json('result') : null;
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getWebhookInfo(): ?array
    {
        try {
            $response = Http::timeout(20)->get($this->apiUrl('getWebhookInfo'));

            return $response->successful() ? $response->json('result') : null;
        } catch (Throwable) {
            return null;
        }
    }

    public function setWebhook(string $url, ?string $secret = null): array
    {
        $payload = [
            'url' => $url,
            'allowed_updates' => ['message'],
            'drop_pending_updates' => true,
        ];

        $secret = $secret ?? (string) config('telegram.webhook_secret');
        if ($secret !== '') {
            $payload['secret_token'] = $secret;
        }

        $response = Http::timeout(30)->asJson()->post($this->apiUrl('setWebhook'), $payload);

        return [
            'ok' => $response->successful() && ($response->json('ok') === true),
            'status' => $response->status(),
            'body' => $response->json() ?? $response->body(),
        ];
    }

    public function deleteWebhook(): array
    {
        $response = Http::timeout(30)->asJson()->post($this->apiUrl('deleteWebhook'), [
            'drop_pending_updates' => true,
        ]);

        return [
            'ok' => $response->successful() && ($response->json('ok') === true),
            'body' => $response->json() ?? $response->body(),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getUpdates(int $offset = 0, int $timeout = 25): array
    {
        $response = Http::timeout($timeout + 10)->get($this->apiUrl('getUpdates'), [
            'offset' => $offset,
            'timeout' => $timeout,
            'allowed_updates' => json_encode(['message']),
        ]);

        if (! $response->successful()) {
            return [];
        }

        return $response->json('result') ?? [];
    }

    /**
     * @return list<string>
     */
    private function chunkText(string $text): array
    {
        $limit = 3900;
        if (mb_strlen($text) <= $limit) {
            return [$text];
        }

        $chunks = [];
        while ($text !== '') {
            $chunks[] = mb_substr($text, 0, $limit);
            $text = mb_substr($text, $limit);
        }

        return $chunks;
    }
}
