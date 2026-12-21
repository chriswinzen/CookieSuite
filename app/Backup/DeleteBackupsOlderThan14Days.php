<?php

namespace App\Backup;

use Spatie\Backup\BackupDestination\BackupCollection;
use Spatie\Backup\Tasks\Cleanup\CleanupStrategy;

class DeleteBackupsOlderThan14Days extends CleanupStrategy
{
    public function deleteOldBackups(BackupCollection $backups): void
    {
        $backups
            ->reject(fn ($backup) => $backup->date()->gt(now()->subDays(14)))
            ->each(fn ($backup) => $backup->delete());
    }
}
