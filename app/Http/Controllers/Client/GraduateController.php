<?php

namespace App\Http\Controllers\Client;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use App\Imports\UsersImport;
use Illuminate\Http\Request;
use App\Models\Client\Campus;
use App\Models\Client\Course;
use App\Jobs\SendWelcomeEmailJob;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\GraduateRequest;

class GraduateController extends Controller
{
    public function graduatesProfile()
    {
        $year = Carbon::now()->subYears(30)->format('Y');
        $data['years']      = range(date('Y'), $year);
        $data['year_from']  = $year_from = Carbon::now()->subYear()->format('Y');
        $data['year_to']    = $year_to = Carbon::now()->format('Y');
        $campus_id          = (auth()->user()->role == 'Coordinator') ? auth()->user()->campus_id : '';
        $emp_campus_id      = (auth()->user()->role == 'Coordinator') ? auth()->user()->campus_id : '';

        $data['emp_year_from']  = $emp_year_from = Carbon::now()->subYear()->format('Y');
        $data['emp_year_to']    = $emp_year_to = Carbon::now()->format('Y');

        $data['campuses']   = Campus::all();
        $students           = User::where('role', 'Student')->when($campus_id, function ($query, $campus_id) {
                $query->where('campus_id', $campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$campus_id]);
            })->whereBetween('year_graduated', [$year_from, $year_to])->get();
        $total_student      = count($students);

        $array_year         = [];
        for ($i=$year_from; $i <= $year_to; $i++) {
            $student_count  = User::where('role', 'Student')->when($campus_id, function ($query, $campus_id) {
                    $query->where('campus_id', $campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$campus_id]);
                })->where('year_graduated', $i)
                ->count();

