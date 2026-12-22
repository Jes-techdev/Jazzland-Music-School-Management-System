<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programme_enrolments', function (Blueprint $table) {
            $table->foreignId('requested_by_user_id')
                ->nullable()
                ->after('student_id')
                ->constrained('users')
                ->nullOnDelete();

            $table->index(
                'requested_by_user_id',
                'programme_enrolments_requester_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::table('programme_enrolments', function (Blueprint $table) {
            $table->dropIndex('programme_enrolments_requester_idx');
            $table->dropConstrainedForeignId('requested_by_user_id');
        });
    }
};