<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class form_2_id extends Model
{
    //
    public $table='form_2_ids';
    public $primaryKey='id';
    public $fillable=['candidate_no','password'];

    use HasFactory;
}
