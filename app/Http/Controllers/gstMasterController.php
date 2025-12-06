<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\gstMasterModel;
use App\auditGstMasterModel;

class gstMasterController extends Controller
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

        $data1 = gstMasterModel::where('gst_status', '=', 0)->where('gst_company_id', '=', Auth::user()->company_id)->get();
        $data = encrypt($data1);
        return view('gst_master', compact('data'))->with("sl_no", 1);

    }

    public function insert(Request $request) {

        $lclGST = gstMasterModel::where('gst_name', '=', $request->txtGST)->where("gst_status", '=', 0)->where('gst_company_id', '=', Auth::user()->company_id)->count();
        if ($lclGST === 0) {

        $lclObj = new gstMasterModel();
        $lclObjAudit = new auditGstMasterModel();

        $lclObj->gst_name = $request->txtGST;
        $lclObj->gst_company_id = Auth::user()->company_id;
        $lclObj->gst_user_name = Auth::user()->name;
        $lclObj->gst_user_email = Auth::user()->email;

         // audit table insertion
        $lclObjAudit->au_gst_name = $request->txtGST;
        $lclObjAudit->au_gst_company_id = Auth::user()->company_id;
        $lclObjAudit->au_gst_user_name = Auth::user()->name;
        $lclObjAudit->au_gst_user_email = Auth::user()->email;
        $lclObjAudit->au_gst_action = "insert";

        $lclObj->save();
        $lclObjAudit->save();

        return response()->json('1');
      } else {
            return response()->json("100");
        }
    }

    public function update(Request $request) {

        // $payment1 = gstMasterModel::where('gst_name', '=', $request->txtPayment1)->first();
        // if ($payment1 === null) {

        $form_data = array(
            'gst_name' => $request->txtGST1
        );

        $lclObjAudit = new auditGstMasterModel();

        // audit table insertion
        $lclObjAudit->au_gst_name = $request->txtGST1;
        $lclObjAudit->au_gst_company_id = Auth::user()->company_id;
        $lclObjAudit->au_gst_user_name = Auth::user()->name;
        $lclObjAudit->au_gst_user_email = Auth::user()->email;
        $lclObjAudit->au_gst_action = "update";
        $lclObjAudit->save();

        gstMasterModel::wheregst_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        // } else {
        //     return response()->json("200");
        // }
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'gst_status' => 1

        );

        gstMasterModel::wheregst_id($request->id)->update($form_data);


        $data1 = gstMasterModel::where('gst_id', '=', $request->id)->first();
        $lclObjAudit = new auditGstMasterModel();
         // audit table insertion
        $lclObjAudit->au_gst_name = $data1->gst_name;
        $lclObjAudit->au_gst_user_name = Auth::user()->name;
        $lclObjAudit->au_gst_user_email = Auth::user()->email;
        $lclObjAudit->au_gst_action = "delete";
        $lclObjAudit->save();
        
    }

    public function audit() {
        $data1 = auditGstMasterModel::get();
        $data = encrypt($data1);
        return view('audit_gst_master')->withData($data)->with("sl_no", 1);
    }
}
