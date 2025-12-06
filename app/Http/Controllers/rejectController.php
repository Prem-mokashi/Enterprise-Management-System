<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\leaveMasterModel;
use App\leaveBalanceModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\RegistersUsers;

class rejectController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */
    // public function __construct() {

    //     $this->middleware("auth");

    // }

    public function index(Request $request) {
        
        return view('reject');

    }

    public function checkReject(Request $request) {

        $lclLeaveReject = leaveMasterModel::where('al_id', '=', $request->id)->where('al_status', '=', 2)->count();

            if($lclLeaveReject > 0) {

                $form_data = array(
                    'al_status' => 3

                );

                leaveMasterModel::whereal_id($request->id)->update($form_data);

                echo "1";

            } else {

                echo "10";
            }
    }

}