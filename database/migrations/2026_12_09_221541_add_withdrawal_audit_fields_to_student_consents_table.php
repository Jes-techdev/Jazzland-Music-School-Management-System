<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_consents', function (Blueprint $table) {
            $table->foreignId('withdrawn_by_user_id')
                ->nullable()
                ->after('withdrawn_at')
                ->constrained('users')
                ->nullOnDelete();

            $table->string('withdrawal_method', 30)
                ->nullable()
                ->after('withdrawn_by_user_id');
        });
    }

    public function down(): void
    {
        Schema::table('student_consents', function (Blueprint $table) {
            $table->dropConstrainedForeignId('withdrawn_by_user_id');
            $table->dropColumn('withdrawal_method');
        });
    }
};
