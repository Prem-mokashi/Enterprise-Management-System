<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Crypt;
use App\Http\Requests;
use App\managerMasterModel;
use App\auditLeaveMasterModel;
use App\leaveMasterModel;
use App\leaveBalanceModel;
use App\employeeModel;
use App\payrollMasterModel;
use App\weekOffModel;

class approveLeaveController extends Controller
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

        $data1 = leaveMasterModel::get();
        $data = encrypt($data1);

        return view('approve_leave', compact('data'));

    }

    public function approveLeave(Request $request) {

        $form_data = array(
            'al_status' => 0

        );

        if($request->selLeave1 == "Paid Leave") {

          $lclGrossSalary = payrollMasterModel::where('pm_email_id', '=', $request->txtEmailID1)->limit(1)->orderBy('pm_id', 'DESC')->first();

          $lclWeekOffCount = weekOffModel::where('hs_status', '=', 1)->count();
          $lclFinalCount = 30 - ($lclWeekOffCount * 4);

          $lclOneDaySalary = $lclGrossSalary->pm_gross_salary / $lclFinalCount;

          $lclFinalLeaveAmount = $lclOneDaySalary * floatval($request->txtDays1);
          $lclFinalGrossSalary = $lclGrossSalary->pm_gross_salary - $lclFinalLeaveAmount;


          $lclFinalLeaveAmount1 = $lclGrossSalary->pm_leave_amount + $lclFinalLeaveAmount;

          $form_data1 = array(
              'pm_gross_salary' => $lclFinalGrossSalary,
              'pm_leave_amount' => $lclFinalLeaveAmount1
          );

          payrollMasterModel::wherepm_email_id($request->txtEmailID1)->limit(1)->orderBy('pm_id', 'DESC')->update($form_data1);

          $lclObjAudit = new auditLeaveMasterModel();

          // audit table insertion
          $lclObjAudit->au_al_name = $request->txtName1;
          $lclObjAudit->au_al_email = $request->txtEmailID1;
          $lclObjAudit->au_al_department = $request->selDepartment1;
          $lclObjAudit->au_al_designation = $request->selDesignation1;
          $lclObjAudit->au_al_leave = $request->selLeave1;
          $lclObjAudit->au_al_manager = $request->selManagers1;
          $lclObjAudit->au_al_date_from = $request->txtDateFrom1;
          $lclObjAudit->au_al_date_to = $request->txtDateTo1;
          $lclObjAudit->au_al_days = $request->txtDays1;
          $lclObjAudit->au_al_reason = $request->txtReason1;
          $lclObjAudit->au_al_action = Auth::user()->name."-approved";
          $lclObjAudit->au_al_status = 0;
          $lclObjAudit->au_al_user_name = Auth::user()->name;
          $lclObjAudit->au_al_user_email = Auth::user()->email;

          $lclObjAudit->save();

          // // mail sending code starts
          // $to_name = $request->txtName;
          // $to_email = $request->txtEmailID1;
          // $data = array('name'=>'Dear sir/Madam',
          //                       'body1' => $request->txtName1,
          //                       'body2' => $request->txtEmailID1,
          //                       'body3' => $request->selDepartment1,
          //                       'body4' => $request->selDesignation1,
          //                       'body5' => $request->selLeave1,
          //                       'body6' => $request->txtDateFrom1,
          //                       'body7' => $request->txtDateTo1,
          //                       'body8' => $request->txtDays1,
          //                       'body9' => $request->txtReason1,
          //                       'body10' => "Your Leave application is Approved.");

                     
          //       Mail::send('emails.leave_approve_reject', $data, function($message) use ($to_name, $to_email) {
          //       $message->to($to_email, $to_name)
          //       ->subject('Leave Application Approved');
          //       $message->from('.test@gmail.com', 'Leave Application Approved');
          //       });

          leaveMasterModel::whereal_id($request->id)->update($form_data);
          

        } else {

          $lclLeave = leaveBalanceModel::where('lb_email', '=', $request->txtEmailID1)->where('lb_leave_type', '=', $request->selLeave1)->first();
          $lclNewLeave = $lclLeave->lb_leave_balance - $request->txtDays1;

          $form_data1 = array(
              'lb_leave_balance' => $lclNewLeave
          );

          $lclObjAudit = new auditLeaveMasterModel();

          // audit table insertion
          $lclObjAudit->au_al_name = $request->txtName1;
          $lclObjAudit->au_al_email = $request->txtEmailID1;
          $lclObjAudit->au_al_department = $request->selDepartment1;
          $lclObjAudit->au_al_designation = $request->selDesignation1;
          $lclObjAudit->au_al_leave = $request->selLeave1;
          $lclObjAudit->au_al_manager = $request->selManagers1;
          $lclObjAudit->au_al_date_from = $request->txtDateFrom1;
          $lclObjAudit->au_al_date_to = $request->txtDateTo1;
          $lclObjAudit->au_al_days = $request->txtDays1;
          $lclObjAudit->au_al_reason = $request->txtReason1;
          $lclObjAudit->au_al_action = Auth::user()->name."-approved";
          $lclObjAudit->au_al_status = 0;
          $lclObjAudit->au_al_user_name = Auth::user()->name;
          $lclObjAudit->au_al_user_email = Auth::user()->email;

          $lclObjAudit->save();

          // mail sending code starts
          // $to_name = $request->txtName;
          // $to_email = $request->txtEmailID1;
          // $data = array('name'=>'Dear sir/Madam',
          //                       'body1' => $request->txtName1,
          //                       'body2' => $request->txtEmailID1,
          //                       'body3' => $request->selDepartment1,
          //                       'body4' => $request->selDesignation1,
          //                       'body5' => $request->selLeave1,
          //                       'body6' => $request->txtDateFrom1,
          //                       'body7' => $request->txtDateTo1,
          //                       'body8' => $request->txtDays1,
          //                       'body9' => $request->txtReason1,
          //                       'body10' => "Your Leave application is Approved.");

                     
          //       Mail::send('emails.leave_approve_reject', $data, function($message) use ($to_name, $to_email) {
          //       $message->to($to_email, $to_name)
          //       ->subject('Leave Application Approved');
          //       $message->from('.test@gmail.com', 'Leave Application Approved');
          //       });

          leaveMasterModel::whereal_id($request->id)->update($form_data);
          leaveBalanceModel::wherelb_email($request->txtEmailID1)->limit(1)->update($form_data1);
        }

        
        if ($request->ajax()) {
            return response()->json('1');
        }
    }

    public function rejectLeave(Request $request) {

        $form_data = array(
            'al_status' => 3

        );

        $lclObjAudit = new auditLeaveMasterModel();

        // audit table insertion
        $lclObjAudit->au_al_name = $request->txtName1;
        $lclObjAudit->au_al_email = $request->txtEmailID1;
        $lclObjAudit->au_al_department = $request->selDepartment1;
        $lclObjAudit->au_al_designation = $request->selDesignation1;
        $lclObjAudit->au_al_leave = $request->selLeave1;
        $lclObjAudit->au_al_manager = $request->selManagers1;
        $lclObjAudit->au_al_date_from = $request->txtDateFrom1;
        $lclObjAudit->au_al_date_to = $request->txtDateTo1;
        $lclObjAudit->au_al_days = $request->txtDays1;
        $lclObjAudit->au_al_reason = $request->txtReason1;
        $lclObjAudit->au_al_action = Auth::user()->name."-rejected";
        $lclObjAudit->au_al_status = 3;
        $lclObjAudit->au_al_user_name = Auth::user()->name;
        $lclObjAudit->au_al_user_email = Auth::user()->email;

        $lclObjAudit->save();
        // mail sending code starts
        $to_name = $request->txtName;
        $to_email = $request->txtEmailID1;
        $data = array('name'=>'Dear sir/Madam',
                              'body1' => $request->txtName1,
                              'body2' => $request->txtEmailID1,
                              'body3' => $request->selDepartment1,
                              'body4' => $request->selDesignation1,
                              'body5' => $request->selLeave1,
                              'body6' => $request->txtDateFrom1,
                              'body7' => $request->txtDateTo1,
                              'body8' => $request->txtDays1,
                              'body9' => $request->txtReason1,
                              'body10' => "Your Leave application is Rejected.");

                   
              Mail::send('emails.leave_approve_reject', $data, function($message) use ($to_name, $to_email) {
              $message->to($to_email, $to_name)
              ->subject('Leave Application Rejected');
              $message->from('infysky.test@gmail.com', 'Leave Application Rejected');
              });

        leaveMasterModel::whereal_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('1');
        }
    }
}
