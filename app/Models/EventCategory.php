<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Event;

class EventCategory extends Model
{
    protected $fillable = [
        'name_lv',
        'name_en',
    ];

    public function getNameAttribute()
    {
        return app()->getLocale() === 'en'
            ? $this->name_en
            : $this->name_lv;
    }
    public function events(){
        return $this->hasMany(Event::class, 'event_category_id');
    }
}
