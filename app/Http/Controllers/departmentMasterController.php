<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests;
use App\departmentMasterModel;
use App\auditDepartmentMasterModel;

class departmentMasterController extends Controller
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

        $data1 = departmentMasterModel::where('dp_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('department_master', compact('data'))->with('sl_no', 1);


    }

    public function insert(Request $request) {

        $department = departmentMasterModel::where('dp_department_name', '=', $request->txtDepartment)->where('dp_higher_education', '=', $request->selEducation)->first();
        if ($department === null) {


        $lclObj = new departmentMasterModel();
        $lclObjAudit = new auditDepartmentMasterModel();

        $lclObj->dp_higher_education = $request->selEducation;
        $lclObj->dp_department_name = $request->txtDepartment;
        $lclObj->dp_user_name = Auth::user()->name;
        $lclObj->dp_user_email = Auth::user()->email;

         // audit table insertion
        $lclObjAudit->au_dp_higher_education = $request->selEducation;
        $lclObjAudit->au_dp_department_name = $request->txtDepartment;
        $lclObjAudit->au_dp_user_name = Auth::user()->name;
        $lclObjAudit->au_dp_user_email = Auth::user()->email;
        $lclObjAudit->au_dp_action = "add";

        $lclObj->save();
        $lclObjAudit->save();

        return response()->json('1');
        } else {
            return response()->json("100");
        }

    }

    public function update(Request $request) {

        // $department1 = departmentMasterModel::where('dp_department_name', '=', $request->txtDepartment1)->where('dp_higher_education', '=', $request->selEducation1)->first();
        // if ($department1 === null) {

        $form_data = array(
            'dp_higher_education' => $request->selEducation1,
            'dp_department_name' => $request->txtDepartment1
        );

        $lclObjAudit = new auditDepartmentMasterModel();

        // audit table insertion
        $lclObjAudit->au_dp_higher_education = $request->selEducation1;
        $lclObjAudit->au_dp_department_name = $request->txtDepartment1;
		$lclObjAudit->au_dp_user_name = Auth::user()->name;
        $lclObjAudit->au_dp_user_email = Auth::user()->email;
        $lclObjAudit->au_dp_action = "edit";
        $lclObjAudit->save();


        departmentMasterModel::wheredp_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        // } else {
        //     return response()->json("200");
        // }
    }
}

    public function delete(Request $request) {

        $form_data = array(
            'dp_status' => 1

        );

        departmentMasterModel::wheredp_id($request->id)->update($form_data);


        $data1 = departmentMasterModel::where('dp_id', '=', $request->id)->first();
        $data1->dp_id;
        $lclObjAudit = new auditDepartmentMasterModel();
         // audit table insertion
        $lclObjAudit->au_dp_higher_education = $data1->dp_higher_education;
        $lclObjAudit->au_dp_department_name = $data1->dp_department_name;
        $lclObjAudit->au_dp_user_name = Auth::user()->name;
        $lclObjAudit->au_dp_user_email = Auth::user()->email;
        $lclObjAudit->au_dp_action = "delete";
        $lclObjAudit->save();
        
    }

    public function departmentView(){
        $data1 = auditDepartmentMasterModel::where('au_dp_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('audit_department_master')->withData($data)->with('sl_no', 1);
    }
}
