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
        Schema::table('landing_settings', function (Blueprint $table) {
            $table->string('stats_1_value')->nullable();
            $table->string('stats_1_label')->nullable();
            $table->string('stats_2_value')->nullable();
            $table->string('stats_2_label')->nullable();
            $table->string('stats_3_value')->nullable();
            $table->string('stats_3_label')->nullable();
            $table->string('stats_4_value')->nullable(); // Extra slot
            $table->string('stats_4_label')->nullable(); // Extra slot
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landing_settings', function (Blueprint $table) {
            $table->dropColumn([
                'stats_1_value', 'stats_1_label',
                'stats_2_value', 'stats_2_label',
                'stats_3_value', 'stats_3_label',
                'stats_4_value', 'stats_4_label',
            ]);
        });
    }
};
