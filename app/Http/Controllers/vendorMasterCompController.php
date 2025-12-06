<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\vendorModel;

class vendorMasterCompController extends Controller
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

        $data1 = vendorModel::where('vm_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('vendor_master_components')->withData($data);

    }

    public function insert(Request $request) {

        $lclObj = new vendorModel();
        $lclObj->vm_name = $request->name;
        $lclObj->vm_gstin = $request->gstin;
        $lclObj->vm_pan_no = $request->pan;
        $lclObj->vm_street_address1 = $request->add1;
        $lclObj->vm_street_address2 = $request->add2;
        $lclObj->vm_city = $request->city;
        $lclObj->vm_state = $request->state;
        $lclObj->vm_zipcode = $request->zipcode;
        $lclObj->vm_phone = $request->phone;
        $lclObj->vm_fax_no = $request->fax;
        $lclObj->vm_mobile_no = $request->mobile;
        $lclObj->vm_email_id = $request->email;
        $lclObj->vm_company_name = $request->company;
        $lclObj->vm_web_address = $request->webadd;
        $lclObj->vm_user_name = Auth::user()->name;
        $lclObj->vm_user_email = Auth::user()->email;

        $lclObj->save();
        return response()->json('1');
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
            'vm_fax_no' => $request->txtFaxNo1,
            'vm_mobile_no' => $request->txtMobileNo1,
            'vm_email_id' => $request->email1,
            'vm_company_name' => $request->txtCompanyName1,
            'vm_web_address' => $request->txtWebAddress1

        );

        vendorModel::wherevm_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'vm_status' => 1

        );

        vendorModel::wherevm_id($request->id)->update($form_data);
        
    }
}
