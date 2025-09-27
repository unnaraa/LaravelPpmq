<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
     public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            if (!Schema::hasColumn('users','website_url'))   $t->string('website_url')->nullable()->after('phone');
            if (!Schema::hasColumn('users','instagram_url')) $t->string('instagram_url')->nullable()->after('website_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::table('users', function (Blueprint $t) {
            if (Schema::hasColumn('users','website_url'))   $t->dropColumn('website_url');
            if (Schema::hasColumn('users','instagram_url')) $t->dropColumn('instagram_url');
        });
    }
};
