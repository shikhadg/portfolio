<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->nullable();
            $table->string('summary')->nullable();
            $table->text('description')->nullable();
            $table->json('tech')->nullable();          // e.g. ["Laravel","MySQL"]
            $table->string('year')->nullable();
            $table->string('icon')->nullable();
            $table->json('metrics')->nullable();        // e.g. ["20+ REST APIs"]
            $table->boolean('featured')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['featured', 'sort_order']);  // fast display ordering
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
