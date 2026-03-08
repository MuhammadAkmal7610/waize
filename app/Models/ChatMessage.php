<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ChatMessage extends Model
{
    protected $fillable = [
        'mission_id',
        'text',
        'isSender',
        'time',
        'sender_id',
        'receiver_id'
    ];

    public $incrementing = false;
    protected $keyType = 'string';



    protected static function boot() {
        parent::boot();

        static::creating(function ($chatMessage) {
            if (!$chatMessage->id) {
                $chatMessage->id = (string) Str::uuid();
            }
        });
    }



    public function mission()  {
        return $this->belongsTo(Mission::class, 'mission_id');
    }



    public function sender() {
        return $this->belongsTo(User::class, 'sender_id');
    }


    public function receiver() {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}