<?php

namespace App\Services\Telegram;

use Illuminate\Support\Facades\Cache;
use Symfony\Component\Process\Process;
use Throwable;

class TelegramOpsService
{
    public function __construct(
        protected TelegramBotService $bot
    ) {
    }

    /**
     * @return array{command: string|null, help: bool, whoami: bool}
     */
    public function parseMessage(string $text): array
    {
        $raw = trim($text);
        $normalized = mb_strtolower($raw);
        $normalized = preg_replace('/@\w+/', '', $normalized) ?? $normalized;
        $normalized = trim($normalized);
        $normalized = ltrim($normalized, '/');

        if ($normalized === '' || in_array($normalized, ['help', 'start', '?'], true)) {
            return ['command' => null, 'help' => true, 'whoami' => false];
        }

        if (in_array($normalized, ['whoami', 'id', 'chatid', 'chat_id'], true)) {
            return ['command' => null, 'help' => false, 'whoami' => true];
        }

        $aliases = [
            'deploy' => 'deploy',
            'deploy it' => 'deploy',
            'deploy now' => 'deploy',
            'ship' => 'deploy',
            'update' => 'deploy',
            'pull' => 'pull',
            'git pull' => 'pull',
            'build' => 'build',
            'npm build' => 'build',
            'npm run build' => 'build',
            'clear' => 'clear',
            'optimize' => 'clear',
            'optimize:clear' => 'clear',
            'cache clear' => 'clear',
            'warm' => 'warm',
            'warm cache' => 'warm',
            'warm-cache' => 'warm',
            'status' => 'status',
            'git status' => 'status',
            'info' => 'status',
        ];

        if (isset($aliases[$normalized])) {
            return ['command' => $aliases[$normalized], 'help' => false, 'whoami' => false];
        }

        // Free-text: "please deploy it" / "run warm cache"
        if (preg_match('/\bdeploy\b/', $normalized)) {
            return ['command' => 'deploy', 'help' => false, 'whoami' => false];
        }
        if (preg_match('/\bwarm([- ]?cache)?\b/', $normalized)) {
            return ['command' => 'warm', 'help' => false, 'whoami' => false];
        }

        return ['command' => null, 'help' => true, 'whoami' => false];
    }

    public function helpText(): string
    {
        $branch = config('telegram.deploy_branch', 'main');
        $remote = config('telegram.deploy_remote', 'origin');

        return implode("\n", [
            '🤖 MDBG Ops Bot',
            '',
            'Commands (reply with any of these):',
            '• deploy — git pull '.$remote.' '.$branch.' + npm run build + php artisan optimize:clear',
            '• pull — git pull '.$remote.' '.$branch,
            '• build — npm run build',
            '• clear — php artisan optimize:clear',
            '• warm — run scripts/warm-cache.sh (one-shot)',
            '• status — branch / last commit / dirty files',
            '• whoami — show your chat id (for .env allowlist)',
            '• help — this message',
        ]);
    }

    public function run(string $command): string
    {
        $lock = Cache::lock('telegram-ops-run', 900);

        if (! $lock->get()) {
            return "⚠️ Another ops command is still running. Try again in a minute.";
        }

        try {
            return match ($command) {
                'deploy' => $this->deploy(),
                'pull' => $this->pullOnly(),
                'build' => $this->buildOnly(),
                'clear' => $this->clearOnly(),
                'warm' => $this->warmCache(),
                'status' => $this->status(),
                default => "Unknown command: {$command}\n\n".$this->helpText(),
            };
        } finally {
            optional($lock)->release();
        }
    }

    private function deploy(): string
    {
        $remote = (string) config('telegram.deploy_remote', 'origin');
        $branch = (string) config('telegram.deploy_branch', 'main');

        $steps = [
            ['git', 'fetch', $remote, $branch],
            ['git', 'pull', $remote, $branch],
            ['npm', 'run', 'build'],
            ['php', 'artisan', 'optimize:clear'],
            ['php', 'artisan', 'smartassessment:lot-snap', '--enable'],
        ];

        return $this->runSteps('🚀 Deploy', $steps);
    }

