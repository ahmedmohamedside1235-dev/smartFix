<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory, HasUuids;



    protected function casts()
    {
        return [
            'fixer_cost' => 'float',
            'tools_cost' => 'float'
        ];
    }
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function fixer()
    {
        return $this->belongsTo(Fixer::class);
    }

    protected $appends = ['total_cost'];

    protected function totalCost(): Attribute
    {
        return Attribute::get(fn() => match ($this->status) {
            'refused' => (float) $this->reviewing_cost,
            'priced', 'accepted', 'finished' => (float) ($this->fixer_cost + $this->tools_cost),
            default => null,
        });
    }
}
