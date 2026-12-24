<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // The live database already has this column, so only add it when missing
        if (! Schema::hasColumn('clients', 'profile_photo_path')) {
            Schema::table('clients', function (Blueprint $table) {
                $table->string('profile_photo_path')->nullable()->after('name');
            });
        }
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn('profile_photo_path');
        });
    }
};
