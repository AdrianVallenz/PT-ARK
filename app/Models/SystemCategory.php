<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'color',
        'sort_order',
    ];
}
