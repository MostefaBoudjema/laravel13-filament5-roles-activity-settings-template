<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // name = translatable JSON {"en": "", "fr": "", "ar": ""} (spatie/laravel-translatable)
        Schema::create('wilayas', function (Blueprint $table) {
            $table->id();
            $table->string('code', 4)->unique();
            $table->json('name');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('dairas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wilaya_id')->constrained()->cascadeOnDelete();
            $table->string('code', 10)->nullable()->index();
            $table->json('name');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('communes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daira_id')->constrained()->cascadeOnDelete();
            $table->string('code', 10)->nullable()->index();
            $table->json('name');
            $table->decimal('latitude', 11, 8)->nullable();
            $table->decimal('longitude', 12, 9)->nullable();
            $table->decimal('price', 10, 2)->default(0); // delivery price in DZD
            $table->unsignedSmallInteger('duration')->default(1); // delivery time in days
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('communes');
        Schema::dropIfExists('dairas');
        Schema::dropIfExists('wilayas');
    }
};
