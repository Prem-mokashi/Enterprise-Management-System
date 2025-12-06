<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\occupationModel;
use App\auditOccupationModel;
class occupationController extends Controller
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

        $data1 = occupationModel::where('oc_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('occupation_master', compact('data'))->with('sl_no', 1);


    }

    public function insert(Request $request) {

        $occupation = occupationModel::where('oc_occupation', '=', $request->txtOccupation)->first();
        if ($occupation === null) {

        $lclObj = new occupationModel();
        $lclObjAudit = new auditOccupationModel();

        $lclObj->oc_occupation = $request->txtOccupation;
        $lclObj->oc_user_name = Auth::user()->name;
        $lclObj->oc_user_email = Auth::user()->email;

         // audit table insertion
        $lclObjAudit->au_oc_occupation = $request->txtOccupation;
        $lclObjAudit->au_oc_user_name = Auth::user()->name;
        $lclObjAudit->au_oc_user_email = Auth::user()->email;
        $lclObjAudit->au_oc_action = "add";

        $lclObj->save();
        $lclObjAudit->save();

        return response()->json('1');
        } else {
            return response()->json("100");
        }

    }

    public function update(Request $request) {

        // $occupation1 = occupationModel::where('oc_occupation', '=', $request->txtOccupation1)->first();
        // if ($occupation1 === null) {

        $form_data = array(
            'oc_occupation' => $request->txtOccupation1
        );

        $lclObjAudit = new auditOccupationModel();

        // audit table insertion
        $lclObjAudit->au_oc_occupation = $request->txtOccupation1;
		$lclObjAudit->au_oc_user_name = Auth::user()->name;
        $lclObjAudit->au_oc_user_email = Auth::user()->email;
        $lclObjAudit->au_oc_action = "edit";
        $lclObjAudit->save();


        occupationModel::whereoc_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        // } else {
        //     return response()->json("200");
        // }
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'oc_status' => 1

        );

        occupationModel::whereoc_id($request->id)->update($form_data);


        $data1 = occupationModel::where('oc_id', '=', $request->id)->first();
        $data1->oc_id;
        $lclObjAudit = new auditOccupationModel();
         // audit table insertion
        $lclObjAudit->au_oc_occupation = $data1->oc_occupation;
        $lclObjAudit->au_oc_user_name = Auth::user()->name;
        $lclObjAudit->au_oc_user_email = Auth::user()->email;
        $lclObjAudit->au_oc_action = "delete";
        $lclObjAudit->save();
        
    }

    public function occupationView(){
        $data1 = auditOccupationModel::where('au_oc_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('audit_occupation_master')->withData($data)->with('sl_no', 1);
    }
}
