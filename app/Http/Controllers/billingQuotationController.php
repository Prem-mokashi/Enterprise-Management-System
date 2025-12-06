<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\quotationDataModel;
use App\auditQuotationDataModel;
use App\quotationTableModel;
use App\productMasterModel;
use App\gstMasterModel;
use App\customerMasterModel;
use App\paymentHistoryModel;
use App\debitSaleModel;

class billingQuotationController extends Controller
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
        $lclLastID = quotationDataModel::count();
        $lclProduct = productMasterModel::where('pd_status', '=', 0)->get();
        $lclGST = gstMasterModel::where('gst_status', '=', 0)->get();
        $lclCustomer = customerMasterModel::where('cm_status', '=', 0)->get();

        $lclLastID = $lclLastID + 1;
        if(strlen($lclLastID) == 2) {
                 $lclLastID = "0".$lclLastID;
              } else if(strlen($lclLastID) >= 3) {
                 $lclLastID = $lclLastID;
              } else {
                $lclLastID = "00".$lclLastID;
              }

        return view('billing_quotation', compact('lclProduct', 'lclGST', 'lclCustomer', 'lclLastID'))->with("sl_no", 1);

    }

     public function insert(Request $request) {

        $lclSaleNo = quotationDataModel::where('qd_sale_no', '=', $request->txtSaleNo)->get();

        if ($lclSaleNo->isEmpty()) {

            $lclSaleDate = date("Y-m-d", strtotime($request->txtSaleDate));
            $lclGrandTotalBalance = 0;
            $lclObj = new quotationDataModel();
            $lclObjAudit = new auditQuotationDataModel();
            $lclObjPaymentHistory = new paymentHistoryModel();

            // normal table insertion
            $lclObj->qd_sale_no = $request->txtSaleNo;
            $lclObj->qd_cus_name = $request->txtCusName;
            $lclObj->qd_gstin = $request->selGSTIN;
            $lclObj->qd_mobile_no = $request->txtMobile;
            $lclObj->qd_date = $lclSaleDate;
            $lclObj->qd_address = $request->txtAddress;
            $lclObj->qd_transport_name = $request->txtTransporterName;
            $lclObj->qd_transport_vehicle_no = $request->txtTransporterVehicleNo;
            $lclObj->qd_delivery_address = $request->txtDeliveryAddress;
            // $lclObj->qd_cgst = $request->txtCGST;
            // $lclObj->qd_sgst = $request->txtSGST;
            // $lclObj->qd_igst = $request->txtIGST;
            // $lclObj->qd_paid_amount = $request->txtPaidAmount;
            // $lclObj->qd_previous_balance = $request->txtPreviousBalance;
            $lclObj->qd_sub_total = $request->txtSubTotal;
            $lclObj->qd_grand_total = $request->txtSubTotal;
            // $lclObj->qd_company_id = Auth::user()->company_id;
            $lclObj->qd_user_name = Auth::user()->name;
            $lclObj->qd_user_email = Auth::user()->email;

            // update payment history

            $lclPaymentHistoryDebit = paymentHistoryModel::selectRaw('ph_debit')->where('ph_mobile_no', '=', $request->txtMobile)->orderBy('ph_id', 'DESC')->limit(1)->first();
            // if($lclPaymentHistoryDebit->ph_debit > 0) {
            //     $lclGrandTotalBalance = $request->txtTotalBalance - $lclPaymentHistoryDebit->ph_debit;
            // } else {
            //     $lclGrandTotalBalance = $request->txtTotalBalance;
            // }

            // $lclObjPaymentHistory->ph_bill_no = $request->txtSaleNo;
            // $lclObjPaymentHistory->ph_date = $lclSaleDate;
            // $lclObjPaymentHistory->ph_identify = 1;
            // $lclObjPaymentHistory->ph_mobile_no = $request->txtMobile;
            // $lclObjPaymentHistory->ph_purchase_amount = $request->txtTotal;
            // $lclObjPaymentHistory->ph_credit = $request->txtPaidAmount;
            // $lclObjPaymentHistory->ph_debit = 0;
            // $lclObjPaymentHistory->ph_total_balance = $lclGrandTotalBalance;
            // $lclObjPaymentHistory->ph_company_id = Auth::user()->company_id;

            // audit table insertion
            $lclObjAudit->au_qd_sale_no = $request->txtSaleNo;
            $lclObjAudit->au_qd_cus_name = $request->txtCusName;
            $lclObjAudit->au_qd_gstin = $request->selGSTIN;
            $lclObjAudit->au_qd_mobile_no = $request->txtMobile;
            $lclObjAudit->au_qd_date = $lclSaleDate;
            $lclObjAudit->au_qd_address = $request->txtAddress;
            $lclObjAudit->au_qd_transport_name = $request->txtTransporterName;
            $lclObjAudit->au_qd_transport_vehicle_no = $request->txtTransporterVehicleNo;
            // $lclObjAudit->au_qd_cgst = $request->txtCGST;
            // $lclObjAudit->au_qd_sgst = $request->txtSGST;
            // $lclObjAudit->au_qd_igst = $request->txtIGST;
            $lclObjAudit->au_qd_paid_amount = $request->txtPaidAmount;
            $lclObjAudit->au_qd_previous_balance = $request->txtPreviousBalance;
            $lclObjAudit->au_qd_sub_total = $request->txtSubTotal;
            $lclObjAudit->au_qd_grand_total = $request->txtTotal;
            $lclObjAudit->au_qd_action = "insert";
            // $lclObjAudit->au_qd_company_id = Auth::user()->company_id;
            $lclObjAudit->au_qd_user_name = Auth::user()->name;
            $lclObjAudit->au_qd_user_email = Auth::user()->email;

                //table values
                $lclProduct = explode("<>", $request->selProduct1);

                  for ($i = 0; $i < count($lclProduct); $i++) {
                        $lclObjTable = new quotationTableModel();
                        
                        $lclProduct = explode("<>", $request->selProduct1);
                        // $lclHSN = explode("<>", $request->txtHSN1);
                        $lclQTY = explode("<>", $request->txtQTY1);
                        $lclSqFt = explode("<>", $request->txtSqFt1);
                        $lclRate = explode("<>", $request->txtRate1);
                        // $lclGST = explode("<>", $request->selGST1);
                        // $lclCGST = explode("<>", $request->txtCGST1);
                        // $lclSGST = explode("<>", $request->txtSGST1);
                        // $lclIGST = explode("<>", $request->txtIGST1);
                        $lclAmount = explode("<>", $request->txtAmount1);

                        $lclObjTable->qt_date = $lclSaleDate;
                        $lclObjTable->qt_cus_name = $request->txtCusName;
                        $lclObjTable->qt_gstin = $request->selGSTIN;
                        $lclObjTable->qt_sale_no = $request->txtSaleNo;
                        $lclObjTable->qt_particulars = $lclProduct[$i];
                        // $lclObjTable->qt_hsn = $lclHSN[$i];
                        $lclObjTable->qt_qty = $lclQTY[$i];
                        $lclObjTable->qt_sqft_sqmt = $lclSqFt[$i];
                        $lclObjTable->qt_rate = $lclRate[$i];
                        // $lclObjTable->qt_gst_rate = $lclGST[$i];
                        // $lclObjTable->qt_cgst = $lclCGST[$i];
                        // $lclObjTable->qt_sgst = $lclSGST[$i];
                        // $lclObjTable->qt_igst = $lclIGST[$i];
                        $lclObjTable->qt_amount = $lclAmount[$i];

                        // $lclObjTable->qt_company_id = Auth::user()->company_id;
                        $lclObjTable->qt_user_name = Auth::user()->name;
                        $lclObjTable->qt_user_email = Auth::user()->email;

                        $lclObjTable->save();

                   }

            
            $lclObj->save();
            $lclObjAudit->save();
            $lclObjPaymentHistory->save();
            
            // $lclObjAudit->save();
            return response()->json('Bill Generated Successfully');
        
    } else {


        // $lclSaleDate = date("Y-m-d", strtotime($request->txtSaleDate))
        // echo substr($lclSaleDate, 3);

        $lclPosition = strpos($request->txtSaleDate,"-");
            if($lclPosition == 2) {
                $lclSaleDate = date("Y-m-d", strtotime($request->txtSaleDate));
            } else {
                $lclSaleDate = $request->txtSaleDate;
            }

        $form_data = array(
            'qd_cus_name' => $request->txtCusName,
            'qd_gstin' => $request->selGSTIN,
            'qd_mobile_no' => $request->txtMobile,
            'qd_date' => $lclSaleDate,
            'qd_address' => $request->txtAddress,
            'qd_transport_name' => $request->txtTransporterName,
            'qd_transport_vehicle_no' => $request->txtTransporterVehicleNo,
            'qd_delivery_address' => $request->txtDeliveryAddress,
            'qd_cgst' => $request->txtCGST,
            'qd_sgst' => $request->txtSGST,
            'qd_igst' => $request->txtIGST,
            'qd_paid_amount' => $request->txtPaidAmount,
            'qd_previous_balance' => $request->txtPreviousBalance,
            'qd_sub_total' => $request->txtSubTotal,
            'qd_grand_total' => $request->txtSubTotal
            
        );

     
        $lclObjAudit = new auditQuotationDataModel();
        // audit table insertion
        $lclObjAudit->au_qd_sale_no = $request->txtSaleNo;
        $lclObjAudit->au_qd_cus_name = $request->txtCusName;
        $lclObjAudit->au_qd_gstin = $request->selGSTIN;
        $lclObjAudit->au_qd_mobile_no = $request->txtMobile;
        $lclObjAudit->au_qd_date = $lclSaleDate;
        $lclObjAudit->au_qd_address = $request->txtAddress;
        $lclObjAudit->au_qd_transport_name = $request->txtAddress;
        $lclObjAudit->au_qd_transport_vehicle_no = $request->txtAddress;
        $lclObjAudit->au_qd_cgst = $request->txtCGST;
        $lclObjAudit->au_qd_sgst = $request->txtSGST;
        $lclObjAudit->au_qd_igst = $request->txtIGST;
        $lclObjAudit->au_qd_paid_amount = $request->txtPaidAmount;
        $lclObjAudit->au_qd_previous_balance = $request->txtPreviousBalance;
        $lclObjAudit->au_qd_sub_total = $request->txtSubTotal;
        $lclObjAudit->au_qd_grand_total = $request->txtTotal;
        $lclObjAudit->au_qd_action = "update";
        // $lclObjAudit->au_qd_company_id = Auth::user()->company_id;
        $lclObjAudit->au_qd_user_name = Auth::user()->name;
        $lclObjAudit->au_qd_user_email = Auth::user()->email;

        quotationDataModel::whereqd_sale_no($request->txtSaleNo)->update($form_data);

        quotationTableModel::where('qt_sale_no', '=', $request->txtSaleNo)->delete();
          //table values
                $lclPerticular = explode("<>", $request->selProduct1);
                // echo count($lclPerticular);

                  for ($i = 0; $i < count($lclPerticular); $i++) {

                    $lclObjTable = new quotationTableModel();

                        $lclProduct = explode("<>", $request->selProduct1);
                        // $lclHSN = explode("<>", $request->txtHSN1);
                        $lclQTY = explode("<>", $request->txtQTY1);
                        $lclSqFt = explode("<>", $request->txtSqFt1);
                        $lclRate = explode("<>", $request->txtRate1);
                        $lclGST = explode("<>", $request->selGST1);
                        $lclCGST = explode("<>", $request->txtCGST1);
                        $lclSGST = explode("<>", $request->txtSGST1);
                        $lclIGST = explode("<>", $request->txtIGST1);
                        $lclAmount = explode("<>", $request->txtAmount1);

                        $lclObjTable->qt_date = $lclSaleDate;
                        $lclObjTable->qt_cus_name = $request->txtCusName;
                        $lclObjTable->qt_gstin = $request->selGSTIN;
                        $lclObjTable->qt_sale_no = $request->txtSaleNo;
                        $lclObjTable->qt_particulars = $lclProduct[$i];
                        // $lclObjTable->qt_hsn = $lclHSN[$i];
                        $lclObjTable->qt_qty = $lclQTY[$i];
                        $lclObjTable->qt_sqft_sqmt = $lclSqFt[$i];
                        $lclObjTable->qt_rate = $lclRate[$i];
                        // $lclObjTable->qt_gst_rate = $lclGST[$i];
                        // $lclObjTable->qt_cgst = $lclCGST[$i];
                        // $lclObjTable->qt_sgst = $lclSGST[$i];
                        // $lclObjTable->qt_igst = $lclIGST[$i];
                        $lclObjTable->qt_amount = $lclAmount[$i];

                        // $lclObjTable->qt_company_id = Auth::user()->company_id;
                        $lclObjTable->qt_user_name = Auth::user()->name;
                        $lclObjTable->qt_user_email = Auth::user()->email;

                        $lclObjTable->save();

                   }

            $lclObjAudit->save();
            // $lclObjPaymentHistory->save();
         
            return response()->json('Bill Updated Successfully');

        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'qd_status' => 1

        );

        quotationDataModel::whereqd_sale_no($request->id)->update($form_data);

        $form_data = array(
            'qt_status' => 1

        );

        quotationTableModel::whereqt_sale_no($request->id)->update($form_data);
        // echo $request->id;
        $data1 = quotationDataModel::where('qd_sale_no', '=', $request->id)->where('qd_status', '=', 1)->first();
        $lclObjAudit = new auditQuotationDataModel();
         // audit table insertion
        $lclObjAudit->au_qd_sale_no = $data1->qd_sale_no;
        $lclObjAudit->au_qd_cus_name = $data1->qd_cus_name;
        $lclObjAudit->au_qd_gstin = $data1->selGSTIN;
        $lclObjAudit->au_qd_mobile_no = $data1->qd_gstin;
        $lclObjAudit->au_qd_date = $data1->qd_date;
        $lclObjAudit->au_qd_address = $data1->qd_address;
        $lclObjAudit->au_qd_transport_name = $data1->qd_transport_name;
        $lclObjAudit->au_qd_transport_vehicle_no = $data1->qd_transport_vehicle_no;
        $lclObjAudit->au_qd_cgst = $data1->qd_cgst;
        $lclObjAudit->au_qd_sgst = $data1->qd_sgst;
        $lclObjAudit->au_qd_igst = $data1->qd_igst;
        $lclObjAudit->au_qd_paid_amount = $data1->qd_paid_amount;
        $lclObjAudit->au_qd_previous_balance = $data1->qd_previous_balance;
        $lclObjAudit->au_qd_sub_total = $data1->qd_sub_total;
        $lclObjAudit->au_qd_grand_total = $data1->qd_grand_total;
        $lclObjAudit->au_qd_action = "delete";
        // $lclObjAudit->au_qd_company_id = Auth::user()->company_id;
        $lclObjAudit->au_qd_user_name = Auth::user()->name;
        $lclObjAudit->au_qd_user_email = Auth::user()->email;

        $lclObjAudit->save();

        $lclPaymentHistory = paymentHistoryModel::where('ph_mobile_no', '=', $request->txtMobile)->orderBy('ph_id', 'DESC')->first();
        $lclPaymentLastID = $lclPaymentHistory->ph_id;
        $lclUpdatedAmt = $lclPaymentHistory->ph_total_balance - $request->txtTotal;

 

        
        return response()->json('1');
    }

    public function audit() {
        $data1 = auditGstMasterModel::get();
        $data = encrypt($data1);
        return view('audit_sale')->withData($data)->with("sl_no", 1);
    }
    // insert product from sale
    public function insertGetProduct(Request $request) {

        $lclObj = new productMasterModel();

        // normal table insertion
        $lclObj->pd_product_name = $request->txtProductName10;
        $lclObj->pd_hsn_sac = $request->txtHSN10;
        $lclObj->pd_qty = $request->txtQTY10;
        // $lclObj->pd_company_id = Auth::user()->company_id;
        $lclObj->save();
    }

    // get customer details from customer master from name
    public function getCusDetails(Request $request) {
        $lclCusDetails = customerMasterModel::where('cm_name', '=', $request->selCusName)->get();

        return encrypt(json_encode($lclCusDetails));
    }

    // get payment history total balance amount
    public function getPaymentHistory(Request $request) {

        $lclPaymentHistory = paymentHistoryModel::selectRaw('ph_total_balance')->where('ph_mobile_no', '=', $request->txtMobile)->get();

        return encrypt(json_encode($lclPaymentHistory));
    }

    public function getProductHSN(Request $request) {
        $lclProductHSN = productMasterModel::selectRaw('pd_hsn_sac')->where('pd_product_name', '=', $request->selProduct)->get();

        return encrypt(json_encode($lclProductHSN));
    }

    public function getSaleData(Request $request) {
        $lclGetSaleData = quotationDataModel::where('qd_sale_no', '=', $request->txtSearch)->where('qd_status', '=', 0)->get();

        return encrypt(json_encode($lclGetSaleData));
    }

    public function getSaleTable(Request $request) {
        $lclGetSaleTable = quotationTableModel::where('qt_sale_no', '=', $request->txtSearch)->where('qt_status', '=', 0)->get();

        return encrypt(json_encode($lclGetSaleTable));
    }

    public function getProduct(Request $request) {
        $lclGetProduct = productMasterModel::where('pd_status', '=', 0)->get();

        return encrypt(json_encode($lclGetProduct));
    }

    public function removeProductQTY(Request $request) {

        $lclTotalQTY = productMasterModel::where('pd_product_name', '=', $request->selProduct)->first();
        $lclTotalQTY = $lclTotalQTY->pd_qty - $request->txtQTY;

        $form_data = array(
            'pd_qty' => $lclTotalQTY
        );

        productMasterModel::wherepd_product_name($request->selProduct)->update($form_data);
    }

    public function checkProductQTY(Request $request) {
        $lclCheckProductQTY = productMasterModel::where('pd_product_name', '=', $request->selProduct)->first();
        $lclCheckProductQTY = $lclCheckProductQTY->pd_qty;

        if($lclCheckProductQTY < $request->txtQTY) {
            echo $lclCheckProductQTY;
        }
    }

    public function removeProductQTYEditUpdate(Request $request) {
        $lclTotalQTY = productMasterModel::where('pd_product_name', '=', $request->selProduct)->first();
        $lclTotalQTY = $lclTotalQTY->pd_qty + $request->txtQTY;

        $form_data = array(
            'pd_qty' => $lclTotalQTY
        );

        productMasterModel::wherepd_product_name($request->selProduct)->update($form_data);
    }

    public function getQuotationData() {
        $data1 = quotationDataModel::get();
        $data = encrypt($data1);
        return view('billing_quotation_details')->withData($data)->with("sl_no", 1);
    }


}
