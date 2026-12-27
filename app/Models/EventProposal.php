<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EventProposal extends Model
{
    use BelongsToOrganization, HasFactory;

    public const PENDING = 'pending';
    public const APPROVED = 'approved';
    public const REJECTED = 'rejected';

    public const STATUSES = [
        self::PENDING,
        self::APPROVED,
        self::REJECTED,
    ];

    protected $table = 'event_proposals';

    protected $primaryKey = 'proposal_id';

    protected $fillable = [
        'org_id',
        'reviewed_by',
        'title',
        'venue',
        'proposed_date',
        'status',
        'remarks',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'proposed_date' => 'date',
            'reviewed_at' => 'datetime',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(
            Organization::class,
            'org_id',
            'org_id'
        );
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            LcoAdmin::class,
            'reviewed_by',
            'admin_id'
        );
    }

    public function event(): HasOne
    {
        return $this->hasOne(
            Event::class,
            'proposal_id',
            'proposal_id'
        );
    }
}
