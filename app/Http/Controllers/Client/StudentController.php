<?php

namespace App\Http\Controllers\Client;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Jobs\SendEmailNotificationJob;

class StudentController extends Controller
{
    public function index()
    {
        $data['students'] = User::where('role', 'Student')->where('status','Inactive')->latest()->get();
        return view('client.students.index', $data);
    }

    public function updateStatus($id)
    {
        $user = User::find($id);
        $user->status = 'Active';
        $user->save();

        // send email notification to student
        SendEmailNotificationJob::dispatch($user)->delay(now()->addSeconds(10));

        return redirect()->back()->with('success', 'User account has been activated.');
    }

    public function updateStatusAll(Request $request)
    {
        $student_ids = $request['student_ids'];
        foreach ($student_ids as $student_id) {
            $student = User::find($student_id);
            $student->status = 'Active';
            $student->save();

            // send email notification to student
            SendEmailNotificationJob::dispatch($student)->delay(now()->addSeconds(10));
        }

        return redirect()->back()->with('success', 'Users account has been activated.');
    }
}
