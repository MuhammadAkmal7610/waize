<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Alert extends Model
{
    protected $fillable = [
        'id',
        'user_id',
        'title',
        'description',
        'time',
        'type',
        'priority',
        'isRead'
    ];

    public $incrementing = false;
    protected $keyType = 'string';



    protected $casts = [
        'isRead' => 'boolean'
    ];



    protected static function boot() {
        parent::boot();

        static::creating(function ($alert) {
            if (!$alert->id) {
                $alert->id = (string) Str::uuid();
            }
        });
    }



    public function user() {
        return $this->belongsTo(User::class);
    }
}
