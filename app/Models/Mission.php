<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Mission extends Model
{
    protected $fillable = [
        'id',
        'driver_id',
        'title',
        'description',
        'amount',
        'status',
        'accepted_at',
        'started_at',     
        'completed_at',    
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


    
    protected $casts = [
        'accepted_at' => 'datetime',
        'distance' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'started_at' => 'datetime',       
        'completed_at' => 'datetime',   
    ];



    // Relationship to Driver (User)
    public function driver() {
        return $this->belongsTo(User::class, 'driver_id');
    }
}
