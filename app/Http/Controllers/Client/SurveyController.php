<?php

namespace App\Http\Controllers\Client;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Client\Training;
use App\Models\Client\Education;
use App\Models\Client\Employment;
use App\Models\Client\Suggestion;
use App\Models\Client\Examination;
use App\Models\Client\TracerSurvey;
use App\Http\Controllers\Controller;

class SurveyController extends Controller
{
    public function create(Request $request)
    {
        $user_id                        = auth()->user()->id;
        $education_id                   = $request['education_id'];
        $examination_id                 = $request['exam_id'];
        $training_id                    = $request['training_id'];
        $data['user']                   = User::find($user_id);
        $data['course_reasons']         = config('alumni.course_reasons');
        $data['employment_statuses']    = config('alumni.employment_statuses');
        $data['presents']               = config('alumni.present_employment_statuses');
        $data['businesses']             = config('alumni.businesses');
        $data['position_levels']        = config('alumni.position_levels');
        $data['monthly_earnings']       = config('alumni.monthly_earnings');
        $data['job_sources']            = config('alumni.job_sources');
        $data['job_accepts']            = config('alumni.job_accepts');
        $data['years_take']             = config('alumni.years_take');
        $data['change_job_reasons']     = config('alumni.change_job_reasons');
        $data['competencies']           = config('alumni.competencies');
        $data['reasons_unemployed']     = config('alumni.reasons_unemployed');
        $data['reasons_selfemployed']   = config('alumni.reasons_selfemployed');
        $data['regions']                = config('alumni.regions');
        $data['occupations']            = config('alumni.occupations');
        $data['tab']                    = $request['tab'] ?? '';

        $data['education']              = isset($education_id) ? Education::find($education_id) : [];
        $data['exam']                   = isset($examination_id) ? Examination::find($examination_id) : [];
        $data['training']               = isset($training_id) ? Training::find($training_id) : [];
        $data['employment']             = Employment::where('user_id', $user_id)->first();

        return view('client.survey.create', $data);
    }

