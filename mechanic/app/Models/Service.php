<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'mechanic_id',
        'name',
        'description',
        'price',
        'icon',
        'active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'active' => 'boolean'
    ];

    public function mechanic()
    {
        return $this->belongsTo(User::class, 'mechanic_id');
    }
}