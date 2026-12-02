<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mentoring_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained('mentoring_groups')->cascadeOnDelete();
            $table->unsignedInteger('meeting_number');
            $table->string('title');
            $table->text('summary')->nullable();
            $table->string('documentation_photo')->nullable();
            $table->string('qr_secret', 64);
            $table->string('pin_code', 6);
            $table->unsignedInteger('late_after_minutes')->default(15);
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->unique(['group_id', 'meeting_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mentoring_sessions');
    }
};
