<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    // Add this line to allow these fields to be filled via the form
    protected $fillable = ['title', 'description', 'is_done', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
