<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    // Table name (optional if it follows plural convention)
    protected $table = 'teachers';

    // Fields allowed for mass assignment
    protected $fillable = [
        'name',
        'email',
        'phone',
        'department',
    ];
}
