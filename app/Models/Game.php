<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Goal;
use App\Models\Team;

class Game extends Model
{
    protected $fillable = [
        'date',
        'local_goals',
        'away_goals'
    ];

    public function goals()
    {
        return $this->hasMany(Goal::class);
    }

    public function teams()
    {
        return $this->belongsToMany(Team::class, 'team_game');
    }
}
