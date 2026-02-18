<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $fillable = ['name', 'description', 'timespent'];
    //protected $attributes = [
    //    'statut_id' => 1,
    // ];
}
