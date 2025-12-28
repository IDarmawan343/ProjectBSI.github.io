<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (!Schema::hasColumn('settings', 'profile_title')) {
                $table->string('profile_title')->nullable();
            }
            if (!Schema::hasColumn('settings', 'profile_badge')) {
                $table->string('profile_badge')->nullable();
            }
            if (!Schema::hasColumn('settings', 'profile_image')) {
                $table->string('profile_image')->nullable();
            }
            if (!Schema::hasColumn('settings', 'profile_desc_short')) {
                $table->text('profile_desc_short')->nullable();
            }
            if (!Schema::hasColumn('settings', 'profile_desc_full')) {
                $table->text('profile_desc_full')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (Schema::hasColumn('settings', 'profile_desc_full')) $table->dropColumn('profile_desc_full');
            if (Schema::hasColumn('settings', 'profile_desc_short')) $table->dropColumn('profile_desc_short');
            if (Schema::hasColumn('settings', 'profile_image')) $table->dropColumn('profile_image');
            if (Schema::hasColumn('settings', 'profile_badge')) $table->dropColumn('profile_badge');
            if (Schema::hasColumn('settings', 'profile_title')) $table->dropColumn('profile_title');
        });
    }
};
