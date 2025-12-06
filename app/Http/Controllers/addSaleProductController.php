<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\RegistersUsers;
use App\saleProductTableModel;
use App\mainProductModel;
use App\consumeProductModel;
use App\gstMasterModel;

class addSaleProductController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */
    public function __construct() {

        $this->middleware("auth");

    }

    public function index(Request $request) {

        $data1 = saleProductTableModel::where('spt_status', '=', 0)->get();
        $lclGST = gstMasterModel::where('gst_status', '=', 0)->get();
        $lclProduct = consumeProductModel::where('cp_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('add_sale_product', compact('data', 'lclGST', 'lclProduct'))->with('sl_no', 1);

    }

    public function insert(Request $request) {

        //table values
                $lclProduct = explode("<>", $request->selProduct1);

                  for ($i = 0; $i < count($lclProduct); $i++) {
                        $lclObj = new saleProductTableModel();
                        
                        $lclProduct = explode("<>", $request->selProduct1);
                        $lclBarcode = explode("<>", $request->txtBarcode1);
                        $lclQTY = explode("<>", $request->txtQTY1);
                        $lclOfferPrice = explode("<>", $request->txtOfferPrice1);
                        $lclMRP = explode("<>", $request->txtMRP1);
                        $lclGST = explode("<>", $request->selGST1);
                        $lclAmount = explode("<>", $request->txtAmount1);

                        $lclObj->spt_product_name = $lclProduct[$i];
                        $lclObj->spt_barcode = $lclBarcode[$i];
                        $lclObj->spt_gst = $lclGST[$i];
                        $lclObj->spt_mrp = $lclMRP[$i];
                        $lclObj->spt_offer_price = $lclOfferPrice[$i];
                        $lclObj->spt_qty = $lclQTY[$i];
                        $lclObj->spt_amount = $lclAmount[$i];
                        $lclObj->spt_sub_total = $request->txtSubTotal;
                        $lclObj->spt_cgst = $request->txtCGST;
                        $lclObj->spt_sgst = $request->txtSGST;
                        $lclObj->spt_grand_total = $request->txtTotal;
                        $lclObj->spt_save_amount = $request->txtSaveAmount;
                        $lclObj->spt_user_name = Auth::user()->name;
                        $lclObj->spt_user_email = Auth::user()->email;

                        $lclCheckProduct = consumeProductModel::where('cp_product_name', '=', $lclProduct[$i])->first();
                        $lclTotalQTY = $lclCheckProduct->cp_qty - $lclQTY[$i];
                        
                        $form_data = array(
                            'cp_qty' => $lclTotalQTY 
                        );

                        consumeProductModel::where('cp_product_name', '=', $lclProduct[$i])->where('cp_status', '=', 0)->update($form_data);

                        $lclObj->save();

                   }
           
            return response()->json('Bill Generated Successfully');
            // return response()->json('1');
        
    }

    public function update(Request $request) {
       
        $form_data = array(
            'mp_product_name' => $request->selProductName1,
            'mp_barcode' => $request->txtBarcode1,
            'mp_qty' => $request->txtQuantity1,
            'mp_rate' => $request->txtRate1,
            'mp_gst' => $request->selGST1,
            'mp_total_qty' => $request->txtSubQty1

        );

        saleProductTableModel::wheremp_id($request->id)->update($form_data);

    }

    public function updateStock(Request $request) {

        // get total qty respect to product
        $lclTotalPreviousQTY = saleProductTableModel::where("pd_product_name", '=', $request->selProductNameStock)->first();

        // add qty to previous qty 
        $lclTotalAddQty = $lclTotalPreviousQTY->pd_qty + $request->txtQTYStock;

        $form_data_add_qty = array(
            'pd_qty' => $lclTotalAddQty

        );

        saleProductTableModel::where("pd_product_name", '=', $request->selProductNameStock)->where('pd_status', '=', 0)->update($form_data_add_qty);

        $lclObjAudit = new auditsaleProductTableModel();
        $lclObjAudit->au_pd_product_name = $request->selProductNameStock;
        $lclObjAudit->au_pd_qty = $lclTotalAddQty;
        $lclObjAudit->au_pd_action = "update qty";
        // $lclObjAudit->au_pd_company_id = Auth::user()->company_id;
        $lclObjAudit->au_pd_user_name = Auth::user()->name;
        $lclObjAudit->au_pd_user_email = Auth::user()->email;
        $lclObjAudit->save();
        
        if ($request->ajax()) {
            return response()->json('1');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'mp_status' => 1

        );

        // $data1 = saleProductTableModel::wheremp_id($request->id)->first();

        // $lclObjAudit = new auditsaleProductTableModel();
        // $lclObjAudit->au_pd_product_name = $data1->pd_product_name;
        // $lclObjAudit->au_pd_hsn_sac = $data1->pd_hsn_sac;
        // $lclObjAudit->au_pd_sqft_sqmt = $data1->pd_sqft_sqmt;
        // $lclObjAudit->au_pd_qty = $data1->pd_qty;
        // $lclObjAudit->au_pd_action = "delete";
        // // $lclObjAudit->au_pd_company_id = Auth::user()->company_id;
        // $lclObjAudit->au_pd_user_name = Auth::user()->name;
        // $lclObjAudit->au_pd_user_email = Auth::user()->email;
        // $lclObjAudit->save();

        saleProductTableModel::wheremp_id($request->id)->update($form_data);
        
    }

    public function getLastUpdatedProducts() {

        $data1 = saleProductTableModel::whereDate('updated_at', '<=', date('Y-m-d', strtotime('-15 days')))->where('pd_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('last_update_product', compact('data'))->with('sl_no', 1);
    }

     public function getProductDetails(Request $request) {
        $getProductDetails = consumeProductModel::where('cp_product_name', '=', $request->selProductName)->get();
        return encrypt(json_encode($getProductDetails));
    }

    public function saleProductroductHistory() {

        $data1 = saleProductTableModel::get();
        $data = encrypt($data1);

        return view('sale_product_history', compact('data'))->with('sl_no', 1);;

    }
}