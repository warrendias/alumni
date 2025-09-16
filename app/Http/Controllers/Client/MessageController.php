<?php

namespace App\Http\Controllers\Client;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Client\Message;
use App\Models\Client\MessageReply;
use App\Models\Client\Notification;
use App\Http\Controllers\Controller;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $data['messages'] = [];
        if(auth()->user()->role == 'Coordinator') {
            $message_id = $request['message_id'];
            $data['students'] = User::join('messages','messages.user_id','=','users.id')
                ->select('users.*','messages.updated_at as message_date','messages.id as message_id')
                ->where('users.campus_id', auth()->user()->campus_id)
                ->where('role', 'Student')
                ->orderBy('message_date', 'desc')
                ->get();

            $data['messages']   = MessageReply::where('message_id', $message_id)->orderBy('created_at')->get();
            $data['message_id'] = $message_id;
        }

        if(auth()->user()->role == 'Student') {
            $message = Message::where('user_id', auth()->user()->id)->first();
            if(isset($message->id)) {
                $data['messages'] = MessageReply::with('user')->where('message_id', $message->id)->orderBy('created_at')->get();
            }
        }

        return view('client.messages.index', $data);
    }

    public function store(Request $request)
    {
        $message_id = $request['message_id'];
        if(!isset($message_id)) {
            $message = Message::updateOrCreate(['user_id' => auth()->user()->id]);
        }
        
        $reply   = new MessageReply;
        $reply->user_id     = auth()->user()->id;
        $reply->message_id  = (!isset($message_id)) ? $message->id : $message_id;
        $reply->message     = $request['message'];
        $reply->save();

        if(auth()->user()->role == 'Coordinator') {
            $this->createNotification($reply->message_id);
        }

        return redirect()->back();
    }

    private function createNotification($message_id)
    {
        $message      = Message::find($message_id);

        $fullname     = auth()->user()->fullname;
        $notification = new Notification;
        $notification->type     = 'message';
        $notification->content  = 'New message from '.$fullname.', Stat Center Coordinator';
        $notification->user_id  = $message->user_id;
        $notification->save();
    }
}
