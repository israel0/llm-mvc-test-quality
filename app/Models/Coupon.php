<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'percentage', 'is_active', 'expires_at'];

    protected $casts = ['expires_at' => 'datetime'];
}