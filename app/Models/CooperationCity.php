<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CooperationCity extends Model
{
    use HasFactory;

    protected $fillable = [
        'city',
        'province',
        'partner_institution',
        'installed_year',
        'status',
        'lat',
        'lng',
    ];

    protected $casts = [
        'partner_institution' => 'array',
        'lat' => 'float',
        'lng' => 'float',
    ];

    /**
     * Get the associated partner companies (CooperationCompany models) from IDs stored in partner_institution.
     */
    public function getPartnerCompaniesAttribute()
    {
        if (empty($this->partner_institution)) {
            return collect();
        }

        // Decoded automatically as array due to cast
        $ids = $this->partner_institution;
        if (!is_array($ids)) {
            // Check if it's JSON string fallback
            $ids = json_decode($ids, true);
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($ids)) {
                // Fallback for old plain text data
                $fallback = new CooperationCompany();
                $fallback->name = $this->partner_institution;
                return collect([$fallback]);
            }
        }

        return CooperationCompany::whereIn('id', $ids)->get();
    }

    /**
     * Get systems installed in this city based on matching location string.
     */
    public function getInstalledSystemsAttribute()
    {
        return CooperationSystem::where('location', 'like', "%{$this->city}%")->get();
    }
}
