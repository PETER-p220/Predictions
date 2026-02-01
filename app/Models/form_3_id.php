<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class form_3_id extends Model
{
    //
    public $table='form_3_ids';
    public $primaryKey='id';
    public $fillable=['candidate_no','password'];

    use HasFactory;
}
