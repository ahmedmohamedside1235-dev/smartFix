<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class System_Money_Transaction extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'system_money_transactions';

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_sender_id');
    }

    public function receiver()
    {
        return $this->morphTo('receiver');
    }
}
