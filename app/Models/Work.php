<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Work extends Model
{
    class Job extends Model
    {
        protected $fillable = [
            'company_id', 'title', 'type', 'salary_range', 'location', 'posted_at'
        ];

        public function company()
        {
            return $this->belongsTo(Company::class);
        }

        public function applications()
        {
            return $this->hasMany(Application::class);
        }
    }

}
