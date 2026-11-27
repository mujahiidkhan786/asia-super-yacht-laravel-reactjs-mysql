<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'year_built',
        'living_area_sqft',
        'bedrooms',
        'bathrooms',
        'no_of_units',
        'last_sale_date',
        'property_vacant',
        'mail_vacant',
        'owner_name',
        'apn',
        'owner_type',
        'ownership_length',
        'owner_occupied',
        'skiped_traced',
        'opt_out',
        'estimated_rent',
        'updated_on',
        'capacity',
        'address',
        'estimated_value',
        'confidence_score',
        'estimated_equity',
        'imageURL',
    ];
}
