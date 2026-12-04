<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'gender', 'birth_date', 'address', 'phone', 'photo'])]
#[Hidden(['password'])]
class Client extends Authenticatable
{
    use HasFactory, HasUuids, HasApiTokens;

    // protected $appends = ['age'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    protected function casts()
    {
        return [
            'password' => 'hashed',
            'wallet' => 'float',
            'online' => 'boolean',
            'is_banned' => 'boolean',
        ];
    }

    protected function age(): Attribute
    {
        return Attribute::get(fn() => $this->birth_date ? Carbon::parse($this->birth_date)->age : null);
    }
}
