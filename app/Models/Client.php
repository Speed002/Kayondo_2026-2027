<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nin',
        'dob',
        'contact',
        'occupation',
        'residence',
        'stage_name',
        'date_of_agreement',
        'father_name',
        'father_contact',
        'mother_name',
        'mother_contact',
        'profile_photo_path'
    ];

    protected $appends = ['avatar_url'];

    public function getAvatarUrlAttribute()
    {
        if ($this->profile_photo_path) {
            return asset($this->profile_photo_path);
        }

        return "https://ui-avatars.com/api/?name=" . urlencode($this->name);
    }


    public function motor(){
        return $this->hasMany(Motor::class);
    }

    public function referee(){
        return $this->hasMany(Referee::class);
    }

    public function loan(){
        return $this->hasMany(Loan::class);
    }

    public function files(){
        return $this->hasMany(File::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // or 'user_id', depending on your database column
    }

}
