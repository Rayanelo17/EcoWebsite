<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id('reference');
            $table->string('description');
            $table->double('prixFournisseur');
            $table->integer('Qtedispo');
            $table->string('photo');
            $table->integer('fournisseur')
            ->foreign()
            ->reference('rs')
            ->on('fournisseurs');
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('articles');
    }
};
