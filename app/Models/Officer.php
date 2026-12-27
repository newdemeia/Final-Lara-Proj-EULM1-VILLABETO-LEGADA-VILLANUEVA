<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Officer extends Model
{
    protected $primaryKey = 'officer_id';

    protected $fillable = ['org_id', 'full_name', 'position', 'contact_no'];
}
