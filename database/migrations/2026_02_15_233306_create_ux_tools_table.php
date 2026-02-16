<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ux_tools', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ux_stage_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title'); // User Persona, Wireframe...

            $table->longText('content')->nullable();

            $table->integer('order')->default(0);

            $table->timestamps();

            $table->index(['ux_stage_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ux_tools');
    }
};
