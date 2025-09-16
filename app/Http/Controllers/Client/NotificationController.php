<?php

namespace App\Http\Controllers\Client;

use Illuminate\Http\Request;
use App\Models\Client\Notification;
use App\Http\Controllers\Controller;

class NotificationController extends Controller
{
    public function index()
    {
        $user_id = auth()->user()->id;
        $data['notifications'] = Notification::where(function ($query) use ($user_id) {
            $query->orWhereNull('user_id')->orWhere('user_id', $user_id);
        })->latest()->get();

        return view('client.notifications.index', $data);
    }
}
