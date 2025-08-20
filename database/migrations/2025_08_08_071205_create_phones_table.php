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
        Schema::create('phones', function (Blueprint $table) {
            $table->unsignedInteger('user_id');
            $table->string('phone_number', 20)->unique();
            $table->primary(['user_id', 'phone_number']);
            $table->timestamps();

            // Define foreign key constraint
            $table->foreign('user_id', 'fk_phones_users')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('phones', function (Blueprint $table) {
            $table->dropForeign('fk_phones_users');
        });
        Schema::dropIfExists('phones');
    }
};