<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_role_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_role_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('weight')->default(1);
            $table->unsignedTinyInteger('required_level')->default(3);
            $table->timestamps();

            $table->unique(['project_role_id', 'skill_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_role_skills');
    }
};
