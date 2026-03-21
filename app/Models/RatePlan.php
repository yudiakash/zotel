<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RatePlan extends Model
{
    use HasFactory;

    public function ratePlans()
    {
        return $this->belongsToMany(RatePlan::class);
    }

}
