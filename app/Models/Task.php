<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
        'deadline',
        'priority',
        'user_id',
        'attachment'
    ];

    public function courses()
{
    return $this->belongsToMany(Course::class);
}

    
}
