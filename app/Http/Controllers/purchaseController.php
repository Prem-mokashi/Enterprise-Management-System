<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\purchaseDataModel;
use App\auditPurchaseDataModel;
use App\purchaseTableModel;
use App\productMasterModel;
use App\gstMasterModel;
use App\vendorMasterModel;
use App\paymentHistoryPurchaseModel;
use App\creditPurchaseModel;

class purchaseController extends Controller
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
        // $lclLastID = purchaseDataModel::where('sd_company_id', '=', Auth::user()->company_id)->count();
        $lclProduct = productMasterModel::where('pd_status', '=', 0)->get();
        $lclGST = gstMasterModel::where('gst_status', '=', 0)->get();
        $lclSupplier = vendorMasterModel::where('vm_status', '=', 0)->get();

        return view('purchase', compact('lclProduct', 'lclGST', 'lclSupplier'))->with("sl_no", 1);

    }

     public function insert(Request $request) {

        $lclPurchaseNo = purchaseDataModel::where('pd_invoice_no', '=', $request->txtDCNo)->where('pd_supplier', '=', $request->selSupplier)->get();

        if ($lclPurchaseNo->isEmpty()) {

            $lclDate = date("Y-m-d", strtotime($request->txtDate));
            $lclGrandTotalBalance = 0;
            $lclObj = new purchaseDataModel();
            $lclObjAudit = new auditPurchaseDataModel();
            $lclObjPaymentHistory = new paymentHistoryPurchaseModel();

            // normal table insertion
            $lclObj->pd_date = $lclDate;
            $lclObj->pd_supplier = $request->selSupplier;
            $lclObj->pd_gstin = $request->txtGSTIN;
            $lclObj->pd_invoice_no = $request->txtDCNo;
            $lclObj->pd_0a = $request->txt0A;
            $lclObj->pd_0b = $request->txt0B;
            $lclObj->pd_0c = $request->txt0C;
            $lclObj->pd_0d = $request->txtIGST0D;
            $lclObj->pd_0e = $request->txt0E;
            $lclObj->pd_5a = $request->txt5A;
            $lclObj->pd_5b = $request->txt5B;
            $lclObj->pd_5c = $request->txt5C;
            $lclObj->pd_5d = $request->txtIGST5D;
            $lclObj->pd_5e = $request->txt5E;
            $lclObj->pd_12a = $request->txt12A;
            $lclObj->pd_12b = $request->txt12B;
            $lclObj->pd_12c = $request->txt12C;
            $lclObj->pd_12d = $request->txtIGST12D;
            $lclObj->pd_12e = $request->txt12E;
            $lclObj->pd_18a = $request->txt18A;
            $lclObj->pd_18b = $request->txt18B;
            $lclObj->pd_18c = $request->txt18C;
            $lclObj->pd_18d = $request->txtIGST18D;
            $lclObj->pd_18e = $request->txt18E;
            $lclObj->pd_28a = $request->txt28A;
            $lclObj->pd_28b = $request->txt28B;
            $lclObj->pd_28c = $request->txt28C;
            $lclObj->pd_28d = $request->txtIGST28D;
            $lclObj->pd_28e = $request->txt28E;
            $lclObj->pd_total = $request->txtTotal;
            $lclObj->pd_cgst = $request->txtCGST;
            $lclObj->pd_sgst = $request->txtSGST;
            $lclObj->pd_igst = $request->txtIGSTTotal;
            $lclObj->pd_grand_total = $request->txtGraTot;
            $lclObj->pd_round = 0;
            $lclObj->pd_pay_amount = $request->txtPayAmount;
            // $lclObj->pd_company_id = Auth::user()->company_id;
            $lclObj->pd_user_name = Auth::user()->name;
            $lclObj->pd_user_email = Auth::user()->email;

            // update payment history

            $lclPaymentPurchaseHistoryDebit = paymentHistoryPurchaseModel::selectRaw('pp_debit')->where('pp_supplier_name', '=', $request->selSupplier)->orderBy('pp_id', 'DESC')->limit(1)->first();
            if($lclPaymentPurchaseHistoryDebit->pp_debit > 0) {
                $lclGrandTotalBalance = $request->txtTotalBalance - $lclPaymentPurchaseHistoryDebit->pp_debit;
            } else {
                $lclGrandTotalBalance = $request->txtTotalBalance;
            }

            $lclObjPaymentHistory->pp_bill_no = $request->txtDCNo;
            $lclObjPaymentHistory->pp_date = $lclDate;
            $lclObjPaymentHistory->pp_identify = 1;
            $lclObjPaymentHistory->pp_supplier_name = $request->selSupplier;
            $lclObjPaymentHistory->pp_purchase_amount = $request->txtTotal;
            $lclObjPaymentHistory->pp_credit = $request->txtPaidAmount;
            $lclObjPaymentHistory->pp_debit = 0;
            $lclObjPaymentHistory->pp_total_balance = $lclGrandTotalBalance;
            // $lclObjPaymentHistory->pp_company_id = Auth::user()->company_id;

            // audit table insertion
            $lclObjAudit->au_pd_date = $lclDate;
            $lclObjAudit->au_pd_supplier = $request->selSupplier;
            $lclObjAudit->au_pd_gstin = $request->txtGSTIN;
            $lclObjAudit->au_pd_invoice_no = $request->txtDCNo;
            $lclObjAudit->au_pd_0a = $request->txt0A;
            $lclObjAudit->au_pd_0b = $request->txt0B;
            $lclObjAudit->au_pd_0c = $request->txt0C;
            $lclObjAudit->au_pd_0d = $request->txtIGST0D;
            $lclObjAudit->au_pd_0e = $request->txt0E;
            $lclObjAudit->au_pd_5a = $request->txt5A;
            $lclObjAudit->au_pd_5b = $request->txt5B;
            $lclObjAudit->au_pd_5c = $request->txt5C;
            $lclObjAudit->au_pd_5d = $request->txtIGST5D;
            $lclObjAudit->au_pd_5e = $request->txt5E;
            $lclObjAudit->au_pd_12a = $request->txt12A;
            $lclObjAudit->au_pd_12b = $request->txt12B;
            $lclObjAudit->au_pd_12c = $request->txt12C;
            $lclObjAudit->au_pd_12d = $request->txtIGST12D;
            $lclObjAudit->au_pd_12e = $request->txt12E;
            $lclObjAudit->au_pd_18a = $request->txt18A;
            $lclObjAudit->au_pd_18b = $request->txt18B;
            $lclObjAudit->au_pd_18c = $request->txt18C;
            $lclObjAudit->au_pd_18d = $request->txtIGST18D;
            $lclObjAudit->au_pd_18e = $request->txt18E;
            $lclObjAudit->au_pd_28a = $request->txt28A;
            $lclObjAudit->au_pd_28b = $request->txt28B;
            $lclObjAudit->au_pd_28c = $request->txt28C;
            $lclObjAudit->au_pd_28d = $request->txtIGST28D;
            $lclObjAudit->au_pd_28e = $request->txt28E;
            $lclObjAudit->au_pd_total = $request->txtTotal;
            $lclObjAudit->au_pd_cgst = $request->txtCGST;
            $lclObjAudit->au_pd_sgst = $request->txtSGST;
            $lclObjAudit->au_pd_igst = $request->txtIGSTTotal;
            $lclObjAudit->au_pd_grand_total = $request->txtGraTot;
            $lclObjAudit->au_pd_round = 0;
            $lclObjAudit->au_pd_pay_amount = $request->txtPayAmount;
            // $lclObjAudit->au_pd_company_id = Auth::user()->company_id;
            $lclObjAudit->au_pd_user_name = Auth::user()->name;
            $lclObjAudit->au_pd_user_email = Auth::user()->email;

                //table values
                $lclProduct = explode("<>", $request->selProduct1);

                  for ($i = 0; $i < count($lclProduct); $i++) {
                        $lclObjTable = new purchaseTableModel();
                        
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

                        $lclObjTable->pt_date = $lclDate;
                        $lclObjTable->pt_supplier = $request->selSupplier;
                        $lclObjTable->pt_gstin = $request->txtGSTIN;
                        $lclObjTable->pt_invoice_no = $request->txtDCNo;
                        $lclObjTable->pt_product_name = $lclProduct[$i];
                        $lclObjTable->pt_hsn_sac = $lclHSN[$i];
                        $lclObjTable->pt_qty = $lclQTY[$i];
                        $lclObjTable->pt_sqft_sqmt = $lclSqFt[$i];
                        $lclObjTable->pt_rate = $lclRate[$i];
                        $lclObjTable->pt_cgst = $lclCGST[$i];
                        $lclObjTable->pt_sgst = $lclSGST[$i];
                        $lclObjTable->pt_igst = $lclIGST[$i];
                        $lclObjTable->pt_gst = $lclGST[$i];
                        $lclObjTable->pt_basic_amt = $lclBasicAmt[$i];
                        $lclObjTable->pt_subtotal = $lclSubTotal[$i];

                        // $lclObjTable->pt_company_id = Auth::user()->company_id;
                        $lclObjTable->pt_user_name = Auth::user()->name;
                        $lclObjTable->pt_user_email = Auth::user()->email;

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

        // $lclPosition = strpos($request->txtDate,"-");
        //     if($lclPosition == 2) {
                $lclDate = date("Y-m-d", strtotime($request->txtDate));
            // } else {
            //     $lclDate = $request->txtDate;
            // }

        $form_data = array(
            'pd_date' => $lclDate,
            'pd_supplier' => $request->selSupplier,
            'pd_gstin' => $request->txtGSTIN,
            'pd_invoice_no' => $request->txtDCNo,
            'pd_0a' => $request->txt0A,
            'pd_0b' => $request->txt0B,
            'pd_0c' => $request->txt0C,
            'pd_0d' => $request->txtIGST0D,
            'pd_0e' => $request->txt0E,
            'pd_5a' => $request->txt5A,
            'pd_5b' => $request->txt5B,
            'pd_5c' => $request->txt5C,
            'pd_5d' => $request->txtIGST5D,
            'pd_5e' => $request->txt5E,
            'pd_12a' => $request->txt12A,
            'pd_12b' => $request->txt12B,
            'pd_12c' => $request->txt12C,
            'pd_12d' => $request->txtIGST12D,
            'pd_12e' => $request->txt12E,
            'pd_18a' => $request->txt18A,
            'pd_18b' => $request->txt18B,
            'pd_18c' => $request->txt18C,
            'pd_18d' => $request->txtIGST18D,
            'pd_18e' => $request->txt18E,
            'pd_28a' => $request->txt28A,
            'pd_28b' => $request->txt28B,
            'pd_28c' => $request->txt28C,
            'pd_28d' => $request->txtIGST28D,
            'pd_28e' => $request->txt28E,
            'pd_total' => $request->txtTotal,
            'pd_cgst' => $request->txtCGST,
            'pd_sgst' => $request->txtSGST,
            'pd_igst' => $request->txtIGSTTotal,
            'pd_grand_total' => $request->txtGraTot,
            'pd_round' => 0,
            'pd_pay_amount' => $request->txtPayAmount
            
        );

        // update payment history

        if($request->txtSearch == "") {

            $lclPaymentHistoryTotalBalance = paymentHistoryPurchaseModel::selectRaw('pp_credit')->where('pp_supplier_name', '=', $request->selSupplier)->orderBy('pp_id', 'DESC')->limit(1)->count();


            if($lclPaymentHistoryTotalBalance > 0) {
                $lclPaymentHistoryTotalBalance = paymentHistoryPurchaseModel::selectRaw('pp_credit')->where('pp_supplier_name', '=', $request->selSupplier)->orderBy('pp_id', 'DESC')->limit(1)->first();

                $lclTotalGrandTotal = $request->txtTotalBalance - $lclPaymentHistoryTotalBalance->pp_credit;
            } else {
                $lclTotalGrandTotal = $request->txtTotalBalance;
            }

            if($lclTotalGrandTotal > 0) {

                $lclObjPaymentHistory = new paymentHistoryPurchaseModel();

                $lclObjPaymentHistory->pp_bill_no = $request->txtDCNo;
                $lclObjPaymentHistory->pp_date = $lclDate;
                $lclObjPaymentHistory->pp_identify = 1;
                $lclObjPaymentHistory->pp_supplier_name = $request->selSupplier;
                $lclObjPaymentHistory->pp_purchase_amount = $request->txtGraTot;
                $lclObjPaymentHistory->pp_credit = 0.00;
                $lclObjPaymentHistory->pp_debit = $request->txtPayAmount;
                $lclObjPaymentHistory->pp_total_balance = $lclTotalGrandTotal;
                // $lclObjPaymentHistory->pp_company_id = Auth::user()->company_id;

                $lclObjPaymentHistory->save();
            } else {

                $lclObjPaymentHistory = new paymentHistoryPurchaseModel();

                $lclTotalGrandTotal1 = ltrim($lclTotalGrandTotal, "-");

                $lclObjPaymentHistory->pp_bill_no = $request->txtDCNo;
                $lclObjPaymentHistory->pp_date = $lclDate;
                $lclObjPaymentHistory->pp_identify = 1;
                $lclObjPaymentHistory->pp_supplier_name = $request->selSupplier;
                $lclObjPaymentHistory->pp_purchase_amount = $request->txtGraTot;
                $lclObjPaymentHistory->pp_credit = $lclTotalGrandTotal1;
                $lclObjPaymentHistory->pp_debit = $request->txtPayAmount;
                $lclObjPaymentHistory->pp_total_balance = 0.00;
                // $lclObjPaymentHistory->pp_company_id = Auth::user()->company_id;

                $lclObjPaymentHistory->save();

            }

        } else {

            // $lclPaymentHistoryTotalBalance = paymentHistoryPurchaseModel::selectRaw('SUM(ci_graTotal) AS sumGrandTotal')->where('pp_supplier_name', '=', $request->selSupplier)->orderBy('pp_id', 'DESC')->limit(1)->first();

            $graTotal2 = $request->txtGraTot - $request->txtGraTot1;
            $lclGrandTotalBalance = (($graTotal2 + $request->txtPreviousBalance));

            $lclObjPaymentHistory = new paymentHistoryPurchaseModel();

            $lclObjPaymentHistory->pp_bill_no = $request->txtDCNo;
            $lclObjPaymentHistory->pp_date = $lclDate;
            $lclObjPaymentHistory->pp_identify = 6;
            $lclObjPaymentHistory->pp_supplier_name = $request->selSupplier;
            $lclObjPaymentHistory->pp_purchase_amount = $request->txtGraTot;
            $lclObjPaymentHistory->pp_credit = 0;
            $lclObjPaymentHistory->pp_debit = 0;
            $lclObjPaymentHistory->pp_total_balance = $lclGrandTotalBalance;
            // $lclObjPaymentHistory->pp_company_id = Auth::user()->company_id;

            $lclObjPaymentHistory->save();

        }

        

            $lclObjAudit = new auditPurchaseDataModel();
            // audit table insertion
            $lclObjAudit->au_pd_date = $lclDate;
            $lclObjAudit->au_pd_supplier = $request->selSupplier;
            $lclObjAudit->au_pd_gstin = $request->txtGSTIN;
            $lclObjAudit->au_pd_invoice_no = $request->txtDCNo;
            $lclObjAudit->au_pd_0a = $request->txt0A;
            $lclObjAudit->au_pd_0b = $request->txt0B;
            $lclObjAudit->au_pd_0c = $request->txt0C;
            $lclObjAudit->au_pd_0d = $request->txtIGST0D;
            $lclObjAudit->au_pd_0e = $request->txt0E;
            $lclObjAudit->au_pd_5a = $request->txt5A;
            $lclObjAudit->au_pd_5b = $request->txt5B;
            $lclObjAudit->au_pd_5c = $request->txt5C;
            $lclObjAudit->au_pd_5d = $request->txtIGST5D;
            $lclObjAudit->au_pd_5e = $request->txt5E;
            $lclObjAudit->au_pd_12a = $request->txt12A;
            $lclObjAudit->au_pd_12b = $request->txt12B;
            $lclObjAudit->au_pd_12c = $request->txt12C;
            $lclObjAudit->au_pd_12d = $request->txtIGST12D;
            $lclObjAudit->au_pd_12e = $request->txt12E;
            $lclObjAudit->au_pd_18a = $request->txt18A;
            $lclObjAudit->au_pd_18b = $request->txt18B;
            $lclObjAudit->au_pd_18c = $request->txt18C;
            $lclObjAudit->au_pd_18d = $request->txtIGST18D;
            $lclObjAudit->au_pd_18e = $request->txt18E;
            $lclObjAudit->au_pd_28a = $request->txt28A;
            $lclObjAudit->au_pd_28b = $request->txt28B;
            $lclObjAudit->au_pd_28c = $request->txt28C;
            $lclObjAudit->au_pd_28d = $request->txtIGST28D;
            $lclObjAudit->au_pd_28e = $request->txt28E;
            $lclObjAudit->au_pd_total = $request->txtTotal;
            $lclObjAudit->au_pd_cgst = $request->txtCGST;
            $lclObjAudit->au_pd_sgst = $request->txtSGST;
            $lclObjAudit->au_pd_igst = $request->txtIGSTTotal;
            $lclObjAudit->au_pd_grand_total = $request->txtGraTot;
            $lclObjAudit->au_pd_round = 0;
            $lclObjAudit->au_pd_pay_amount = $request->txtPayAmount;
            // $lclObjAudit->au_pd_company_id = Auth::user()->company_id;
            $lclObjAudit->au_pd_user_name = Auth::user()->name;
            $lclObjAudit->au_pd_user_email = Auth::user()->email;

        purchaseDataModel::wherepd_invoice_no($request->txtDCNo)->update($form_data);

        purchaseTableModel::where('pt_invoice_no', '=', $request->txtDCNo)->delete();
          //table values
                $lclProduct = explode("<>", $request->selProduct1);

                  for ($i = 0; $i < count($lclProduct); $i++) {
                        $lclObjTable = new purchaseTableModel();
                        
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

                        $lclObjTable->pt_date = $lclDate;
                        $lclObjTable->pt_supplier = $request->selSupplier;
                        $lclObjTable->pt_gstin = $request->txtGSTIN;
                        $lclObjTable->pt_invoice_no = $request->txtDCNo;
                        $lclObjTable->pt_product_name = $lclProduct[$i];
                        $lclObjTable->pt_hsn_sac = $lclHSN[$i];
                        $lclObjTable->pt_qty = $lclQTY[$i];
                        $lclObjTable->pt_sqft_sqmt = $lclSqFt[$i];
                        $lclObjTable->pt_rate = $lclRate[$i];
                        $lclObjTable->pt_cgst = $lclCGST[$i];
                        $lclObjTable->pt_sgst = $lclSGST[$i];
                        $lclObjTable->pt_igst = $lclIGST[$i];
                        $lclObjTable->pt_gst = $lclGST[$i];
                        $lclObjTable->pt_basic_amt = $lclBasicAmt[$i];
                        $lclObjTable->pt_subtotal = $lclSubTotal[$i];

                        // $lclObjTable->pt_company_id = Auth::user()->company_id;
                        $lclObjTable->pt_user_name = Auth::user()->name;
                        $lclObjTable->pt_user_email = Auth::user()->email;

                        $lclObjTable->save();

                   }

            $lclObjAudit->save();
            
         
            return response()->json('Bill Updated Successfully');

        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'pd_status' => 1

        );

        purchaseDataModel::wherepd_invoice_no($request->id)->update($form_data);

        $form_data = array(
            'pt_status' => 1

        );

        purchaseTableModel::wherept_invoice_no($request->id)->update($form_data);
        // echo $request->id;
        $data1 = purchaseDataModel::where('pd_invoice_no', '=', $request->id)->where('pd_status', '=', 1)->first();
        $lclObjAudit = new auditPurchaseDataModel();
         // audit table insertion
        $lclObjAudit->au_pd_date = $data1->pd_date;
        $lclObjAudit->au_pd_supplier = $data1->pd_supplier;
        $lclObjAudit->au_pd_gstin = $data1->pd_gstin;
        $lclObjAudit->au_pd_invoice_no = $data1->pd_invoice_no;
        $lclObjAudit->au_pd_0a = $data1->pd_0a;
        $lclObjAudit->au_pd_0b = $data1->pd_0b;
        $lclObjAudit->au_pd_0c = $data1->pd_0c;
        $lclObjAudit->au_pd_0d = $data1->pd_0d;
        $lclObjAudit->au_pd_0e = $data1->pd_0e;
        $lclObjAudit->au_pd_5a = $data1->pd_5a;
        $lclObjAudit->au_pd_5b = $data1->pd_5b;
        $lclObjAudit->au_pd_5c = $data1->pd_5c;
        $lclObjAudit->au_pd_5d = $data1->pd_5d;
        $lclObjAudit->au_pd_5e = $data1->pd_5e;
        $lclObjAudit->au_pd_12a = $data1->pd_12a;
        $lclObjAudit->au_pd_12b = $data1->pd_12b;
        $lclObjAudit->au_pd_12c = $data1->pd_12c;
        $lclObjAudit->au_pd_12d = $data1->pd_12d;
        $lclObjAudit->au_pd_12e = $data1->pd_12e;
        $lclObjAudit->au_pd_18a = $data1->pd_18a;
        $lclObjAudit->au_pd_18b = $data1->pd_18b;
        $lclObjAudit->au_pd_18c = $data1->pd_18c;
        $lclObjAudit->au_pd_18d = $data1->pd_18d;
        $lclObjAudit->au_pd_18e = $data1->pd_18e;
        $lclObjAudit->au_pd_28a = $data1->pd_28a;
        $lclObjAudit->au_pd_28b = $data1->pd_28b;
        $lclObjAudit->au_pd_28c = $data1->pd_28c;
        $lclObjAudit->au_pd_28d = $data1->pd_28d;
        $lclObjAudit->au_pd_28e = $data1->pd_28e;
        $lclObjAudit->au_pd_total = $data1->pd_total;
        $lclObjAudit->au_pd_cgst = $data1->pd_cgst;
        $lclObjAudit->au_pd_sgst = $data1->pd_sgst;
        $lclObjAudit->au_pd_igst = $data1->pd_igst;
        $lclObjAudit->au_pd_grand_total = $data1->pd_grand_total;
        $lclObjAudit->au_pd_round = 0;
        $lclObjAudit->au_pd_pay_amount = $data1->pd_pay_amount;
        // $lclObjAudit->au_pd_company_id = Auth::user()->company_id;
        $lclObjAudit->au_pd_user_name = Auth::user()->name;
        $lclObjAudit->au_pd_user_email = Auth::user()->email;

        $lclObjAudit->save();

        $lclPaymentHistory = paymentHistoryPurchaseModel::where('pp_supplier_name', '=', $request->selSupplier)->orderBy('pp_id', 'DESC')->first();
        $lclPaymentLastID = $lclPaymentHistory->pp_id;
        $lclUpdatedAmt = $lclPaymentHistory->pp_total_balance - $request->txtGraTot;

        $form_data = array(
            'pp_total_balance' => $lclUpdatedAmt

        );

        paymentHistoryPurchaseModel::wherepp_id($lclPaymentLastID)->update($form_data);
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

                        productMasterModel::wherepd_product_name($lclProduct[$i])->where('pd_company_id', '=', Auth::user()->company_id)->update($form_data);
                        
                    }


        
        return response()->json('1');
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

    public function getPurchaseData(Request $request) {
        $lclGetSaleData = purchaseDataModel::where('pd_supplier', '=', $request->selSupplier)->where('pd_invoice_no', '=', $request->txtSearch)->get();

        return encrypt(json_encode($lclGetSaleData));
    }

    public function getPurchaseTable(Request $request) {
        $lclGetSaleTable = purchaseTableModel::where('pt_supplier', '=', $request->selSupplier)->where('pt_invoice_no', '=', $request->txtSearch)->get();

        return encrypt(json_encode($lclGetSaleTable));
    }

    public function getProduct(Request $request) {
        $lclGetProduct = productMasterModel::where('pd_status', '=', 0)->get();

        return encrypt(json_encode($lclGetProduct));
    }

    public function addProductQTY(Request $request) {

        $lclTotalQTY = productMasterModel::where('pd_product_name', '=', $request->selProduct)->first();
        $lclTotalQTY = $lclTotalQTY->pd_qty + $request->txtQTY;

        $form_data = array(
            'pd_qty' => $lclTotalQTY
        );

        productMasterModel::wherepd_product_name($request->selProduct)->update($form_data);
    }

    public function checkVendorExist(Request $request) {
        $lclCheckProductQTY = purchaseDataModel::where('pd_supplier', '=', $request->selSupplier)->where('pd_invoice_no', '=', $request->txtDCNo)->count();

        if($lclCheckProductQTY > 0) {
            echo "1";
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

    public function searchPaymentHistoryUpdate(Request $request) {
        $lclPaymentHistory = paymentHistoryPurchaseModel::selectRaw('pp_total_balance')->where('pp_supplier_name', '=', $request->selSupplier)->orderBy('pp_id', 'DESC')->limit(1)->get();

        return encrypt(json_encode($lclPaymentHistory));
    }
}