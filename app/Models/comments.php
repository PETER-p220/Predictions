<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class comments extends Model
{
    //
    public $table='comments';
    public $primaryKey='id';
    public $fillable=['feedback'];

    use HasFactory;
}
