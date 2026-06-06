<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Event;
use App\Models\ApplicationStatus;

class Application extends Model
{
    protected $fillable = [
        'user_id',
        'event_id',
        'application_status_id',
        'team_name',
        'participant_count',
        'comment',
        'registered_at'
    ];
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function event(){
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function status(){
        return $this->belongsTo(ApplicationStatus::class, 'application_status_id');
    }
}
