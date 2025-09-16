<?php

namespace App\Http\Controllers\Client;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Client\Campus;
use App\Http\Controllers\Controller;

class CoordinatorController extends Controller
{
    public function index(Request $request)
    {
        $type               = $request['type'];
        $data['campuses']   = Campus::all();
        $users              = User::with(['campus'])->where('role', 'Coordinator');
        if($type == 'activation') {
            $data['users']  = $users->where('status', 'Inactive')->latest()->get();
            return view('client.coordinators.activation', $data);    
        }

        $data['users']  = $users->where('status', 'Active')->latest()->get();
        return view('client.coordinators.index', $data);
    }

    public function activation()
    {
        $data['users'] = User::with(['campus'])->where('role', 'Coordinator')->where('status', 'Inactive')->latest()->get();
        return view('client.coordinators.activation', $data);
    }

    public function store(Request $request)
    {
        $campus_id          = $request['campus_id'];
        $data['campuses']   = Campus::all();
        $data['users']      = User::with(['campus'])
            ->where('role', 'Coordinator')
            ->where('status', 'Inactive')
            ->when($campus_id, function ($query, $campus_id) {
                $query->where('campus_id', $campus_id);
            })
            ->latest()
            ->get();
            
        $data['campus_id']  = $campus_id;

        return view('client.coordinators.activation', $data);
    }

    public function destroy($id)
    {
        $user = User::find($id);
        $user->delete();

        return response()->json(200);
    }
}
