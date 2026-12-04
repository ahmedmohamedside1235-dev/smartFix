<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'gender', 'birth_date', 'specialty', 'bio', 'phone', 'photo', 'reviewing_cost', 'city'])]
#[Hidden(['password'])]
class Fixer extends Authenticatable
{
    use HasFactory, HasUuids, HasApiTokens;
}
