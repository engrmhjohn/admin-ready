<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name', 'phone', 'email', 'address', 'facebook_url',
        'footer_text', 'office_hours', 'youtube_url', 'google_map_url',
        'instagram_url', 'short_description', 'main_logo',
        'alternative_logo', 'favicon', 'whatsapp_number', 'linkedin_url',
    ];
}
