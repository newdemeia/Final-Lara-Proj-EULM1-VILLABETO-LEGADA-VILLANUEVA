<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LcoAdmin extends Model
{
    use HasFactory;

    protected $table = 'lco_admins';

    protected $primaryKey = 'admin_id';

    protected $fillable = [
        'full_name',
        'username',
        'password_hash',
    ];

    protected $hidden = [
        'password_hash',
    ];

    public function organizations(): HasMany
    {
        return $this->hasMany(
            Organization::class,
            'admin_id',
            'admin_id'
        );
    }

    public function reviewedProposals(): HasMany
    {
        return $this->hasMany(
            EventProposal::class,
            'reviewed_by',
            'admin_id'
        );
    }
}
