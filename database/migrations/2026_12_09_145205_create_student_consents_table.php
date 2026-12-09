<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_consents', function (Blueprint $table) {
            $table->id();

            // The student whose information or activity is covered.
            $table->foreignId('student_id')
                ->constrained()
                ->cascadeOnDelete();

            // The guardian giving consent, where applicable.
            $table->foreignId('guardian_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // The user who actually gave consent, where applicable.
            // This may be a parent or an adult student.
            $table->foreignId('consented_by_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // The manager or staff member who recorded the decision.
            $table->foreignId('recorded_by_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Examples: student_account, photo_video, media_publication.
            $table->string('consent_type', 80);

            // Allowed values will be: granted or declined.
            $table->string('status', 20);

            // Identifies the version of the consent wording accepted.
            $table->string('consent_version', 30);

            // When the decision was made.
            $table->timestamp('decided_at');

            // When permission was withdrawn, if applicable.
            $table->timestamp('withdrawn_at')->nullable();

            // Examples: parent_portal, student_portal, paper_form, in_person.
            $table->string('method', 30);

            // Optional reference to a signed form or other evidence.
            $table->string('evidence_reference')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['student_id', 'consent_type']);
            $table->index(['guardian_id', 'consent_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_consents');
    }
};