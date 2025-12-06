<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\leaveTypeMasterModel;
use App\auditLeaveTypeMasterModel;
use App\designationLevelModel;

class leaveTypeController extends Controller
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

        $data1 = leaveTypeMasterModel::where('lm_status', '=', 0)->get();
        $lclDesignation = designationLevelModel::select('dl_name')->where('dl_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('leave_types', compact('data', 'lclDesignation'));

    }

    public function insert(Request $request) {

        $lclObj = new leaveTypeMasterModel();
        $lclObjAudit = new auditLeaveTypeMasterModel();

        $lclLeaveType = leaveTypeMasterModel::where('lm_status', '=', 0)->where('lm_short', '=', $request->txtShort)->count();
        if($lclLeaveType === 0) {

            // main table insertion
            $lclObj->lm_leave_type = $request->txtLeave;
            $lclObj->lm_level = $request->txtLevel;
            $lclObj->lm_short = $request->txtShort;
            $lclObj->lm_no_leaves = $request->txtDays;
            $lclObj->lm_user_name = Auth::user()->name;
            $lclObj->lm_user_email = Auth::user()->email;

            // audit table insertion
            $lclObjAudit->au_lm_leave_type = $request->txtLeave;
            $lclObjAudit->au_lm_level = $request->txtLevel;
            $lclObjAudit->au_lm_short = $request->txtShort;
            $lclObjAudit->au_lm_no_leaves = $request->txtDays;
            $lclObjAudit->au_lm_action = "insert";
            $lclObjAudit->au_lm_user_name = Auth::user()->name;
            $lclObjAudit->au_lm_user_email = Auth::user()->email;

            $lclObj->save();
            $lclObjAudit->save();
            return response()->json('1');
        } else {
            return response()->json('10');
        }
        
    }

    public function update(Request $request) {

        $form_data = array(
            'lm_leave_type' => $request->txtLeave1,
            'lm_level' => $request->txtLevel1,
            'lm_short' => $request->txtShort1,
            'lm_no_leaves' => $request->txtDays1

        );

        $lclObjAudit = new auditLeaveTypeMasterModel();

        $lclObjAudit->au_lm_leave_type = $request->txtLeave1;
        $lclObjAudit->au_lm_level = $request->txtLevel1;
        $lclObjAudit->au_lm_short = $request->txtShort1;
        $lclObjAudit->au_lm_no_leaves = $request->txtDays1;
        $lclObjAudit->au_lm_action = "update";
        $lclObjAudit->au_lm_user_name = Auth::user()->name;
        $lclObjAudit->au_lm_user_email = Auth::user()->email;

        $lclObjAudit->save();

        leaveTypeMasterModel::wherelm_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'lm_status' => 1
        );
        
        $data1 = leaveTypeMasterModel::where('lm_id', '=', $request->id)->first();
        $lclObjAudit = new auditLeaveTypeMasterModel();
         // audit table insertion
        $lclObjAudit->au_lm_leave_type = $data1->lm_leave_type;
        $lclObjAudit->au_lm_level = $data1->lm_level;
        $lclObjAudit->au_lm_short = $data1->lm_short;
        $lclObjAudit->au_lm_no_leaves = $data1->lm_no_leaves;
        $lclObjAudit->au_lm_action = "delete";
        $lclObjAudit->au_lm_user_name = Auth::user()->name;
        $lclObjAudit->au_lm_user_email = Auth::user()->email;

        $lclObjAudit->save();

        leaveTypeMasterModel::wherelm_id($request->id)->update($form_data);
        
    }

    public function audit() {

        $data1 = auditLeaveTypeMasterModel::get();
        $data = encrypt($data1);

        return view('audit_leave_types', compact('data'));

    }
}
