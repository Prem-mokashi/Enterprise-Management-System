<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\designationMasterModel;
use App\auditDesignationMasterModel;
use App\departmentMasterModelHRMS;
use App\designationLevelModel;

class designationMasterController extends Controller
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

        $data1 = designationMasterModel::where('dm_status', '=', 0)->get();
        $lclDepartment = departmentMasterModelHRMS::select('dp_department')->where('dp_status', '=', 0)->get();
        $lclLevel = designationLevelModel::select('dl_name')->where('dl_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('designation_master', compact('data', 'lclDepartment', 'lclLevel'));

    }

    public function insert(Request $request) {

        $lclObj = new designationMasterModel();
        $lclObjAudit = new auditDesignationMasterModel();

        $lclDesignation = designationMasterModel::select('dm_designation')->where('dm_status', '=', 0)->where('dm_designation', '=', $request->txtDesignation)->where('dm_department', '=', $request->selDepartment)->first();
        if($lclDesignation === null) {

            $lclDesignationCode1 = designationMasterModel::select('dm_id')->orderBy('dm_id', 'desc')->limit(1)->get();

                if($lclDesignationCode1->isEmpty()) {
                    $lclDesignationCode = "DS-1";
                } else {
                    $lclDesignationCode2 = strval($lclDesignationCode1[0]['dm_id']+1);
                    $lclDesignationCode = "DS-".$lclDesignationCode2;
                }

            // main table insertion
            $lclObj->dm_department = $request->selDepartment;
            $lclObj->dm_designation = $request->txtDesignation;
            $lclObj->dm_level = $request->selLevel;
            $lclObj->dm_designation_code = $lclDesignationCode;
            $lclObj->dm_user_name = Auth::user()->name;
            $lclObj->dm_user_email = Auth::user()->email;

            // audit table insertion
            $lclObjAudit->au_dm_department = $request->selDepartment;
            $lclObjAudit->au_dm_designation = $request->txtDesignation;
            $lclObjAudit->au_dm_designation_code = $lclDesignationCode;
            $lclObjAudit->au_dm_level = $request->selLevel;
            $lclObjAudit->au_dm_action = "insert";
            $lclObjAudit->au_dm_user_name = Auth::user()->name;
            $lclObjAudit->au_dm_user_email = Auth::user()->email;

            $lclObj->save();
            $lclObjAudit->save();
            return response()->json('1');
        } else {
            return response()->json('10');
        }
        
    }

    public function update(Request $request) {

        $form_data = array(
            'dm_department' => $request->selDepartment1,
            'dm_designation' => $request->txtDesignation1,
            'dm_level' => $request->selLevel1
        );

        $lclObjAudit = new auditDesignationMasterModel();

        $lclObjAudit->au_dm_department = $request->selDepartment1;
        $lclObjAudit->au_dm_designation = $request->txtDesignation1;
        $lclObjAudit->au_dm_designation_code = "DS-".$request->id;
        $lclObjAudit->au_dm_level = $request->selLevel1;
        $lclObjAudit->au_dm_action = "update";
        $lclObjAudit->au_dm_user_name = Auth::user()->name;
        $lclObjAudit->au_dm_user_email = Auth::user()->email;

        $lclObjAudit->save();

        designationMasterModel::wheredm_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'dm_status' => 1
        );
        
        $data1 = designationMasterModel::where('dm_id', '=', $request->id)->first();
        $lclObjAudit = new auditDesignationMasterModel();
         // audit table insertion
        $lclObjAudit->au_dm_department = $data1->dm_department;
        $lclObjAudit->au_dm_designation = $data1->dm_designation;
        $lclObjAudit->au_dm_designation_code = $data1->dm_designation_code;
        $lclObjAudit->au_dm_level = $data1->dm_level;
        $lclObjAudit->au_dm_action = "delete";
        $lclObjAudit->au_dm_user_name = Auth::user()->name;
        $lclObjAudit->au_dm_user_email = Auth::user()->email;

        $lclObjAudit->save();

        designationMasterModel::wheredm_id($request->id)->update($form_data);
        
    }

    public function audit() {

        $data1 = auditDesignationMasterModel::get();
        $data = encrypt($data1);

        return view('audit_designation_master', compact('data'));

    }
}
