<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Team;

class President extends Model
{
    protected $fillable = [
        'name',
        'year'
    ];

    public function teams()
    {
        return $this->hasMany(Team::class);
    }
}
