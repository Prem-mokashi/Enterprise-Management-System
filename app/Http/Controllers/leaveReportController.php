<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\employeeModel;
use App\leaveMasterModel;

use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\RegistersUsers;

class leaveReportController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */
    public function __construct() {

        $this->middleware("auth");

    }

    public function index() {

        $lclEmployee = employeeModel::where('em_status', '!=', 1)->get();

        return view('report_leaves', compact('lclEmployee'));

    }
 

    public function reportLeaveDetails(Request $request) {

        $lclDate1 = date("Y-m-d", strtotime($request->txtFromDate));
        $lclDate2 = date("Y-m-d", strtotime("+1 day", strtotime($request->txtToDate)));

        $lclUserDetails = leaveMasterModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where("al_email", "=", $request->selEmailID)->where("al_status", "!=", 1)->get();

        return encrypt(json_encode($lclUserDetails));
                

   
    }

}
 
