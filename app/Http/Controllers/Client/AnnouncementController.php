<?php

namespace App\Http\Controllers\Client;

use Illuminate\Http\Request;
use App\Models\Client\Announcement;
use App\Models\Client\Notification;
use App\Http\Controllers\Controller;
use App\Http\Requests\AnnouncementRequest;

class AnnouncementController extends Controller
{
    public function index()
    {
        $data['announcements'] = Announcement::latest()->get();
        return view('client.announcements.index', $data);
    }

    public function create()
    {
        return view('client.announcements.create');
    }

    public function store(AnnouncementRequest $request)
    {
        $user_id = auth()->user()->id;
        $news    = new Announcement;
        $news->title    = $request['title'];
        $news->content  = $request['content'];
        $news->user_id  = $user_id;
        $news->save();

        $this->createNotification();

        return redirect()->to('client/announcements')->with('success', 'New announcement has been added.');
    }

    public function edit($id)
    {
        $data['announcement'] = Announcement::find($id);
        return view('client.announcements.edit', $data);
    }

    public function update(AnnouncementRequest $request, $id)
    {
        $news = Announcement::find($id);
        $news->title    = $request['title'];
        $news->content  = $request['content'];
        $news->save();

        return redirect()->back()->with('success', 'Announcement has been updated.');
    }

    public function destroy($id)
    {
        $news = Announcement::find($id);
        $news->delete();
        
        return response()->json(200);
    }

    private function createNotification()
    {
        $fullname     = auth()->user()->fullname;
        $notification = new Notification;
        $notification->type     = 'announcement';
        $notification->content  = 'New announcement from '.$fullname.', University Head for Stat Center';
        $notification->save();
    }
}
