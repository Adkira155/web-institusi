<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'institution_name',
    'abbreviation',
    'tagline',
    'logo',
    'address',
    'phone',
    'email',
    'service_hours',
    'facebook',
    'instagram',
    'youtube',
    'footer_text',
])]
class SiteSetting extends Model
{
    //
}
