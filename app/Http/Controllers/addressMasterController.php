<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\addressMasterModel;
use App\auditAddressMasterModel;

class addressMasterController extends Controller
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

        $data1 = addressMasterModel::where('adm_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('address_master', compact('data'))->with('sl_no', 1);

    }

    public function insert(Request $request) {

        $lclObj = new addressMasterModel();
        $lclObjAudit = new auditAddressMasterModel();

        $lclCompanyName = addressMasterModel::select('adm_company_name')->where('adm_status', '=', 0)->where('adm_company_name', '=', $request->txtCompanyName)->first();
        if($lclCompanyName === null) {

            // main table insertion
            $lclObj->adm_company_name = $request->txtCompanyName;
            $lclObj->adm_gstin = $request->txtGSTIN;
            $lclObj->adm_email = $request->txtEmailID;
            $lclObj->adm_contact_no = $request->txtContactNo;
            $lclObj->adm_address = $request->txtAddress;
            $lclObj->adm_user_name = Auth::user()->name;
            $lclObj->adm_user_email = Auth::user()->email;

            // audit table insertion
            $lclObjAudit->au_adm_company_name = $request->txtCompanyName;
            $lclObjAudit->au_adm_gstin = $request->txtGSTIN;
            $lclObjAudit->au_adm_email = $request->txtEmailID;
            $lclObjAudit->au_adm_contact_no = $request->txtContactNo;
            $lclObjAudit->au_adm_address = $request->txtAddress;
            $lclObjAudit->au_adm_action = "insert";
            $lclObjAudit->au_adm_user_name = Auth::user()->name;
            $lclObjAudit->au_adm_user_email = Auth::user()->email;

            $lclObj->save();
            $lclObjAudit->save();
            return response()->json('1');
        } else {
            return response()->json('10');
        }
        
    }

    public function update(Request $request) {

        $form_data = array(
            'adm_company_name' => $request->txtCompanyName1,
            'adm_gstin' => $request->txtGSTIN1,
            'adm_email' => $request->txtEmailID1,
            'adm_contact_no' => $request->txtContactNo1,
            'adm_address' => $request->txtAddress1
        );

        $lclObjAudit = new auditAddressMasterModel();

        $lclObjAudit->au_adm_company_name = $request->txtCompanyName1;
        $lclObjAudit->au_adm_gstin = $request->txtGSTIN;
        $lclObjAudit->au_adm_email = $request->txtEmailID1;
        $lclObjAudit->au_adm_contact_no = $request->txtContactNo1;
        $lclObjAudit->au_adm_address = $request->txtAddress1;
        $lclObjAudit->au_adm_action = "update";
        $lclObjAudit->au_adm_user_name = Auth::user()->name;
        $lclObjAudit->au_adm_user_email = Auth::user()->email;

        $lclObjAudit->save();

        addressMasterModel::whereadm_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        // echo $request->id;

        $form_data = array(
            'adm_status' => 1
        );
        
        $data1 = addressMasterModel::where('adm_id', '=', $request->id)->first();
        $lclObjAudit = new auditAddressMasterModel();
         // audit table insertion
        $lclObjAudit->au_adm_company_name = $data1->adm_company_name;
        $lclObjAudit->au_adm_gstin = $data1->adm_gstin;
        $lclObjAudit->au_adm_email = $data1->adm_email;
        $lclObjAudit->au_adm_contact_no = $data1->adm_contact_no;
        $lclObjAudit->au_adm_address = $data1->adm_address;
        $lclObjAudit->au_adm_action = "delete";
        $lclObjAudit->au_adm_user_name = Auth::user()->name;
        $lclObjAudit->au_adm_user_email = Auth::user()->email;

        $lclObjAudit->save();

        addressMasterModel::whereadm_id($request->id)->update($form_data);
        
    }

    public function audit() {
        $data1 = auditAddressMasterModel::get();
        $data = encrypt($data1);

        return view('audit_address_master', compact('data'))->with('sl_no', 1);
    }
}
