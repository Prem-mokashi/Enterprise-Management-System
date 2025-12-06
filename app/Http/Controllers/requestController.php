<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\requestModel;
use App\componentModel;
use App\adminMasterModel;

class requestController extends Controller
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

        $data1 = requestModel::where('rc_status', '=', 0)->get();
        $lclComponent = componentModel::select('cl_component')->get();
        $lclUser = adminMasterModel::select('name')->get();
        $data = encrypt($data1);

        return view('request', compact('data', 'lclComponent', 'lclUser'));

    }

    public function insert(Request $request) {

        $lclObj = new requestModel();
        $lclObj->rc_name = $request->name;
        $lclObj->rc_list = $request->component;
        $lclObj->rc_qty = $request->qty;
        $lclObj->rc_to = $request->to;

        $lclObj->save();
        return response()->json('1');
    }

    public function update(Request $request) {

        $form_data = array(
            'rc_name' => $request->txtName1,
            'rc_list' => $request->selComponent1,
            'rc_qty' => $request->txtQTY1,
            'rc_to' => $request->txtTo1


        );

        requestModel::whererc_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'rc_status' => 1

        );

        requestModel::whererc_id($request->id)->update($form_data);
        
    }
}
