<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrgAccount extends Model
{
    use HasFactory;

    protected $table = 'org_accounts';

    protected $primaryKey = 'account_id';

    protected $fillable = [
        'org_id',
        'username',
        'password_hash',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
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
}