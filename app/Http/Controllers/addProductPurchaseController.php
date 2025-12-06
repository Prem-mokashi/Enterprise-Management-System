<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\RegistersUsers;
use App\mainProductModel;
use App\auditmainProductModel;
use App\gstMasterModel;
use App\productMasterModel;
use App\consumeProductModel;

class addProductPurchaseController extends Controller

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

        $data1 = mainProductModel::where('mp_status', '=', 0)->get();
        $lclGST = gstMasterModel::where('gst_status', '=', 0)->get();
        $lclProduct = productMasterModel::where('pd_status', '=', 0)->get();

        $data = encrypt($data1);

        return view('add_product_purchase', compact('data', 'lclGST', 'lclProduct'))->with('sl_no', 1);

    }

    public function insert(Request $request) {

        // $lclBarcode = explode(",", $request->txtBarcode);
            
        //         for ($val = 0; $val < count($lclBarcode); $val++) {
        //             $lclBarcode1 = explode(",", $request->txtBarcode);
                    $lclBarcode2 = mainProductModel::select('mp_product_name')->where('mp_product_name', '=', $request->selProductName)->where('mp_qty', '=', 0)->first();
                        if($lclBarcode2 === null) {
                            $lclObj = new mainProductModel();
                            $lclObj->mp_barcode = $request->txtBarcode;
                            $lclObj->mp_product_name = $request->selProductName;
                            $lclObj->mp_offer_price = $request->txtOfferPrice;
                            $lclObj->mp_qty = $request->txtQTY;
                            $lclObj->mp_mrp = $request->txtMRP;
                            $lclObj->mp_gst = $request->selGST;
                            $lclObj->mp_user_name = Auth::user()->name;
                            $lclObj->mp_user_email = Auth::user()->email;
                           
                            $lclObj->save();

                        // }
                    }


        
            return response()->json('1');

        // } else {
        //     return response()->json("100");
        // }
    }

        public function consumeProduct(Request $request) {


            $lclObj = new consumeProductModel();
            $lclObj->cp_product_name  = $request->selProductName2;
            $lclObj->cp_barcode  = $request->txtBarcode2;
            $lclObj->cp_mrp  = $request->txtMRP2;
            $lclObj->cp_offer_price  = $request->txtOfferPrice2;
            $lclObj->cp_qty  = $request->txtQTY2;
            $lclObj->cp_gst  = $request->selGST2;
            $lclObj->cp_desc  = $request->txtDesc;
            // $lclObj->cp_status  = 2; //after consuming product making consume status = 2 in consume_product table
            $lclObj->cp_user_name  = Auth::user()->name;
            $lclObj->cp_user_email  = Auth::user()->email;
           
            $lclObj->save();

            $form_data = array(
            'mp_status' => 2

            );

        mainProductModel::wheremp_product_name($request->selProductName2)->update($form_data);


            return response()->json('1');
    }

    public function update(Request $request) {
       
        $form_data = array(
            'mp_product_name' => $request->selProductName1,
            'mp_barcode' => $request->txtBarcode1,
            'mp_qty' => $request->txtQTY1,
            'mp_mrp' => $request->txtMRP1,
            'mp_gst' => $request->selGST1,
            'mp_offer_price' => $request->txtOfferPrice1

        );

        mainProductModel::wheremp_id($request->id)->update($form_data);

    }

    public function updateStock(Request $request) {

        // get total qty respect to product
        $lclTotalPreviousQTY = mainProductModel::where("pd_product_name", '=', $request->selProductNameStock)->first();

        // add qty to previous qty 
        $lclTotalAddQty = $lclTotalPreviousQTY->pd_qty + $request->txtQTYStock;

        $form_data_add_qty = array(
            'pd_qty' => $lclTotalAddQty

        );

        mainProductModel::where("pd_product_name", '=', $request->selProductNameStock)->where('pd_status', '=', 0)->update($form_data_add_qty);

        $lclObjAudit = new auditmainProductModel();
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

        // $data1 = mainProductModel::wheremp_id($request->id)->first();

        // $lclObjAudit = new auditmainProductModel();
        // $lclObjAudit->au_pd_product_name = $data1->pd_product_name;
        // $lclObjAudit->au_pd_hsn_sac = $data1->pd_hsn_sac;
        // $lclObjAudit->au_pd_sqft_sqmt = $data1->pd_sqft_sqmt;
        // $lclObjAudit->au_pd_qty = $data1->pd_qty;
        // $lclObjAudit->au_pd_action = "delete";
        // // $lclObjAudit->au_pd_company_id = Auth::user()->company_id;
        // $lclObjAudit->au_pd_user_name = Auth::user()->name;
        // $lclObjAudit->au_pd_user_email = Auth::user()->email;
        // $lclObjAudit->save();

        mainProductModel::wheremp_id($request->id)->update($form_data);
        
    }

    public function getLastUpdatedProducts() {

        $data1 = mainProductModel::whereDate('updated_at', '<=', date('Y-m-d', strtotime('-15 days')))->where('pd_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('last_update_product', compact('data'))->with('sl_no', 1);
    }

    public function getProductDetails(Request $request) {
        $getProductDetails = productMasterModel::where('pd_product_name', '=', $request->selProductName)->get();
        return encrypt(json_encode($getProductDetails));
    }

    public function productConsume() {

        $data1 = consumeProductModel::get();
        $data = encrypt($data1);

        return view('product_consume_history', compact('data'))->with('sl_no', 1);;

    }

}