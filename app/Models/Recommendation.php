<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
 protected $fillable = [
    'r_name',
    'r_description',
    'r_location',
    'r_category',
    'r_image'
];
}
