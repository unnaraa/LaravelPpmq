<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeSlide extends Model
{
    // Jika tabelmu adalah 'homes_slides', UNCOMMENT baris di bawah ini:
    // protected $table = 'homes_slides';

    protected $fillable = [
        'home_id','image_path','title','description','button_text','button_url','order'
    ];

    public function home()
{
    return $this->belongsTo(HomeLandingPage::class, 'home_id');
}
}
