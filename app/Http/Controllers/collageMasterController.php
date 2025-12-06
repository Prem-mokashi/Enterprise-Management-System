<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests;
use App\collageMasterModel;
use App\auditcollageMasterModel;

class collageMasterController extends Controller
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

        $data1 = collageMasterModel::where('clg_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('collage_master', compact('data'))->with('sl_no', 1);


    }

    public function insert(Request $request) {

        $collage = collageMasterModel::where('clg_name', '=', $request->txtCollageName)->where('clg_address', '=', $request->txtCollageAddress)->first();
        if($collage === null) {


        $lclObj = new collageMasterModel();
        $lclObjAudit = new auditcollageMasterModel();

        $lclObj->clg_name = $request->txtCollageName;
        $lclObj->clg_address = $request->txtCollageAddress;
        $lclObj->clg_email = $request->txtEmail;
        $lclObj->clg_phone = $request->txtPhoneNo;
        $lclObj->clg_user_name = Auth::user()->name;
        $lclObj->clg_user_email = Auth::user()->email;

         // audit table insertion
        $lclObjAudit->au_clg_name = $request->txtCollageName;
        $lclObjAudit->au_clg_address = $request->txtCollageAddress;
        $lclObjAudit->au_clg_email = $request->txtEmail;
        $lclObjAudit->au_clg_phone = $request->txtPhoneNo;
        $lclObjAudit->au_clg_user_name = Auth::user()->name;
        $lclObjAudit->au_clg_user_email = Auth::user()->email;
        $lclObjAudit->au_clg_action = "add";

        $lclObj->save();
        $lclObjAudit->save();

        return response()->json('1');
        } else {
            return response()->json("100");
        }
    }

    public function update(Request $request) {

        // $collage1 = collageMasterModel::where('clg_name', '=', $request->txtCollageName1)->where('clg_address', '=', $request->txtCollageAddress1)->first();
        // if ($collage1 === null) {

        $form_data = array(
            'clg_name' => $request->txtCollageName1,
            'clg_address' => $request->txtCollageAddress1,
            'clg_email' => $request->txtEmail1,
            'clg_phone' => $request->txtPhoneNo1

        );

        $lclObjAudit = new auditcollageMasterModel();

        // audit table insertion
        $lclObjAudit->au_clg_name = $request->txtCollageName1;
        $lclObjAudit->au_clg_address = $request->txtCollageAddress1;
        $lclObjAudit->au_clg_email = $request->txtEmail1;
        $lclObjAudit->au_clg_phone = $request->txtPhoneNo1;
        $lclObjAudit->au_clg_user_name = Auth::user()->name;
        $lclObjAudit->au_clg_user_email = Auth::user()->email;
        $lclObjAudit->au_clg_action = "edit";
        $lclObjAudit->save();


        collageMasterModel::whereclg_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        // } else {
        //     return response()->json("200");
        // }
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'clg_status' => 1

        );

        collageMasterModel::whereclg_id($request->id)->update($form_data);


        $data1 = collageMasterModel::where('clg_id', '=', $request->id)->first();
        $data1->clg_id;
        $lclObjAudit = new auditcollageMasterModel();
         // audit table insertion
        $lclObjAudit->au_clg_name = $data1->clg_name;
        $lclObjAudit->au_clg_address = $data1->clg_address;
        $lclObjAudit->au_clg_email = $data1->clg_email;
        $lclObjAudit->au_clg_phone = $data1->clg_phone;
		$lclObjAudit->au_clg_user_name = Auth::user()->name;
        $lclObjAudit->au_clg_user_email = Auth::user()->email;
        $lclObjAudit->au_clg_action = "delete";
        $lclObjAudit->save();
        
    }

    public function collageView(){
        $data1 = auditcollageMasterModel::where('au_clg_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('audit_collage_master')->withData($data)->with('sl_no', 1);
    }
}
