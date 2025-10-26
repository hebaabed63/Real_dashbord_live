<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Server extends Model
{
    use HasFactory;

    protected $fillable = [
        'server_name',
        'ip_address',
        'location',
        'status',
    ];
  public $timestamps = true;
    public function metrics()
    {
        return $this->hasMany(Metric::class);
    }
}
