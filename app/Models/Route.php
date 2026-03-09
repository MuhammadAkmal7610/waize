<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Route extends Model
{
    protected $fillable = [
        'id',
        'distance',
        'estimatedTime',
        'baseFare',
        'perKmCharge',
        'totalFee',
        'pickupLocation',
        'dropoffLocation'
    ];


    
    public $incrementing = false;
    protected $keyType = 'string';



    protected $casts = [
        'distance' => 'decimal:2',
        'baseFare' => 'decimal:2',
        'perKmCharge' => 'decimal:2',
        'totalFee' => 'decimal:2'
    ];



    protected static function boot() {
        parent::boot();

        static::creating(function ($route) {
            if (!$route->id) {
                $route->id = (string) Str::uuid();
            }
        });
    }
}
