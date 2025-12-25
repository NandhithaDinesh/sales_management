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
        Schema::table('users', function (Blueprint $table) {
            $table->string('mobile')->nullable();
            $table->string('image')->nullable();
            $table->text('address')->nullable();
            $table->string('pincode')->nullable();

            $table->unsignedBigInteger('country')->nullable();
            $table->unsignedBigInteger('state')->nullable();
            $table->unsignedBigInteger('city')->nullable();
            $table->unsignedBigInteger('role')->nullable();
            $table->foreign('role')->references('id')->on('roles')->onDelete('set null');
            $table->string('country_name')->nullable();
            $table->string('state_name')->nullable();
            $table->string('city_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role']);
            $table->dropColumn([
                'mobile',
                'image',
                'address',
                'pincode',
                'country',
                'state',
                'city',
                'country_name',
                'state_name',
                'city_name',
                'role'
            ]);
        });
    }
};
