<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programme_matches', function (Blueprint $table) {
            $table->unsignedSmallInteger('home_score')->nullable()->after('home_logo');
            $table->unsignedSmallInteger('away_score')->nullable()->after('away_logo');
        });
    }

    public function down(): void
    {
        Schema::table('programme_matches', function (Blueprint $table) {
            $table->dropColumn(['home_score', 'away_score']);
        });
    }
};
