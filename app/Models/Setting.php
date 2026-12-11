<?php

 namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'tagline',
        'logo',
        'favicon',
        'site_description',

        'phone',
        'alternate_phone',
        'email',
        'alternate_email',
        'address',
        'map_url',

        'facebook',
        'instagram',
        'linkedin',
        'youtube',
        'twitter',

        'meta_title',
        'meta_description',
        'meta_keywords',

        'smtp_host',
        'smtp_port',
        'smtp_encryption',
        'smtp_username',
        'smtp_password',
        'mail_from_name',
        'mail_from_address',

        'google_analytics_id',
        'google_tag_manager_id',
    ];

    protected function casts(): array
    {
        return [
            'smtp_password' => 'encrypted',
        ];
    }
}
