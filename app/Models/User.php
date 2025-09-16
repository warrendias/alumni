<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\Client\Campus;
use App\Models\Client\Course;
use App\Models\Client\Education;
use App\Models\Client\Employment;
use App\Models\Client\Examination;
use App\Models\Client\Notification;
use App\Models\Client\Training;
use Carbon\Carbon;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = ['fullname','birthdate_display','display_photo','degree'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getFullnameAttribute()
    {
        $fname = $this->attributes['fname'] ?? '';
        $mname = $this->attributes['mname'] ?? '';
        $lname = $this->attributes['lname'] ?? '';

        if($fname && $lname) {
            return $fname.' '.$mname.' '.$lname;
        }

        return '';
    }

    public function getBirthdateDisplayAttribute()
    {
        $birthdate = $this->attributes['birthdate'] ?? '';
        if($birthdate) {
            return Carbon::parse($birthdate)->format('d F Y');
        }

        return '';
    }

    public function getDisplayPhotoAttribute()
    {
        $fname = $this->attributes['fname'] ?? '';
        $lname = $this->attributes['lname'] ?? '';
        $photo = $this->attributes['photo'] ?? '';

        if($fname && $lname) {
            $fullname = $fname.' '.$lname;
        }

        return (isset($photo) && !empty($photo)) ? config('app.url').'/'.$photo : 'https://ui-avatars.com/api/?name='.$fullname.'&background=random';
    }

    public function checkReason($reason_id)
    {
        $reasons = $this->attributes['reasons_for_taking_course'] ?? '';
        if($reasons) {
            $array_reason = explode(',', $reasons);
            if(in_array($reason_id, $array_reason)) {
                return 'checked';
            }
        }

        return '';
    }

    public function getNotifications()
    {
        $user_id = $this->attributes['id'] ?? '';
        $role    = $this->attributes['role'] ?? '';
        if($user_id && $role != 'Admin') {
            return Notification::where(function ($query) use ($user_id) {
                    $query->orWhereNull('user_id')->orWhere('user_id', $user_id);
                })->latest()
                ->get();
        }

        return [];
    }

    public function getDegreeAttribute()
    {
        $course_id      = $this->attributes['course_id'] ?? '';
        $specialization = $this->attributes['specialization'] ?? '';
        $content        = '';
        if($course_id) {
            $content   .= $this->course->name;
        }

        if($specialization) {
            $content   .= ' '.$specialization;
        }

        return $content;
    }

    public function campus()
    {
        return $this->belongsTo(Campus::class, 'campus_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function educations()
    {
        return $this->hasMany(Education::class, 'user_id');
    }

    public function exams()
    {
        return $this->hasMany(Examination::class, 'user_id');
    }

    public function trainings()
    {
        return $this->hasMany(Training::class, 'user_id');
    }

    public function employment()
    {
        return $this->belongsTo(Employment::class, 'user_id');
    }
}
