<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;


class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'type', 
        'status'
    ];



    public function withdrawals() {
        return $this->hasMany(Withdrawal::class);
    }



    public function transactions() {
        return $this->hasMany(Transaction::class);
    }
}
