<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\EventCategory;
use App\Models\Application;

class Event extends Model
{
    protected $fillable = [
        'event_category_id',
        'name',
        'location',
        'description',
        'image_url',
        'event_date',
        'is_registration_open',
    ];

    protected function casts(): array{
        return [
            'event_date' => 'datetime',
            'is_registration_open' => 'boolean',
        ];
    }
    public function category(){
        return $this->belongsTo(EventCategory::class, 'event_category_id');
    }
    public function applications(){
        return $this->hasMany(Application::class, 'event_id');
    }
}
