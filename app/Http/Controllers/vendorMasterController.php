<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use Illuminate\Support\Facades\Hash;
use App\vendorMasterModel;
use App\auditVendorMasterModel;
use App\paymentHistoryPurchaseModel;

class vendorMasterController extends Controller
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

        $data1 = vendorMasterModel::where('vm_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('vendor_master', compact('data'))->with('sl_no', 1);

    }

    public function insert(Request $request) {

        $lclObj = new vendorMasterModel();
        $lclObjAudit = new auditVendorMasterModel();
        $lclPayment = new paymentHistoryPurchaseModel();
        
        $lclGSTIN = vendorMasterModel::where('vm_status', '=', 0)->where('vm_gstin', '=', $request->txtGSTIN)->count();
        if($lclGSTIN === 0) {
            // main table insertion
            $lclObj->vm_name = $request->txtName;
            $lclObj->vm_gstin = $request->txtGSTIN;
            $lclObj->vm_pan_no = $request->txtPan;
            $lclObj->vm_street_address1 = $request->txtStreetAddress1;
            $lclObj->vm_street_address2 = $request->txtStreetAddress2;
            $lclObj->vm_city = $request->txtCity;
            $lclObj->vm_state = $request->txtState;
            $lclObj->vm_zipcode = $request->txtZipCode;
            $lclObj->vm_phone = $request->txtPhoneNo;
            $lclObj->vm_mobile_no = $request->txtMobileNo;
            $lclObj->vm_email_id = $request->email;
            $lclObj->vm_web_address = $request->txtWebAddress;
            // $lclObj->vm_company_id = Auth::user()->company_id;
            $lclObj->vm_user_name = Auth::user()->name;
            $lclObj->vm_user_email = Auth::user()->email;

            // audit table insertion
            $lclObjAudit->au_vm_name = $request->txtName;
            $lclObjAudit->au_vm_gstin = $request->txtGSTIN;
            $lclObjAudit->au_vm_pan_no = $request->txtPan;
            $lclObjAudit->au_vm_street_address1 = $request->txtStreetAddress1;
            $lclObjAudit->au_vm_street_address2 = $request->txtStreetAddress2;
            $lclObjAudit->au_vm_city = $request->txtCity;
            $lclObjAudit->au_vm_state = $request->txtState;
            $lclObjAudit->au_vm_zipcode = $request->txtZipCode;
            $lclObjAudit->au_vm_phone = $request->txtPhoneNo;
            $lclObjAudit->au_vm_mobile_no = $request->txtMobileNo;
            $lclObjAudit->au_vm_email_id = $request->email;
            $lclObjAudit->au_vm_web_address = $request->txtWebAddress;
            $lclObjAudit->au_vm_action = "insert";
            // $lclObjAudit->au_vm_company_id = Auth::user()->company_id;
            $lclObjAudit->au_vm_user_name = Auth::user()->name;
            $lclObjAudit->au_vm_user_email = Auth::user()->email;

            // if($request->txtPreviousBalance != "0") {
                $lclPayment->pp_date = date("Y-m-d");
                $lclPayment->pp_identify = 5;
                $lclPayment->pp_supplier_name = $request->txtName;
                $lclPayment->pp_total_balance = $request->txtPreviousBalance;
                // $lclPayment->pp_company_id = Auth::user()->company_id;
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
            'vm_name' => $request->txtName1,
            'vm_gstin' => $request->txtGSTIN1,
            'vm_pan_no' => $request->txtPan1,
            'vm_street_address1' => $request->txtStreetAddress3,
            'vm_street_address2' => $request->txtStreetAddress4,
            'vm_city' => $request->txtCity1,
            'vm_state' => $request->txtState1,
            'vm_zipcode' => $request->txtZipCode1,
            'vm_phone' => $request->txtPhoneNo1,
            'vm_mobile_no' => $request->txtMobileNo1,
            'vm_email_id' => $request->email1,
            'vm_web_address' => $request->txtWebAddress1
        );

        $lclObjAudit = new auditVendorMasterModel();

        // audit table insertion
        $lclObjAudit->au_vm_name = $request->txtName1;
        $lclObjAudit->au_vm_gstin = $request->txtGSTIN1;
        $lclObjAudit->au_vm_pan_no = $request->txtPan1;
        $lclObjAudit->au_vm_street_address1 = $request->txtStreetAddress3;
        $lclObjAudit->au_vm_street_address2 = $request->txtStreetAddress4;
        $lclObjAudit->au_vm_city = $request->txtCity1;
        $lclObjAudit->au_vm_state = $request->txtState1;
        $lclObjAudit->au_vm_zipcode = $request->txtZipCode1;
        $lclObjAudit->au_vm_phone = $request->txtPhoneNo1;
        $lclObjAudit->au_vm_mobile_no = $request->txtMobileNo1;
        $lclObjAudit->au_vm_email_id = $request->email1;
        $lclObjAudit->au_vm_web_address = $request->txtWebAddress1;
        $lclObjAudit->au_vm_action = "update";
        // $lclObjAudit->au_vm_company_id = Auth::user()->company_id;
        $lclObjAudit->au_vm_user_name = Auth::user()->name;
        $lclObjAudit->au_vm_user_email = Auth::user()->email;

        $lclObjAudit->save();

        vendorMasterModel::wherevm_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'vm_status' => 1
        );
        
        $data1 = vendorMasterModel::where('vm_id', '=', $request->id)->first();

        $lclObjAudit = new auditVendorMasterModel();
        // audit table insertion
        $lclObjAudit->au_vm_name = $data1->vm_name;
        $lclObjAudit->au_vm_gstin = $data1->vm_gstin;
        $lclObjAudit->au_vm_pan_no = $data1->vm_pan_no;
        $lclObjAudit->au_vm_street_address1 = $data1->vm_street_address1;
        $lclObjAudit->au_vm_street_address2 = $data1->vm_street_address2;
        $lclObjAudit->au_vm_city = $data1->vm_city;
        $lclObjAudit->au_vm_state = $data1->vm_state;
        $lclObjAudit->au_vm_zipcode = $data1->vm_zipcode;
        $lclObjAudit->au_vm_phone = $data1->vm_phone;
        $lclObjAudit->au_vm_mobile_no = $data1->vm_mobile_no;
        $lclObjAudit->au_vm_email_id = $data1->vm_email_id;
        $lclObjAudit->au_vm_web_address = $data1->vm_web_address;
        $lclObjAudit->au_vm_action = "delete";
        // $lclObjAudit->au_vm_company_id = Auth::user()->company_id;
        $lclObjAudit->au_vm_user_name = Auth::user()->name;
        $lclObjAudit->au_vm_user_email = Auth::user()->email;

        $lclObjAudit->save();

        vendorMasterModel::wherevm_id($request->id)->update($form_data);
        
    }

    public function audit() {

        $data1 = auditVendorMasterModel::get();
        $data = encrypt($data1);

        return view('audit_vendor_master', compact('data'))->with('sl_no', 1);;

    }
}
