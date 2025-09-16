<?php

namespace App\Http\Controllers\Client;

use Illuminate\Http\Request;
use App\Models\Client\Gallery;
use App\Models\Client\Notification;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $data['galleries'] = Gallery::latest()->get();
        return view('client.gallery.index', $data);
    }

    public function create()
    {
        return view('client.gallery.create');
    }

    public function store(Request $request)
    {
        $user_id = auth()->user()->id;
        if($request->has('image')) {
            $gallery = new Gallery;
            $gallery->user_id = $user_id;

            $file  = $request->file('image');
            $photo = time().'.'.$file->getClientOriginalExtension();

            Storage::disk('public')->putFileAs(
                'uploads/gallery',
                $file,
                $photo
            );

            $gallery->filename = 'storage/uploads/gallery/'.$photo;
            $gallery->save();

            $this->createNotification();
        }

        return redirect()->to('client/gallery')->with('success', 'Image has been added.');
    }

    public function update(Request $request, $id)
    {
        $user_id = auth()->user()->id;
        if($request->has('image')) {
            $gallery = Gallery::find($id);

            $file  = $request->file('image');
            $photo = time().'.'.$file->getClientOriginalExtension();

            Storage::disk('public')->putFileAs(
                'uploads/gallery',
                $file,
                $photo
            );

            $gallery->filename = 'storage/uploads/gallery/'.$photo;
            $gallery->save();

            $this->createNotification();
        }

        return redirect()->to('client/gallery')->with('success', 'Image has been added.');
    }

    public function edit($id)
    {
        $data['gallery'] = Gallery::find($id);
        return view('client.gallery.edit', $data);
    }

    public function destroy($id)
    {
        $gallery = Gallery::find($id);
        $gallery->delete();

        return response()->json(200);
    }

    private function createNotification()
    {
        $notification = new Notification;
        $notification->type     = 'gallery';
        $notification->content  = 'New pics from gallery was uploaded.';
        $notification->save();
    }
}
