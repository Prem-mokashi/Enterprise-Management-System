<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\saleDataModel;
use App\auditSaleDataModel;
use App\saleTableModel;
use App\productMasterModel;
use App\gstMasterModel;
use App\customerMasterModel;
use App\paymentHistoryModel;
use App\debitSaleModel;

class saleController extends Controller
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
        $lclLastID = saleDataModel::count();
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

        return view('sale', compact('lclProduct', 'lclGST', 'lclCustomer', 'lclLastID'))->with("sl_no", 1);

    }

     public function insert(Request $request) {

        $lclSaleNo = saleDataModel::where('sd_sale_no', '=', $request->txtSaleNo)->get();

        if ($lclSaleNo->isEmpty()) {

            $lclSaleDate = date("Y-m-d", strtotime($request->txtSaleDate));
            $lclGrandTotalBalance = 0;
            $lclObj = new saleDataModel();
            $lclObjAudit = new auditSaleDataModel();
            $lclObjPaymentHistory = new paymentHistoryModel();

            // normal table insertion
            $lclObj->sd_sale_no = $request->txtSaleNo;
            $lclObj->sd_cus_name = $request->txtCusName;
            $lclObj->sd_gstin = $request->txtGSTIN;
            $lclObj->sd_mobile_no = $request->txtMobile;
            $lclObj->sd_date = $lclSaleDate;
            $lclObj->sd_address = $request->txtAddress;
            $lclObj->sd_transport_name = $request->txtTransporterName;
            $lclObj->sd_transport_vehicle_no = $request->txtTransporterVehicleNo;
            $lclObj->sd_delivery_address = $request->txtDeliveryAddress;
            $lclObj->sd_cgst = $request->txtCGST;
            $lclObj->sd_sgst = $request->txtSGST;
            $lclObj->sd_igst = $request->txtIGST;
            $lclObj->sd_paid_amount = $request->txtPaidAmount;
            $lclObj->sd_previous_balance = $request->txtPreviousBalance;
            $lclObj->sd_sub_total = $request->txtSubTotal;
            $lclObj->sd_grand_total = $request->txtTotal;
            // $lclObj->sd_company_id = Auth::user()->company_id;
            $lclObj->sd_user_name = Auth::user()->name;
            $lclObj->sd_user_email = Auth::user()->email;

            // update payment history

            $lclPaymentHistoryDebit = paymentHistoryModel::selectRaw('ph_debit')->where('ph_mobile_no', '=', $request->txtMobile)->orderBy('ph_id', 'DESC')->limit(1)->first();
            if($lclPaymentHistoryDebit->ph_debit > 0) {
                $lclGrandTotalBalance = $request->txtTotalBalance - $lclPaymentHistoryDebit->ph_debit;
            } else {
                $lclGrandTotalBalance = $request->txtTotalBalance;
            }

            $lclObjPaymentHistory->ph_bill_no = $request->txtSaleNo;
            $lclObjPaymentHistory->ph_date = $lclSaleDate;
            $lclObjPaymentHistory->ph_identify = 1;
            $lclObjPaymentHistory->ph_mobile_no = $request->txtMobile;
            $lclObjPaymentHistory->ph_purchase_amount = $request->txtTotal;
            $lclObjPaymentHistory->ph_credit = $request->txtPaidAmount;
            $lclObjPaymentHistory->ph_debit = 0;
            $lclObjPaymentHistory->ph_total_balance = $lclGrandTotalBalance;
            // $lclObjPaymentHistory->ph_company_id = Auth::user()->company_id;

            // audit table insertion
            $lclObjAudit->au_sd_sale_no = $request->txtSaleNo;
            $lclObjAudit->au_sd_cus_name = $request->txtCusName;
            $lclObjAudit->au_sd_gstin = $request->txtGSTIN;
            $lclObjAudit->au_sd_mobile_no = $request->txtMobile;
            $lclObjAudit->au_sd_date = $lclSaleDate;
            $lclObjAudit->au_sd_address = $request->txtAddress;
            $lclObjAudit->au_sd_transport_name = $request->txtTransporterName;
            $lclObjAudit->au_sd_transport_vehicle_no = $request->txtTransporterVehicleNo;
            $lclObjAudit->au_sd_cgst = $request->txtCGST;
            $lclObjAudit->au_sd_sgst = $request->txtSGST;
            $lclObjAudit->au_sd_igst = $request->txtIGST;
            $lclObjAudit->au_sd_paid_amount = $request->txtPaidAmount;
            $lclObjAudit->au_sd_previous_balance = $request->txtPreviousBalance;
            $lclObjAudit->au_sd_sub_total = $request->txtSubTotal;
            $lclObjAudit->au_sd_grand_total = $request->txtTotal;
            $lclObjAudit->au_sd_action = "insert";
            // $lclObjAudit->au_sd_company_id = Auth::user()->company_id;
            $lclObjAudit->au_sd_user_name = Auth::user()->name;
            $lclObjAudit->au_sd_user_email = Auth::user()->email;

                //table values
                $lclProduct = explode("<>", $request->selProduct1);

                  for ($i = 0; $i < count($lclProduct); $i++) {
                        $lclObjTable = new saleTableModel();
                        
                        $lclProduct = explode("<>", $request->selProduct1);
                        $lclHSN = explode("<>", $request->txtHSN1);
                        $lclQTY = explode("<>", $request->txtQTY1);
                        $lclSqFt = explode("<>", $request->txtSqFt1);
                        $lclRate = explode("<>", $request->txtRate1);
                        $lclGST = explode("<>", $request->selGST1);
                        $lclCGST = explode("<>", $request->txtCGST1);
                        $lclSGST = explode("<>", $request->txtSGST1);
                        $lclIGST = explode("<>", $request->txtIGST1);
                        $lclAmount = explode("<>", $request->txtAmount1);

                        $lclObjTable->st_date = $lclSaleDate;
                        $lclObjTable->st_cus_name = $request->txtCusName;
                        $lclObjTable->st_gstin = $request->txtGSTIN;
                        $lclObjTable->st_sale_no = $request->txtSaleNo;
                        $lclObjTable->st_particulars = $lclProduct[$i];
                        $lclObjTable->st_hsn = $lclHSN[$i];
                        $lclObjTable->st_qty = $lclQTY[$i];
                        $lclObjTable->st_sqft_sqmt = $lclSqFt[$i];
                        $lclObjTable->st_rate = $lclRate[$i];
                        $lclObjTable->st_gst_rate = $lclGST[$i];
                        $lclObjTable->st_cgst = $lclCGST[$i];
                        $lclObjTable->st_sgst = $lclSGST[$i];
                        $lclObjTable->st_igst = $lclIGST[$i];
                        $lclObjTable->st_amount = $lclAmount[$i];

                        // $lclObjTable->st_company_id = Auth::user()->company_id;
                        $lclObjTable->st_user_name = Auth::user()->name;
                        $lclObjTable->st_user_email = Auth::user()->email;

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
            'sd_cus_name' => $request->txtCusName,
            'sd_gstin' => $request->selGSTIN,
            'sd_mobile_no' => $request->txtMobile,
            'sd_date' => $lclSaleDate,
            'sd_address' => $request->txtAddress,
            'sd_transport_name' => $request->txtTransporterName,
            'sd_transport_vehicle_no' => $request->txtTransporterVehicleNo,
            'sd_delivery_address' => $request->txtDeliveryAddress,
            'sd_cgst' => $request->txtCGST,
            'sd_sgst' => $request->txtSGST,
            'sd_igst' => $request->txtIGST,
            'sd_paid_amount' => $request->txtPaidAmount,
            'sd_previous_balance' => $request->txtPreviousBalance,
            'sd_sub_total' => $request->txtSubTotal,
            'sd_grand_total' => $request->txtTotal
            
        );

        // update payment history

        $lclObjPaymentHistory = new paymentHistoryModel();

        $lclDebitAMount = debitSaleModel::selectRaw('SUM(db_grand_total) sumGrandTotal')->where('db_mobile_no', '=', $request->txtMobile)->first();

        $lclPaymentHistoryTotalBalance = paymentHistoryModel::selectRaw('ph_total_balance')->where('ph_mobile_no', '=', $request->txtMobile)->orderBy('ph_id', 'DESC')->limit(1)->first();

        $lclNewTotal = $request->txtTotal - $request->txtTotal1;

        if($lclNewTotal > 0) {
            $lclGrandTotalBalance = (($lclPaymentHistoryTotalBalance->ph_total_balance + $lclNewTotal)) - $lclDebitAMount->sumGrandTotal;
        } else {
            $lclGrandTotalBalance = (($lclPaymentHistoryTotalBalance->ph_total_balance + $lclNewTotal)) - $lclDebitAMount->sumGrandTotal;
        }

        $lclObjPaymentHistory->ph_bill_no = $request->txtSaleNo;
        $lclObjPaymentHistory->ph_date = $lclSaleDate;
        $lclObjPaymentHistory->ph_identify = 6;
        $lclObjPaymentHistory->ph_mobile_no = $request->txtMobile;
        $lclObjPaymentHistory->ph_purchase_amount = $request->txtTotal;
        $lclObjPaymentHistory->ph_credit = 0;
        $lclObjPaymentHistory->ph_debit = 0;
        $lclObjPaymentHistory->ph_total_balance = $lclGrandTotalBalance;
        // $lclObjPaymentHistory->ph_company_id = Auth::user()->company_id;

        $lclObjAudit = new auditSaleDataModel();
        // audit table insertion
        $lclObjAudit->au_sd_sale_no = $request->txtSaleNo;
        $lclObjAudit->au_sd_cus_name = $request->txtCusName;
        $lclObjAudit->au_sd_gstin = $request->txtGSTIN;
        $lclObjAudit->au_sd_mobile_no = $request->txtMobile;
        $lclObjAudit->au_sd_date = $lclSaleDate;
        $lclObjAudit->au_sd_address = $request->txtAddress;
        $lclObjAudit->au_sd_transport_name = $request->txtAddress;
        $lclObjAudit->au_sd_transport_vehicle_no = $request->txtAddress;
        $lclObjAudit->au_sd_cgst = $request->txtCGST;
        $lclObjAudit->au_sd_sgst = $request->txtSGST;
        $lclObjAudit->au_sd_igst = $request->txtIGST;
        $lclObjAudit->au_sd_paid_amount = $request->txtPaidAmount;
        $lclObjAudit->au_sd_previous_balance = $request->txtPreviousBalance;
        $lclObjAudit->au_sd_sub_total = $request->txtSubTotal;
        $lclObjAudit->au_sd_grand_total = $request->txtTotal;
        $lclObjAudit->au_sd_action = "update";
        // $lclObjAudit->au_sd_company_id = Auth::user()->company_id;
        $lclObjAudit->au_sd_user_name = Auth::user()->name;
        $lclObjAudit->au_sd_user_email = Auth::user()->email;

        saleDataModel::wheresd_sale_no($request->txtSaleNo)->update($form_data);

        saleTableModel::where('st_sale_no', '=', $request->txtSaleNo)->delete();
          //table values
                $lclPerticular = explode("<>", $request->selProduct1);
                // echo count($lclPerticular);

                  for ($i = 0; $i < count($lclPerticular); $i++) {

                    $lclObjTable = new saleTableModel();

                        $lclProduct = explode("<>", $request->selProduct1);
                        $lclHSN = explode("<>", $request->txtHSN1);
                        $lclQTY = explode("<>", $request->txtQTY1);
                        $lclSqFt = explode("<>", $request->txtSqFt1);
                        $lclRate = explode("<>", $request->txtRate1);
                        $lclGST = explode("<>", $request->selGST1);
                        $lclCGST = explode("<>", $request->txtCGST1);
                        $lclSGST = explode("<>", $request->txtSGST1);
                        $lclIGST = explode("<>", $request->txtIGST1);
                        $lclAmount = explode("<>", $request->txtAmount1);

                        $lclObjTable->st_date = $lclSaleDate;
                        $lclObjTable->st_cus_name = $request->txtCusName;
                        $lclObjTable->st_gstin = $request->txtGSTIN;
                        $lclObjTable->st_sale_no = $request->txtSaleNo;
                        $lclObjTable->st_particulars = $lclProduct[$i];
                        $lclObjTable->st_hsn = $lclHSN[$i];
                        $lclObjTable->st_qty = $lclQTY[$i];
                        $lclObjTable->st_sqft_sqmt = $lclSqFt[$i];
                        $lclObjTable->st_rate = $lclRate[$i];
                        $lclObjTable->st_gst_rate = $lclGST[$i];
                        $lclObjTable->st_cgst = $lclCGST[$i];
                        $lclObjTable->st_sgst = $lclSGST[$i];
                        $lclObjTable->st_igst = $lclIGST[$i];
                        $lclObjTable->st_amount = $lclAmount[$i];

                        // $lclObjTable->st_company_id = Auth::user()->company_id;
                        $lclObjTable->st_user_name = Auth::user()->name;
                        $lclObjTable->st_user_email = Auth::user()->email;

                        $lclObjTable->save();

                   }

            $lclObjAudit->save();
            $lclObjPaymentHistory->save();
         
            return response()->json('Bill Updated Successfully');

        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'sd_status' => 1

        );

        saleDataModel::wheresd_sale_no($request->id)->update($form_data);

        $form_data = array(
            'st_status' => 1

        );

        saleTableModel::wherest_sale_no($request->id)->update($form_data);
        // echo $request->id;
        $data1 = saleDataModel::where('sd_sale_no', '=', $request->id)->where('sd_status', '=', 1)->first();
        $lclObjAudit = new auditSaleDataModel();
         // audit table insertion
        $lclObjAudit->au_sd_sale_no = $data1->sd_sale_no;
        $lclObjAudit->au_sd_cus_name = $data1->sd_cus_name;
        $lclObjAudit->au_sd_gstin = $data1->txtGSTIN;
        $lclObjAudit->au_sd_mobile_no = $data1->sd_gstin;
        $lclObjAudit->au_sd_date = $data1->sd_date;
        $lclObjAudit->au_sd_address = $data1->sd_address;
        $lclObjAudit->au_sd_transport_name = $data1->sd_transport_name;
        $lclObjAudit->au_sd_transport_vehicle_no = $data1->sd_transport_vehicle_no;
        $lclObjAudit->au_sd_cgst = $data1->sd_cgst;
        $lclObjAudit->au_sd_sgst = $data1->sd_sgst;
        $lclObjAudit->au_sd_igst = $data1->sd_igst;
        $lclObjAudit->au_sd_paid_amount = $data1->sd_paid_amount;
        $lclObjAudit->au_sd_previous_balance = $data1->sd_previous_balance;
        $lclObjAudit->au_sd_sub_total = $data1->sd_sub_total;
        $lclObjAudit->au_sd_grand_total = $data1->sd_grand_total;
        $lclObjAudit->au_sd_action = "delete";
        // $lclObjAudit->au_sd_company_id = Auth::user()->company_id;
        $lclObjAudit->au_sd_user_name = Auth::user()->name;
        $lclObjAudit->au_sd_user_email = Auth::user()->email;

        $lclObjAudit->save();

        $lclPaymentHistory = paymentHistoryModel::where('ph_mobile_no', '=', $request->txtMobile)->orderBy('ph_id', 'DESC')->first();
        $lclPaymentLastID = $lclPaymentHistory->ph_id;
        $lclUpdatedAmt = $lclPaymentHistory->ph_total_balance - $request->txtTotal;

        $form_data = array(
            'ph_total_balance' => $lclUpdatedAmt

        );

        paymentHistoryModel::whereph_id($lclPaymentLastID)->update($form_data);
        // echo $request->selProduct1;
        $lclProDesc = explode("<>", $request->selProduct1);

                    for ($i = 0; $i < count($lclProDesc); $i++) {

                        $lclProduct = explode("<>", $request->selProduct1);
                        $lclQTY    = explode("<>", $request->txtQTY1);
                        // echo $lclProduct[$i];
                        $lclPreviousQTY = productMasterModel::where('pd_product_name', '=', $lclProduct[$i])->first();
                        $lclTotalPreviousQTY = $lclPreviousQTY->pd_qty + $lclQTY[$i];

                        $form_data = array(
                            'pd_qty' => $lclTotalPreviousQTY

                        );

                        productMasterModel::wherepd_product_name($lclProduct[$i])->update($form_data);
                        
                    }


        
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
        $lclGetSaleData = saleDataModel::where('sd_sale_no', '=', $request->txtSearch)->where('sd_status', '=', 0)->get();

        return encrypt(json_encode($lclGetSaleData));
    }

    public function getSaleTable(Request $request) {
        $lclGetSaleTable = saleTableModel::where('st_sale_no', '=', $request->txtSearch)->where('st_status', '=', 0)->get();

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


}
