<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentConsent extends Model
{
    protected $fillable = [
        'student_id',
        'guardian_id',
        'consented_by_user_id',
        'recorded_by_user_id',
        'consent_type',
        'status',
        'consent_version',
        'decided_at',
        'withdrawn_at',
        'withdrawn_by_user_id',
        'withdrawal_method',
        'withdrawal_evidence_reference',
        'withdrawal_notes',
        'method',
        'evidence_reference',
        'notes',
        'consented_by_type',
    ];

    protected function casts(): array
    {
        return [
            'decided_at' => 'datetime',
            'withdrawn_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function guardian(): BelongsTo
    {
        return $this->belongsTo(Guardian::class);
    }

    public function consentedByUser(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'consented_by_user_id'
        );
    }

    public function recordedByUser(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'recorded_by_user_id'
        );
    }

    public function withdrawnByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'withdrawn_by_user_id');
    }
}