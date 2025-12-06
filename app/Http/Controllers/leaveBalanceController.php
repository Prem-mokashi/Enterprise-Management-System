<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\leaveBalanceModel;

class leaveBalanceController extends Controller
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

        $data1 = leaveBalanceModel::where('lb_email', '=', Auth::user()->email)->get();
        $data = encrypt($data1);

        return view('leave_balance_master', compact('data'));

    }
}
