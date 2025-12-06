<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\departmentMasterModelHRMS;
use App\auditDepartmentMasterModelHRMS;

class departmentMasterHRMSController extends Controller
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

        $data1 = departmentMasterModelHRMS::where('dp_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('department_master_hrms', compact('data'));

    }

    public function insert(Request $request) {

        $lclObj = new departmentMasterModelHRMS();
        $lclObjAudit = new auditDepartmentMasterModelHRMS();

        $lclDepartment = departmentMasterModelHRMS::select('dp_department')->where('dp_status', '=', 0)->where('dp_department', '=', $request->txtDepartment)->first();
        if($lclDepartment === null) {

             $lclDepartmentCode1 = departmentMasterModelHRMS::select('dp_id')->orderBy('dp_id', 'desc')->limit(1)->get();

                if($lclDepartmentCode1->isEmpty()) {
                    $lclDepartmentCode = "DP-1";
                } else {
                    $lclDepartmentCode2 = strval($lclDepartmentCode1[0]['dp_id']+1);
                    $lclDepartmentCode = "DP-".$lclDepartmentCode2;
                }
            // main table insertion
            $lclObj->dp_department = $request->txtDepartment;
            $lclObj->dp_department_code = $lclDepartmentCode;
            $lclObj->dp_user_name = Auth::user()->name;
            $lclObj->dp_user_email = Auth::user()->email;

            // audit table insertion
            $lclObjAudit->au_dp_department = $request->txtDepartment;
            $lclObjAudit->au_dp_department_code = $lclDepartmentCode;
            $lclObjAudit->au_dp_action = "insert";
            $lclObjAudit->au_dp_user_name = Auth::user()->name;
            $lclObjAudit->au_dp_user_email = Auth::user()->email;

            $lclObj->save();
            $lclObjAudit->save();
            return response()->json('1');
        } else {
            return response()->json('10');
        }
        
    }

    public function update(Request $request) {

        $form_data = array(
            'dp_department' => $request->txtDepartment1
        );

        $lclObjAudit = new auditDepartmentMasterModelHRMS();

        $lclObjAudit->au_dp_department = $request->txtDepartment1;
        $lclObjAudit->au_dp_department_code = "DP-".$request->id;
        $lclObjAudit->au_dp_action = "update";
        $lclObjAudit->au_dp_user_name = Auth::user()->name;
        $lclObjAudit->au_dp_user_email = Auth::user()->email;

        $lclObjAudit->save();

        departmentMasterModelHRMS::wheredp_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'dp_status' => 1
        );
        
        $data1 = departmentMasterModelHRMS::where('dp_id', '=', $request->id)->first();
        $lclObjAudit = new auditDepartmentMasterModelHRMS();
         // audit table insertion
        $lclObjAudit->au_dp_department = $data1->dp_department;
        $lclObjAudit->au_dp_department_code = $data1->dp_department_code;
        $lclObjAudit->au_dp_action = "delete";
        $lclObjAudit->au_dp_user_name = Auth::user()->name;
        $lclObjAudit->au_dp_user_email = Auth::user()->email;

        $lclObjAudit->save();

        departmentMasterModelHRMS::wheredp_id($request->id)->update($form_data);
        
    }

    public function audit() {
        $data1 = auditDepartmentMasterModelHRMS::get();
        $data = encrypt($data1);

        return view('audit_department_master_hrms', compact('data'));
    }
}
