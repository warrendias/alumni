<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Client\Campus;
use App\Models\Client\Course;
use Illuminate\Http\JsonResponse;
use App\Models\Client\Notification;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Client\Specialization;
use App\Http\Requests\RegisterRequest;
use Illuminate\Auth\Events\Registered;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm()
    {
        $data['years']      = range(date('Y'), 1990);
        $data['campuses']   = Campus::all();
        return view('auth.register', $data);
    }

    /**
     * Handle a registration request for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function register(RegisterRequest $request)
    {
        $user                   = new User;
        $user->student_number   = $request['student_number'];
        $user->fname            = $request['fname'];
        $user->mname            = $request['mname'];
        $user->lname            = $request['lname'];
        $user->email            = $request['email'];
        $user->password         = bcrypt($request['password']);
        $user->birthdate        = $request['birthdate'];
        $user->semester         = $request['semester'];
        $user->year_graduated   = $request['year_graduated'];
        $user->course_id        = $request['course_id'];
        $user->specialization   = $request['specialization'];
        $user->mobile_number    = $request['mobile_number'];
        $user->civil_status     = $request['civil_status'];
        $user->Gender           = $request['Gender'];
        $user->role             = $request['role'];
        $user->status           = 'Inactive'; // set to Inactive to allow admin and coordinator to approve accounts
        $user->save();

        event(new Registered($data['user'] = $user));

        if ($response = $this->registered($request, $user)) {
            return $response;
        }

        return redirect()->to('login')->with('success', 'Thank you for signing up, we\'re going to evaluate your account before you can login. You will receive an email regarding your account once done.');
    }

    /**
     * Get the guard to be used during registration.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard();
    }

    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(Request $request, $user)
    {
        $this->createNotification($user->role);
    }

    public function student(Request $request)
    {
        $campus_id = $request['campus_id'];
        $course_id = $request['course_id'];

        if(isset($campus_id)) {
            $data['courses'] = Course::where('campus_id', $campus_id)->get();
        }

        if(isset($course_id)) {
            $data['specializations'] = Specialization::where('course_id', $course_id)->get();
        }

        return response()->json($data);
    }

    private function createNotification($role)
    {
        if($role == 'Coordinator') {
            $admin        = User::where('role', 'Admin')->first();
            $count        = User::where('role', 'Coordinator')->where('status', 'Inactive')->count();
            $notification = new Notification;
            $notification->type     = 'activation';
            $notification->content  = $count.' request/s will need your activation/approval.';
            $notification->user_id  = $admin->id;
            $notification->save();
        }

        if($role == 'Student') {
            $users        = User::where('role', 'Coordinator')->where('status', 'Active')->get();
            $count        = User::where('role', 'Student')->where('status', 'Inactive')->count();
            foreach ($users as $user) {
                $notification = new Notification;
                $notification->type     = 'activation';
                $notification->content  = $count.' request/s will need your activation/approval.';
                $notification->user_id  = $user->id;
                $notification->save();
            }
        }
    }

}
