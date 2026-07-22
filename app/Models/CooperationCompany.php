<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CooperationCompany extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'projects',
        'status',
        'cooperation_since',
        'cooperation_until',
    ];
}
