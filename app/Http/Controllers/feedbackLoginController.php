<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

use App\Http\Requests;
use App\studentDetailsModel;
use App\FeedbackDataModel;

class feedbackLoginController extends Controller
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

        return view('feedback_login');
    }

    public function checkLogin(Request $request) {


         $lclEmail = studentDetailsModel::where('sd_email', '=', $request->email)->where('sd_mobile_no', '=', $request->password)->where('sd_status', '=', 0)->count();

         $lclStatus = studentDetailsModel::where('sd_email', '=', $request->email)->where('sd_mobile_no', '=', $request->password)->where('sd_status', '=', 2)->count();

        if($lclEmail > 0) {
            $lclEmail = studentDetailsModel::where('sd_email', '=', $request->email)->where('sd_mobile_no', '=', $request->password)->where('sd_status', '=', 0)->first();

            Session::put('studentId', $lclEmail->sd_id);
      
        return (json_encode($lclEmail));


    } else if( $lclStatus > 0){

        return response()->json('3');

    } else{
        return response()->json('2');

    }

    }
   
}


