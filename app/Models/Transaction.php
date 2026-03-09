<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id', 
        'payment_method_id', 
        'amount', 'type', 
        'status', 
        'transaction_reference'
    ];



    public function driver() {
        return $this->belongsTo(User::class, 'driver_id');
    }



    public function paymentMethod() {
        return $this->belongsTo(PaymentMethod::class);
    }
}
