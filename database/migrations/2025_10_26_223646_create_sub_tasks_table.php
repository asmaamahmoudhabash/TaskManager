<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sub_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('main_task_id')->constrained('main_tasks')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', ['toDo', 'inProgress', 'done'])->default('toDo');
            $table->timestamps();
        });
    }



    public function down(): void
    {
        Schema::dropIfExists('sub_tasks');
    }
};
