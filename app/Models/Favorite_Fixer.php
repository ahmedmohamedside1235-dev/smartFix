<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite_Fixer extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'favorite_fixers';
    public $timestamps = false;

    public function fixer()
    {
        return $this->belongsTo(Fixer::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
