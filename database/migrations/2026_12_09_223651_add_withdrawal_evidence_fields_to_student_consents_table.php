<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_consents', function (Blueprint $table) {
            $table->string('withdrawal_evidence_reference')
                ->nullable()
                ->after('withdrawal_method');

            $table->text('withdrawal_notes')
                ->nullable()
                ->after('withdrawal_evidence_reference');
        });
    }

    public function down(): void
    {
        Schema::table('student_consents', function (Blueprint $table) {
            $table->dropColumn([
                'withdrawal_evidence_reference',
                'withdrawal_notes',
            ]);
        });
    }
};
