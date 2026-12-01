<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\EventCategory;
use App\Models\Application;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'event_category_id',
        'name',
        'location',
        'description_lv',
        'description_en',
        'image_path',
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
    public function getDescriptionAttribute()
    {
        return app()->getLocale() === 'en'
            ? $this->description_en
            : $this->description_lv;
    }
}
