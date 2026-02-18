<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    class Application extends Model
    {
        protected $fillable = [
            'job_id', 'status', 'applied_at', 'response_date', 'feedback'
        ];

        public function job()
        {
            return $this->belongsTo(Job::class);
        }

        public function interviews()
        {
            return $this->hasMany(Interview::class);
        }

        public function notes()
        {
            return $this->hasMany(Note::class);
        }

        public function documents()
        {
            return $this->hasMany(Document::class);
        }
    }

}
