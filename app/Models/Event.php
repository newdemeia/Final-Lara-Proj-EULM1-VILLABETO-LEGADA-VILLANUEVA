```php
<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use BelongsToOrganization, HasFactory;

    public const STATUSES = ['scheduled', 'completed', 'cancelled'];

    protected $table = 'events';

    protected $primaryKey = 'event_id';

    protected $fillable = [
        'proposal_id',
        'org_id',
        'title',
        'venue',
        'start_at',
        'end_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
        ];
    }

    public static function createFromProposal(
        EventProposal $proposal,
        ?string $startTime = null,
        ?string $endTime = null
    ): self {
        $date = $proposal->proposed_date->format('Y-m-d');

        return self::create([
            'proposal_id' => $proposal->proposal_id,
            'org_id' => $proposal->org_id,
            'title' => $proposal->title,
            'venue' => $proposal->venue,
            'start_at' => $date . ' ' . ($startTime ?? '09:00'),
            'end_at' => $date . ' ' . ($endTime ?? '17:00'),
            'status' => 'scheduled',
        ]);
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(
            EventProposal::class,
            'proposal_id',
            'proposal_id'
        );
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(
            Organization::class,
            'org_id',
            'org_id'
        );
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(
            Attendance::class,
            'event_id',
            'event_id'
        );
    }
}
```