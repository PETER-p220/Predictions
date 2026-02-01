<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class form_4_id extends Model
{
    //
    public $table='form_4_ids';
    public $primaryKey='id';
    public $fillable=['candidate_no','password'];

    use HasFactory;
}
