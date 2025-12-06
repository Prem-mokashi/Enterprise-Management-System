<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests;
use App\courseMasterModel;
use App\auditCourseMasterModel;

class courseMasterController extends Controller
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

        $data1 = courseMasterModel::where('cr_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('course_master', compact('data'))->with('sl_no', 1);


    }

    public function insert(Request $request) {

        $course = courseMasterModel::where('cr_course_name', '=', $request->txtCourseName)->first();
        if ($course === null) {

        $lclObj = new courseMasterModel();
        $lclObjAudit = new auditCourseMasterModel();

        $lclObj->cr_course_name = $request->txtCourseName;
        $lclObj->cr_user_name = Auth::user()->name;
        $lclObj->cr_user_email = Auth::user()->email;

         // audit table insertion
        $lclObjAudit->au_cr_course_name = $request->txtCourseName;
        $lclObjAudit->au_cr_user_name = Auth::user()->name;
        $lclObjAudit->au_cr_user_email = Auth::user()->email;
        $lclObjAudit->au_cr_action = "add";

        $lclObj->save();
        $lclObjAudit->save();

        return response()->json('1');
      } else {
            return response()->json("100");
        }
    }

    public function update(Request $request) {

        // $course1 = courseMasterModel::where('cr_course_name', '=', $request->txtCourseName1)->first();
        // if ($course1 === null) {

        $form_data = array(
            'cr_course_name' => $request->txtCourseName1
        );

        $lclObjAudit = new auditCourseMasterModel();

        // audit table insertion
        $lclObjAudit->au_cr_course_name = $request->txtCourseName1;
		$lclObjAudit->au_cr_user_name = Auth::user()->name;
        $lclObjAudit->au_cr_user_email = Auth::user()->email;
        $lclObjAudit->au_cr_action = "edit";
        $lclObjAudit->save();


        courseMasterModel::wherecr_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
        // } else {
        //     return response()->json("200");
        // }
    }

    public function delete(Request $request) {

        $form_data = array(
            'cr_status' => 1

        );

        courseMasterModel::wherecr_id($request->id)->update($form_data);


        $data1 = courseMasterModel::where('cr_id', '=', $request->id)->first();
        $data1->cr_id;
        $lclObjAudit = new auditCourseMasterModel();
         // audit table insertion
        $lclObjAudit->au_cr_course_name = $data1->cr_course_name;
		$lclObjAudit->au_cr_user_name = Auth::user()->name;
        $lclObjAudit->au_cr_user_email = Auth::user()->email;
        $lclObjAudit->au_cr_action = "delete";
        $lclObjAudit->save();
        
    }

    public function courseView(){
        $data1 = auditCourseMasterModel::where('au_cr_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('audit_course_master')->withData($data)->with('sl_no', 1);
    }
}


