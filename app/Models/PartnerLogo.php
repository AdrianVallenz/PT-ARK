<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PartnerLogo extends Model
{
    protected $fillable = ['name', 'logo_path', 'order', 'is_active', 'url'];

    protected $casts = [
        'is_active' => 'boolean',
        'order'     => 'integer',
    ];

    /**
     * Scope: hanya logo yang aktif, diurutkan berdasarkan field order.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order')->orderBy('id');
    }

    /**
     * Accessor: URL lengkap dari logo (disk public/storage).
     */
    public function getLogoUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->logo_path);
    }
}
