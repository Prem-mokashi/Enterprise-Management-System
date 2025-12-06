<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\managerMasterModel;
use App\auditManagerMasterModel;
use App\departmentMasterModelHRMS;

class managerMasterController extends Controller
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

        $data1 = managerMasterModel::where('mm_status', '=', 0)->get();
        $lclDepartment = departmentMasterModelHRMS::select('dp_department')->where('dp_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('managers_master', compact('data', 'lclDepartment'));

    }

    public function insert(Request $request) {

        $lclObj = new managerMasterModel();
        $lclObjAudit = new auditManagerMasterModel();

        $lclManager = managerMasterModel::select('mm_email_id')->where('mm_status', '=', 0)->where('mm_email_id', '=', $request->txtEmailID)->first();
        if($lclManager === null) {

            $lclManagerCode1 = managerMasterModel::select('mm_id')->orderBy('mm_id', 'desc')->limit(1)->get();

                if($lclManagerCode1->isEmpty()) {
                    $lclManagerCode = "MM-1";
                } else {
                    $lclManagerCode2 = strval($lclManagerCode1[0]['dl_id']+1);
                    $lclManagerCode = "MM-".$lclManagerCode2;
                }
            // main table insertion
            $lclObj->mm_department = $request->selDepartment;
            $lclObj->mm_name = $request->txtManagers;
            $lclObj->mm_email_id = $request->txtEmailID;
            $lclObj->mm_code = $lclManagerCode;
            $lclObj->mm_user_name = Auth::user()->name;
            $lclObj->mm_user_email = Auth::user()->email;

            // audit table insertion
            $lclObjAudit->au_mm_department = $request->selDepartment;
            $lclObjAudit->au_mm_name = $request->txtManagers;
            $lclObjAudit->au_mm_email_id = $request->txtEmailID;
            $lclObjAudit->au_mm_code = $lclManagerCode;
            $lclObjAudit->au_mm_action = "insert";
            $lclObjAudit->au_mm_user_name = Auth::user()->name;
            $lclObjAudit->au_mm_user_email = Auth::user()->email;

            $lclObj->save();
            $lclObjAudit->save();
            return response()->json('1');
        } else {
            return response()->json('10');
        }
        
    }

    public function update(Request $request) {

        $form_data = array(
            'mm_department' => $request->selDepartment1,
            'mm_name' => $request->txtManagers1,
            'mm_email_id' => $request->txtEmailID1

        );

        $lclObjAudit = new auditManagerMasterModel();

        $lclManagerCode1 = "MM-".$request->id;

        $lclObjAudit->au_mm_department = $request->selDepartment1;
        $lclObjAudit->au_mm_name = $request->txtManagers1;
        $lclObjAudit->au_mm_email_id = $request->txtEmailID1;
        $lclObjAudit->au_mm_code = $lclManagerCode1;
        $lclObjAudit->au_mm_action = "update";
        $lclObjAudit->au_mm_user_name = Auth::user()->name;
        $lclObjAudit->au_mm_user_email = Auth::user()->email;

        $lclObjAudit->save();

        managerMasterModel::wheremm_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'mm_status' => 1
        );
        
        $data1 = managerMasterModel::where('mm_id', '=', $request->id)->first();
        $lclObjAudit = new auditManagerMasterModel();
         // audit table insertion
        $lclObjAudit->au_mm_department = $data1->mm_department;
        $lclObjAudit->au_mm_name = $data1->mm_name;
        $lclObjAudit->au_mm_email_id = $data1->mm_email_id;
        $lclObjAudit->au_mm_code = $data1->mm_code;
        $lclObjAudit->au_mm_action = "delete";
        $lclObjAudit->au_mm_user_name = Auth::user()->name;
        $lclObjAudit->au_mm_user_email = Auth::user()->email;

        $lclObjAudit->save();

        managerMasterModel::wheremm_id($request->id)->update($form_data);
        
    }

    public function audit() {

        $data1 = auditManagerMasterModel::get();
        $data = encrypt($data1);

        return view('audit_managers_master', compact('data'));

    }
}
