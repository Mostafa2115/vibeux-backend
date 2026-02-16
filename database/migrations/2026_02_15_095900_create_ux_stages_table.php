<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ux_stages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained()
                ->cascadeOnDelete();

            // المراحل الخمسة الأساسية فقط
            $table->enum('name', [
                'empathize',
                'define',
                'ideate',
                'prototype',
                'test'
            ]);

            // ترتيب المرحلة داخل المشروع
            $table->integer('order')->default(0);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // تحسين الأداء
            $table->index(['project_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ux_stages');
    }
};
