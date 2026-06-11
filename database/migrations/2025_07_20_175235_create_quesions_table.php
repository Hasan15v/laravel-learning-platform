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
        Schema::create('quesions', function (Blueprint $table) {
            $table->id()->unsigned();
            $table->string('title',500);
            $table->string('answers',500);
            $table->string('right_answers',200);
            $table->integer('score');
            $table->bigInteger('quizz_id')->unsigned();
            $table->foreign('quizz_id')->references('id')->on('quizzs')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quesions');
    }
};
