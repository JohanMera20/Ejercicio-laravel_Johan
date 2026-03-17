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
    Schema::create('teams', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('city');
        $table->string('stadium');
        $table->integer('capacity');
        $table->integer('year_of_foundation');

        $table->unsignedBigInteger('president_id');

        $table->foreign('president_id')
            ->references('id')
            ->on('presidents')
            ->onDelete('cascade');

        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('teams');
}
};
