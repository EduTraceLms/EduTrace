<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportCardSubject extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_card_id',
        'subject_name',
        'subject_code',
        'total_marks',
        'obtained_marks',
        'percentage',
        'grade',
        'rank_in_subject',
        'remarks'
    ];

    protected $casts = [
        'total_marks' => 'decimal:2',
        'obtained_marks' => 'decimal:2',
        'percentage' => 'decimal:2',
    ];

    // Relationships
    public function reportCard(): BelongsTo
    {
        return $this->belongsTo(ReportCard::class);
    }

    // Accessors & Mutators
    public function getGradeAttribute($value)
    {
        if (!$value && $this->percentage) {
            return $this->calculateGrade($this->percentage);
        }
        return $value;
    }

    public function calculateGrade($percentage)
    {
        if ($percentage >= 90) return 'A+';
        if ($percentage >= 80) return 'A';
        if ($percentage >= 70) return 'B+';
        if ($percentage >= 60) return 'B';
        if ($percentage >= 50) return 'C+';
        if ($percentage >= 40) return 'C';
        if ($percentage >= 35) return 'D';
        return 'F';
    }

    public function getStatusColorAttribute()
    {
        return match(true) {
            $this->percentage >= 90 => 'success',
            $this->percentage >= 80 => 'primary',
            $this->percentage >= 70 => 'info',
            $this->percentage >= 60 => 'warning',
            $this->percentage >= 50 => 'secondary',
            default => 'danger'
        };
    }
}
