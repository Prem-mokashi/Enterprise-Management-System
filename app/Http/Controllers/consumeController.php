<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\consumeDataModel;
use App\auditSaleDataModel;
use App\saleTableModel;
use App\productMasterModel;
use App\gstMasterModel;
use App\customerMasterModel;
use App\paymentHistoryModel;
use App\debitSaleModel;

class consumeController extends Controller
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
        $lclLastID = consumeDataModel::count();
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

        return view('consume_products', compact('lclProduct', 'lclGST', 'lclCustomer', 'lclLastID'))->with("sl_no", 1);

    }

     public function insert(Request $request) {

                //table values
                $lclProduct = explode("<>", $request->selProduct1);
                $lclSaleDate = date("Y-m-d", strtotime($request->txtDate));

                  for ($i = 0; $i < count($lclProduct); $i++) {
                        $lclObjTable = new consumeDataModel();
                        
                        $lclProduct = explode("<>", $request->selProduct1);
                        $lclQTY = explode("<>", $request->txtQTY1);

                        $lclObjTable->ct_date = $lclSaleDate;
                        $lclObjTable->ct_particulars = $lclProduct[$i];
                        $lclObjTable->ct_qty = $lclQTY[$i];
                        $lclObjTable->ct_user_name = Auth::user()->name;
                        $lclObjTable->ct_user_email = Auth::user()->email;

                        $lclObjTable->save();

                   }

            return response()->json('Products Consumed, Thank You!!!');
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
        $lclGetSaleData = consumeDataModel::where('sd_sale_no', '=', $request->txtSearch)->where('sd_status', '=', 0)->get();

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
