<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Indexes for the lookups the app makes on every client page:
 * - motors / loans / referees are matched to each other by common_set_key
 * - clients are searched by name
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['motors', 'loans', 'referees'] as $table) {
            Schema::table($table, function (Blueprint $t) use ($table) {
                $t->unique('common_set_key', "{$table}_common_set_key_unique");
            });
        }

        Schema::table('clients', function (Blueprint $t) {
            $t->index('name', 'clients_name_index');
        });
    }

    public function down(): void
    {
        foreach (['motors', 'loans', 'referees'] as $table) {
            Schema::table($table, function (Blueprint $t) use ($table) {
                $t->dropUnique("{$table}_common_set_key_unique");
            });
        }

        Schema::table('clients', function (Blueprint $t) {
            $t->dropIndex('clients_name_index');
        });
    }
};
