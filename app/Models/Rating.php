<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = ['user_id', 'counselor_id', 'ratable_type', 'ratable_id', 'stars', 'comment'];
}