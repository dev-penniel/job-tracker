<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name', 'industry', 'website', 'email', 'phone', 'location'
    ];

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }
}
