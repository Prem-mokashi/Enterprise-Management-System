<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use Illuminate\Support\Facades\Hash;
use App\customerMasterModel;
use App\auditCustomerMasterModel;
use App\paymentHistoryModel;

class customerMasterController extends Controller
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

        $data1 = customerMasterModel::where('cm_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('customer_master', compact('data'))->with('sl_no', 1);

    }

    public function insert(Request $request) {

        $lclObj = new customerMasterModel();
        $lclObjAudit = new auditCustomerMasterModel();
        $lclPayment = new paymentHistoryModel();
        
        $lclMobile = customerMasterModel::where('cm_status', '=', 0)->where('cm_mobile_no', '=', $request->txtMobileNo)->count();
        if($lclMobile === 0) {
            // main table insertion
            $lclObj->cm_name = $request->txtName;
            $lclObj->cm_mobile_no = $request->txtMobileNo;
            $lclObj->cm_email_id = $request->email;
            $lclObj->cm_gstin_no = $request->txtGSTIN;
            $lclObj->cm_address = $request->txtAddress;
            // $lclObj->cm_company_id = Auth::user()->company_id;
            $lclObj->cm_user_name = Auth::user()->name;
            $lclObj->cm_user_email = Auth::user()->email;

            // audit table insertion
            $lclObjAudit->au_cm_name = $request->txtName;
            $lclObjAudit->au_cm_mobile_no = $request->txtMobileNo;
            $lclObjAudit->au_cm_email_id = $request->email;
            $lclObjAudit->au_cm_gstin_no = $request->txtGSTIN;
            $lclObjAudit->au_cm_address = $request->txtAddress;
            $lclObjAudit->au_cm_action = "insert";
            // $lclObjAudit->au_cm_company_id = Auth::user()->company_id;
            $lclObjAudit->au_cm_user_name = Auth::user()->name;
            $lclObjAudit->au_cm_user_email = Auth::user()->email;

            // if($request->txtPreviousBalance != "0") {
                $lclPayment->ph_date = date("Y-m-d");
                $lclPayment->ph_identify = 5;
                $lclPayment->ph_mobile_no = $request->txtMobileNo;
                $lclPayment->ph_purchase_amount = $request->txtPreviousBalance;
                $lclPayment->ph_total_balance = $request->txtPreviousBalance;
                // $lclPayment->ph_company_id = Auth::user()->company_id;
                $lclPayment->save();
            // }

            $lclObj->save();
            $lclObjAudit->save();
            

            return response()->json('1');
        } else {
            return response()->json('10');
        }
        
        
    }

    public function update(Request $request) {

        $form_data = array(
            'cm_name' => $request->txtName1,
            'cm_mobile_no' => $request->txtMobileNo1,
            'cm_email_id' => $request->email1,
            'cm_gstin_no' => $request->txtGSTIN1,
            'cm_address' => $request->txtAddress1
        );

        $lclObjAudit = new auditCustomerMasterModel();

        // audit table insertion
            $lclObjAudit->au_cm_name = $request->txtName1;
            $lclObjAudit->au_cm_mobile_no = $request->txtMobileNo1;
            $lclObjAudit->au_cm_email_id = $request->email1;
            $lclObjAudit->au_cm_gstin_no = $request->txtGSTIN1;
            $lclObjAudit->au_cm_address = $request->txtAddress1;
            $lclObjAudit->au_cm_action = "update";
            // $lclObjAudit->au_cm_company_id = Auth::user()->company_id;
            $lclObjAudit->au_cm_user_name = Auth::user()->name;
            $lclObjAudit->au_cm_user_email = Auth::user()->email;

        $lclObjAudit->save();

        customerMasterModel::wherecm_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'cm_status' => 1
        );
        
        $data1 = customerMasterModel::where('cm_id', '=', $request->id)->first();

        $lclObjAudit = new auditCustomerMasterModel();
        // audit table insertion
        $lclObjAudit->au_cm_name = $data1->cm_name;
        $lclObjAudit->au_cm_mobile_no = $data1->cm_mobile_no;
        $lclObjAudit->au_cm_email_id = $data1->cm_email_id;
        $lclObjAudit->au_cm_gstin_no = $data1->cm_gstin_no;
        $lclObjAudit->au_cm_address = $data1->cm_address;
        $lclObjAudit->au_cm_action = "delete";
        // $lclObjAudit->au_cm_company_id = Auth::user()->company_id;
        $lclObjAudit->au_cm_user_name = Auth::user()->name;
        $lclObjAudit->au_cm_user_email = Auth::user()->email;

        $lclObjAudit->save();

        customerMasterModel::wherecm_id($request->id)->update($form_data);
        
    }

    public function audit() {

        $data1 = auditCustomerMasterModel::get();
        $data = encrypt($data1);

        return view('audit_customer_master', compact('data'))->with('sl_no', 1);;

    }
}
