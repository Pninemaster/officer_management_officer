<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Officer extends Model
{
    protected $primaryKey = 'officer_id';

    protected $fillable = [
        'officer_name', 'email', 'gender', 'dob', 'hire_date',
        'position', 'description', 'dept_id',
    ];

    protected $casts = [
        'dob' => 'date',
        'hire_date' => 'date',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'dept_id', 'dept_id');
    }
}