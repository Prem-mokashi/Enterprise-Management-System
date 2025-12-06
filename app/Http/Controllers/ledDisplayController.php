<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\ledDisplayModel;
class ledDisplayController extends Controller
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

        $data1 = ledDisplayModel::where('cm_status', '=', 2)->get();
        $data = encrypt($data1);

        return view('led_display')->withData($data);

    }

    public function insert(Request $request) {

        $lclObj = new ledDisplayModel();
        $lclObj->cm_barcode_no = $request->barcode;
        $lclObj->cm_qty = $request->qty;
        $lclObj->save();
        return response()->json('1');
    }

}