    private function pullOnly(): string
    {
        $remote = (string) config('telegram.deploy_remote', 'origin');
        $branch = (string) config('telegram.deploy_branch', 'main');

        return $this->runSteps('📥 Git pull', [
            ['git', 'pull', $remote, $branch],
        ]);
    }

    private function buildOnly(): string
    {
        return $this->runSteps('📦 npm build', [
            ['npm', 'run', 'build'],
        ]);
    }

    private function clearOnly(): string
    {
        return $this->runSteps('🧹 Optimize clear', [
            ['php', 'artisan', 'optimize:clear'],
        ]);
    }

    private function warmCache(): string
    {
        $script = (string) config('telegram.warm_cache_script');
        if ($script === '') {
            $script = base_path('scripts/warm-cache.sh');
        }

        if (! is_file($script)) {
            return "❌ Warm-cache script not found:\n{$script}";
        }

        return $this->runSteps('🔥 Warm cache', [
            ['bash', $script],
        ]);
    }

    private function status(): string
    {
        $lines = ['📊 Status'];

        $checks = [
            ['git', 'rev-parse', '--abbrev-ref', 'HEAD'],
            ['git', 'log', '-1', '--pretty=format:%h %s (%cr)'],
            ['git', 'status', '--porcelain'],
        ];

        foreach ($checks as $cmd) {
            $result = $this->runProcess($cmd);
            $label = implode(' ', $cmd);
            $body = trim($result['output']) !== '' ? trim($result['output']) : '(clean / empty)';
            $lines[] = '';
            $lines[] = '› '.$label;
            $lines[] = $result['ok'] ? $body : ('ERROR: '.$body);
        }

        return implode("\n", $lines);
    }

    /**
     * @param  list<list<string>>  $steps
     */
    private function runSteps(string $title, array $steps): string
    {
        $lines = [$title, 'dir: '.base_path(), ''];
        $allOk = true;

        foreach ($steps as $cmd) {
            $label = implode(' ', $cmd);
            $lines[] = '› '.$label;
            $result = $this->runProcess($cmd);
            $allOk = $allOk && $result['ok'];
            $output = trim($result['output']);
            if ($output !== '') {
                $lines[] = $this->truncate($output, 1200);
            }
            $lines[] = $result['ok']
                ? '✅ exit '.$result['exit_code'].' ('.$result['seconds'].'s)'
                : '❌ exit '.$result['exit_code'].' ('.$result['seconds'].'s)';
            $lines[] = '';

            if (! $result['ok']) {
                break;
            }
        }

        $lines[] = $allOk ? '🎉 Done' : '⛔ Stopped on failure';

        return implode("\n", $lines);
    }

    /**
     * @param  list<string>  $command
     * @return array{ok: bool, exit_code: int, output: string, seconds: float}
     */
    private function runProcess(array $command): array
    {
        $timeout = (int) config('telegram.command_timeout', 600);
        $started = microtime(true);

        try {
            $process = new Process($command, base_path(), null, null, $timeout);
            $process->run();

            $output = trim($process->getOutput()."\n".$process->getErrorOutput());

            return [
                'ok' => $process->isSuccessful(),
                'exit_code' => $process->getExitCode() ?? 1,
                'output' => $output,
                'seconds' => round(microtime(true) - $started, 1),
            ];
        } catch (Throwable $exception) {
            return [
                'ok' => false,
                'exit_code' => 1,
                'output' => $exception->getMessage(),
                'seconds' => round(microtime(true) - $started, 1),
            ];
        }
    }

    private function truncate(string $text, int $max): string
    {
        if (mb_strlen($text) <= $max) {
            return $text;
        }

        return mb_substr($text, 0, $max)."\n… (truncated)";
    }
}
