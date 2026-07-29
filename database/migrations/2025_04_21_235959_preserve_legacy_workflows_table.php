<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            Schema::hasTable('workflows')
            && ! Schema::hasColumn('workflows', 'model_class')
            && ! Schema::hasTable('legacy_workflows')
        ) {
            Schema::rename('workflows', 'legacy_workflows');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('legacy_workflows') && ! Schema::hasTable('workflows')) {
            Schema::rename('legacy_workflows', 'workflows');
        }
    }
};
