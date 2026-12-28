<?php

namespace App\Models\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToOrganization
{
    /**
     * Administrators see every record; officers only their organization's.
     * A staff account with no organization sees nothing.
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->org_id === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where($this->qualifyColumn('org_id'), $user->org_id);
    }
}
