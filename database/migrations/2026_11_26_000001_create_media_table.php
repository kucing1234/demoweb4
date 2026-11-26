<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type', 20);
            $table->string('genre', 100);
            $table->unsignedSmallInteger('year');
            $table->decimal('rating', 3, 1)->default(0);
            $table->unsignedSmallInteger('episodes')->nullable();
            $table->string('studio')->nullable();
            $table->unsignedInteger('chapters')->nullable();
            $table->string('author')->nullable();
            $table->string('country', 100)->nullable();
            $table->timestamps();

            $table->index(['title', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
