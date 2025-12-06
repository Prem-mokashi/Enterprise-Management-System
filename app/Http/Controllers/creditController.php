<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\creditPurchaseModel;
use App\auditCreditPurchaseDataModel;
use App\creditPurchaseTableModel;
use App\productMasterModel;
use App\gstMasterModel;
use App\vendorMasterModel;
use App\paymentHistoryPurchaseModel;

class creditController extends Controller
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
        // $lclLastID = creditPurchaseModel::where('sd_company_id', '=', Auth::user()->company_id)->count();
        $lclProduct = productMasterModel::where('pd_status', '=', 0)->get();
        $lclGST = gstMasterModel::where('gst_status', '=', 0)->get();
        $lclSupplier = vendorMasterModel::where('vm_status', '=', 0)->get();

        return view('credit', compact('lclProduct', 'lclGST', 'lclSupplier'))->with("sl_no", 1);

    }

     public function insert(Request $request) {

        // $lclPurchaseNo = creditPurchaseModel::where('pd_invoice_no', '=', $request->txtDCNo)->where('pd_supplier', '=', $request->selSupplier)->where('pd_company_id', '=', Auth::user()->company_id)->get();

        // if ($lclPurchaseNo->isEmpty()) {

            $lclDate = date("Y-m-d", strtotime($request->txtDate));
            $lclGrandTotalBalance = 0;
            $lclObj = new creditPurchaseModel();
            $lclObjAudit = new auditCreditPurchaseDataModel();
            $lclObjPaymentHistory = new paymentHistoryPurchaseModel();

            // normal table insertion
            $lclObj->cr_date = $lclDate;
            $lclObj->cr_supplier = $request->selSupplier;
            $lclObj->cr_gstin = $request->txtGSTIN;
            $lclObj->cr_invoice_no = $request->txtDCNo;
            $lclObj->cr_0a = $request->txt0A;
            $lclObj->cr_0b = $request->txt0B;
            $lclObj->cr_0c = $request->txt0C;
            $lclObj->cr_0d = $request->txtIGST0D;
            $lclObj->cr_0e = $request->txt0E;
            $lclObj->cr_5a = $request->txt5A;
            $lclObj->cr_5b = $request->txt5B;
            $lclObj->cr_5c = $request->txt5C;
            $lclObj->cr_5d = $request->txtIGST5D;
            $lclObj->cr_5e = $request->txt5E;
            $lclObj->cr_12a = $request->txt12A;
            $lclObj->cr_12b = $request->txt12B;
            $lclObj->cr_12c = $request->txt12C;
            $lclObj->cr_12d = $request->txtIGST12D;
            $lclObj->cr_12e = $request->txt12E;
            $lclObj->cr_18a = $request->txt18A;
            $lclObj->cr_18b = $request->txt18B;
            $lclObj->cr_18c = $request->txt18C;
            $lclObj->cr_18d = $request->txtIGST18D;
            $lclObj->cr_18e = $request->txt18E;
            $lclObj->cr_28a = $request->txt28A;
            $lclObj->cr_28b = $request->txt28B;
            $lclObj->cr_28c = $request->txt28C;
            $lclObj->cr_28d = $request->txtIGST28D;
            $lclObj->cr_28e = $request->txt28E;
            $lclObj->cr_total = $request->txtTotal;
            $lclObj->cr_cgst = $request->txtCGST;
            $lclObj->cr_sgst = $request->txtSGST;
            $lclObj->cr_igst = $request->txtIGSTTotal;
            $lclObj->cr_graTotal = $request->txtGraTot;
            $lclObj->cr_round = 0;
            $lclObj->cr_pay_amount = $request->txtPayAmount;
            // $lclObj->cr_company_id = Auth::user()->company_id;
            $lclObj->cr_user_name = Auth::user()->name;
            $lclObj->cr_user_email = Auth::user()->email;

            // update payment history

            $lclObjPaymentHistory->pp_bill_no = $request->txtDCNo;
            $lclObjPaymentHistory->pp_date = $lclDate;
            $lclObjPaymentHistory->pp_identify = 2;
            $lclObjPaymentHistory->pp_supplier_name = $request->selSupplier;
            $lclObjPaymentHistory->pp_purchase_amount = 0;
            $lclObjPaymentHistory->pp_credit_amount = $request->txtGraTot;
            $lclObjPaymentHistory->pp_credit = $request->txtPayAmount;
            $lclObjPaymentHistory->pp_debit = 0;
            $lclObjPaymentHistory->pp_total_balance = $request->txtTotalBalance;
            // $lclObjPaymentHistory->pp_company_id = Auth::user()->company_id;

            // audit table insertion
            $lclObjAudit->au_cr_date = $lclDate;
            $lclObjAudit->au_cr_supplier = $request->selSupplier;
            $lclObjAudit->au_cr_gstin = $request->txtGSTIN;
            $lclObjAudit->au_cr_invoice_no = $request->txtDCNo;
            $lclObjAudit->au_cr_0a = $request->txt0A;
            $lclObjAudit->au_cr_0b = $request->txt0B;
            $lclObjAudit->au_cr_0c = $request->txt0C;
            $lclObjAudit->au_cr_0d = $request->txtIGST0D;
            $lclObjAudit->au_cr_0e = $request->txt0E;
            $lclObjAudit->au_cr_5a = $request->txt5A;
            $lclObjAudit->au_cr_5b = $request->txt5B;
            $lclObjAudit->au_cr_5c = $request->txt5C;
            $lclObjAudit->au_cr_5d = $request->txtIGST5D;
            $lclObjAudit->au_cr_5e = $request->txt5E;
            $lclObjAudit->au_cr_12a = $request->txt12A;
            $lclObjAudit->au_cr_12b = $request->txt12B;
            $lclObjAudit->au_cr_12c = $request->txt12C;
            $lclObjAudit->au_cr_12d = $request->txtIGST12D;
            $lclObjAudit->au_cr_12e = $request->txt12E;
            $lclObjAudit->au_cr_18a = $request->txt18A;
            $lclObjAudit->au_cr_18b = $request->txt18B;
            $lclObjAudit->au_cr_18c = $request->txt18C;
            $lclObjAudit->au_cr_18d = $request->txtIGST18D;
            $lclObjAudit->au_cr_18e = $request->txt18E;
            $lclObjAudit->au_cr_28a = $request->txt28A;
            $lclObjAudit->au_cr_28b = $request->txt28B;
            $lclObjAudit->au_cr_28c = $request->txt28C;
            $lclObjAudit->au_cr_28d = $request->txtIGST28D;
            $lclObjAudit->au_cr_28e = $request->txt28E;
            $lclObjAudit->au_cr_total = $request->txtTotal;
            $lclObjAudit->au_cr_cgst = $request->txtCGST;
            $lclObjAudit->au_cr_sgst = $request->txtSGST;
            $lclObjAudit->au_cr_igst = $request->txtIGSTTotal;
            $lclObjAudit->au_cr_graTotal = $request->txtGraTot;
            $lclObjAudit->au_cr_round = 0;
            $lclObjAudit->au_cr_pay_amount = $request->txtPayAmount;
            // $lclObjAudit->au_cr_company_id = Auth::user()->company_id;
            $lclObjAudit->au_cr_user_name = Auth::user()->name;
            $lclObjAudit->au_cr_user_email = Auth::user()->email;

                //table values
                $lclProduct = explode("<>", $request->selProduct1);

                  for ($i = 0; $i < count($lclProduct); $i++) {
                        $lclObjTable = new creditPurchaseTableModel();
                        
                        $lclProduct = explode("<>", $request->selProduct1);
                        $lclHSN = explode("<>", $request->txtHSN1);
                        $lclQTY = explode("<>", $request->txtQTY1);
                        $lclSqFt = explode("<>", $request->txtSqFt1);
                        $lclRate = explode("<>", $request->txtRate1);
                        $lclCGST = explode("<>", $request->txtCGST1);
                        $lclSGST = explode("<>", $request->txtSGST1);
                        $lclIGST = explode("<>", $request->txtIGST1);
                        $lclGST = explode("<>", $request->selGST1);
                        $lclBasicAmt = explode("<>", $request->txtBasicAmt1);
                        $lclSubTotal = explode("<>", $request->txtSubTotal1);

                        $lclObjTable->ct_date = $lclDate;
                        $lclObjTable->ct_supplier = $request->selSupplier;
                        $lclObjTable->ct_gstin = $request->txtGSTIN;
                        $lclObjTable->ct_invoice_no = $request->txtDCNo;
                        $lclObjTable->ct_product_name = $lclProduct[$i];
                        $lclObjTable->ct_hsn_sac = $lclHSN[$i];
                        $lclObjTable->ct_qty = $lclQTY[$i];
                        $lclObjTable->ct_sqft_sqmt = $lclSqFt[$i];
                        $lclObjTable->ct_rate = $lclRate[$i];
                        $lclObjTable->ct_cgst = $lclCGST[$i];
                        $lclObjTable->ct_sgst = $lclSGST[$i];
                        $lclObjTable->ct_igst = $lclIGST[$i];
                        $lclObjTable->ct_gst = $lclGST[$i];
                        $lclObjTable->ct_basic_amt = $lclBasicAmt[$i];
                        $lclObjTable->ct_subtotal = $lclSubTotal[$i];

                        // $lclObjTable->ct_company_id = Auth::user()->company_id;
                        $lclObjTable->ct_user_name = Auth::user()->name;
                        $lclObjTable->ct_user_email = Auth::user()->email;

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
    public function getVendorGSTIN(Request $request) {
        $lclCusDetails = vendorMasterModel::where('vm_name', '=', $request->selSupplier)->get();

        return encrypt(json_encode($lclCusDetails));
    }

    // get payment history total balance amount
    public function getPaymentHistory(Request $request) {

        $lclPaymentHistory = paymentHistoryPurchaseModel::selectRaw('pp_total_balance')->where('pp_supplier_name', '=', $request->selSupplier)->get();

        return encrypt(json_encode($lclPaymentHistory));
    }

    public function getProductHSN(Request $request) {
        $lclProductHSN = productMasterModel::selectRaw('pd_hsn_sac')->where('pd_product_name', '=', $request->selProduct)->get();

        return encrypt(json_encode($lclProductHSN));
    }

    public function getCreditData(Request $request) {
        $lclGetSaleData = creditPurchaseModel::where('cr_supplier', '=', $request->selSupplier)->where('cr_invoice_no', '=', $request->txtSearch)->get();

        return encrypt(json_encode($lclGetSaleData));
    }

    public function getCreditTable(Request $request) {
        $lclGetSaleTable = creditPurchaseTableModel::where('ct_supplier', '=', $request->selSupplier)->where('ct_invoice_no', '=', $request->txtSearch)->get();

        return encrypt(json_encode($lclGetSaleTable));
    }

    public function getProduct(Request $request) {
        $lclGetProduct = productMasterModel::where('pd_status', '=', 0)->get();

        return encrypt(json_encode($lclGetProduct));
    }

    public function addProductQTY(Request $request) {

        $lclTotalQTY = productMasterModel::where('pd_product_name', '=', $request->selProduct)->first();
        $lclTotalQTY = $lclTotalQTY->pd_qty - $request->txtQTY;

        $form_data = array(
            'pd_qty' => $lclTotalQTY
        );

        productMasterModel::wherepd_product_name($request->selProduct)->update($form_data);
    }

    public function checkVendorExist(Request $request) {
        $lclCheckProductQTY = creditPurchaseModel::where('cr_supplier', '=', $request->selSupplier)->where('cr_invoice_no', '=', $request->txtDCNo)->count();

        if($lclCheckProductQTY > 0) {
            echo "1";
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

    public function searchPaymentHistoryUpdate(Request $request) {
        $lclPaymentHistory = paymentHistoryPurchaseModel::selectRaw('pp_total_balance')->where('pp_supplier_name', '=', $request->selSupplier)->orderBy('pp_id', 'DESC')->limit(1)->get();

        return encrypt(json_encode($lclPaymentHistory));
    }
}