<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields
    protected $fillable = [
        'choice',
        'specific_service',
        'email',
        'contact_number',
        'sex',
        'age',
        'region',
        'client_type',
    ];

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class, 'client_id');
    }

    public function responses()
    {
        return $this->hasMany(SurveyResponse::class);
    }

    public function surveyResponses()
    {
        return $this->hasMany(\App\Models\SurveyResponse::class, 'client_id');
    }
}
