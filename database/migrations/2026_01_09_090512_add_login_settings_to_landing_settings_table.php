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
            $table->string('login_title')->nullable()->after('footer_description');
            $table->text('login_description')->nullable()->after('login_title');
            $table->string('login_hero_image_url')->nullable()->after('login_description');
            $table->string('login_hero_title')->nullable()->after('login_hero_image_url');
            $table->text('login_hero_description')->nullable()->after('login_hero_title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landing_settings', function (Blueprint $table) {
            $table->dropColumn([
                'login_title', 
                'login_description',
                'login_hero_image_url',
                'login_hero_title',
                'login_hero_description'
            ]);
        });
    }
};
