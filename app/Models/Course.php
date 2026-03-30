<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{

protected $fillable = ['user_id', 'course_name', 'day', 'time', 'room'];
}
