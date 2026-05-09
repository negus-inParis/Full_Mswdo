<?php

namespace App\Console\Commands;

use App\Models\Senior;
use Illuminate\Console\Command;

/**
 * Purges deceased senior citizen records that have been in the trash
 * for more than 30 days. Designed to be run via scheduler or manually.
 *
 * Usage:
 *   php artisan senior:purge-deceased
 *
 * Schedule (in app/Console/Kernel.php or routes/console.php):
 *   $schedule->command('senior:purge-deceased')->daily();
 */
class PurgeDeceasedSeniors extends Command
{
    protected $signature = 'senior:purge-deceased';
    protected $description = 'Permanently delete senior records that have been deceased (trashed) for more than 30 days';

    public function handle(): int
    {
        $expired = Senior::expiredTrash()->get();

        if ($expired->isEmpty()) {
            $this->info('No expired trashed records found. Nothing to purge.');
            return self::SUCCESS;
        }

        $count = $expired->count();

        foreach ($expired as $record) {
            $this->line("  Purging: {$record->full_name} (trashed {$record->trashed_at->diffForHumans()})");
            $record->update(['is_deleted' => true, 'trashed_at' => null]);
        }

        $this->info("✓ Purged {$count} expired record(s).");
        return self::SUCCESS;
    }
}
