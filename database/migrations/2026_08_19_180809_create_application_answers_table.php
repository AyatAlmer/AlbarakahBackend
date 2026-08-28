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
        Schema::create('application_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_form_id')->constrained('application_forms')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('application_questions')->cascadeOnDelete();
            $table->text('answer')->nullable();
            $table->timestamps();
            $table->unique(['application_form_id', 'question_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_answers');
    }
};
