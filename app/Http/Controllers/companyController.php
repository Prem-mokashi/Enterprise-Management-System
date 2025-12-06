<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\companyRegModel;
use App\adminMasterModel;
use App\auditCompanyRegModel;
use Illuminate\Support\Facades\Hash;

class companyController extends Controller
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

        $data1 = companyRegModel::where('cr_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('company_reg', compact('data'))->with('sl_no', 1);

    }

    public function insert(Request $request) {

        $lclObj = new companyRegModel();
        $lclObjAudit = new auditCompanyRegModel();
        
        // $lclService = companyRegModel::select('sm_name')->where('cr_status', '=', 0)->where('sm_name', '=', $request->txtServiceName)->first();
        // if($lclService === null) {
            // main table insertion
            $lclObj->cr_owner_name = $request->txtOwnerName;
            $lclObj->cr_mobile_no = $request->txtMobileNo;
            $lclObj->cr_company_name = $request->txtCompanyName;
            $lclObj->cr_place = $request->txtPlace;
            $lclObj->cr_address_line1 = $request->txtAddressLine1;
            $lclObj->cr_address_line2 = $request->txtAddressLine11;
            $lclObj->cr_contact_no = $request->txtContactNo;
            $lclObj->cr_email_id = $request->txtEmailID;
            $lclObj->cr_user_name = Auth::user()->name;
            $lclObj->cr_user_email = Auth::user()->email;

            // audit table insertion
            $lclObjAudit->au_cr_owner_name = $request->txtOwnerName;
            $lclObjAudit->au_cr_mobile_no = $request->txtMobileNo;
            $lclObjAudit->au_cr_company_name = $request->txtCompanyName;
            $lclObjAudit->au_cr_place = $request->txtPlace;
            $lclObjAudit->au_cr_address_line1 = $request->txtAddressLine1;
            $lclObjAudit->au_cr_address_line2 = $request->txtAddressLine11;
            $lclObjAudit->au_cr_contact_no = $request->txtContactNo;
            $lclObjAudit->au_cr_email_id = $request->txtEmailID;
            $lclObjAudit->au_cr_action = "insert";
            $lclObjAudit->au_cr_user_name = Auth::user()->name;
            $lclObjAudit->au_cr_user_email = Auth::user()->email;

            $lclObj->save();
            $lclObjAudit->save();

            $lclObjAdmin = new adminMasterModel();

            $lclCompanyID = companyRegModel::where('cr_email_id', '=', $request->txtEmailID)->first();

            $lclCompanyID->cr_id;

            $lclObjAdmin->name = $request->txtOwnerName;
            $lclObjAdmin->username = $request->txtEmailID;
            $lclObjAdmin->password = Hash::make($request->txtMobileNo);
            $lclObjAdmin->role = 2;
            $lclObjAdmin->status = 1;
            $lclObjAdmin->mobile_no = $request->txtMobileNo;
            $lclObjAdmin->email = $request->txtEmailID;
            $lclObjAdmin->company_id = $lclCompanyID->cr_id;
            $lclObjAdmin->postal_address = $request->txtAddressLine1 ." ". $request->txtAddressLine11;
            $lclObjAdmin->user_name = Auth::user()->name;
            $lclObjAdmin->user_email = Auth::user()->email;

            $lclObjAdmin->save();

            return response()->json('1');
        // } else {
        //     return response()->json('10');
        // }
        
        
    }

    public function update(Request $request) {

        $form_data = array(
            'cr_owner_name' => $request->txtOwnerName1,
            'cr_mobile_no' => $request->txtMobileNo1,
            'cr_company_name' => $request->txtCompanyName1,
            'cr_place' => $request->txtPlace1,
            'cr_address_line1' => $request->txtAddressLine2,
            'cr_address_line2' => $request->txtAddressLine22,
            'cr_contact_no' => $request->txtContactNo1,
            'cr_email_id' => $request->txtEmailID1
        );

        $lclObjAudit = new auditCompanyRegModel();

        // audit table insertion
        $lclObjAudit->au_cr_owner_name = $request->txtOwnerName1;
        $lclObjAudit->au_cr_mobile_no = $request->txtMobileNo1;
        $lclObjAudit->au_cr_company_name = $request->txtCompanyName1;
        $lclObjAudit->au_cr_place = $request->txtPlace1;
        $lclObjAudit->au_cr_address_line1 = $request->txtAddressLine2;
        $lclObjAudit->au_cr_address_line2 = $request->txtAddressLine22;
        $lclObjAudit->au_cr_contact_no = $request->txtContactNo1;
        $lclObjAudit->au_cr_email_id = $request->txtEmailID1;
        $lclObjAudit->au_cr_action = "update";
        $lclObjAudit->au_cr_user_name = Auth::user()->name;
        $lclObjAudit->au_cr_user_email = Auth::user()->email;

        $lclObjAudit->save();

        companyRegModel::wherecr_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'cr_status' => 1
        );
        
        $data1 = companyRegModel::where('cr_id', '=', $request->id)->first();
        $lclObjAudit = new auditCompanyRegModel();
         // audit table insertion
        $lclObjAudit->au_cr_owner_name = $data1->cr_owner_name;
        $lclObjAudit->au_cr_mobile_no = $data1->cr_mobile_no;
        $lclObjAudit->au_cr_company_name = $data1->cr_company_name;
        $lclObjAudit->au_cr_place = $data1->cr_place;
        $lclObjAudit->au_cr_address_line1 = $data1->cr_address_line1;
        $lclObjAudit->au_cr_address_line2 = $data1->cr_address_line2;
        $lclObjAudit->au_cr_contact_no = $data1->cr_contact_no;
        $lclObjAudit->au_cr_email_id = $data1->cr_email_id;
        $lclObjAudit->au_cr_action = "delete";
        $lclObjAudit->au_cr_user_name = Auth::user()->name;
        $lclObjAudit->au_cr_user_email = Auth::user()->email;

        $lclObjAudit->save();

        companyRegModel::wherecr_id($request->id)->update($form_data);
        
    }

    public function audit() {

        $data1 = auditCompanyRegModel::get();
        $data = encrypt($data1);

        return view('audit_company_reg', compact('data'))->with('sl_no', 1);;

    }
}
