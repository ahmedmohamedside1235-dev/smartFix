<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory, HasUuids;

    protected $hidden = ['sender_type', 'receiver_type', 'receiver_id', 'sender_id'];

    public function receiver()
    {
        return $this->morphTo('receiver');
    }

    public function sender()
    {
        return $this->morphTo('sender');
    }

    public function image(): Attribute
    {
        return Attribute::get(fn($value) => ($value ? asset("storage/$value") : null));
    }
}
