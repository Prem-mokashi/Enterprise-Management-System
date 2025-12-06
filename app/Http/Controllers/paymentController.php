<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests;
use App\paymentModel;
use App\auditpaymentModel;
use App\upcomingEventsModel;

class paymentController extends Controller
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

        $data1 = paymentModel::where('pm_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('payment_master', compact('data'))->with("sl_no", 1);

    }

    public function insert(Request $request) {

        $payment = paymentModel::where('pm_payment', '=', $request->txtPayment)->where("pm_status", '=', 0)->first();
        if ($payment === null) {

        $lclObj = new paymentModel();
        $lclObjAudit = new auditpaymentModel();

        $lclObj->pm_payment = $request->txtPayment;
        $lclObj->pm_user_name = Auth::user()->name;
        $lclObj->pm_user_email = Auth::user()->email;

         // audit table insertion
        $lclObjAudit->au_pm_payment = $request->txtPayment;
        $lclObjAudit->au_pm_user_name = Auth::user()->name;
        $lclObjAudit->au_pm_user_email = Auth::user()->email;
        $lclObjAudit->au_pm_action = "add";

        $lclObj->save();
        $lclObjAudit->save();

        return response()->json('1');
      } else {
            return response()->json("100");
        }
    }

    public function update(Request $request) {

        // $payment1 = paymentModel::where('pm_payment', '=', $request->txtPayment1)->first();
        // if ($payment1 === null) {

        $form_data = array(
            'pm_payment' => $request->txtPayment1
        );

        $lclObjAudit = new auditpaymentModel();

        // audit table insertion
        $lclObjAudit->au_pm_payment = $request->txtPayment1;
        $lclObjAudit->au_pm_user_name = Auth::user()->name;
        $lclObjAudit->au_pm_user_email = Auth::user()->email;
        $lclObjAudit->au_pm_action = "edit";
        $lclObjAudit->save();


        paymentModel::wherepm_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        // } else {
        //     return response()->json("200");
        // }
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'pm_status' => 1

        );

        paymentModel::wherepm_id($request->id)->update($form_data);


        $data1 = paymentModel::where('pm_id', '=', $request->id)->first();
        $data1->pm_id;
        $lclObjAudit = new auditpaymentModel();
         // audit table insertion
        $lclObjAudit->au_pm_payment = $request->pm_payment;
        $lclObjAudit->au_pm_user_name = Auth::user()->name;
        $lclObjAudit->au_pm_user_email = Auth::user()->email;
        $lclObjAudit->au_pm_action = "delete";
        $lclObjAudit->save();
        
    }

    public function paymentView(){
        $data1 = auditpaymentModel::where('au_pm_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('audit_payment_master')->withData($data)->with("sl_no", 1);
    }
}
