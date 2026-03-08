<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Earning extends Model
{
    protected $table = 'earnings';

    protected $fillable = [
        'id',
        'driver_id',
        'title',
        'amount',
        'date',
        'time',
        'type',
        'status'
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    protected static function boot() {
        parent::boot();

        static::creating(function ($earning) {
            if (!$earning->id) {
                $earning->id = (string) Str::uuid();
            }
        });
    }
}
