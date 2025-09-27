<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeLandingPage extends Model
{
    protected $fillable = ['title', 'description', 'logo_path'];

    public function slides()
    {
        return $this->hasMany(HomeSlide::class, 'home_id')->orderBy('order');
    }
}
