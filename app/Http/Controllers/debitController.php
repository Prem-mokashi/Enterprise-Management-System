<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\debitSaleModel;
use App\saleDataModel;
use App\auditDebitSaleDataModel;
use App\debitSaleTableModel;
use App\productMasterModel;
use App\gstMasterModel;
use App\customerMasterModel;
use App\paymentHistoryModel;
// use App\debitSaleModel;

class debitController extends Controller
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

        $lclProduct = productMasterModel::where('pd_status', '=', 0)->get();
        $lclGST = gstMasterModel::where('gst_status', '=', 0)->get();
        $lclCustomer = customerMasterModel::where('cm_status', '=', 0)->get();

        return view('debit', compact('lclProduct', 'lclGST', 'lclCustomer'))->with("sl_no", 1);

    }

     public function insert(Request $request) {

        // $lclSaleNo = debitSaleModel::where('db_sale_no', '=', $request->txtSaleBillNo)->where('db_company_id', '=', Auth::user()->company_id)->get();

        // if ($lclSaleNo->isEmpty()) {

            $lclSaleDate = date("Y-m-d", strtotime($request->txtSaleDate));
            $lclGrandTotalBalance = 0;
            $lclObj = new debitSaleModel();
            $lclObjAudit = new auditDebitSaleDataModel();
            $lclObjPaymentHistory = new paymentHistoryModel();

            // normal table insertion
            $lclObj->db_sale_no = $request->txtSaleBillNo;
            $lclObj->db_cus_name = $request->txtCusName;
            $lclObj->db_gstin = $request->txtGSTIN;
            $lclObj->db_mobile_no = $request->txtMobile;
            $lclObj->db_date = $lclSaleDate;
            $lclObj->db_address = $request->txtAddress;
            $lclObj->db_transport_name = $request->txtAddress;
            $lclObj->db_transport_vehicle_no = $request->txtAddress;
            $lclObj->db_cgst = $request->txtCGST;
            $lclObj->db_sgst = $request->txtSGST;
            $lclObj->db_igst = $request->txtIGST;
            $lclObj->db_paid_amount = $request->txtPaidAmount;
            $lclObj->db_previous_balance = $request->txtPreviousBalance;
            $lclObj->db_sub_total = $request->txtSubTotal;
            $lclObj->db_grand_total = $request->txtTotal;
            // $lclObj->db_company_id = Auth::user()->company_id;
            $lclObj->db_user_name = Auth::user()->name;
            $lclObj->db_user_email = Auth::user()->email;


            $lclObjPaymentHistory->ph_bill_no = $request->txtSaleBillNo;
            $lclObjPaymentHistory->ph_date = $lclSaleDate;
            $lclObjPaymentHistory->ph_identify = 7;
            $lclObjPaymentHistory->ph_mobile_no = $request->txtMobile;
            $lclObjPaymentHistory->ph_purchase_amount = $request->txtTotal;
            $lclObjPaymentHistory->ph_credit = $request->txtPaidAmount;
            $lclObjPaymentHistory->ph_debit = 0;
            $lclObjPaymentHistory->ph_total_balance = $request->txtTotalBalance;
            // $lclObjPaymentHistory->ph_company_id = Auth::user()->company_id;

            // audit table insertion
            $lclObjAudit->au_db_sale_no = $request->txtSaleBillNo;
            $lclObjAudit->au_db_cus_name = $request->txtCusName;
            $lclObjAudit->au_db_gstin = $request->txtGSTIN;
            $lclObjAudit->au_db_mobile_no = $request->txtMobile;
            $lclObjAudit->au_db_date = $lclSaleDate;
            $lclObjAudit->au_db_address = $request->txtAddress;
            $lclObjAudit->au_db_transport_name = $request->txtAddress;
            $lclObjAudit->au_db_transport_vehicle_no = $request->txtAddress;
            $lclObjAudit->au_db_cgst = $request->txtCGST;
            $lclObjAudit->au_db_sgst = $request->txtSGST;
            $lclObjAudit->au_db_igst = $request->txtIGST;
            $lclObjAudit->au_db_paid_amount = $request->txtPaidAmount;
            $lclObjAudit->au_db_previous_balance = $request->txtPreviousBalance;
            $lclObjAudit->au_db_sub_total = $request->txtSubTotal;
            $lclObjAudit->au_db_grand_total = $request->txtTotal;
            $lclObjAudit->au_db_action = "insert";
            // $lclObjAudit->au_db_company_id = Auth::user()->company_id;
            $lclObjAudit->au_db_user_name = Auth::user()->name;
            $lclObjAudit->au_db_user_email = Auth::user()->email;

                //table values
                $lclProduct = explode("<>", $request->selProduct1);

                  for ($i = 0; $i < count($lclProduct); $i++) {
                        $lclObjTable = new debitSaleTableModel();
                        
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

                        $lclObjTable->dt_date = $lclSaleDate;
                        $lclObjTable->dt_cus_name = $request->txtCusName;
                        $lclObjTable->dt_gstin = $request->txtGSTIN;
                        $lclObjTable->dt_sale_no = $request->txtSaleBillNo;
                        $lclObjTable->dt_particulars = $lclProduct[$i];
                        $lclObjTable->dt_hsn = $lclHSN[$i];
                        $lclObjTable->dt_qty = $lclQTY[$i];
                        $lclObjTable->dt_sqft_sqmt = $lclSqFt[$i];
                        $lclObjTable->dt_rate = $lclRate[$i];
                        $lclObjTable->dt_gst_rate = $lclGST[$i];
                        $lclObjTable->dt_cgst = $lclCGST[$i];
                        $lclObjTable->dt_sgst = $lclSGST[$i];
                        $lclObjTable->dt_igst = $lclIGST[$i];
                        $lclObjTable->dt_amount = $lclAmount[$i];

                        // $lclObjTable->dt_company_id = Auth::user()->company_id;
                        $lclObjTable->dt_user_name = Auth::user()->name;
                        $lclObjTable->dt_user_email = Auth::user()->email;

                        $lclObjTable->save();

                   }

            
            $lclObj->save();
            $lclObjAudit->save();
            $lclObjPaymentHistory->save();
            
            // $lclObjAudit->save();
            return response()->json('Bill Generated Successfully');
   
    }

    public function delete(Request $request) {

        $form_data = array(
            'gst_status' => 1

        );

        saleModel::wheregst_id($request->id)->update($form_data);

        $data1 = saleModel::where('gst_id', '=', $request->id)->first();
        $lclObjAudit = new auditGstMasterModel();
         // audit table insertion
        $lclObjAudit->au_gst_name = $data1->gst_name;
        $lclObjAudit->au_gst_user_name = Auth::user()->name;
        $lclObjAudit->au_gst_user_email = Auth::user()->email;
        $lclObjAudit->au_gst_action = "delete";
        $lclObjAudit->save();
        
    }

    public function audit() {
        $data1 = auditGstMasterModel::get();
        $data = encrypt($data1);
        return view('audit_gst_master')->withData($data)->with("sl_no", 1);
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

    public function getDebitData(Request $request) {
        $lclGetSaleData = debitSaleModel::where('db_sale_no', '=', $request->txtSearch)->get();

        return encrypt(json_encode($lclGetSaleData));
    }

    public function getDebitTable(Request $request) {
        $lclGetSaleTable = debitSaleTableModel::where('dt_sale_no', '=', $request->txtSearch)->get();

        return encrypt(json_encode($lclGetSaleTable));
    }

    public function getProduct(Request $request) {
        $lclGetProduct = productMasterModel::where('pd_status', '=', 0)->get();

        return encrypt(json_encode($lclGetProduct));
    }

    public function removeProductQTY(Request $request) {

        $lclTotalQTY = productMasterModel::where('pd_product_name', '=', $request->selProduct)->first();
        $lclTotalQTY = $lclTotalQTY->pd_qty + $request->txtQTY;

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
        $lclTotalQTY = $lclTotalQTY->pd_qty - $request->txtQTY;

        $form_data = array(
            'pd_qty' => $lclTotalQTY
        );

        productMasterModel::wherepd_product_name($request->selProduct)->update($form_data);
    }

    public function getCusDetailsFromSaleNo(Request $request) {
        $lclCusDetails = saleDataModel::where('sd_sale_no', '=', $request->txtSaleBillNo)->get();
        return encrypt(json_encode($lclCusDetails));
    }


}
