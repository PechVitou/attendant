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
        Schema::create('user_profile_subjects', function (Blueprint $table) {
            $table->unsignedInteger('user_profile_id');
            $table->unsignedInteger('subject_id');
            $table->primary(['user_profile_id', 'subject_id']);
            $table->timestamps();

            // Define foreign key constraints
            $table->foreign('user_profile_id', 'fk_user_profile_subjects_user_profiles')->references('id')->on('user_profiles')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('subject_id', 'fk_user_profile_subjects_subjects')->references('id')->on('subjects')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_profile_subjects', function (Blueprint $table) {
            $table->dropForeign('fk_user_profile_subjects_user_profiles');
            $table->dropForeign('fk_user_profile_subjects_subjects');
        });
        Schema::dropIfExists('user_profile_subjects');
    }
};