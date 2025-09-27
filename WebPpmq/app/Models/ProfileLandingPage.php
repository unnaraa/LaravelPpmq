<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileLandingPage extends Model
{
    protected $fillable = [
        'heading','description','vision','mission','media_type','media_path'
    ];
}