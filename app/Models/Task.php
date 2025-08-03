<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'priority',
        'due_date',
        'status',
        'assigned_to',
        'user_id',
        'task_created_by',
        'updated_by',
    ];

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Manager who created the task
    public function creator()
    {
        return $this->belongsTo(User::class, 'task_created_by');
    }

    // Task comments
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
