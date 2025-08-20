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
        Schema::create('addresses', function (Blueprint $table) {
            $table->increments('id');
            $table->string('street', 255)->nullable();
            $table->unsignedInteger('village_id')->nullable();
            $table->unsignedInteger('province_id')->nullable();
            $table->unsignedInteger('commune_id')->nullable();

            $table->foreign('village_id', 'fk_addresses_village')->references('id')->on('villages')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('province_id', 'fk_addresses_province')->references('id')->on('provinces')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('commune_id', 'fk_addresses_commune')->references('id')->on('communes')->onDelete('restrict')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            $table->dropForeign('fk_addresses_village');
            $table->dropForeign('fk_addresses_province');
            $table->dropForeign('fk_addresses_commune');
        });
        Schema::dropIfExists('addresses');
    }
};
