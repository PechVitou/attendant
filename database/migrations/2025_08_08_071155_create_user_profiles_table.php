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
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('class_id')->nullable();
            $table->unsignedInteger('group_id')->nullable();
            $table->unsignedInteger('address_id')->nullable();
            $table->unsignedInteger('user_type_id')->nullable();
            $table->timestamps();

            // Define foreign key constraints
            $table->foreign('user_id', 'fk_user_profiles_users')->references('id')->on('users')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('class_id', 'fk_user_profiles_classes')->references('id')->on('classes')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('group_id', 'fk_user_profiles_group_name')->references('id')->on('group_name')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('address_id', 'fk_user_profiles_addresses')->references('id')->on('addresses')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('user_type_id', 'fk_user_profiles_user_types')->references('id')->on('user_types')->onDelete('restrict')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            // Drop foreign keys before dropping the table
            $table->dropForeign('fk_user_profiles_users');
            $table->dropForeign('fk_user_profiles_classes');
            $table->dropForeign('fk_user_profiles_groups');
            $table->dropForeign('fk_user_profiles_addresses');
            $table->dropForeign('fk_user_profiles_user_types');
        });
        Schema::dropIfExists('user_profiles');
    }
};