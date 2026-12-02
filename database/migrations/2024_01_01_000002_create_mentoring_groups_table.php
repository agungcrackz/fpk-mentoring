<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mentoring_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('mentoring_programs')->cascadeOnDelete();
            $table->string('name');
            $table->foreignId('mentor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('join_code', 12)->unique();
            $table->string('schedule_info')->nullable();
            $table->timestamps();

            $table->index('mentor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mentoring_groups');
    }
};
