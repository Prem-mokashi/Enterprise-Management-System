<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\productQtyModel;
use App\componentModel;
class purchaseMasterController extends Controller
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

        $data1 = productQtyModel::where('pq_status', '!=', 1)->get();
        $lclComponent = componentModel::select('cl_component')->get();
        $data = encrypt($data1);
        
        return view('purchase_master', compact('data', 'lclComponent'));

    }

}
