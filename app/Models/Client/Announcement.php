<?php

namespace App\Models\Client;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Announcement extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = "announcements";
    protected $guarded = [];
    protected $appends = ['created_at_display','content_display'];

    public function getCreatedAtDisplayAttribute()
    {
        $created_at = $this->attributes['created_at'] ?? '';
        if($created_at) {
            return Carbon::parse($created_at)->format('d F Y');
        }

        return '';
    }

    public function getContentDisplayAttribute()
    {
        $content = $this->attributes['content'] ?? '';
        if($content) {
            return strip_tags(Str::limit($content, 500, '...'));
        }

        return '';
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
