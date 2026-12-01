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
        Schema::table('municipalities', function (Blueprint $table) {
            $table->string('identifier', 64)->nullable()->unique();
            $table->string('name_en', 120)->nullable();
            $table->string('name_sr', 120)->nullable();
            $table->text('description')->nullable();
            $table->string('official_website')->nullable();
            $table->string('logo_path')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('municipalities', function (Blueprint $table) {
            $table->dropUnique(['identifier']);
            $table->dropColumn([
                'identifier',
                'name_en',
                'name_sr',
                'description',
                'official_website',
                'logo_path',
                'latitude',
                'longitude',
            ]);
        });
    }
};
