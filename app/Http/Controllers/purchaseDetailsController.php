<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\purchaseDataModel;
use App\paymentHistoryPurchaseModel;

class purchaseDetailsController extends Controller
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

        $data1 = purchaseDataModel::where('pd_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('purchase_details', compact('data'))->with("sl_no", 1);

    }

    public function payAmount(Request $request) {

            $lclObj = new paymentHistoryPurchaseModel();

            $lclGetDetails = paymentHistoryPurchaseModel::selectRaw('pp_total_balance, pp_credit')->where('pp_supplier_name', '=', $request->txtSupplier1)->where('pp_status', '=', 0)->orderBy('pp_id', 'DESC')->limit(1)->first();

            $lclGetDetails->pp_credit;

            if($lclGetDetails->pp_credit >= $request->txtPaidAmt1) {
                $lclTotalBalanceAmt = sprintf('%.2f', ($lclGetDetails->pp_credit - $request->txtPaidAmt1));

                $lclObj->pp_bill_no = $request->txtBillNo1;
                $lclObj->pp_date = date("Y-m-d");
                $lclObj->pp_identify = 3;
                $lclObj->pp_supplier_name = $request->txtSupplier1;
                $lclObj->pp_transaction_date = $request->txtTransactionDate1;
                $lclObj->pp_transaction_id = $request->txtTransactionID1;
                $lclObj->pp_purchase_amount = 0;
                $lclObj->pp_credit = $lclGetDetails->pp_credit;
                $lclObj->pp_debit = 0;
                $lclObj->pp_receive_history = $request->txtPaidAmt1;
                $lclObj->pp_total_balance = $lclTotalBalanceAmt;
                // $lclObj->pp_company_id = Auth::user()->company_id;
                $lclObj->save();

                return response()->json('1');

            } else {

                echo json_encode(array("a" => $lclGetDetails->pp_credit));
            }

            
    }

    public function receiveAmount(Request $request) {

            $lclObj = new paymentHistoryPurchaseModel();

            $lclGetDetails = paymentHistoryPurchaseModel::selectRaw('pp_total_balance')->where('pp_supplier_name', '=', $request->txtSupplier2)->where('pp_status', '=', 0)->orderBy('pp_id', 'DESC')->limit(1)->first();
            if($lclGetDetails->ph_total_balance >= $request->txtPaidAmt2) {
                $lclTotalBalanceAmt = sprintf('%.2f', ($lclGetDetails->ph_total_balance - $request->txtPaidAmt2));

                $lclObj->pp_bill_no = $request->txtBillNo2;
                $lclObj->pp_date = date("Y-m-d");
                $lclObj->pp_identify = 4;
                $lclObj->pp_supplier_name = $request->txtSupplier2;
                $lclObj->pp_transaction_date = $request->txtTransactionDate2;
                $lclObj->pp_transaction_id = $request->txtTransactionID2;
                $lclObj->pp_purchase_amount = 0;
                $lclObj->pp_credit = $lclTotalBalanceAmt;
                $lclObj->pp_debit = 0;
                $lclObj->pp_receive_history = $request->txtPaidAmt2;
                $lclObj->pp_total_balance = 0;
                // $lclObj->pp_company_id = Auth::user()->company_id;
                $lclObj->save();

                return response()->json('1');

            } else {

                echo json_encode(array("a" => $lclGetDetails->pp_total_balance));
            }
    }

    public function getPaymentHistory(Request $request) {
        
        $lclGetPurchaseTable = paymentHistoryPurchaseModel::where('pp_supplier_name', '=', $request->txtSupplier1)->get();

        return encrypt(json_encode($lclGetPurchaseTable));
    }
}
