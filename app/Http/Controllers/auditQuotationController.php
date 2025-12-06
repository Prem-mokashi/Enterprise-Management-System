<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\auditquotationModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\RegistersUsers;

class auditQuotationController extends Controller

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

        $data1 = auditquotationModel::get();
        $data = encrypt($data1);

        // return view('admin_master', compact('data'));
        return view('audit_quotation')->withData($data);

    }

}