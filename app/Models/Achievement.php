<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Achievement extends Model
{
    protected $fillable = [
        'student_id',
        'lecturer_id',
        'activity_type',
        'activity_name',
        'result',
        'level',
        'category',
        'organizer_type',
        'organizer_name',
        'implementation_mode',
        'start_date',
        'end_date',
        'info_link',
        'description',
        'details',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'details' => 'array',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(AchievementDocument::class);
    }
}
