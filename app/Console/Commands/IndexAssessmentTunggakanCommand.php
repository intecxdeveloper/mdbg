<?php

namespace App\Console\Commands;

use App\Services\SmartAssessmentService;
use Illuminate\Console\Command;

class IndexAssessmentTunggakanCommand extends Command
{
    protected $signature = 'smartassessment:index-tunggakan
                            {--limit=400 : Akaun to index per run}
                            {--all : Keep indexing until every GIS akaun is cached}
                            {--force : Re-fetch akaun already in the index}
                            {--status : Print index path and counts only}';

    protected $description = 'Persist ePBT Jumlah Tunggakan (RM) to storage/app/smartassessment/tunggakan-index.json (survives cache:clear)';

    public function handle(SmartAssessmentService $service): int
    {
        if ($this->option('status')) {
            return $this->printStats($service);
        }

        $limit = max(20, (int) $this->option('limit'));
        $force = (bool) $this->option('force');

        do {
            $result = $service->indexTunggakanChunk($limit, $force);
            $this->line('Index file: '.$result['path']);

            if (($result['gis'] ?? 0) === 0) {
                $this->error('GIS list from ePBT is empty. Indexer cannot classify Jumlah Tunggakan. Check EPBT_URL / network from this server, then retry.');

                return self::FAILURE;
            }

            $this->info(sprintf(
                'Tunggakan index: %d / %d GIS akaun (remaining %d)',
                $result['indexed'],
                $result['total'],
                max(0, (int) $result['remaining'])
            ));

            if ($result['remaining'] === 0) {
                $this->printStats($service);

                return self::SUCCESS;
            }
        } while ($this->option('all'));

        $this->warn('Index is incomplete. Run: php artisan smartassessment:index-tunggakan --all');

        return self::SUCCESS;
    }

    private function printStats(SmartAssessmentService $service): int
    {
        $stats = $service->tunggakanIndexStats();
        $this->line('Index file: '.$stats['path']);
        $this->line('Exists: '.(($stats['exists'] ?? false) ? 'yes' : 'NO — GIS will fall back to Status Bayaran'));
        $this->line(sprintf(
            'Indexed: %d / %d   Jumlah Tunggakan > 1: %d',
            $stats['indexed'],
            $stats['total'],
            $stats['tunggakan_gt1']
        ));

        if (($stats['indexed'] ?? 0) === 0 || ! ($stats['exists'] ?? false)) {
            $this->error('Tertunggak cannot use jumlah until this file is filled. Run: php artisan smartassessment:index-tunggakan --all');

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
