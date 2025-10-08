<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory;

    protected $fillable = [
        'description',
        'due_date',
        'done',
    ];

    protected $casts = [
        'due_date' => 'date',
        'done' => 'boolean',
    ];

    public function getDueDateFormattedAttribute()
    {
        return Carbon::parse($this->due_date)->format('d-m-Y');
    }
}
