<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSocialLinks extends Model
{
    protected $fillable = [
        'user_id',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'linkedin_url',
        'x_com_url',
        'github_url',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
