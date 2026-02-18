<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    class Note extends Model
    {
        protected $fillable = ['application_id', 'content'];

        public function application()
        {
            return $this->belongsTo(Application::class);
        }
    }

}
