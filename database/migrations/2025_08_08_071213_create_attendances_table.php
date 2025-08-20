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
        Schema::create('attendances', function (Blueprint $table) {
            $table->increments('id');
            // $table->string('permission', 50)->nullable();
            $table->dateTime('datetime')->nullable();
            // $table->unsignedBigInteger('attendance_status_id')->nullable();
            $table->enum('attendant_status', ['yes', 'no'])->default('no');
            $table->string('qr_key', 100)->unique();
            $table->unsignedInteger('academic_session_id')->nullable();
            $table->unsignedInteger('user_profile_id');
            $table->unsignedInteger('class_id');
            $table->unsignedInteger('group_name_id');
            $table->unsignedInteger('subject_id');
            $table->timestamps();

            // Foreign keys
            // $table->foreign('attendance_status_id', 'fk_attendances_status')
            //     ->references('id')
            //     ->on('attendances_status')
            //     ->onDelete('restrict')
            //     ->onUpdate('cascade');

            $table->foreign('academic_session_id', 'fk_attendances_academic_sessions')
                ->references('id')
                ->on('academic_sessions')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->foreign('user_profile_id', 'fk_attendances_user_profiles')
                ->references('id')
                ->on('user_profiles')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('class_id', 'fk_attendances_classes')
                ->references('id')
                ->on('classes')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->foreign('group_name_id', 'fk_attendances_group_name')
                ->references('id')
                ->on('group_name') // make sure table name matches your DB
                ->onDelete('restrict')
                ->onUpdate('cascade');

            
            $table->foreign('subject_id', 'fk_attendances_subjects')
                ->references('id')
                ->on('subjects')
                ->onDelete('restrict')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropForeign('fk_attendances_status');
            $table->dropForeign('fk_attendances_academic_sessions');
            // $table->dropForeign('fk_attendances_user_profiles');
            $table->dropForeign('fk_attendances_classes');
            $table->dropForeign('fk_attendances_group_names');
        });

        Schema::dropIfExists('attendances');
    }
};