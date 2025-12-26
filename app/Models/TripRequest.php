<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripRequest extends Model
{
       protected $fillable = [
    'department',
    'request_date',
    'request_time',
     'time_out',
    'time_return',
    'purpose',
    'remark',
    'status',
    'image_in_path',
    'image_out_path',
];

}
