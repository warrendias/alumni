<?php

namespace App\Http\Controllers\Client;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AccountRequest;
use App\Models\Client\Campus;
use App\Models\Client\Suggestion;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function account()
    {
        $data['campuses'] = Campus::all();
        return view('client.settings.account', $data);
    }

    public function editAccount()
    {
        $data['campuses'] = Campus::all();
        $data['user']     = User::with(['campus','course'])->find(auth()->user()->id);
        return view('client.settings.edit-account', $data);
    }

    public function update(AccountRequest $request, $id)
    {
        $user = User::find($id);
        $user->email                = $request['email'];
        $user->year_graduated       = $request['year_graduated'];
        $user->permanent_address    = $request['permanent_address'];
        $user->residential_address  = $request['residential_address'];
        $user->mobile_number        = $request['mobile_number'];
        $user->civil_status         = $request['civil_status'];
        $user->Gender               = $request['Gender'];
        $user->birthdate            = $request['birthdate'];
        $user->region               = $request['region'];
        $user->province             = $request['province'];
        $user->location             = $request['location'];
        if($request->filled('campus_id')) {
            $user->campus_id        = $request['campus_id'];
        }
        if($request->filled('password')) {
            $user->password         = bcrypt($request['password']);
        }

        if($request->has('photo')) {
            $file  = $request->file('photo');
            $photo = time().'.'.$file->getClientOriginalExtension();

            Storage::disk('public')->putFileAs(
                'uploads/users',
                $file,
                $photo
            );

            $user->photo = 'storage/uploads/users/'.$photo;
        }

        $user->save();

        return redirect()->back()->with('success', 'Information has been saved.');
    }

    public function suggestions()
    {
        $role = auth()->user()->role;
        if($role == 'Coordinator') {
            $user_ids = User::where('role', 'Student')->where('campus_id', auth()->user()->campus_id)->pluck('id');
        } else {
            $user_ids = User::where('role', 'Student')->pluck('id');
        }

        $data['suggestions'] = Suggestion::when($role, function ($query, $role) use ($user_ids) {
            if($role == 'Coordinator') {
                $query->whereIn('user_id', $user_ids);
            }
        })
        ->whereNotNull('content')
        ->groupBy('user_id')
        ->latest()
        ->paginate(15);
        
        return view('client.suggestions.index', $data);
    }
}
