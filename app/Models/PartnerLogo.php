<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PartnerLogo extends Model
{
    protected $fillable = [
        'name',
        'category',
        'logo_path',
        'secondary_logo_path',
        'subtitle',
        'caption',
        'order',
        'is_active',
        'url',
    ];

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
     * Scope: Instansi Pemerintah
     */
    public function scopeGovernment($query)
    {
        return $query->where('category', 'instansi_pemerintah');
    }

    /**
     * Scope: Mitra Swasta
     */
    public function scopePrivate($query)
    {
        return $query->where(function($q) {
            $q->where('category', 'mitra_swasta')
              ->orWhereNull('category')
              ->orWhere('category', '');
        });
    }

    /**
     * Accessor: URL lengkap dari logo utama (disk public/storage).
     */
    public function getLogoUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->logo_path);
    }

    /**
     * Accessor: URL lengkap dari logo sekunder (logo kota).
     */
    public function getSecondaryLogoUrlAttribute(): ?string
    {
        if (!$this->secondary_logo_path) {
            return null;
        }
        return Storage::disk('public')->url($this->secondary_logo_path);
    }

    /**
     * Accessor: Teks label / subtitle untuk instansi
     */
    public function getDisplayTextAttribute(): ?string
    {
        return $this->subtitle ?: $this->caption ?: $this->name;
    }
}
