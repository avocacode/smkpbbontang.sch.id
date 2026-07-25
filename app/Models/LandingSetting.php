<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingSetting extends Model
{
    protected $fillable = [
        'school_name',
        'school_logo',
        'page_title',
        'accreditation_text',
        'hero_title',
        'hero_description',
        'hero_image_url',
        'welcome_title',
        'welcome_message',
        'headmaster_name',
        'headmaster_image_url',
        'cta_title',
        'cta_description',
        'cta_url',
        'cta_text',
        'footer_description',
        'login_title',
        'login_description',
        'login_hero_image_url',
        'login_hero_title',
        'login_hero_description',
        'stats_1_value',
        'stats_1_label',
        'stats_2_value',
        'stats_2_label',
        'stats_3_value',
        'stats_3_label',
        'stats_4_value',
        'stats_4_label',
    ];
}
