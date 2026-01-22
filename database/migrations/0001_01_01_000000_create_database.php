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

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // roubo, furto etc
            $table->string('active', 1)->default('T');
            $table->timestamps();
        });

        Schema::create('cases', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', ['aberto', 'em_andamento', 'concluido'])->default('aberto');

            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');

            $table->string('active', 1)->default('T');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cases');
        Schema::dropIfExists('categories');
    }
};
