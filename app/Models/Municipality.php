<?php

namespace App\Models;

use Database\Factories\MunicipalityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'identifier',
    'name_en',
    'name_sr',
    'description',
    'official_website',
    'logo_path',
    'latitude',
    'longitude',
])]
class Municipality extends Model
{
    /** @use HasFactory<MunicipalityFactory> */
    use HasFactory;

    public function localizedName(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return match (true) {
            str_starts_with($locale, 'en') => $this->name_en ?: $this->name,
            str_starts_with($locale, 'sr') => $this->name_sr ?: $this->name_en ?: $this->name,
            default => $this->name,
        };
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class);
    }
}
