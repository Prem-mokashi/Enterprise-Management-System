<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Http\Requests;
use App\CRegModel;
use App\IRegModel;
use App\PRegModel;
use App\WRegModel;
use App\adminMasterModel;
use App\configQuestionModel;
use App\FeedbackDataModel;
use App\studentDetailsModel;

class feddbackFormController extends Controller
{
    //
     /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */
    public function __construct() {

        $this->middleware("auth");

    }


    public function index() {

     return view('feedback_form');
}

//geting feedback URL
public function getUrlData(Request $request) {

        $data = configQuestionModel::where('con_status', '=', 0)->where('con_title', '=', $request->txtReg)->get();

        return encrypt(json_encode($data));
    }

 public function insert(Request $request) {

    $lclQuestion = explode("<>", $request->txtQuestion);
    $lclOption = explode("<>", $request->txtOption);
    $lclComment = explode("<>", $request->txtComment);

     $session = new Session();
     $value = $request->session()->get('studentId');

     $lclRegDate = studentDetailsModel::selectRaw('sd_reg_date')->where('sd_status', '=', 0)->where('sd_id', '=', $value)->first();
        for ($val = 0; $val < count($lclQuestion); $val++) {
        $lclQuestion1 = explode("<>", $request->txtQuestion);
        $lclOption1 = explode("<>", $request->txtOption);

        $lclComment1 = explode("<>", $request->txtComment);

       
        $lclObj = new FeedbackDataModel();
        $lclObj->fd_reg_type = $request->mainTitle;
        $lclObj->fd_reg_course = $request->txtReg;
        $lclObj->fd_reg_date = $lclRegDate->sd_reg_date;
        $lclObj->fd_stu_name = $request->txtStudentName;
        $lclObj->fd_stu_mobile = $request->txtMobileNo;
        $lclObj->fd_stu_email = $request->txtStudentEmail;
        $lclObj->fd_stu_college = $request->txtCollegeName;
        $lclObj->fd_question = $lclQuestion1[$val];
        $lclObj->fd_option1 = $lclOption1[$val];
        $lclObj->fd_comment = $lclComment1[$val];
        $lclObj->fd_user_name = Auth::user()->name;
        $lclObj->fd_user_email = Auth::user()->email;

        $lclObj->save();

        
    //updating status = 2 after submiting feedback form
        $form_data = array(
            'sd_status' => 2

        );

        
          studentDetailsModel::wheresd_id($value)->update($form_data);
      
 
    }

}
    public function thankYou(){
        
       
        return view('thank_you');
    }
}
