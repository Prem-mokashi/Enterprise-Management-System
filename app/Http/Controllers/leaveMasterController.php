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
use App\payrollMasterModel;
use App\employeeModel;

class leaveMasterController extends Controller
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

        $data1 = leaveMasterModel::where('al_status', '!=', 1)->where('al_user_email', '=', Auth::user()->email)->get();
        $lclLeaveType = leaveBalanceModel::where('lb_email', '=', Auth::user()->email)->distinct()->get();
        $lclDeptDesi = employeeModel::where('em_email_id', '=', Auth::user()->email)->first();
        $lclDepartment = $lclDeptDesi->em_department;
        $lclDesignation = $lclDeptDesi->em_designation;
        $lclManager = managerMasterModel::where('mm_status', '!=', 1)->where('mm_department', '=', $lclDeptDesi->em_department)->get();

        $data = encrypt($data1);

        return view('leave_master', compact('data', 'lclLeaveType', 'lclManager', 'lclDepartment', 'lclDesignation'));

    }

    public function insert(Request $request) {

        $lclObj = new leaveMasterModel();
        $lclObjAudit = new auditLeaveMasterModel();

        $lclLeave = leaveMasterModel::select('al_status')->where('al_status', '=', 2)->where('al_email', '=', $request->txtEmailID)->first();
        if($lclLeave === null) {

            $lclLastID = leaveMasterModel::selectRaw('count(*) as total')->first();

            if($lclLastID->count() > 0) {
            
                $lclId = $lclLastID->total + 1;

            } else {

                $lclId = 1;
            }

            if($request->selLeave != "Paid Leave") {


                $lclLeaveBalance = leaveBalanceModel::where('lb_leave_type', '=', $request->selLeave)->where('lb_email', '=', $request->txtEmailID)->first();
               
                if($lclLeaveBalance->lb_leave_balance >= $request->txtDays) {
                    // main table insertion
                    $lclObj->al_name = $request->txtName;
                    $lclObj->al_email = $request->txtEmailID;
                    $lclObj->al_department = $request->selDepartment;
                    $lclObj->al_designation = $request->selDesignation;
                    $lclObj->al_leave = $request->selLeave;
                    $lclObj->al_manager = $request->selManagers;
                    $lclObj->al_date_from = $request->txtDateFrom;
                    $lclObj->al_date_to = $request->txtDateTo;
                    $lclObj->al_days = $request->txtDays;
                    $lclObj->al_desig_level = Auth::user()->desig_level;
                    $lclObj->al_reason = $request->txtReason;
                    $lclObj->al_status = 2;
                    $lclObj->al_user_name = Auth::user()->name;
                    $lclObj->al_user_email = Auth::user()->email;

                    // audit table insertion
                    $lclObjAudit->au_al_name = $request->txtName;
                    $lclObjAudit->au_al_email = $request->txtEmailID;
                    $lclObjAudit->au_al_department = $request->selDepartment;
                    $lclObjAudit->au_al_designation = $request->selDesignation;
                    $lclObjAudit->au_al_leave = $request->selLeave;
                    $lclObjAudit->au_al_manager = $request->selManagers;
                    $lclObjAudit->au_al_date_from = $request->txtDateFrom;
                    $lclObjAudit->au_al_date_to = $request->txtDateTo;
                    $lclObjAudit->au_al_days = $request->txtDays;
                    $lclObjAudit->au_al_reason = $request->txtReason;
                    $lclObjAudit->au_al_action = "insert";
                    $lclObjAudit->au_al_status = 2;
                    $lclObjAudit->au_al_user_name = Auth::user()->name;
                    $lclObjAudit->au_al_user_email = Auth::user()->email;

                  // // mail sending code starts
                  // $to_name = $request->txtName;
                  // $to_email = $request->selManagers;
                  // $data = array('name'=>'Dear sir/Madam',
                  //                           'body1' => $request->txtName,
                  //                           'body2' => $request->txtEmailID,
                  //                           'body3' => $request->selDepartment,
                  //                           'body4' => $request->selDesignation,
                  //                           'body5' => $request->selLeave,
                  //                           'body6' => $request->txtDateFrom,
                  //                           'body7' => $request->txtDateTo,
                  //                           'body8' => $request->txtDays,
                  //                           'body10' => $lclId,
                  //                           'body9' => $request->txtReason);

                       
                  // Mail::send('emails.mail_hrms', $data, function($message) use ($to_name, $to_email) {
                  // $message->to($to_email, $to_name)
                  // ->subject('Leave Application');
                  // $message->from('.test@gmail.com', 'Leave Application');
                  // });
                // mail sending code ends

                $lclObj->save();
                $lclObjAudit->save();
                return response()->json('1');

            } else {
                return response()->json('5');
            }

            

        } else {

                    

                    $lclObj->al_name = $request->txtName;
                    $lclObj->al_email = $request->txtEmailID;
                    $lclObj->al_department = $request->selDepartment;
                    $lclObj->al_designation = $request->selDesignation;
                    $lclObj->al_leave = $request->selLeave;
                    $lclObj->al_manager = $request->selManagers;
                    $lclObj->al_date_from = $request->txtDateFrom;
                    $lclObj->al_date_to = $request->txtDateTo;
                    $lclObj->al_days = $request->txtDays;
                    $lclObj->al_desig_level = Auth::user()->desig_level;
                    $lclObj->al_reason = $request->txtReason;
                    $lclObj->al_status = 2;
                    $lclObj->al_user_name = Auth::user()->name;
                    $lclObj->al_user_email = Auth::user()->email;

                    // audit table insertion
                    $lclObjAudit->au_al_name = $request->txtName;
                    $lclObjAudit->au_al_email = $request->txtEmailID;
                    $lclObjAudit->au_al_department = $request->selDepartment;
                    $lclObjAudit->au_al_designation = $request->selDesignation;
                    $lclObjAudit->au_al_leave = $request->selLeave;
                    $lclObjAudit->au_al_manager = $request->selManagers;
                    $lclObjAudit->au_al_date_from = $request->txtDateFrom;
                    $lclObjAudit->au_al_date_to = $request->txtDateTo;
                    $lclObjAudit->au_al_days = $request->txtDays;
                    $lclObjAudit->au_al_reason = $request->txtReason;
                    $lclObjAudit->au_al_action = "insert";
                    $lclObjAudit->au_al_status = 2;
                    $lclObjAudit->au_al_user_name = Auth::user()->name;
                    $lclObjAudit->au_al_user_email = Auth::user()->email;

                  // // mail sending code starts
                  // $to_name = $request->txtName;
                  // $to_email = $request->selManagers;
                  // $data = array('name'=>'Dear sir/Madam',
                  //                           'body1' => $request->txtName,
                  //                           'body2' => $request->txtEmailID,
                  //                           'body3' => $request->selDepartment,
                  //                           'body4' => $request->selDesignation,
                  //                           'body5' => $request->selLeave,
                  //                           'body6' => $request->txtDateFrom,
                  //                           'body7' => $request->txtDateTo,
                  //                           'body8' => $request->txtDays,
                  //                           'body10' => $lclId,
                  //                           'body9' => $request->txtReason);

                       
                  // Mail::send('emails.mail_hrms', $data, function($message) use ($to_name, $to_email) {
                  // $message->to($to_email, $to_name)
                  // ->subject('Leave Application');
                  // $message->from('.test@gmail.com', 'Leave Application');
                  // });
                // mail sending code ends

                $lclObj->save();
                $lclObjAudit->save();
                return response()->json('1');

            }

        } else {
                return response()->json('6');
        }
        
    }

    public function update(Request $request) {

        $form_data = array(
            'al_status' => 4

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
        $lclObjAudit->au_al_action = "update";
        $lclObjAudit->au_al_status = 4;
        $lclObjAudit->au_al_user_name = Auth::user()->name;
        $lclObjAudit->au_al_user_email = Auth::user()->email;

        $lclObjAudit->save();

        leaveMasterModel::whereal_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    // public function delete(Request $request) {

    //     $form_data = array(
    //         'al_status' => 1
    //     );
        
    //     $data1 = managerMasterModel::where('al_id', '=', $request->id)->first();
    //     $lclObjAudit = new auditManagerMasterModel();
    //      // audit table insertion
    //     $lclObjAudit->au_al_name = $data1->al_name;
    //     $lclObjAudit->au_al_email = $data1->al_email;
    //     $lclObjAudit->au_al_department = $data1->al_department;
    //     $lclObjAudit->au_al_designation = $data1->al_designation;
    //     $lclObjAudit->au_al_leave = $data1->al_leave;
    //     $lclObjAudit->au_al_manager = $data1->al_manager;
    //     $lclObjAudit->au_al_date_from = $data1->al_date_from;
    //     $lclObjAudit->au_al_date_to = $data1->al_date_to;
    //     $lclObjAudit->au_al_days = $data1->al_days;
    //     $lclObjAudit->au_al_reason = $data1->al_reason;
    //     $lclObjAudit->au_al_action = "delete";
    //     $lclObjAudit->au_al_status = 2;
    //     $lclObjAudit->au_al_user_name = Auth::user()->name;
    //     $lclObjAudit->au_al_user_email = Auth::user()->email;

    //     $lclObjAudit->save();

    //     managerMasterModel::wheremm_id($request->id)->update($form_data);
        
    // }

    public function audit() {

        $data1 = auditLeaveMasterModel::get();
        $data = encrypt($data1);

        return view('audit_leave_master', compact('data'));

    }
}