    public function store(Request $request)
    {
        $what = $request['what'];
        switch ($what) {
            case 'information':
                
                $user_id                    = auth()->user()->id;
                $user                       = User::find($user_id);
                $user->fname                = $request['fname'];
                $user->mname                = $request['mname'];
                $user->lname                = $request['lname'];
                $user->birthdate            = $request['birthdate'];
                $user->mobile_number        = $request['mobile_number'];
                $user->civil_status         = $request['civil_status'];
                $user->Gender               = $request['Gender'];
                $user->region               = $request['region'];
                $user->location             = $request['location'];
                $user->telephone            = $request['telephone'];
                $user->permanent_address    = $request['permanent_address'];
                $user->save();

                return redirect()->back()->with('success', 'General information has been updated.');

                break;

            case 'education':
                
                if($request['degree'] == '' && $request['school'] == '' && $request['year_graduated'] == '' && $request['awards'] == '') {
                    return redirect()->to('client/survey/create?tab=education')->with('error', 'All fields are required.');
                }

                $education_id               = $request['education_id'];
                $user_id                    = auth()->user()->id;
                $education                  = isset($education_id) ? Education::find($education_id) : new Education;
                $education->degree          = $request['degree'];
                $education->school          = $request['school'];
                $education->year_graduated  = $request['year_graduated'];
                $education->awards          = $request['awards'];
                $education->user_id         = $user_id;
                $education->save();

                return redirect()->to('client/survey/create?tab=education')->with('success', 'Educational background has been saved.');

                break;

            case 'examination':
                
                if($request['title'] == '' && $request['date_taken'] == '' && $request['rating'] == '') {
                    return redirect()->to('client/survey/create?tab=education')->with('error', 'All fields are required.');
                }

                $examination_id             = $request['exam_id'];
                $user_id                    = auth()->user()->id;
                $examination                = isset($examination_id) ? Examination::find($examination_id) : new Examination;
                $examination->title         = $request['title'];
                $examination->date_taken    = $request['date_taken'];
                $examination->rating        = $request['rating'];
                $examination->user_id       = $user_id;
                $examination->save();

                return redirect()->to('client/survey/create?tab=education')->with('success', 'Examination data has been saved.');

                break;

            case 'reasons':
                
                $user_id    = auth()->user()->id;
                $user       = User::find($user_id);
                $user->reasons_for_taking_course      = isset($request['reason_courses']) ? implode(',', $request['reason_courses']) : '';
                $user->reason_for_taking_course_other = $request['others'];
                $user->save();

                return redirect()->to('client/survey/create?tab=education');

                break;

            case 'trainings':

                if($request['title'] == '' && $request['credits_earn'] == '' && $request['institution'] == '') {
                    return redirect()->to('client/survey/create?tab=training')->with('error', 'All fields are required.');
                }
                
                $user_id        = auth()->user()->id;
                $training_id    = $request['training_id'];
                $training                = isset($training_id) ? Training::find($training_id) : new Training;
                $training->title         = $request['title'];
                $training->credits_earn  = $request['credits_earn'];
                $training->institution   = $request['institution'];
                $training->user_id       = $user_id;
                $training->save();

                return redirect()->to('client/survey/create?tab=training')->with('success', 'Training data has been saved.');

                break;

            case 'advance_studies':
                
                $user_id    = auth()->user()->id;
                $user       = User::find($user_id);
                $user->for_promotion         = $request['for_promotion'];
                $user->for_development       = $request['for_development'];
                $user->advance_studies_other = $request['others'];
                $user->save();

                return redirect()->to('client/survey/create?tab=training');

                break;

            case 'employment':
                
                $user_id    = auth()->user()->id;
                $employment = new Employment;
                $employment->user_id                        = $user_id;
                $employment->employment_status              = $request['employment_status'];
                $employment->employment_status_present      = $request['employment_status_present'];
                $employment->occupation                     = $request['occupation'];
                $employment->business_line                  = $request['business_line'];
                $employment->workplace                      = $request['workplace'];
                $employment->position_level                 = $request['position_level'];
                $employment->gross_income                   = $request['gross_income'];
                $employment->job_source                     = $request['job_source'];
                $employment->accept_reasons                 = isset($request['accept_reasons']) ? implode(',', $request['accept_reasons']) : '';
                $employment->is_job_related_to_course       = $request['is_job_related_to_course'];
                $employment->is_first_job                   = $request['is_first_job'];
                $employment->first_employment_status        = $request['first_employment_status'];
                $employment->first_occupation               = $request['first_occupation'];
                $employment->first_business_line            = $request['first_business_line'];
                $employment->first_workplace                = $request['first_workplace'];
                $employment->first_position_level           = $request['first_position_level'];
                $employment->first_gross_income             = $request['first_gross_income'];
                $employment->first_job_source               = $request['first_job_source'];
                $employment->is_first_job_related_to_course = $request['is_first_job_related_to_course'];
                $employment->year_duration                  = $request['year_duration'];
                $employment->job_change                     = isset($request['job_change']) ? implode(',', $request['job_change']) : '';
                $employment->job_duration                   = $request['job_duration'];
                $employment->year_gap                       = $request['year_gap'];
                $employment->competencies                   = isset($request['competencies']) ? implode(',', $request['competencies']) : '';
                $employment->reasons_unemployed             = isset($request['reasons_unemployed']) ? implode(',', $request['reasons_unemployed']) : '';
                $employment->reasons_selfemployed           = isset($request['reasons_selfemployed']) ? implode(',', $request['reasons_selfemployed']) : '';
                $employment->own_business_line              = $request['own_business_line'];
                $employment->own_gross_income               = $request['own_gross_income'];
                $employment->own_year_gap                   = $request['own_year_gap'];
                $employment->own_competencies               = isset($request['own_competencies']) ? implode(',', $request['own_competencies']) : '';
                $employment->suggestions                    = $request['suggestions'];
                $employment->first_job_specify              = $request['first_job_specify'];
                $employment->year_duration_specify          = $request['year_duration_specify'];
                $employment->present_job_specify            = $request['present_job_specify'];
                $employment->occupation_classification      = $request['occupation_classification'];
                $employment->first_job_change               = isset($request['first_job_change']) ? implode(',', $request['first_job_change']) : '';
                $employment->save();

                if(isset($request['suggestions']) && $request['suggestions'] != '') {
                    $suggestion = new Suggestion;
                    $suggestion->user_id = auth()->user()->id;
                    $suggestion->content = $request['suggestions'];
                    $suggestion->is_sent = false;
                    $suggestion->save();
                }

                return redirect()->to('client/survey/create?tab=employment')->with('success', 'Employment data has been saved. Thank you for taking this survey.');

                break;
            
            case 'suggestion':
                
                if(isset($request['content']) && $request['content'] != '') {
                    $suggestion = new Suggestion;
                    $suggestion->user_id = auth()->user()->id;
                    $suggestion->content = $request['content'];
                    $suggestion->is_sent = false;
                    $suggestion->save();
                }

                return redirect()->back()->with('success', 'Your suggestions has been sent!');

                break;
        }
    }

    public function deleteEducation($id)
    {
        $education = Education::find($id);
        $education->delete();

        return redirect()->to('client/survey/create?tab=education')->with('success', 'Educational background has been deleted.');
    }

    public function deleteExam($id)
    {
        $exam = Examination::find($id);
        $exam->delete();

        return redirect()->to('client/survey/create?tab=education')->with('success', 'Examination has been deleted.');
    }

    public function deleteTraining($id)
    {
        $training = Training::find($id);
        $training->delete();

        return redirect()->to('client/survey/create?tab=training')->with('success', 'Training has been deleted.');
    }
}
