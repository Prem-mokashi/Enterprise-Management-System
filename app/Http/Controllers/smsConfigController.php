<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests;
use App\smsConfigModel;
use App\smsAccountMasterModel;
use App\messageProviderModel;
use App\auditSmsConfigModel;

class smsConfigController extends Controller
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

        $data1 = smsConfigModel::where('msg_status', '!=', 1)->get();
        $lclMsgProvider = smsAccountMasterModel::select("ac_msg_provider_name")->where('ac_status','=', 0)->groupBy("ac_msg_provider_name")->get();
        $lclAccount = smsAccountMasterModel::where('ac_status','=', 0)->get();

        $data = encrypt($data1);
        return view('sms_config', compact('data', 'lclMsgProvider', 'lclAccount'));


    }

    public function insert(Request $request) {

        $provider = smsConfigModel::where('msg_provider_name', '=', $request->txtProviderName)->first();
        if ($provider === null) {

        $lclObj = new smsConfigModel();
        $lclObjAudit = new auditSmsConfigModel();

        $lclObj->msg_provider_name = $request->txtProviderName;
        $lclObj->msg_account_name = $request->txtAccount;
        $lclObj->msg_user_name = Auth::user()->name;
        $lclObj->msg_user_email = Auth::user()->email;

         // audit table insertion
        $lclObjAudit->au_msg_provider_name = $request->txtProviderName;
        $lclObjAudit->au_msg_account_name = $request->txtAccount;
        $lclObjAudit->au_msg_user_name = Auth::user()->name;
        $lclObjAudit->au_msg_user_email = Auth::user()->email;
        $lclObjAudit->au_msg_action = "add";

        $lclObj->save();
        $lclObjAudit->save();

        return response()->json('1');
      } 
      else {
            return response()->json("100");
        }
    }

    public function update(Request $request) {

        // $course1 = smsConfigModel::where('msg_provider_name', '=', $request->txtProviderName1)->first();
        // if ($course1 === null) {
        // $lclStatus = 2;
        $form_data = array(
            'msg_provider_name' => $request->txtProviderName1,
            'msg_account_name' => $request->txtAccount1,
            'msg_status' => 0
        );

        $form_data1 = array(

            'msg_status' => 2
        );

        $lclObjAudit = new auditSmsConfigModel();

        // audit table insertion
        $lclObjAudit->au_msg_provider_name = $request->txtProviderName1;
        $lclObjAudit->au_msg_account_name = $request->txtAccount1;
		$lclObjAudit->au_msg_user_name = Auth::user()->name;
        $lclObjAudit->au_msg_user_email = Auth::user()->email;
        $lclObjAudit->au_msg_action = "edit";
        $lclObjAudit->save();


        smsConfigModel::where('msg_id', '=', $request->id)->update($form_data);
        smsConfigModel::where('msg_id', '!=', $request->id)->update($form_data1);
        if ($request->ajax()) {
            return response()->json('10');
        }
        // } else {
        //     return response()->json("200");
        // }
    }

    public function delete(Request $request) {

        $form_data = array(
            'msg_status' => 1

        );

        smsConfigModel::wheremsg_id($request->id)->update($form_data);


        $data1 = smsConfigModel::where('msg_id', '=', $request->id)->first();
        $data1->msg_id;
        $lclObjAudit = new auditSmsConfigModel();
         // audit table insertion
        $lclObjAudit->au_msg_provider_name = $data1->msg_provider_name;
        $lclObjAudit->au_msg_account_name = $data1->msg_account_name;
		$lclObjAudit->au_msg_user_name = Auth::user()->name;
        $lclObjAudit->au_msg_user_email = Auth::user()->email;
        $lclObjAudit->au_msg_action = "delete";
        $lclObjAudit->save();
        
    }

    public function searchAccount(Request $request) {

        $data = smsAccountMasterModel::where('ac_status', '=', 0)->where('ac_msg_provider_name', '=', $request->txtProviderName)->get();

        return encrypt(json_encode($data));
    }

    public function audit(){
        $data1 = auditSmsConfigModel::get();
        $data = encrypt($data1);
        return view('audit_sms_config')->withData($data);
    }
}


