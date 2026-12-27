<?php

use App\Support\ProjectCatalog;
use Illuminate\Database\Migrations\Migration;

/**
 * Presents Lenz as my own product: new domain, new screenshots, full-width showcase, first in the list.
 * The data and the images travel with the repository, so a deploy is all it takes.
 */
return new class extends Migration
{
    private const CATALOG = 'content/projects/2026-12-lenz-showcase';

    public function up(): void
    {
        // Tests migrate a fresh database and seed their own projects; this content would get in their way.
        if (app()->runningUnitTests()) {
            return;
        }

        (new ProjectCatalog(database_path(self::CATALOG)))->publish();
    }

    public function down(): void
    {
        // The previous pictures and texts are not kept, so there is nothing safe to restore.
    }
};
