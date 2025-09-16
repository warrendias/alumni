<?php

namespace App\Models\Client;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Notification extends Model
{
    use HasFactory;

    protected $table = "notifications";
    protected $guarded = [];
    protected $appends = ['created_at_display','notif_type','link'];

    public function getCreatedAtDisplayAttribute()
    {
        $created_at = $this->attributes['created_at'] ?? '';
        if($created_at) {
            return Carbon::parse($created_at)->diffForHumans();
        }

        return '';
    }

    public function getLinkAttribute()
    {
        $type = $this->attributes['type'] ?? '';
        switch ($type) {
            case 'announcement':
                
                return url('client/announcements');

                break;
            
            case 'message':
        
                return url('client/messages');

                break;

            case 'activation':
            
                return '#';

                break;

            case 'gallery':
            
                return '#';

                break;
        }
    }

    public function getNotifTypeAttribute()
    {
        $type = $this->attributes['type'] ?? '';
        switch ($type) {
            case 'announcement':
                
                return '<div class="bg-primary notif-icon"><i class="fas fa-bullhorn"></i></div>';

                break;


            case 'message':
            
                return '<div class="bg-success notif-icon"><i class="fas fa-comments"></i></div>';

                break;

            case 'activation':
            
                return '<div class="bg-info notif-icon"><i class="fas fa-user-check"></i></div>';

                break;

            case 'gallery':
            
                return '<div class="bg-warning notif-icon"><i class="fas fa-image"></i></div>';

                break;
        }
    }
}
