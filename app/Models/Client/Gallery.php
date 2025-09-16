<?php

namespace App\Models\Client;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Gallery extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = "galleries";
    protected $guarded = [];
    protected $appedns = ['base_filename','created_at_display'];

    public function getBaseFilenameAttribute()
    {
        $filename = $this->attributes['filename'] ?? '';
        if($filename) {
            return basename($filename);
        }

        return '';
    }

    public function getCreatedAtDisplayAttribute()
    {
        $created_at = $this->attributes['created_at'] ?? '';
        if($created_at) {
            return Carbon::parse($created_at)->format('d F Y');
        }

        return '';
    }
}
