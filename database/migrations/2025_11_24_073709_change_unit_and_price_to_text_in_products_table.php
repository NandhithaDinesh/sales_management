<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
     public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->text('unit')->change();
            $table->text('price')->change();
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('unit')->change();   // or whatever it was before
            $table->string('price')->change();  // or double if that was original
        });
    }
};
