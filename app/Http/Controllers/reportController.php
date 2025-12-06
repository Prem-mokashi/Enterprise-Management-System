<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\saleDataModel;
use App\purchaseDataModel;
use App\purchaseTableModel;
use App\saleTableModel;
use App\creditPurchaseModel;
use App\debitSaleModel;
use App\paymentHistoryModel;
use App\paymentHistoryPurchaseModel;
use App\vendorMasterModel;

class reportController extends Controller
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

        $lclSaleData = saleDataModel::where('sd_status', '=', 0)->groupBy('sd_cus_name')->get();
        $lclPurchaseData = purchaseDataModel::where('pd_status', '=', 0)->groupBy('pd_supplier')->get();
        return view('report', compact('lclSaleData', 'lclPurchaseData'))->with("sl_no", 1);

    }

    public function getReportDetails(Request $request) {

        $lclDate1 = date("Y-m-d", strtotime($request->selDateFrom));
        $lclDate2 = date("Y-m-d",strtotime("+1 day", strtotime($request->selDateTo)));

        if($request->radioBoxValue == "1") {

            $lclGetPurchaseData = purchaseTableModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where('pt_status', '=', 0)->get();

            $lclSubRes = purchaseTableModel::selectRaw('SUM(pt_subtotal)')->whereBetween('created_at', [$lclDate1, $lclDate2])->where('pt_status', '=', 0)->get();

            return encrypt(json_encode(array("a" => $lclGetPurchaseData, "b" => $lclSubRes, "c" => "purchase")));
            
        } else if($request->radioBoxValue == "2") {

            $lclGetSaleData = saleTableModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where('st_status', '=', 0)->get();

            $lclSubRes = saleTableModel::selectRaw('SUM(st_amount)')->whereBetween('created_at', [$lclDate1, $lclDate2])->where('st_status', '=', 0)->get();

            return encrypt(json_encode(array("a" => $lclGetSaleData, "b" => $lclSubRes, "c" => "sales")));

        } else if($request->radioBoxValue == "3") {

            $lclSaleAmt = saleDataModel::selectRaw('SUM(sd_grand_total) AS total')->whereBetween('created_at', [$lclDate1, $lclDate2])->where('sd_status', '=', 0)->get();

            $lclPurchaseAmt = purchaseDataModel::selectRaw('SUM(pd_grand_total) AS total')->whereBetween('created_at', [$lclDate1, $lclDate2])->where('pd_status', '=', 0)->get();


            $lclDebitAmt = debitSaleModel::selectRaw('SUM(db_grand_total) AS total')->whereBetween('created_at', [$lclDate1, $lclDate2])->get();


            $lclCreditAmt = creditPurchaseModel::selectRaw('SUM(cr_graTotal) AS total')->whereBetween('created_at', [$lclDate1, $lclDate2])->get();


            echo encrypt(json_encode(array("a" => $lclPurchaseAmt, "b" => $lclSaleAmt, "c" => "salePurchaseAmt", "d" => $lclCreditAmt, "e" => $lclDebitAmt)));
            
        } else if($request->radioBoxValue == "4" && $request->selSaleBalance != "All") {

            $lclSaleAmt = saleDataModel::selectRaw('sd_cus_name, sd_mobile_no, SUM(sd_paid_amount) AS total')->where('sd_cus_name', '=', $request->selSaleBalance)->where('sd_status', '=', 0)->first();

            $lclDebitAmt = debitSaleModel::selectRaw('SUM(db_grand_total) AS total')->where('db_cus_name', '=', $lclSaleAmt->sd_cus_name)->first();

            $lclPaymentHistory = paymentHistoryModel::where('ph_mobile_no', '=', $lclSaleAmt->sd_mobile_no)->limit(1)->orderBy('ph_id', 'DESC')->first();

            $lclSubTotal1 = 0;
            $lclGetSaleData = saleTableModel::where('st_cus_name', '=', $lclSaleAmt->sd_cus_name)->where('st_status', '=', 0)->get();

            $lclGetSaleSUMData = saleTableModel::selectRaw('SUM(st_cgst) AS cgst, SUM(st_sgst) AS sgst, SUM(st_igst) as igst, SUM(st_amount) AS amount')->where('st_cus_name', '=', $lclSaleAmt->sd_cus_name)->where('st_status', '=', 0)->get();

            $lclSubTotal1 = $lclSubTotal1 + $lclGetSaleSUMData[0]['igst'] + $lclGetSaleSUMData[0]['cgst'] + $lclGetSaleSUMData[0]['sgst'] + $lclGetSaleSUMData[0]['amount'];
            $lclSubTotal = round($lclSubTotal1 - $lclSaleAmt->total);

            $lclPaidAmount1 = round($lclSaleAmt->total);
            $lclSubBal = round($lclSubTotal);
            $lclDebitTotal = round($lclSubTotal - $lclDebitAmt[0]['total']);
            $lclDebitAmount1 = round($lclDebitAmt->total);
            $lclSubRes1 = round($lclSubTotal1);

            return encrypt(json_encode(array("a" => $lclGetSaleData, "b" => $lclSubRes1, "c" => "SalesBalance", "d" => $lclSaleAmt->sd_cus_name, "paid" => $lclPaidAmount1, "balance" => $lclPaymentHistory->ph_total_balance, "debitAmount" => $lclDebitAmount1, "debitTotal" => $lclPaymentHistory->ph_total_balance)));

            
        } else if($request->radioBoxValue == "5" && $request->selPurchaseBalance != "All") {

            $lclPurchaseAmt = purchaseDataModel::selectRaw('pd_supplier, SUM(pd_pay_amount) AS total')->where('pd_supplier', '=', $request->selPurchaseBalance)->where('pd_status', '=', 0)->first();
            // echo $lclPurchaseAmt->pd_supplier;
            $lclPaymentHistory = paymentHistoryPurchaseModel::where('pp_supplier_name', '=', $lclPurchaseAmt->pd_supplier)->limit(1)->orderBy('pp_id', 'DESC')->first();

            $lclDebitAmt = creditPurchaseModel::selectRaw('SUM(cr_graTotal) AS total')->where('cr_supplier', '=', $lclPurchaseAmt->pd_supplier)->first();

            $lclSubTotal1 = 0;
            $lclGetSaleData = purchaseTableModel::where('pt_supplier', '=', $lclPurchaseAmt->pd_supplier)->where('pt_status', '=', 0)->get();
            $lclSubTotal1 = 0;
            $lclGetSaleSUMData = purchaseTableModel::selectRaw('SUM(pt_subtotal) AS amount')->where('pt_supplier', '=', $lclPurchaseAmt->pd_supplier)->where('pt_status', '=', 0)->get();

            $lclSubTotal1 = $lclSubTotal1 + $lclGetSaleSUMData[0]['amount'];

            $lclSubTotal = $lclPaymentHistory->pp_total_balance;
            $lclPayAmount1 = round($lclPurchaseAmt->total);
            // balance
            $lclSubBal = round($lclPaymentHistory->pp_total_balance);

            $lclCreditTotal = round($lclSubTotal1 - ($lclDebitAmt->total + $lclPurchaseAmt->total));
            $lclCreditAmount1 = round($lclDebitAmt->total);

            $lclTotalBalance = $lclPaymentHistory->pp_total_balance - $lclCreditAmount1;

            if($lclCreditTotal > 0) {
                $lclCreditTotal1 = $lclCreditTotal;
                $lclCreditTotal2 = "0.00";
            } else {
                $lclCreditTotal1 = "0.00";
                $lclCreditTotal3 = $lclCreditTotal;
                $lclCreditTotal2 = substr($lclCreditTotal3, 1);
            }
                    
            // Total Amount
            $lclSubRes1 = round($lclSubTotal1);
            return encrypt(json_encode(array("a" => $lclGetSaleData, "b" => $lclSubRes1, "c" => "PurchaseBalance", "d" => $lclPurchaseAmt->pd_supplier, "paid" => $lclPayAmount1, "balance" => $lclSubBal, "creditAmount" => $lclCreditAmount1, "balanceTotalToPaid" => $lclTotalBalance, "balanceWithVendor" => $lclPaymentHistory->pp_credit)));
            
        } else if($request->selSaleBalance == "All") {

            $lclSaleAmt = array();

            $lclSaleAmt = saleDataModel::selectRaw('sd_cus_name, sd_mobile_no, SUM(sd_paid_amount) AS totalPaid, SUM(sd_grand_total) AS grandTotal')->where('sd_status', '=', 0)->groupBy('sd_cus_name')->get();

            // $lclBalanceAmt1 = array();
            // $lclCreditAmount = array();
            // $lclDebitAmtFinal = array();

            foreach ($lclSaleAmt as $mobileNo) {
                // echo $mobileNo->sd_mobile_no;
                $lclDebitAmt = debitSaleModel::selectRaw('SUM(db_grand_total) AS total')->where('db_mobile_no', '=', $mobileNo->sd_mobile_no)->first();

                $lclPaymentHistory = paymentHistoryModel::where('ph_mobile_no', '=', $mobileNo->sd_mobile_no)->limit(1)->orderBy('ph_id', 'DESC')->first();

                $lclBalanceAmt1 = $lclPaymentHistory->ph_total_balance;
                $lclCreditAmount = $lclPaymentHistory->ph_total_balance;
                $lclDebitAmtFinal = $lclDebitAmt->total;

                // $lclSaleAmt = $lclBalanceAmt1;
            }
            // $lclBalanceAmt1 = $lclPaymentHistory->ph_total_balance;

            return encrypt(json_encode(array("a" => $lclSaleAmt, "b" => "totalSaleAllAmount", "c" => round($lclBalanceAmt1), "d" => $lclCreditAmount, "e" => $lclDebitAmtFinal)));

        } else if($request->selPurchaseBalance == "All") {

            $lclPurchaseAmt = purchaseDataModel::selectRaw('pd_supplier, SUM(pd_pay_amount) AS totalPaid, SUM(pd_grand_total) AS grandTotal')->groupBy('pd_supplier')->where('pd_status', '=', 0)->get();

            $lclBalanceAmt1 = array();
            $lclCreditAmount = array();
            $lclDebitAmtFinal = array();

            foreach ($lclPurchaseAmt as $supplierName) {
                // echo $mobileNo->sd_mobile_no;
                $lclDebitAmt = creditPurchaseModel::selectRaw('SUM(cr_graTotal) AS total')->where('cr_supplier', '=', $supplierName->pd_supplier)->first();

                $lclPaymentHistory = paymentHistoryPurchaseModel::where('pp_supplier_name', '=', $supplierName->pd_supplier)->limit(1)->orderBy('pp_id', 'DESC')->first();

                $lclBalanceAmt1 = $lclPaymentHistory->pp_total_balance;
                $lclCreditAmount = $lclPaymentHistory->pp_total_balance;
                $lclDebitAmtFinal = $lclDebitAmt->total;
            }
            // $lclBalanceAmt1 = $lclPaymentHistory->ph_total_balance;

            return encrypt(json_encode(array("a" => $lclPurchaseAmt, "b" => "totalPurchaseAllAmount", "c" => round($lclBalanceAmt1), "d" => $lclCreditAmount, "e" => $lclDebitAmtFinal)));

        }
            
    }

    public function getCusDetails(Request $request) {

        $lclCusDetails = saleDataModel::where('sd_status', '=', 0)->where('sd_cus_name', '=', $request->selSaleBalance)->get();

        return encrypt(json_encode($lclCusDetails));
    }

    public function getVendorDetails(Request $request) {
        
        $lclCusDetails = vendorMasterModel::where('vm_status', '=', 0)->where('vm_name', '=', $request->selPurchaseBalance)->get();

        return encrypt(json_encode($lclCusDetails));
    }
}
