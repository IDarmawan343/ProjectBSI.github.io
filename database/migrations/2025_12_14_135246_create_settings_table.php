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
    Schema::create('settings', function (Blueprint $table) {
        $table->id();

        // Identitas Bank
        $table->string('bank_name');
        $table->string('tagline')->nullable();

        // Kontak & Informasi
        $table->text('address')->nullable();
        $table->string('phone')->nullable();
        $table->string('email')->nullable();

        // Media & Branding
        $table->string('logo')->nullable();

        // Footer / Legal
        $table->string('copyright')->nullable();

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
