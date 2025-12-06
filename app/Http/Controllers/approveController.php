<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\leaveMasterModel;
use App\leaveBalanceModel;
use App\payrollMasterModel;
use App\weekOffModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\RegistersUsers;

class approveController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */
    // public function __construct() {

    //     $this->middleware("auth");

    // }

    public function index(Request $request) {
        
        return view('approve');

    }

    public function checkApprove(Request $request) {

        $lclLeaveApprove = leaveMasterModel::where('al_id', '=', $request->id)->where('al_status', '=', 2)->count();

            if($lclLeaveApprove > 0) {

                if($request->txtLeaveType == "Paid Leave") {

                    $form_data = array(
                        'al_status' => 0

                    );

                  $lclGrossSalary = payrollMasterModel::where('pm_email_id', '=', $request->txtEmailID)->limit(1)->orderBy('pm_id', 'DESC')->first();

                  $lclWeekOffCount = weekOffModel::where('hs_status', '=', 1)->count();
                  $lclFinalCount = 30 - ($lclWeekOffCount * 4);

                  $lclOneDaySalary = $lclGrossSalary->pm_gross_salary / $lclFinalCount;

                  $lclFinalLeaveAmount = $lclOneDaySalary * floatval($request->txtDays);
                  $lclFinalGrossSalary = $lclGrossSalary->pm_gross_salary - $lclFinalLeaveAmount;


                  $lclFinalLeaveAmount1 = $lclGrossSalary->pm_leave_amount + $lclFinalLeaveAmount;

                  $form_data1 = array(
                      'pm_gross_salary' => $lclFinalGrossSalary,
                      'pm_leave_amount' => $lclFinalLeaveAmount1
                  );

                  payrollMasterModel::wherepm_email_id($request->txtEmailID)->limit(1)->orderBy('pm_id', 'DESC')->update($form_data1);

                  leaveMasterModel::whereal_id($request->id)->update($form_data);
                  echo "1";

                } else {

                    $form_data = array(
                        'al_status' => 0

                    );
                    // $request->txtEmailID;
                    $lclLeave = leaveBalanceModel::where('lb_email', '=', $request->txtEmailID)->where('lb_leave_type', '=', $request->txtLeaveType)->first();
                    $lclNewLeave = $lclLeave->lb_leave_balance - $request->txtDays;

                    $form_data1 = array(
                        'lb_leave_balance' => $lclNewLeave
                    );
                    leaveMasterModel::whereal_id($request->id)->update($form_data);
                    leaveBalanceModel::wherelb_email($request->txtEmailID)->limit(1)->update($form_data1);

                    // return response()->json('1');
                    echo "1";
                }

                    

            } else {
                // return response()->json('10');
                echo "10";
            }
    }

}