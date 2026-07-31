<?php

namespace App\Console\Commands;

use App\Services\EnrollmentDraftService;
use Illuminate\Console\Command;

class CleanExpiredDrafts extends Command
{
    protected $signature = 'enrollment:clean-drafts';
    protected $description = 'Expire and clean up stale enrollment drafts older than 24 hours.';

    public function handle(EnrollmentDraftService $draftService): int
    {
        $count = $draftService->expireStale();

        if ($count > 0) {
            $this->info("Expired {$count} stale enrollment draft(s).");
        } else {
            $this->info('No stale drafts found.');
        }

        return Command::SUCCESS;
    }
}
