<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\damageModel;
use App\componentModel;

class damageController extends Controller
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

        $data1 = damageModel::where('dm_status', '=', 0)->get();
        $lclComponent = componentModel::select('cl_component')->where('cl_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('damage', compact('data', 'lclComponent'));

    }

    public function insert(Request $request) {

        $lclObj = new damageModel();
        $lclObj->dm_component = $request->component;
        $lclObj->dm_barcode_no = $request->barcode;
        $lclObj->dm_qty = $request->qty;
        $lclObj->dm_remarks = $request->remarks;
        $lclObj->dm_user_name = $request->username;
        $lclObj->dm_user_name = Auth::user()->name;
        $lclObj->dm_user_email = Auth::user()->email;
        $lclObj->save();
        return response()->json('2');
    }

    public function delete(Request $request) {

        $form_data = array(
            'dm_status' => 1

        );

        damageModel::wheredm_id($request->id)->update($form_data);
        
    }
}