            $array_year[$i] = [
                'frequency'     => $student_count,
                'percentage'    => ($total_student != 0) ? round(($student_count / $total_student) * 100, 1) : 0
            ];
        }
        
        $male               = 0;
        $female             = 0;

        $married            = 0;
        $separated          = 0;
        $single             = 0;
        $widowed            = 0;
        foreach ($students as $item) {
            if($item->Gender == 'Male') {
                $male++;
            }
            if($item->Gender == 'Female') {
                $female++;
            }
            if($item->civil_status == 'Married') {
                $married++;
            }
            if($item->civil_status == 'Single') {
                $single++;
            }
            if($item->civil_status == 'Married but not living with spouse') {
                $separated++;
            }
            if($item->civil_status == 'Single Parent (born a child but not married)') {
                $widowed++;
            }
        }

        $total_Gender       = $male + $female;
        $total_civil        = $married + $separated + $single;

        $graduate_content = [
            'Gender' => [
                'Male'      => [
                    'frequency'     => $male,
                    'percentage'    => ($total_Gender != 0) ? round(($male / $total_Gender) * 100) : 0
                ],
                'Female'    => [
                    'frequency'     => $female,
                    'percentage'    => ($total_Gender != 0) ? round(($female / $total_Gender) * 100) : 0
                ]
            ],
            'Civil Status' => [
                'Married'                               => [
                    'frequency'     => $married,
                    'percentage'    => ($total_civil != 0) ? round(($married / $total_civil) * 100, 1) : 0
                ],
                'Married but not living with spouse'    => [
                    'frequency'     => $separated,
                    'percentage'    => ($total_civil != 0) ? round(($separated / $total_civil) * 100, 1) : 0
                ],
                'Single'                                => [
                    'frequency'     => $single,
                    'percentage'    => ($total_civil != 0) ? round(($single / $total_civil) * 100, 1) : 0
                ],
                'Single Parent'                         => [
                    'frequency'     => $widowed,
                    'percentage'    => ($total_civil != 0) ? round(($widowed / $total_civil) * 100, 1) : 0
                ]
            ],
            'Year Graduated' => $array_year
        ];

        $data['graduate_content'] = $graduate_content;

        // Employment Profile
        $array_status = [];
        $array_line   = [];
        $array_class  = [];
        $employment_statuses = config('alumni.present_employment_statuses');
        $businesses = config('alumni.businesses');
        $classifications = config('alumni.occupations');
        
        $total_selfemployed = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
            ->whereIn('employments.employment_status', [4,5])->count();

        $total_notemployed = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
            ->where('employments.employment_status', 2)->count();

        $total_emp_count  = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
            ->whereNotNull('employments.employment_status_present')
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })
            ->count();

        foreach ($employment_statuses as $item) {
            $emp_count  = User::join('employments','employments.user_id','=','users.id')
                ->select('users.id')
                ->where('users.role', 'Student')
                ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
                ->where('employments.employment_status_present', $item['id'])
                ->when($emp_campus_id, function ($query, $emp_campus_id) {
                    $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
                })
                ->count();

            $array_status[$item['name']] = [
                'frequency'     => $emp_count,
                'percentage'    => (($total_emp_count + $total_selfemployed + $total_notemployed) != 0) ? round(($emp_count / ($total_emp_count + $total_selfemployed + $total_notemployed)) * 100, 1) : 0
            ];
        }

        $array_status['Self-employed'] = [
            'frequency'         => $total_selfemployed,
            'percentage'        => (($total_emp_count + $total_selfemployed + $total_notemployed) != 0) ? round(($total_selfemployed / ($total_emp_count + $total_selfemployed + $total_notemployed)) * 100, 1) : 0
        ];
        
        $array_status['Not Employed but I was employed then'] = [
            'frequency'         => $total_notemployed,
            'percentage'        => (($total_emp_count + $total_selfemployed + $total_notemployed) != 0) ? round(($total_notemployed / ($total_emp_count + $total_selfemployed + $total_notemployed)) * 100, 1) : 0
        ];

        $total_business_count = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
            ->whereNotNull('employments.business_line')
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })
            ->count();

        foreach ($businesses as $item) {
            $business_count = User::join('employments','employments.user_id','=','users.id')
                ->select('users.id')
                ->where('users.role', 'Student')
                ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
                ->whereRaw('FIND_IN_SET(?, employments.business_line)', [$item['id']])
                ->when($emp_campus_id, function ($query, $emp_campus_id) {
                    $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
                })
                ->count();

            $array_line[$item['name']] = [
                'frequency'     => $business_count,
                'percentage'    => ($total_business_count != 0) ? round(($business_count / $total_business_count) * 100, 1) : 0
            ];
        }

        $total_class_count = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
            ->whereNotNull('employments.occupation_classification')
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })
            ->count();

        foreach ($classifications as $item) {
            $class_count = User::join('employments','employments.user_id','=','users.id')
                ->select('users.id')
                ->where('users.role', 'Student')
                ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
                ->where('employments.occupation_classification', $item['id'])
                ->when($emp_campus_id, function ($query, $emp_campus_id) {
                    $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
                })
                ->count();

            $array_class[$item['name']] = [
                'frequency'     => $class_count,
                'percentage'    => ($total_class_count != 0) ? round(($class_count / $total_class_count) * 100, 1) : 0
            ];
        }

        $emp_yes = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])->whereIn('employments.employment_status', [1,4,5])->count();

        $emp_no = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])->where('employments.employment_status', 2)->count();

        $emp_never = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])->where('employments.employment_status', 3)->count();

        $emp_local = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])->where('workplace', 'Local')->count();

        $emp_abroad = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])->where('workplace', 'Abroad')->count();

        $data['employment_content'] = [
            'Present Employment Status' => [
                'Yes'                   => [
                    'frequency'         => $emp_yes,
                    'percentage'        => (($emp_yes + $emp_no + $emp_never) != 0) ? round(($emp_yes / ($emp_yes + $emp_no + $emp_never)) * 100, 1) : 0
                ],
                'No'                    => [
                    'frequency'         => $emp_no,
                    'percentage'        => (($emp_yes + $emp_no + $emp_never) != 0) ? round(($emp_no / ($emp_yes + $emp_no + $emp_never)) * 100, 1) : 0
                ],
                'Never Employed'        => [
                    'frequency'         => $emp_never,
                    'percentage'        => (($emp_yes + $emp_no + $emp_never) != 0) ? round(($emp_never / ($emp_yes + $emp_no + $emp_never)) * 100, 1) : 0
                ]
            ],
            'Status of Appointment'     => $array_status,
            'Occupation Classification' => $array_class,
            'Major line of business of the company the graduates are presently employed' => $array_line,
            'Place of work' => [
                'Local'     => [
                    'frequency'         => $emp_local,
                    'percentage'        => (($emp_local + $emp_abroad) != 0) ? round(($emp_local / ($emp_local + $emp_abroad)) * 100, 1) : 0
                ],  
                'Abroad'    => [
                    'frequency'         => $emp_abroad,
                    'percentage'        => (($emp_local + $emp_abroad) != 0) ? round(($emp_abroad / ($emp_local + $emp_abroad)) * 100, 1) : 0
                ]
            ]
        ];

        return view('client.graduates.grad-profile', $data);
    }

    public function index()
    {
        $campus_id  = auth()->user()->campus_id;
        $year       = Carbon::now()->subYears(30)->format('Y');
        $data['years']              = range(date('Y'), $year);
        $data['campuses']           = Campus::all();
        $data['year_graduated']     = $year_graduated = Carbon::now()->subYear()->format('Y');
        $data['courses']            = Course::where('campus_id', $campus_id)->get();

        $data['students']           = User::where('role', 'Student')->where('year_graduated', $year_graduated)->orderBy('lname')->get();

        return view('client.graduates.index', $data);
    }

    public function generateGradProfile(Request $request)
    {
        $year = Carbon::now()->subYears(30)->format('Y');
        $data['years']      = range(date('Y'), $year);
        $data['year_from']  = $year_from = $request['year_from'];
        $data['year_to']    = $year_to = $request['year_to'];
        $campus_id          = $data['campus_id'] = (auth()->user()->role == 'Coordinator') ? auth()->user()->campus_id : $request['campus_id'];
        $emp_campus_id      = $data['emp_campus_id'] = (auth()->user()->role == 'Coordinator') ? auth()->user()->campus_id : $request['emp_campus_id'];

        $data['emp_year_from']  = $emp_year_from = $request['emp_year_from'];
        $data['emp_year_to']    = $emp_year_to = $request['emp_year_to'];

        $data['campuses']   = Campus::all();
        $students           = User::where('role', 'Student')->when($campus_id, function ($query, $campus_id) {
                $query->where('users.campus_id', $campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$campus_id]);
            })->whereBetween('year_graduated', [$year_from, $year_to])->get();
        $total_student      = count($students);

        $array_year         = [];
        for ($i=$year_from; $i <= $year_to; $i++) {
            $student_count  = User::where('role', 'Student')->when($campus_id, function ($query, $campus_id) {
                    $query->where('users.campus_id', $campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$campus_id]);
                })->where('year_graduated', $i)
                ->count();

            $array_year[$i] = [
                'frequency'     => $student_count,
                'percentage'    => ($total_student != 0) ? round(($student_count / $total_student) * 100, 1) : 0
            ];
        }
        
        $male               = 0;
        $female             = 0;

        $married            = 0;
        $separated          = 0;
        $single             = 0;
        $widowed            = 0;
        foreach ($students as $item) {
            if($item->Gender == 'Male') {
                $male++;
            }
            if($item->Gender == 'Female') {
                $female++;
            }
            if($item->civil_status == 'Married') {
                $married++;
            }
            if($item->civil_status == 'Single') {
                $single++;
            }
            if($item->civil_status == 'Married but not living with spouse') {
                $separated++;
            }
            if($item->civil_status == 'Single Parent (born a child but not married)') {
                $widowed++;
            }
        }

        $total_Gender       = $male + $female;
        $total_civil        = $married + $separated + $single;

        $graduate_content = [
            'Gender' => [
                'Male'      => [
                    'frequency'     => $male,
                    'percentage'    => ($total_Gender != 0) ? round(($male / $total_Gender) * 100) : 0
                ],
                'Female'    => [
                    'frequency'     => $female,
                    'percentage'    => ($total_Gender != 0) ? round(($female / $total_Gender) * 100) : 0
                ]
            ],
            'Civil Status' => [
                'Married'                               => [
                    'frequency'     => $married,
                    'percentage'    => ($total_civil != 0) ? round(($married / $total_civil) * 100, 1) : 0
                ],
                'Married but not living with spouse'    => [
                    'frequency'     => $separated,
                    'percentage'    => ($total_civil != 0) ? round(($separated / $total_civil) * 100, 1) : 0
                ],
                'Single'                                => [
                    'frequency'     => $single,
                    'percentage'    => ($total_civil != 0) ? round(($single / $total_civil) * 100, 1) : 0
                ],
                'Single Parent'                         => [
                    'frequency'     => $widowed,
                    'percentage'    => ($total_civil != 0) ? round(($widowed / $total_civil) * 100, 1) : 0
                ]
            ],
            'Year Graduated' => $array_year
        ];

        $data['graduate_content'] = $graduate_content;

        // Employment Profile
        $array_status = [];
        $array_line   = [];
        $array_class  = [];
        $employment_statuses = config('alumni.present_employment_statuses');
        $businesses = config('alumni.businesses');
        $classifications = config('alumni.occupations');
        
        $total_selfemployed = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })->whereIn('employments.employment_status', [4,5])->count();

        $total_notemployed = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })->where('employments.employment_status', 2)->count();
        
        $total_emp_count  = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
            ->whereNotNull('employments.employment_status_present')
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })
            ->count();

        foreach ($employment_statuses as $item) {
            $emp_count  = User::join('employments','employments.user_id','=','users.id')
                ->select('users.id')
                ->where('users.role', 'Student')
                ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
                ->where('employments.employment_status_present', $item['id'])
                ->when($emp_campus_id, function ($query, $emp_campus_id) {
                    $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
                })
                ->count();

            $array_status[$item['name']] = [
                'frequency'     => $emp_count,
                'percentage'    => (($total_emp_count + $total_selfemployed + $total_notemployed) != 0) ? round(($emp_count / ($total_emp_count + $total_selfemployed + $total_notemployed)) * 100, 1) : 0
            ];
        }

        $array_status['Self-employed'] = [
            'frequency'         => $total_selfemployed,
            'percentage'        => (($total_emp_count + $total_selfemployed + $total_notemployed) != 0) ? round(($total_selfemployed / ($total_emp_count + $total_selfemployed + $total_notemployed)) * 100, 1) : 0
        ];
        
        $array_status['Not Employed but I was employed then'] = [
            'frequency'         => $total_notemployed,
            'percentage'        => (($total_emp_count + $total_selfemployed + $total_notemployed) != 0) ? round(($total_notemployed / ($total_emp_count + $total_selfemployed + $total_notemployed)) * 100, 1) : 0
        ];

        $total_business_count = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
            ->whereNotNull('employments.business_line')
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })
            ->count();

        foreach ($businesses as $item) {
            $business_count = User::join('employments','employments.user_id','=','users.id')
                ->select('users.id')
                ->where('users.role', 'Student')
                ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
                ->whereRaw('FIND_IN_SET(?, employments.business_line)', [$item['id']])
                ->when($emp_campus_id, function ($query, $emp_campus_id) {
                    $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
                })
                ->count();

            $array_line[$item['name']] = [
                'frequency'     => $business_count,
                'percentage'    => ($total_business_count != 0) ? round(($business_count / $total_business_count) * 100, 1) : 0
            ];
        }

        $total_class_count = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
            ->whereNotNull('employments.occupation_classification')
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })
            ->count();

        foreach ($classifications as $item) {
            $class_count = User::join('employments','employments.user_id','=','users.id')
                ->select('users.id')
                ->where('users.role', 'Student')
                ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
                ->where('employments.occupation_classification', $item['id'])
                ->when($emp_campus_id, function ($query, $emp_campus_id) {
                    $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
                })
                ->count();

            $array_class[$item['name']] = [
                'frequency'     => $class_count,
                'percentage'    => ($total_class_count != 0) ? round(($class_count / $total_class_count) * 100, 1) : 0
            ];
        }

        $emp_yes = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })->whereIn('employments.employment_status', [1,4,5])->count();

        $emp_no = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })->where('employments.employment_status', 2)->count();

        $emp_never = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })->where('employments.employment_status', 3)->count();

        $emp_local = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })->where('workplace', 'Local')->count();

        $emp_abroad = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->whereBetween('users.year_graduated', [$emp_year_from, $emp_year_to])
            ->when($emp_campus_id, function ($query, $emp_campus_id) {
                $query->where('users.campus_id', $emp_campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$emp_campus_id]);
            })->where('workplace', 'Abroad')->count();

        $data['employment_content'] = [
            'Present Employment Status' => [
                'Yes'                   => [
                    'frequency'         => $emp_yes,
                    'percentage'        => (($emp_yes + $emp_no + $emp_never) != 0) ? round(($emp_yes / ($emp_yes + $emp_no + $emp_never)) * 100, 1) : 0
                ],
                'No'                    => [
                    'frequency'         => $emp_no,
                    'percentage'        => (($emp_yes + $emp_no + $emp_never) != 0) ? round(($emp_no / ($emp_yes + $emp_no + $emp_never)) * 100, 1) : 0
                ],
                'Never Employed'        => [
                    'frequency'         => $emp_never,
                    'percentage'        => (($emp_yes + $emp_no + $emp_never) != 0) ? round(($emp_never / ($emp_yes + $emp_no + $emp_never)) * 100, 1) : 0
                ]
            ],
            'Status of Appointment'     => $array_status,
            'Occupation Classification' => $array_class,
            'Major line of business of the company the graduates are presently employed' => $array_line,
            'Place of work' => [
                'Local'     => [
                    'frequency'         => $emp_local,
                    'percentage'        => (($emp_local + $emp_abroad) != 0) ? round(($emp_local / ($emp_local + $emp_abroad)) * 100, 1) : 0
                ],  
                'Abroad'    => [
                    'frequency'         => $emp_abroad,
                    'percentage'        => (($emp_local + $emp_abroad) != 0) ? round(($emp_abroad / ($emp_local + $emp_abroad)) * 100, 1) : 0
                ]
            ]
        ];

        return view('client.graduates.grad-profile', $data);
    }

    public function students(Request $request)
    {
        $year                   = Carbon::now()->subYears(30)->format('Y');
        $data['campus_id']      = $campus_id = $request['campus_id'] ?? auth()->user()->campus_id;
        $data['year_graduated'] = $year_graduated = $request['year_graduated'];
        $data['semester']       = $semester = $request['semester'];
        $data['courses']        = Course::where('campus_id', $campus_id)->get();

        $data['years']          = range(date('Y'), $year);
        $data['campuses']       = Campus::all();
        
        $data['students']   = User::where('role', 'Student')->when($campus_id, function ($query, $campus_id) {
                $query->where('campus_id', $campus_id);
            })
            ->when($year_graduated, function ($query, $year_graduated) {
                $query->where('year_graduated', $year_graduated);
            })
            ->when($semester, function ($query, $semester) {
                $query->where('semester', $semester);
            })
            ->orderBy('lname')
            ->get();

        return view('client.graduates.index', $data);
    }

    public function store(GraduateRequest $request)
    {
        $password               = Str::random(10);

        $user = new User;
        $user->fname            = $request['fname'];
        $user->mname            = $request['mname'];
        $user->lname            = $request['lname'];
        $user->year_graduated   = $request['year_graduated'];
        $user->course_id        = $request['course_id'];
        $user->email            = $request['email'];
        $user->password         = bcrypt($password);
        $user->save();

        // Send email notification
        SendWelcomeEmailJob::dispatch($user, $password)->delay(now()->addSeconds(10));

        return redirect()->back()->with('success', 'New student has been added.');
    }

    public function uploadUser(Request $request)
    {
        if($request->has('file')) {
            $file  = $request->file('file');
            Excel::import(new UsersImport, $file);
        }

        return redirect()->to('client/graduates')->with('success', 'Students has been uploaded.');
    }
}
