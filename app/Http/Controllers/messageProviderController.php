<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests;
use App\messageProviderModel;
use App\auditMessageProviderModel;

class messageProviderController extends Controller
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

        $data1 = messageProviderModel::where('mp_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('message_provider_master', compact('data'))->with('sl_no', 1);

    }

    public function insert(Request $request) {

        $provider = messageProviderModel::where('mp_provider_name', '=', $request->txtMsgProvider)->first();
        if ($provider === null) {

        $lclObj = new messageProviderModel();
        $lclObjAudit = new auditMessageProviderModel();

        $lclObj->mp_provider_name = $request->txtMsgProvider;
        $lclObj->mp_user_name = Auth::user()->name;
        $lclObj->mp_user_email = Auth::user()->email;

         // audit table insertion
        $lclObjAudit->au_mp_provider_name = $request->txtMsgProvider;
        $lclObjAudit->au_mp_user_name = Auth::user()->name;
        $lclObjAudit->au_mp_user_email = Auth::user()->email;
        $lclObjAudit->au_mp_action = "add";

        $lclObj->save();
        $lclObjAudit->save();

        return response()->json('1');
      } 
      else {
            return response()->json("100");
        }
    }

    public function update(Request $request) {

        // $course1 = messageProviderModel::where('mp_provider_name', '=', $request->txtMsgProvider1)->first();
        // if ($course1 === null) {

        $form_data = array(
            'mp_provider_name' => $request->txtMsgProvider1
        );

        $lclObjAudit = new auditMessageProviderModel();

        // audit table insertion
        $lclObjAudit->au_mp_provider_name = $request->txtMsgProvider1;
		$lclObjAudit->au_mp_user_name = Auth::user()->name;
        $lclObjAudit->au_mp_user_email = Auth::user()->email;
        $lclObjAudit->au_mp_action = "edit";
        $lclObjAudit->save();


        messageProviderModel::wheremp_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
        // } else {
        //     return response()->json("200");
        // }
    }

    public function delete(Request $request) {

        $form_data = array(
            'mp_status' => 1

        );

        messageProviderModel::wheremp_id($request->id)->update($form_data);


        $data1 = messageProviderModel::where('mp_id', '=', $request->id)->first();
        $data1->mp_id;
        $lclObjAudit = new auditMessageProviderModel();
         // audit table insertion
        $lclObjAudit->au_mp_provider_name = $data1->mp_provider_name;
		$lclObjAudit->au_mp_user_name = Auth::user()->name;
        $lclObjAudit->au_mp_user_email = Auth::user()->email;
        $lclObjAudit->au_mp_action = "delete";
        $lclObjAudit->save();
        
    }

    public function audit(){
        $data1 = auditMessageProviderModel::get();
        $data = encrypt($data1);
        return view('audit_message_provider_master')->withData($data)->with('sl_no', 1);
    }
}


