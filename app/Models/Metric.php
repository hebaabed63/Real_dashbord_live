<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Metric extends Model
{
   protected $fillable = [
        'server_id',
        'metric_type', // 👈 add this line
        'value',
        'unit',
        'timestamp',
    ];}
