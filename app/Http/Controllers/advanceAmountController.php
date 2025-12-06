<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\advanceAmountModel;
use App\orderCopyModel;
use App\auditAdvanceAmountModel;
use App\Http\Requests;

class advanceAmountController extends Controller
{
    
    public function __construct() {

        $this->middleware("auth");

    }

    public function index() {

        return view('advance_amount');
       
    }

    public function insert(Request $request) {

            $lclObj = new advanceAmountModel();
            $lclObjAudit = new auditAdvanceAmountModel();
        if($request->txtBalanceAmount != "0") {
            $lclPaidAmount = advanceAmountModel::selectRaw('SUM(aa_advance_amount) as sumTotal')->where("aa_order_no", $request->txtSearchAdavance)->first();

            if ($lclPaidAmount->count() == 0) {
                // normal table insertion
                $lclObj->aa_date = $request->txtDate;
                $lclObj->aa_order_no = $request->txtSearchAdavance;
                $lclObj->aa_customer_name = $request->txtToCustomerName;
                $lclObj->aa_advance_amount = $request->txtAdvanceAmount;
                $lclObj->aa_previous_amount = $request->txtAdvanceAmount;
                $lclObj->aa_balance_amount = $request->txtBalanceAmount;
                $lclObj->aa_total_amount = $request->txtTotalAmount;
                $lclObj->aa_user_name = Auth::user()->name;
                $lclObj->aa_user_email = Auth::user()->email;

                // audit table insertion
                $lclObjAudit->au_aa_date = $request->txtDate;
                $lclObjAudit->au_aa_order_no = $request->txtSearchAdavance;
                $lclObjAudit->au_aa_customer_name = $request->txtToCustomerName;
                $lclObjAudit->au_aa_advance_amount = $request->txtAdvanceAmount;
                $lclObjAudit->au_aa_balance_amount = $request->txtBalanceAmount;
                $lclObjAudit->au_aa_total_amount = $request->txtTotalAmount;
                $lclObjAudit->au_aa_user_name = Auth::user()->name;
                $lclObjAudit->au_aa_user_email = Auth::user()->email;
                $lclObjAudit->au_aa_action = "add";

                $lclObj->save();
                $lclObjAudit->save();
                return response()->json('Data Saved Successfully');

        } else {

                // normal table insertion
                $lclPreviousAmtFinal = $lclPaidAmount->sumTotal + $request->txtAdvanceAmount;
                $lclObj->aa_date = $request->txtDate;
                $lclObj->aa_order_no = $request->txtSearchAdavance;
                $lclObj->aa_customer_name = $request->txtToCustomerName;
                $lclObj->aa_advance_amount = $request->txtAdvanceAmount;
                $lclObj->aa_previous_amount = $lclPreviousAmtFinal;
                $lclObj->aa_balance_amount = $request->txtBalanceAmount;
                $lclObj->aa_total_amount = $request->txtTotalAmount;
                $lclObj->aa_user_name = Auth::user()->name;
                $lclObj->aa_user_email = Auth::user()->email;

                // audit table insertion
                $lclObjAudit->au_aa_date = $request->txtDate;
                $lclObjAudit->au_aa_order_no = $request->txtSearchAdavance;
                $lclObjAudit->au_aa_customer_name = $request->txtToCustomerName;
                $lclObjAudit->au_aa_advance_amount = $request->txtAdvanceAmount;
                $lclObjAudit->au_aa_balance_amount = $request->txtBalanceAmount;
                $lclObjAudit->au_aa_total_amount = $request->txtTotalAmount;
                $lclObjAudit->au_aa_user_name = Auth::user()->name;
                $lclObjAudit->au_aa_user_email = Auth::user()->email;
                $lclObjAudit->au_aa_action = "add";

                $lclObj->save();
                $lclObjAudit->save();
                return response()->json('Data Update Successfully');

            }
        } else {
            return response()->json('Data Update Successfully');
        }
       
    }

    public function update(Request $request) {

        $form_data = array(
            'oc_dated' => $request->txtDated,
            'oc_date' => $request->txtDate,
            'oc_customer_name' => $request->txtToCustomerName,
            'oc_area' => $request->txtToArea,
            'oc_city' => $request->txtToCity,
            'oc_sub' => $request->txtSubject,
            'oc_body1' => $request->txtBody1,
            'oc_body2' => $request->txtBody2

        );

        $lclObjAudit = new auditOrderCopyModel();

            // audit table insertion
            $lclObjAudit->au_oc_quotation_no = $request->txtQuotation;
            $lclObjAudit->au_oc_order_no = $request->txtOrderNo;
            $lclObjAudit->au_oc_dated = $request->txtDated;
            $lclObjAudit->au_oc_date = $request->txtDate;
            $lclObjAudit->au_oc_customer_name = $request->txtToCustomerName;
            $lclObjAudit->au_oc_area = $request->txtToArea;
            $lclObjAudit->au_oc_city = $request->txtToCity;
            $lclObjAudit->au_oc_sub = $request->txtSubject;
            $lclObjAudit->au_oc_body1 = $request->txtBody1;
            $lclObjAudit->au_oc_body2 = $request->txtBody2;
            $lclObjAudit->au_oc_action = "update";

            $lclObjAudit->save();

        orderCopyModel::whereoc_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function searchAdvanceAmount(Request $request) {

        $lclOrderNo = advanceAmountModel::where('aa_order_no', '=', $request->txtSearchAdavance)->get();

        if ($lclOrderNo->isEmpty()) {

            $data = orderCopyModel::where('oc_order_no', '=', $request->txtSearchAdavance)->get();

            return encrypt(json_encode($data));
            
        } else {
            return encrypt(json_encode($lclOrderNo));
            // return response()->json('10');
        }
        
        
    }

    public function searchAllAdvanceAmount(Request $request) {
       $lclOrderNo = advanceAmountModel::where('aa_order_no', '=', $request->txtSearchAdavanceAll)->get();
       return encrypt(json_encode($lclOrderNo));
    }

}