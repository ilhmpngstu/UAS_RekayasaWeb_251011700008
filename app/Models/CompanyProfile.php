<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Database\Factories\CompanyProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    /** @use HasFactory<CompanyProfileFactory> */
    use HasFactory, HasImageUrl;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_name',
        'tagline',
        'founded_year',
        'founder_name',
        'founder_title',
        'hero_title',
        'hero_subtitle',
        'about_description',
        'vision',
        'mission',
        'email',
        'phone',
        'address',
        'image',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
