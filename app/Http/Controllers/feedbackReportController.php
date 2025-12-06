<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\FeedbackDataModel;
use App\IRegModel;
use App\PRegModel;
use App\WRegModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Auth\RegistersUsers;

class feedbackReportController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */
    public function __construct() {

        $this->middleware("auth");

    }

    public function reportRegistration(Request $request) {


       return view('feedback_report');

    }

 

    public function reportRegistrationDetails(Request $request) {

        $lclDate1 = date("Y-m-d", strtotime($request->txtFromDate));
        $lclDate2 = date("Y-m-d", strtotime("+1 day", strtotime($request->txtToDate)));
        // echo $request->selRegistration;
        if($request->selRegistration == "Course Registration") {
           

           $lclStudentDetails = FeedbackDataModel::selectRaw('fd_stu_email, fd_stu_mobile, fd_reg_course, fd_reg_date, fd_stu_name, fd_reg_type, AVG(fd_option1) as avgRating')->where("fd_reg_type", "=", $request->selRegistration)->where("fd_reg_course", "=", $request->selTitle)->where("fd_status", "!=", 1)->GROUPBY("fd_stu_mobile", "fd_stu_email")->get();

                return encrypt(json_encode($lclStudentDetails));

            } else if($request->selRegistration == "Internship Registration") {

                $lclStudentDetails = FeedbackDataModel::selectRaw('fd_stu_email, fd_stu_mobile, fd_reg_course, fd_reg_date, fd_stu_name, fd_reg_type, AVG(fd_option1) as avgRating')->where("fd_reg_type", "=", $request->selRegistration)->where("fd_reg_course", "=", $request->selTitle)->where("fd_status", "!=", 1)->GROUPBY("fd_stu_mobile", "fd_stu_email")->get();

                return encrypt(json_encode($lclStudentDetails));

            } else if($request->selRegistration == "Project Registration") {

               $lclStudentDetails = FeedbackDataModel::selectRaw('fd_stu_email, fd_stu_mobile, fd_reg_course, fd_reg_date, fd_stu_name, fd_reg_type, AVG(fd_option1) as avgRating')->where("fd_reg_type", "=", $request->selRegistration)->where("fd_reg_course", "=", $request->selTitle)->where("fd_status", "!=", 1)->GROUPBY("fd_stu_mobile", "fd_stu_email")->get();
                return encrypt(json_encode($lclStudentDetails));

            } else if($request->selRegistration == "Workshop Registration") {

                $lclStudentDetails = FeedbackDataModel::selectRaw('fd_stu_email, fd_stu_mobile, fd_reg_course, fd_reg_date, fd_stu_name, fd_reg_type, AVG(fd_option1) as avgRating')->where("fd_reg_type", "=", $request->selRegistration)->where("fd_reg_course", "=", $request->selTitle)->where("fd_status", "!=", 1)->GROUPBY("fd_stu_mobile", "fd_stu_email")->get();
                return encrypt(json_encode($lclStudentDetails));

            } else {

                $lclStudentDetails = FeedbackDataModel::whereBetween('created_at', [$lclDate1, $lclDate2])->selectRaw('fd_stu_email, fd_stu_mobile, fd_reg_course, fd_reg_date, fd_stu_name, fd_reg_type, AVG(fd_option1) as avgRating')->where("fd_status", "=", 0)->groupBy('fd_stu_email', 'fd_stu_mobile')->SUM('fd_option1')->get();
                return encrypt(json_encode($lclStudentDetails));

            }
          
        
    }



    public function searchTitle(Request $request) {

        $data = FeedbackDataModel::select('fd_reg_course')->where('fd_status', '=', 0)->where('fd_reg_type', '=', $request->selRegistration)->GROUPBY('fd_reg_course')->get();

        return encrypt(json_encode($data));
    }

    public function getOption(Request $request) {

       echo $data = FeedbackDataModel::select('fd_option1')->GROUPBY('fd_stu_mobile')->get();

        return (json_encode($data));
    }

    public function getFeedbackData(Request $request) {
        $dataTable = FeedbackDataModel::where('fd_stu_email', '=', $request->txtStudentEmail)->get();
        return encrypt(json_encode($dataTable));
    }

    public function getOverallRating(Request $request) {
        $course = FeedbackDataModel::selectRaw('AVG(fd_option1) as courseRating')->where('fd_reg_type', '=', 'Course Registration')->get();

        $internship = FeedbackDataModel::selectRaw('AVG(fd_option1) as internshipRating')->where('fd_reg_type', '=', 'Internship Registration')->get();

        $project = FeedbackDataModel::selectRaw('AVG(fd_option1) as projectRating')->where('fd_reg_type', '=', 'Project Registration')->get();

        $workshop = FeedbackDataModel::selectRaw('AVG(fd_option1) as workshopRating')->where('fd_reg_type', '=', 'Workshop Registration')->get();
         return encrypt(json_encode(array("course" => $course, "internship" => $internship, "project" => $project, "workshop" => $workshop)));
    }

}
 
