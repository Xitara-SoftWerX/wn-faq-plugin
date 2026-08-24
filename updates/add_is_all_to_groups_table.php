<?php

namespace Xitara\Faq\Updates;

use Winter\Storm\Database\Schema\Blueprint;
use Winter\Storm\Database\Updates\Migration;
use Winter\Storm\Support\Facades\Schema;

class AddIsAllToGroupsTable extends Migration
{
    private const TABLE = 'xitara_faq_groups';

    public function up(): void
    {
        if (!Schema::hasTable(self::TABLE) || Schema::hasColumn(self::TABLE, 'is_all')) {
            return;
        }

        Schema::table(self::TABLE, function (Blueprint $table): void {
            $table->boolean('is_all')->default(true);
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable(self::TABLE) || !Schema::hasColumn(self::TABLE, 'is_all')) {
            return;
        }

        Schema::table(self::TABLE, function (Blueprint $table): void {
            $table->dropColumn('is_all');
        });
    }
}
