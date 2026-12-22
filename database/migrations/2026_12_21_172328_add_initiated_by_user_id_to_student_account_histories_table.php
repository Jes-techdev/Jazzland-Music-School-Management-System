
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_account_histories', function (Blueprint $table) {
            $table->foreignId('initiated_by_user_id')
                ->nullable()
                ->after('performed_by_user_id')
                ->constrained('users')
                ->nullOnDelete();

            $table->index(
                ['initiated_by_user_id', 'created_at'],
                'sah_initiator_created_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::table('student_account_histories', function (Blueprint $table) {
            $table->dropIndex('sah_initiator_created_idx');
            $table->dropConstrainedForeignId('initiated_by_user_id');
        });
    }
};
