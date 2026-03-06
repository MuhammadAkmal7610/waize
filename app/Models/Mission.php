<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Mission extends Model
{
    protected $table = 'missions';
    protected $fillable = [
        'id',
        'title',
        'description',
        'amount',
        'status',
        'time',
        'address',
        'pickup_location',
        'dropoff_location',
        'customer_name',
        'customer_phone',
        'distance',
        'delivery_fee'
    ];

    public $incrementing = false;
    protected $keyType = 'string';
}
