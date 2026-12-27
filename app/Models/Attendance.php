<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    public const STATUSES = ['present', 'late', 'excused', 'absent'];

    protected $table = 'attendances';

    protected $primaryKey = 'attendance_id';

    protected $fillable = [
        'event_id',
        'recorded_by',
        'student_no',
        'attendee_name',
        'time_in',
        'time_out',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'time_in' => 'datetime',
            'time_out' => 'datetime',
        ];
    }

    /** Attendance has no org_id of its own; it is inherited from the event. */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->isAdmin()
            ? $query
            : $query->whereHas('event', fn (Builder $event) => $event->visibleTo($user));
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(
            Event::class,
            'event_id',
            'event_id'
        );
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(
            OrgAccount::class,
            'recorded_by',
            'account_id'
        );
    }
}
