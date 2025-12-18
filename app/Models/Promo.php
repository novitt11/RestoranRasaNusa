<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Promo extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'menu_id',
        'promo_name',
        'discount_type',
        'discount_value',
        'status',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
