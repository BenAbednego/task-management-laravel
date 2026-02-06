<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id(); // id_tugas
            $table->string('title'); // nama tugas
            $table->foreignId('assigned_to')->constrained('users')->cascadeOnDelete(); // dev
            $table->foreignId('assigned_by')->constrained('users')->cascadeOnDelete(); // pm
            $table->date('deadline');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('tasks');
    }
};

