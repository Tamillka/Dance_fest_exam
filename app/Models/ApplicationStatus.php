<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Application;

class ApplicationStatus extends Model
{
    protected $fillable = ['name'];
    public function applications(){
        return $this->hasMany(Application::class, 'application_status_id');
    }
}
