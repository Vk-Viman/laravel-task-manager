<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    // Add this line to allow these fields to be filled via the form
    protected $fillable = ['title', 'description', 'status', 'is_done', 'user_id'];

    protected $casts = [
        'is_done' => 'boolean',
    ];

    protected $appends = ['status_label'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusAttribute(): string
    {
        return $this->is_done ? 'done' : 'pending';
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->is_done ? 'Done' : 'Pending';
    }

    public function setStatusAttribute($value): void
    {
        $this->attributes['is_done'] = $value === 'done';
    }
}
