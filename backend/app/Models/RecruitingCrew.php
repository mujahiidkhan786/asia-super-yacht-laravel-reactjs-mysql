<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecruitingCrew extends Model
{
    use HasFactory;
    protected $table = 'recruiting_crews';

    protected $fillable = [
        'positions',
        'skills',
        'yachtType',
        'yachtOperation',
        'yachtName',
        'yachtSize',
        'idealStartDate',
        'basis',
        'flag',
        'preferredTCNOffice',
        'yourName',
        'yourEmail',
        'yourPhone',
        'yourLocation',
        'yourMessage',
        'newsUpdation',
        'acceptPrivacyPolicy',
    ];

    // Accessors for decoding JSON
    public function getSkillsAttribute($value)
    {
        return json_decode($value, true);
    }

    public function getPositionsAttribute($value)
    {
        return json_decode($value, true);
    }

    // Mutators for encoding JSON
    public function setSkillsAttribute($value)
    {
        $this->attributes['skills'] = json_encode($value);
    }

    public function setPositionsAttribute($value)
    {
        $this->attributes['positions'] = json_encode($value);
    }

}
