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
        Schema::create('attendance_user_profile', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('attendance_id');
            $table->unsignedInteger('user_profile_id');

            // New field
            $table->enum('permission', ['yes', 'no'])->default('no');

            $table->enum('status', ['present', 'absent', 'late'])->default('absent');
            $table->timestamps(); // created_at and updated_at

            $table->foreign('attendance_id', 'fk_attendance_user_attendance')
                ->references('id')
                ->on('attendances')
                ->onDelete('cascade');

            $table->foreign('user_profile_id', 'fk_attendance_user_user_profiles')
                ->references('id')
                ->on('user_profiles')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_user_profile', function (Blueprint $table) {
            $table->dropForeign('fk_attendance_user_attendance');
            $table->dropForeign('fk_attendance_user_user_profiles');
        });

        Schema::dropIfExists('attendance_user_profile');
    }
};