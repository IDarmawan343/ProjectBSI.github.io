<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('advantages_title')->nullable()->after('hero_images');
            $table->text('advantages_message')->nullable()->after('advantages_title');
            $table->json('advantages_items')->nullable()->after('advantages_message');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['advantages_title', 'advantages_message', 'advantages_items']);
        });
    }
};
