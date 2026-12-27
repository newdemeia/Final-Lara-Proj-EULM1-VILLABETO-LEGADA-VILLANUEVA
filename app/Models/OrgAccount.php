<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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

    /** The account that attributes attendance to a signed-in user. */
    public static function forRecorder(User $user, int $orgId): self
    {
        return self::firstOrCreate(
            ['username' => $user->email.'#'.$orgId],
            [
                'org_id' => $orgId,
                // Never used to sign in; OrgTrack logins live in the users table.
                'password_hash' => Hash::make(Str::random(40)),
                'is_active' => true,
            ]
        );
    }

    public function getDisplayNameAttribute(): string
    {
        return preg_replace('/#\d+$/', '', $this->username);
    }
}
