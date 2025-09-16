<?php

namespace App\Models\Client;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Examination extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = "examinations";
    protected $guarded = [];
    protected $appends = ['date_taken_display'];

    public function getDateTakenDisplayAttribute()
    {
        $date_taken = $this->attributes['date_taken'] ?? '';
        if($date_taken) {
            return Carbon::parse($date_taken)->format('d F Y');
        }

        return '';
    }
}
