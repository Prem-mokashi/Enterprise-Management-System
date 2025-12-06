<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\accountModel;

class accountMasterController extends Controller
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

        $data1 = accountModel::where('am_status', '=', 0)->get();
        $data = encrypt($data1);

        // return view('admin_master', compact('data'));
        return view('account_master')->withData($data);

    }

    public function insert(Request $request) {

        $lclObj = new accountModel();
        $lclObj->am_holder_name = $request->holdername;
        $lclObj->am_bank_name = $request->bankname;
        $lclObj->am_branch_name = $request->branchname;
        $lclObj->am_account_type = $request->acctype;
        $lclObj->am_account_no = $request->accno;
        $lclObj->am_ifsc_code = $request->ifsc;
        $lclObj->am_user_name = Auth::user()->name;
        $lclObj->am_user_email = Auth::user()->email;
        $lclObj->save();
        return response()->json('1');
    }

    public function update(Request $request) {

        $form_data = array(
            'am_holder_name' => $request->txtAccHolderName1,
            'am_bank_name' => $request->txtBankName1,
            'am_branch_name' => $request->txtBranchName1,
            'am_account_type' => $request->txtAccType1,
            'am_account_no' => $request->txtAccNo1,
            'am_ifsc_code' => $request->txtIfscCode1

        );

        accountModel::wheream_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'am_status' => 1

        );

        accountModel::wheream_id($request->id)->update($form_data);
        
    }

}
