<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\RegistersUsers;

class reportExcel extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */
    public function __construct() {

        $this->middleware("auth");

    }

    public function excelGSTR3B(Request $request) {
        return view('report_data');
    }

    public function excelPurchase(Request $request) {
        return view('report_purchase');
    }

    public function excelSale(Request $request) {
        return view('report_sale');
    }

    public function excelSaleTally(Request $request) {
        return view('report_sale_tally');
    }

    public function excelPurchaseTally(Request $request) {
        return view('report_purchase_tally');
    }

}