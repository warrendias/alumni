<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Client\Campus;
use App\Models\Client\Course;
use App\Models\Client\Gallery;
use App\Models\Client\Employment;
use Illuminate\Support\Facades\DB;
use App\Models\Client\Announcement;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $year               = Carbon::now()->subYears(30)->format('Y');
        $data['year_from']  = $year_from = Carbon::now()->subYears(10)->format('Y');
        $data['year_to']    = $year_to = Carbon::now()->format('Y');
        $data['years']      = range(date('Y'), $year);
        $role               = auth()->user()->role;
        $campus_id          = ($role == 'Coordinator') ? auth()->user()->campus_id : '';
        $data['schools']    = $schools = Campus::all();

        if($role == 'Coordinator') {
            // Status of Employment of Graduates
            $data['seg_categories'] = "['".auth()->user()->campus->name."']";
            $user_ids    = User::where('role', 'Student')
                ->when($campus_id, function ($query, $campus_id) {
                    $query->where('campus_id', $campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$campus_id]);
                })
                ->where('role', 'Student')
                ->whereBetween('year_graduated', [$year_from, $year_to])
                ->pluck('id');

            $employments = Employment::whereIn('user_id', $user_ids)->get();
            $employed    = 0;
            $never       = 0;
            $unemployed  = 0;

            foreach ($employments as $item) {
                if(in_array($item->employment_status, [1,4,5])) {
                    $employed++;
                }
                if($item->employment_status == 2) {
                    $unemployed++;
                }
                if($item->employment_status == 3) {
                    $never++;
                }
            }

            $data['seg_series'] = [
                [
                    'name'  => 'Employed',
                    'data'  => [$employed],
                    'color' => '#68B984'
                ],
                [
                    'name'  => 'Unemployed',
                    'data'  => [$unemployed],
                    'color' => '#FF6464'
                ],
                [
                    'name'  => 'Never Employed',
                    'data'  => [$never],
                    'color' => '#2E3840'
                ]
            ];

            // Status of Employment per Program
            $sep_categories         = '';
            $sep_data               = [];
            $data['sep_categories'] = '';
            $data['sep_series']     = [];
            $courses = Course::select('name')->where('campus_id', $campus_id)->orderBy('name')->get();
            foreach ($courses as $item) {
                $sep_categories .= $item->name."','";
                $sep_data[]      = $this->getData('program', $item->name, $year_from, $year_to, $campus_id);
            }

            $data['sep_series']   = [
                'name'  => 'Employed Percentage',
                'data'  => $sep_data
            ];
            $data['sep_categories'] = "['".substr($sep_categories,0,-3)."']";

            // Percentage of employment of Graduates
            $data['peg_year'] = $peg_year = Carbon::now()->subYears(10)->format('Y');
            $year_now = Carbon::now()->format('Y');
            $peg_data = [];
            for ($i=$peg_year; $i <= $year_now; $i++) {
                $employed   = User::join('employments','employments.user_id','=','users.id')
                                ->select('users.*','employments.employment_status')
                                ->when($campus_id, function ($query, $campus_id) {
                                    $query->where('campus_id', $campus_id);
                                })->where('role', 'Student')
                                ->where('year_graduated', $i)
                                ->whereIn('employments.employment_status', [1,4,5])
                                ->count();

                $peg_total = User::join('employments','employments.user_id','=','users.id')
                                ->select('users.*','employments.employment_status')
                                ->when($campus_id, function ($query, $campus_id) {
                                    $query->where('campus_id', $campus_id);
                                })->where('role', 'Student')
                                ->where('year_graduated', $i)
                                ->count();
                
                $total = 0;
                if($peg_total != 0) {
                    $total = round(($employed / $peg_total) * 100);
                }
                
                $peg_data[]   = $total;
            }
            
            $data['peg_series'] = [
                'name'  => 'Employed Percentage',
                'data'  => $peg_data
            ];

            // Relevance of the Curriculum to Present Job
            $cpj_users  = Employment::whereIn('user_id', $user_ids)->whereNotNull('is_job_related_to_course');
            $total_user = $cpj_users->count();
            $count_yes  = Employment::whereIn('user_id', $user_ids)->where('is_job_related_to_course', 1)->count();
            $count_no   = Employment::whereIn('user_id', $user_ids)->where(function ($query) {
                $query->orWhereNull('is_job_related_to_course')->orWhere('is_job_related_to_course', 0);
            })->count();
            $data['cpj_series'] = [
                'name'  => 'Relevance',
                'colorByPoint'  => true,
                'data'  => [
                    [
                        'name'      => 'Yes',
                        'y'         => ($total_user != 0) ? round(($count_yes / $total_user) * 100) : 0,
                        'sliced'    => true,
                        'selected'  => true
                    ],
                    [
                        'name'      => 'No',
                        'y'         => ($total_user != 0) ? round(($count_no / $total_user) * 100) : 0
                    ]
                ]
            ];

            // Competencies
            $com_categories = '';
            $com_data       = [];
            $competencies   = config('alumni.competencies');
            foreach ($competencies as $key => $item) {
                $com_categories .= $item['name']."','";
                $com_data[] = $this->getData('competency', $item['id'], $year_from, $year_to, $campus_id);
                if($key == 5) break;
            }
            $data['com_categories'] = "['".substr($com_categories,0,-3)."']";
            $data['com_series']     = [
                'name'              => 'Percentage',
                'data'              => $com_data[0],
                'pointPlacement'    => 'on'
            ];

            // Respondents
            $array_respondents = [];
            $courses = Course::where('campus_id', $campus_id)->get();
            foreach ($courses as $item) {
                $respondents = User::join('employments','employments.user_id','=','users.id')
                    ->select('users.*','employments.employment_status')
                    ->where('campus_id', $campus_id)
                    ->where('course_id', $item->id)
                    ->where('role', 'Student')
                    ->whereBetween('year_graduated', [$year_from, $year_to])
                    ->count();

                $array_respondents[] = [$item->name, $respondents];
            }

            $data['res_series'] = $array_respondents;
        }

        if($role == 'Admin') {
            // Status of Employment of Graduates
            $seg_categories = '';
            $user_ids    = User::where('role', 'Student')->whereBetween('year_graduated', [$year_from, $year_to])->pluck('id');
            
            $array_seg_employed     = [];
            $array_seg_unemployed   = [];
            $array_seg_never        = [];

            foreach ($schools as $campus) {
                $seg_categories .= $campus->name."','";
                $employed    = 0;
                $never       = 0;
                $unemployed  = 0;
                $students    = User::join('employments','employments.user_id','=','users.id')
                    ->select('users.*','employments.employment_status')
                    ->where('users.role', 'Student')->where('users.campus_id', $campus->id)
                    ->whereRaw("course_id in (select id from courses where campus_id = ?)", [$campus->id])
                    ->whereBetween('users.year_graduated', [$year_from, $year_to])
                    ->get();

                foreach ($students as $item) {
                    if(in_array($item->employment_status, [1,4,5])) {
                        $employed++;
                    }
                    if($item->employment_status == 2) {
                        $unemployed++;
                    }
                    if($item->employment_status == 3) {
                        $never++;
                    }
                }

                $array_seg_employed[]   = $employed;
                $array_seg_unemployed[] = $unemployed;
                $array_seg_never[]      = $never;
            }
            
            $data['seg_categories'] = "['".substr($seg_categories,0,-3)."']";
            $data['seg_series'] = [
                [
                    'name'  => 'Employed',
                    'data'  => $array_seg_employed
                ],
                [
                    'name'  => 'Unemployed',
                    'data'  => $array_seg_unemployed
                ],
                [
                    'name'  => 'Never Employed',
                    'data'  => $array_seg_never
                ]
            ];

            // Status of Employment per Program
            $sep_categories         = '';
            $sep_data               = [];
            $data['sep_categories'] = '';
            $data['sep_series']     = [];
            $courses = Course::select('name')->where('campus_id', 1)->orderBy('name')->get();
            foreach ($courses as $item) {
                $sep_categories .= $item->name."','";
                $sep_data[]        = $this->getData('program', $item->name, $year_from, $year_to, 1);
            }
            
            $data['sep_series']   = [
                'name'  => 'Employed Percentage',
                'data'  => $sep_data
            ];
            $data['sep_categories'] = "['".substr($sep_categories,0,-3)."']";

            // Percentage of employment of Graduates
            $data['peg_year'] = $peg_year = Carbon::now()->subYears(10)->format('Y');
            $year_now = Carbon::now()->format('Y');
            $peg_data = [];
            for ($i=$peg_year; $i <= $year_now; $i++) {
                $employed   = User::join('employments','employments.user_id','=','users.id')
                                ->select('users.*','employments.employment_status')
                                ->when($campus_id, function ($query, $campus_id) {
                                    $query->where('campus_id', $campus_id);
                                })->where('role', 'Student')
                                ->where('year_graduated', $i)
                                ->whereIn('employments.employment_status', [1,4,5])
                                ->count();

                $peg_total = User::join('employments','employments.user_id','=','users.id')
                                ->select('users.*','employments.employment_status')
                                ->when($campus_id, function ($query, $campus_id) {
                                    $query->where('campus_id', $campus_id);
                                })->where('role', 'Student')
                                ->where('year_graduated', $i)
                                ->count();
                
                $total = 0;
                if($peg_total != 0) {
                    $total = round(($employed / $peg_total) * 100);
                }
                
                $peg_data[]   = $total;
            }

            $data['peg_series'] = [
                'name'  => 'Employed Percentage',
                'data'  => $peg_data
            ];

            // Relevance of the Curriculum to Present Job
            $cpj_users  = Employment::whereIn('user_id', $user_ids)->whereNotNull('is_job_related_to_course');
            $total_user = $cpj_users->count();
            $count_yes  = Employment::whereIn('user_id', $user_ids)->where('is_job_related_to_course', 1)->count();
            $count_no   = Employment::whereIn('user_id', $user_ids)->where('is_job_related_to_course', 0)->count();
            $data['cpj_series'] = [
                'name'  => 'Relevance',
                'colorByPoint'  => true,
                'data'  => [
                    [
                        'name'      => 'Yes',
                        'y'         => ($total_user != 0) ? round(($count_yes / $total_user) * 100) : 0,
                        'sliced'    => true,
                        'selected'  => true
                    ],
                    [
                        'name'      => 'No',
                        'y'         => ($total_user != 0) ? round(($count_no / $total_user) * 100) : 0
                    ]
                ]
            ];

            // Competencies
            $com_categories = '';
            $com_data       = [];
            $competencies   = config('alumni.competencies');
            foreach ($competencies as $key => $item) {
                $com_categories .= $item['name']."','";
                $com_data[] = $this->getData('competency', $item['id'], $year_from, $year_to, 1);
                if($key == 5) break;
            }
            $data['com_categories'] = "['".substr($com_categories,0,-3)."']";
            $data['com_series']     = [
                'name'              => 'Percentage',
                'data'              => $com_data[0],
                'pointPlacement'    => 'on'
            ];
        }

        $data['announcements'] = Announcement::latest()->limit(1)->get();
        $data['galleries'] = Gallery::latest()->get();
        $data['reasons_unemployed'] = $reasons_unemployed = config('alumni.reasons_unemployed');
        $arr_reasons = [];
        
        $stud_total = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->whereBetween('users.year_graduated', [$year_from, $year_to])
            ->whereNotNull('employments.reasons_unemployed')
            ->where('employments.reasons_unemployed', '!=', '')
            ->when($campus_id, function ($query, $campus_id) {
                $query->where('users.campus_id', $campus_id);
            })
            ->count();

        foreach ($reasons_unemployed as $item) {
            $stud_grad  = User::join('employments','employments.user_id','=','users.id')
                ->select('users.id')
                ->where('users.role', 'Student')
                ->whereBetween('users.year_graduated', [$year_from, $year_to])
                ->whereRaw('FIND_IN_SET(?, employments.reasons_unemployed)', [$item['id']])
                ->when($campus_id, function ($query, $campus_id) {
                    $query->where('users.campus_id', $campus_id);
                })
                ->count();

            $arr_reasons[$item['name']] = [
                'frequency'     => $stud_grad,
                'percentage'    => ($stud_total != 0) ? round(($stud_grad / $stud_total) * 100, 1) : 0
            ];
        }

        $data['arr_reasons'] = $arr_reasons;
        
        return view('home', $data);
    }

    public function generateChart(Request $request)
    {
        $year               = Carbon::now()->subYears(30)->format('Y');
        $data['year_from']  = $year_from = $request['year_from'];
        $data['year_to']    = $year_to = $request['year_to'];
        $data['years']      = range(date('Y'), $year);
        $data['campus_id']  = $campus_id = $request['campus_id'] ?? auth()->user()->campus_id;
        $role               = auth()->user()->role;
        $data['schools']    = Campus::all();
        $schools            = Campus::when($campus_id, function ($query, $campus_id) {
            $query->where('id', $campus_id);
        })->get();

        if($role == 'Coordinator') {
            // Status of Employment of Graduates
            $data['seg_categories'] = "['".auth()->user()->campus->name."']";
            $campus_id   = auth()->user()->campus_id;
            $user_ids    = User::where('role', 'Student')->where('campus_id', $campus_id)
                ->where('role', 'Student')
                ->whereBetween('year_graduated', [$year_from, $year_to])
                ->whereRaw("course_id in (select id from courses where campus_id = ?)", [$campus_id])
                ->pluck('id');
            $employments = Employment::whereIn('user_id', $user_ids)->get();
            $employed    = 0;
            $never       = 0;
            $unemployed  = 0;

            foreach ($employments as $item) {
                if(in_array($item->employment_status, [1,4,5])) {
                    $employed++;
                }
                if($item->employment_status == 2) {
                    $unemployed++;
                }
                if($item->employment_status == 3) {
                    $never++;
                }
            }

            $data['seg_series'] = [
                [
                    'name'  => 'Employed',
                    'data'  => [$employed],
                    'color' => '#68B984'
                ],
                [
                    'name'  => 'Unemployed',
                    'data'  => [$unemployed],
                    'color' => '#FF6464'
                ],
                [
                    'name'  => 'Never Employed',
                    'data'  => [$never],
                    'color' => '#2E3840'
                ]
            ];

            // Status of Employment per Program
            $sep_categories         = '';
            $sep_data               = [];
            $data['sep_categories'] = '';
            $data['sep_series']     = [];
            $courses = Course::select('name')->where('campus_id', $campus_id)->orderBy('name')->get();
            foreach ($courses as $item) {
                $sep_categories .= $item->name."','";
                $sep_data[]      = $this->getData('program', $item->name, $year_from, $year_to, $campus_id);
            }
            
            $data['sep_series']   = [
                'name'  => 'Employed Percentage',
                'data'  => $sep_data
            ];
            $data['sep_categories'] = "['".substr($sep_categories,0,-3)."']";

            // Percentage of employment of Graduates
            $data['peg_year'] = $peg_year = $request['year_from'];
            $year_now = $request['year_to'];
            $peg_data = [];
            for ($i=$peg_year; $i <= $year_now; $i++) { 
                $employed   = User::join('employments','employments.user_id','=','users.id')
                                ->select('users.*','employments.employment_status')
                                ->when($campus_id, function ($query, $campus_id) {
                                    $query->where('campus_id', $campus_id);
                                })->where('role', 'Student')
                                ->where('year_graduated', $i)
                                ->whereIn('employments.employment_status', [1,4,5])
                                ->count();

                $peg_total = User::join('employments','employments.user_id','=','users.id')
                                ->select('users.*','employments.employment_status')
                                ->when($campus_id, function ($query, $campus_id) {
                                    $query->where('campus_id', $campus_id);
                                })->where('role', 'Student')
                                ->where('year_graduated', $i)
                                ->count();
                
                $total = 0;
                if($peg_total != 0) {
                    $total = round(($employed / $peg_total) * 100);
                }
                
                $peg_data[]   = $total;
            }

            $data['peg_series'] = [
                'name'  => 'Employed Percentage',
                'data'  => $peg_data
            ];

            // Relevance of the Curriculum to Present Job
            $cpj_users  = Employment::whereIn('user_id', $user_ids)->whereNotNull('is_job_related_to_course');
            $total_user = $cpj_users->count();
            $count_yes  = Employment::whereIn('user_id', $user_ids)->where('is_job_related_to_course', 1)->count();
            $count_no   = Employment::whereIn('user_id', $user_ids)->where('is_job_related_to_course', 0)->count();;
            $data['cpj_series'] = [
                'name'  => 'Relevance',
                'colorByPoint'  => true,
                'data'  => [
                    [
                        'name'      => 'Yes',
                        'y'         => ($total_user != 0) ? round(($count_yes / $total_user) * 100) : 0,
                        'sliced'    => true,
                        'selected'  => true
                    ],
                    [
                        'name'      => 'No',
                        'y'         => ($total_user != 0) ? round(($count_no / $total_user) * 100) : 0
                    ]
                ]
            ];

            // Competencies
            $com_categories = '';
            $com_data       = [];
            $competencies   = config('alumni.competencies');
            foreach ($competencies as $key => $item) {
                $com_categories .= $item['name']."','";
                $com_data[] = $this->getData('competency', $item['id'], $year_from, $year_to, $campus_id);
                if($key == 5) break;
            }
            $data['com_categories'] = "['".substr($com_categories,0,-3)."']";
            $data['com_series']     = [
                'name'              => 'Percentage',
                'data'              => $com_data[0],
                'pointPlacement'    => 'on'
            ];

            // Respondents
            $array_respondents = [];
            $courses = Course::where('campus_id', $campus_id)->get();
            foreach ($courses as $item) {
                $respondents = User::join('employments','employments.user_id','=','users.id')
                    ->select('users.*','employments.employment_status')
                    ->where('role', 'Student')
                    ->where('campus_id', $campus_id)
                    ->where('course_id', $item->id)
                    ->whereBetween('year_graduated', [$year_from, $year_to])
                    ->count();

                $array_respondents[] = [$item->name, $respondents];
            }

            $data['res_series'] = $array_respondents;
        }

        if($role == 'Admin') {
            // Status of Employment of Graduates
            $seg_categories = '';
            $user_ids    = User::where('role', 'Student')->whereBetween('year_graduated', [$year_from, $year_to])->when($campus_id, function ($query, $campus_id) {
                $query->where('campus_id', $campus_id)->whereRaw("course_id in (select id from courses where campus_id = ?)", [$campus_id]);
            })->pluck('id');
            
            $array_seg_employed     = [];
            $array_seg_unemployed   = [];
            $array_seg_never        = [];

            foreach ($schools as $campus) {
                $seg_categories .= $campus->name."','";
                $employed    = 0;
                $never       = 0;
                $unemployed  = 0;
                $students    = User::join('employments','employments.user_id','=','users.id')
                    ->select('users.*','employments.employment_status')
                    ->where('users.role', 'Student')->where('users.campus_id', $campus->id)
                    ->whereRaw("course_id in (select id from courses where campus_id = ?)", [$campus->id])
                    ->whereBetween('users.year_graduated', [$year_from, $year_to])
                    ->get();

                foreach ($students as $item) {
                    if(in_array($item->employment_status, [1,4,5])) {
                        $employed++;
                    }
                    if($item->employment_status == 2) {
                        $unemployed++;
                    }
                    if($item->employment_status == 3) {
                        $never++;
                    }
                }

                $array_seg_employed[]   = $employed;
                $array_seg_unemployed[] = $unemployed;
                $array_seg_never[]      = $never;
            }
            
            $data['seg_categories'] = "['".substr($seg_categories,0,-3)."']";
            $data['seg_series'] = [
                [
                    'name'  => 'Employed',
                    'data'  => $array_seg_employed,
                    'color' => '#68B984'
                ],
                [
                    'name'  => 'Unemployed',
                    'data'  => $array_seg_unemployed,
                    'color' => '#FF6464'
                ],
                [
                    'name'  => 'Never Employed',
                    'data'  => $array_seg_never,
                    'color' => '#2E3840'
                ]
            ];

            // Status of Employment per Program
            $sep_categories         = '';
            $sep_data               = [];
            $campus_set_id          = (isset($request['campus_id']) && $request['campus_id'] == '') ? 1 : $campus_id;
            $data['sep_categories'] = '';
            $data['sep_series']     = [];
            $courses = Course::select('name')->when($campus_set_id, function ($query, $campus_set_id) {
                $query->where('campus_id', $campus_set_id);
            })->orderBy('name')->get();
            foreach ($courses as $item) {
                $sep_categories .= $item->name."','";
                $sep_data[]      = $this->getData('program', $item->name, $year_from, $year_to, $campus_id);
            }
            
            $data['sep_series']   = [
                'name'  => 'Employed Percentage',
                'data'  => $sep_data
            ];
            $data['sep_categories'] = "['".substr($sep_categories,0,-3)."']";

            // Percentage of employment of Graduates
            $data['peg_year'] = $peg_year = $request['year_from'];
            $year_now = $request['year_to'];
            $peg_data = [];
            for ($i=$peg_year; $i <= $year_now; $i++) { 
                $employed   = User::join('employments','employments.user_id','=','users.id')
                                ->select('users.*','employments.employment_status')
                                ->when($campus_id, function ($query, $campus_id) {
                                    $query->where('campus_id', $campus_id);
                                })->where('role', 'Student')
                                ->where('year_graduated', $i)
                                ->whereIn('employments.employment_status', [1,4,5])
                                ->count();

                $peg_total = User::join('employments','employments.user_id','=','users.id')
                                ->select('users.*','employments.employment_status')
                                ->when($campus_id, function ($query, $campus_id) {
                                    $query->where('campus_id', $campus_id);
                                })->where('role', 'Student')
                                ->where('year_graduated', $i)
                                ->count();
                
                $total = 0;
                if($peg_total != 0) {
                    $total = round(($employed / $peg_total) * 100);
                }
                
                $peg_data[]   = $total;
            }

            $data['peg_series'] = [
                'name'  => 'Employed Percentage',
                'data'  => $peg_data
            ];

            // Relevance of the Curriculum to Present Job
            $cpj_users  = Employment::whereIn('user_id', $user_ids)->whereNotNull('is_job_related_to_course');
            $total_user = $cpj_users->count();
            $count_yes  = Employment::whereIn('user_id', $user_ids)->where('is_job_related_to_course', 1)->count();
            $count_no   = Employment::whereIn('user_id', $user_ids)->where('is_job_related_to_course', 0)->count();;
            $data['cpj_series'] = [
                'name'  => 'Relevance',
                'colorByPoint'  => true,
                'data'  => [
                    [
                        'name'      => 'Yes',
                        'y'         => ($total_user != 0) ? round(($count_yes / $total_user) * 100) : 0,
                        'sliced'    => true,
                        'selected'  => true
                    ],
                    [
                        'name'      => 'No',
                        'y'         => ($total_user != 0) ? round(($count_no / $total_user) * 100) : 0
                    ]
                ]
            ];

            // Competencies
            $com_categories = '';
            $com_data       = [];
            $competencies   = config('alumni.competencies');
            foreach ($competencies as $key => $item) {
                $com_categories .= $item['name']."','";
                $com_data[] = $this->getData('competency', $item['id'], $year_from, $year_to, $campus_id);
                if($key == 5) break;
            }
            $data['com_categories'] = "['".substr($com_categories,0,-3)."']";
            $data['com_series']     = [
                'name'              => 'Percentage',
                'data'              => $com_data[0],
                'pointPlacement'    => 'on'
            ];
        }

        $data['announcements'] = Announcement::latest()->get();
        $data['galleries'] = Gallery::latest()->get();

        $data['reasons_unemployed'] = $reasons_unemployed = config('alumni.reasons_unemployed');
        $arr_reasons = [];

        $stud_total = User::join('employments','employments.user_id','=','users.id')
            ->select('users.id')
            ->where('users.role', 'Student')
            ->whereBetween('users.year_graduated', [$year_from, $year_to])
            ->whereNotNull('employments.reasons_unemployed')
            ->where('employments.reasons_unemployed', '!=', '')
            ->when($campus_id, function ($query, $campus_id) {
                $query->where('users.campus_id', $campus_id);
            })
            ->count();

        foreach ($reasons_unemployed as $item) {
            $stud_grad  = User::join('employments','employments.user_id','=','users.id')
                ->select('users.id')
                ->where('users.role', 'Student')
                ->whereBetween('users.year_graduated', [$year_from, $year_to])
                ->whereRaw('FIND_IN_SET(?, employments.reasons_unemployed)', [$item['id']])
                ->when($campus_id, function ($query, $campus_id) {
                    $query->where('users.campus_id', $campus_id);
                })
                ->count();

            $arr_reasons[$item['name']] = [
                'frequency'     => $stud_grad,
                'percentage'    => ($stud_total != 0) ? round(($stud_grad / $stud_total) * 100, 1) : 0
            ];
        }

        $data['arr_reasons'] = $arr_reasons;
        
        return view('home', $data);
    }

    private function getData($what, $name, $year_from, $year_to, $campus_id)
    {
        $campus_id  = auth()->user()->campus_id ?? $campus_id;
        $role       = auth()->user()->role;

        switch ($what) {
            case 'program':
                
                $course_ids = Course::where('name', $name)->when($campus_id, function ($query, $campus_id) {
                    $query->where('campus_id', $campus_id);
                })->pluck('id');

                $employed   = User::join('employments','employments.user_id','=','users.id')
                                ->select('users.*','employments.employment_status')
                                ->when($campus_id, function ($query, $campus_id) {
                                    $query->where('campus_id', $campus_id);
                                })
                                ->whereIn('users.course_id', $course_ids)
                                ->whereBetween('year_graduated', [$year_from, $year_to])
                                ->whereIn('employments.employment_status', [1,4,5])
                                ->count();

                $allstudent = User::join('employments','employments.user_id','=','users.id')
                                ->select('users.*','employments.employment_status')
                                ->when($campus_id, function ($query, $campus_id) {
                                    $query->where('campus_id', $campus_id);
                                })
                                ->whereIn('users.course_id', $course_ids)
                                ->whereBetween('year_graduated', [$year_from, $year_to])
                                ->count();
                
                if($allstudent != 0) {
                    return round(($employed / $allstudent) * 100);
                }

                return 0;

                break;

            case 'competency':
                
                $results = User::join('employments','employments.user_id','=','users.id')
                    ->select('users.*','employments.employment_status','employments.competencies')
                    ->when($campus_id, function ($query, $campus_id) {
                        $query->where('campus_id', $campus_id);
                    })
                    ->whereBetween('year_graduated', [$year_from, $year_to])
                    ->get();
                
                $first  = 0;
                $second = 0;
                $third  = 0;
                $forth  = 0;
                $fifth  = 0;
                $sixth  = 0;
                foreach ($results as $item) {
                    $arr_competency = explode(',', $item->competencies);
                    $arr_own_competency = explode(',', $item->own_competencies);

                    if(in_array(1, $arr_competency)) {
                        $first++;
                    }

                    if(in_array(2, $arr_competency)) {
                        $second++;
                    }

                    if(in_array(3, $arr_competency)) {
                        $third++;
                    }

                    if(in_array(4, $arr_competency)) {
                        $forth++;
                    }

                    if(in_array(5, $arr_competency)) {
                        $fifth++;
                    }

                    if(in_array(6, $arr_competency)) {
                        $sixth++;
                    }

                    if(in_array(1, $arr_own_competency)) {
                        $first++;
                    }

                    if(in_array(2, $arr_own_competency)) {
                        $second++;
                    }

                    if(in_array(3, $arr_own_competency)) {
                        $third++;
                    }

                    if(in_array(4, $arr_own_competency)) {
                        $forth++;
                    }

                    if(in_array(5, $arr_own_competency)) {
                        $fifth++;
                    }

                    if(in_array(6, $arr_own_competency)) {
                        $sixth++;
                    }

                }

                $total = $first + $second + $third + $forth + $fifth + $sixth;
                return [
                    (isset($total) && $total != 0) ? ($first / $total) * 100 : 0,
                    (isset($total) && $total != 0) ? ($second / $total) * 100 : 0,
                    (isset($total) && $total != 0) ? ($third / $total) * 100 : 0,
                    (isset($total) && $total != 0) ? ($forth / $total) * 100 : 0,
                    (isset($total) && $total != 0) ? ($fifth / $total) * 100 : 0,
                    (isset($total) && $total != 0) ? ($sixth / $total) * 100 : 0
                ];

                break;
            
            default:
                # code...
                break;
        }
    }
}
