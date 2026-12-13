<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabNote extends Model
{
    protected $fillable = ['user_id', 'title', 'body'];
}
