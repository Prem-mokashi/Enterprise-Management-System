<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests;
use App\smsAccountMasterModel;
use App\auditSmsAccountMasterModel;
use App\messageProviderModel;

class smsAccountMasterController extends Controller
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

        $data1 = smsAccountMasterModel::where('ac_status', '=', 0)->get();
        $lclMsgProvider = messageProviderModel::where('mp_status','=', 0)->get();

        $data = encrypt($data1);
        return view('sms_account_master', compact('data', 'lclMsgProvider'))->with('sl_no', 1);


    }

    public function insert(Request $request) {

        $account = smsAccountMasterModel::where('ac_msg_provider_name', '=', $request->txtProviderName)->where('ac_email_id', '=', $request->txtEmail)->first();
        if ($account === null) {


        $lclObj = new smsAccountMasterModel();
        $lclObjAudit = new auditSmsAccountMasterModel();

        $lclObj->ac_msg_provider_name = $request->txtProviderName;
        $lclObj->ac_name = $request->txtName;
        $lclObj->ac_mobile_no = $request->txtMobileNo;
        $lclObj->ac_email_id = $request->txtEmail;
        $lclObj->ac_password = $request->txtPassword;
        $lclObj->ac_auth_key = $request->txtAuthKey;
        $lclObj->ac_user_name = Auth::user()->name;
        $lclObj->ac_user_email = Auth::user()->email;

         // audit table insertion
        $lclObjAudit->au_ac_msg_provider_name = $request->txtProviderName;
        $lclObjAudit->au_ac_name = $request->txtName;
        $lclObjAudit->au_ac_mobile_no = $request->txtMobileNo;
        $lclObjAudit->au_ac_email_id = $request->txtEmail;
        $lclObjAudit->au_ac_password = $request->txtPassword;
        $lclObjAudit->au_ac_auth_key = $request->txtAuthKey;
        $lclObjAudit->au_ac_user_name = Auth::user()->name;
        $lclObjAudit->au_ac_user_email = Auth::user()->email;
        $lclObjAudit->au_ac_action = "add";

        $lclObj->save();
        $lclObjAudit->save();

        return response()->json('1');
        } 
        else {
            return response()->json("100");
        }
    }

    public function update(Request $request) {


        $form_data = array(
            'ac_msg_provider_name' => $request->txtProviderName1,
            'ac_name' => $request->txtName1,
            'ac_mobile_no' => $request->txtMobileNo1,
            'ac_email_id' => $request->txtEmail1,
            'ac_password' => $request->txtPassword1,
            'ac_auth_key' => $request->txtAuthKey1

        );

        $lclObjAudit = new auditSmsAccountMasterModel();

        // audit table insertion
        $lclObjAudit->au_ac_msg_provider_name = $request->txtProviderName1;
        $lclObjAudit->au_ac_name = $request->txtName1;
        $lclObjAudit->au_ac_mobile_no = $request->txtMobileNo1;
        $lclObjAudit->au_ac_email_id = $request->txtEmail1;
        $lclObjAudit->au_ac_password = $request->txtPassword1;
        $lclObjAudit->au_ac_auth_key = $request->txtAuthKey1;
        $lclObjAudit->au_ac_user_name = Auth::user()->name;
        $lclObjAudit->au_ac_user_email = Auth::user()->email;
        $lclObjAudit->au_ac_action = "edit";
        $lclObjAudit->save();


        smsAccountMasterModel::whereac_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');

        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'ac_status' => 1

        );

        smsAccountMasterModel::whereac_id($request->id)->update($form_data);


        $data1 = smsAccountMasterModel::where('ac_id', '=', $request->id)->first();
        $data1->ac_id;
        $lclObjAudit = new auditSmsAccountMasterModel();
         // audit table insertion
        $lclObjAudit->au_ac_msg_provider_name = $data1->ac_msg_provider_name;
        $lclObjAudit->au_ac_name = $data1->ac_name;
        $lclObjAudit->au_ac_password = $data1->ac_password;
        $lclObjAudit->au_ac_mobile_no = $request->ac_mobile_no;
        $lclObjAudit->au_ac_email_id = $data1->ac_email_id;
        $lclObjAudit->au_ac_password = $data1->ac_password;
        $lclObjAudit->au_ac_auth_key = $data1->ac_auth_key;
		$lclObjAudit->au_ac_user_name = Auth::user()->name;
        $lclObjAudit->au_ac_user_email = Auth::user()->email;
        $lclObjAudit->au_ac_action = "delete";
        $lclObjAudit->save();
        
    }

    public function audit(){
        $data1 = auditSmsAccountMasterModel::get();
        $data = encrypt($data1);
        return view('audit_sms_account_master')->withData($data)->with('sl_no', 1);
    }
}
