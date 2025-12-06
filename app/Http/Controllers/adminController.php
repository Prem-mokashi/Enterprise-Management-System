<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\adminMasterModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\RegistersUsers;

class adminController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */
    public function __construct() {

        $this->middleware("auth");

    }

    public function adminMasterPagination(Request $request) {

        $data1 = adminMasterModel::where('status1', '=', 0)->where('super_admin', '=', 0)->where('role', '!=', 2)->get();
        $data = encrypt($data1);

        return view('admin_master', compact('data'))->with('sl_no', 1);

    }

    public function insert(Request $request) {

        $data = adminMasterModel::where('email', '=', $request->emailID)->first();

        if ($data === null) {

            $lclObj = new adminMasterModel();
            $lclObj->name = $request->name;
            $lclObj->password = Hash::make($request->password);
            $lclObj->role = 4;
            $lclObj->status = $request->status;
            $lclObj->mobile_no = $request->mobileNo;
            $lclObj->email = $request->emailID;
            $lclObj->postal_address = $request->address;
            $lclObj->module_hrms = $request->hrms;
            $lclObj->module_reg = $request->reg;
            $lclObj->module_inventory = $request->inventory;
            $lclObj->module_billing = $request->mainBilling;
            $lclObj->user_name = Auth::user()->name;
            $lclObj->user_email = Auth::user()->email;
            $lclObj->save();
            return response()->json('1');

        } else {
            return response()->json("100");
        }
    }

    public function update(Request $request) {

        $form_data = array(
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'status' => $request->status,
            'mobile_no' => $request->mobileNo,
            'postal_address' => $request->address,
            'module_hrms' => $request->hrms,
            'module_reg' => $request->reg,
            'module_inventory' => $request->inventory,
            'module_billing' => $request->mainBilling,
            'postal_address' => $request->address

        );

        adminMasterModel::whereid($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        // $form_data = array(
        //     'status1' => 1

        // );

        adminMasterModel::whereid($request->id)->delete();
        
    }

}