<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\weekOffModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\RegistersUsers;

class weekOffController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */
    public function __construct() {

        $this->middleware("auth");

    }

    public function index(Request $request) {

        $data1 = weekOffModel::get();
        $data = encrypt($data1);

        return view('week_off', compact('data'))->with('sl_no', 1);

    }

    public function update(Request $request) {

        $form_data = array(
            'hs_status' => $request->selStatus1

        );

        weekOffModel::wherehs_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

}