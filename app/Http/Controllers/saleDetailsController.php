<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\saleDataModel;
use App\paymentHistoryModel;

class saleDetailsController extends Controller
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

        $data1 = saleDataModel::where('sd_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('sale_details', compact('data'))->with("sl_no", 1);

    }

    public function payAmount(Request $request) {

            $lclObj = new paymentHistoryModel();

            $lclGetDetails = paymentHistoryModel::selectRaw('ph_total_balance, ph_debit')->where('ph_mobile_no', '=', $request->txtMobileNo1)->where('ph_status', '=', 0)->orderBy('ph_id', 'DESC')->limit(1)->first();

            // echo $lclGetDetails->ph_debit;
            // echo $request->txtPaidAmt1;

            if($lclGetDetails->ph_debit >= $request->txtPaidAmt1) {
                $lclTotalBalanceAmt = sprintf('%.2f', ($lclGetDetails->ph_debit - $request->txtPaidAmt1));
                // echo "Ho";
                $lclObj->ph_bill_no = $request->txtBillNo1;
                $lclObj->ph_date = date("Y-m-d");
                $lclObj->ph_identify = 3;
                $lclObj->ph_mobile_no = $request->txtMobileNo1;
                $lclObj->ph_transaction_date = $request->txtTransactionDate1;
                $lclObj->ph_transaction_id = $request->txtTransactionID1;
                $lclObj->ph_purchase_amount = 0;
                $lclObj->ph_credit = 0;
                $lclObj->ph_debit = $lclTotalBalanceAmt;
                $lclObj->ph_receive_history = $request->txtPaidAmt1;
                $lclObj->ph_total_balance = 0;
                // $lclObj->ph_company_id = Auth::user()->company_id;
                $lclObj->save();

                return response()->json('1');

            } else {

                echo json_encode(array("a" => $lclGetDetails->ph_debit));
            }

            
    }

    public function receiveAmount(Request $request) {

            $lclObj = new paymentHistoryModel();

            $lclGetDetails = paymentHistoryModel::selectRaw('ph_total_balance')->where('ph_mobile_no', '=', $request->txtMobileNo2)->where('ph_status', '=', 0)->orderBy('ph_id', 'DESC')->limit(1)->first();
            if($lclGetDetails->ph_total_balance >= $request->txtPaidAmt2) {
                // echo $lclGetDetails->ph_total_balance;
                // $request->txtPaidAmt2;
                $lclTotalBalanceAmt = $lclGetDetails->ph_total_balance - $request->txtPaidAmt2;

                $lclObj->ph_bill_no = $request->txtBillNo2;
                $lclObj->ph_date = date("Y-m-d");
                $lclObj->ph_identify = 3;
                $lclObj->ph_mobile_no = $request->txtMobileNo2;
                $lclObj->ph_transaction_date = $request->txtTransactionDate2;
                $lclObj->ph_transaction_id = $request->txtTransactionID2;
                $lclObj->ph_purchase_amount = 0;
                $lclObj->ph_credit = 0;
                $lclObj->ph_debit = 0;
                $lclObj->ph_receive_history = $request->txtPaidAmt2;
                $lclObj->ph_total_balance = $lclTotalBalanceAmt;
                // $lclObj->ph_company_id = Auth::user()->company_id;
                $lclObj->save();

                return response()->json('1');

            } else {

                echo json_encode(array("a" => $lclGetDetails->ph_total_balance));
            }
    }

    public function getPaymentHistory(Request $request) {
        
        $lclGetSaleTable = paymentHistoryModel::where('ph_mobile_no', '=', $request->txtMobileNo1)->get();

        return encrypt(json_encode($lclGetSaleTable));
    }
}
