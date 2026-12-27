<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    use HasFactory;

    protected $table = 'organizations';

    protected $primaryKey = 'org_id';

    protected $fillable = [
        'admin_id',
        'org_name',
        'description',
        'status',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(
            LcoAdmin::class,
            'admin_id',
            'admin_id'
        );
    }

    public function eventProposals(): HasMany
    {
        return $this->hasMany(
            EventProposal::class,
            'org_id',
            'org_id'
        );
    }

    public function officers(): HasMany
    {
        return $this->hasMany(
            Officer::class,
            'org_id',
            'org_id'
        );
    }

    public function orgAccounts(): HasMany
    {
        return $this->hasMany(
            OrgAccount::class,
            'org_id',
            'org_id'
        );
    }

    public function events(): HasMany
    {
        return $this->hasMany(
            Event::class,
            'org_id',
            'org_id'
        );
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class, 'org_id', 'org_id');
    }

    /** Sign-in accounts assigned to this organization. */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'org_id', 'org_id');
    }
}
