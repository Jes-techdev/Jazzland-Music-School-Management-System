<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instructor_account_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('instructor_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('performed_by_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('action', 50);
            $table->string('previous_status', 30)->nullable();
            $table->string('new_status', 30);
            $table->text('reason')->nullable();

            $table->timestamps();

            $table->index(['instructor_id', 'created_at'], 'iach_instructor_created_idx');

            $table->index(['performed_by_user_id', 'created_at'], 'iach_performer_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructor_account_histories');
    }
};
