<?php

namespace App\Console\Commands;

use App\Services\AssessmentLotSnapService;
use Illuminate\Console\Command;

class SnapAssessmentLotsCommand extends Command
{
    protected $signature = 'smartassessment:lot-snap
                            {--generate : Rebuild lot-centroid overrides from NDCDB}
                            {--revert : Disable overrides and show original GeoServer coordinates}
                            {--enable : Turn overrides back on}';

    protected $description = 'Snap Smart Assessment GIS taksiran/status points onto NDCDB lots (one point per lot). Reversible on prod.';

    public function handle(AssessmentLotSnapService $service): int
    {
        if ($this->option('revert')) {
            $service->revert();
            $this->warn('Lot snap disabled. GIS will use original Penilaian coordinates.');
            $this->line('Re-enable later with: php artisan smartassessment:lot-snap --enable');

            return self::SUCCESS;
        }

        if ($this->option('enable')) {
            $service->enable();
            $this->info('Lot snap enabled.');

            return self::SUCCESS;
        }

        if (! $this->option('generate')) {
            $payload = $service->payload();
            $this->line('Enabled: '.($service->isEnabled() ? 'yes' : 'NO'));
            $this->line('Points: '.count($payload['points'] ?? []));
            $this->line('Lots: '.count($payload['lots'] ?? []));
            $this->line('Data file: '.$service->committedPath());
            $this->line('Generate: php artisan smartassessment:lot-snap --generate');
            $this->line('Revert:   php artisan smartassessment:lot-snap --revert');

            return self::SUCCESS;
        }

        $this->info('Fetching Penilaian + NDCDB lots. This can take a few minutes...');
        $result = $service->generate();
        $this->info(sprintf(
            'Saved %d akaun on %d lots (%d coordinates moved).',
            $result['points'],
            $result['lots'],
            $result['moved']
        ));
        $this->line('File: '.$result['path']);
        $this->line('On prod after pull: php artisan view:clear && php artisan route:clear');
        $this->line('To undo on prod: php artisan smartassessment:lot-snap --revert');

        return self::SUCCESS;
    }
}
