<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    //
    use HasFactory;

    protected $fillable = ['name', 'email', 'phone', 'date_of_birth', 'address'];

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')
                    ->withPivot('grade')
                    ->withTimestamps();
}
}