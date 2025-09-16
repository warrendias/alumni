<?php

namespace App\Models\Client;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employment extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $table = "employments";
    protected $guarded = [];
    protected $appends = ['array_accept_reasons','array_job_change','array_competencies','array_unemployed','array_selfemployed','array_own_competencies','array_first_job_change'];

    public function getArrayAcceptReasonsAttribute()
    {
        $accept_reasons = $this->attributes['accept_reasons'] ?? '';
        if($accept_reasons) {
            return explode(',', $accept_reasons);
        }

        return [];
    }

    public function getArrayJobChangeAttribute()
    {
        $job_change = $this->attributes['job_change'] ?? '';
        if($job_change) {
            return explode(',', $job_change);
        }

        return [];
    }

    public function getArrayFirstJobChangeAttribute()
    {
        $first_job_change = $this->attributes['first_job_change'] ?? '';
        if($first_job_change) {
            return explode(',', $first_job_change);
        }

        return [];
    }
    
    public function getArrayCompetenciesAttribute()
    {
        $competencies = $this->attributes['competencies'] ?? '';
        if($competencies) {
            return explode(',', $competencies);
        }

        return [];
    }

    public function getArrayUnemployedAttribute()
    {
        $resons_unemployed = $this->attributes['resons_unemployed'] ?? '';
        if($resons_unemployed) {
            return explode(',', $resons_unemployed);
        }

        return [];
    }

    public function getArraySelfemployedAttribute()
    {
        $reasons_selfemployed = $this->attributes['reasons_selfemployed'] ?? '';
        if($reasons_selfemployed) {
            return explode(',', $reasons_selfemployed);
        }

        return [];
    }

    public function getArrayOwnCompetenciesAttribute()
    {
        $own_competencies = $this->attributes['own_competencies'] ?? '';
        if($own_competencies) {
            return explode(',', $own_competencies);
        }

        return [];
    }
}
