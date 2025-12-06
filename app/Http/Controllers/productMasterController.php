<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\RegistersUsers;
use App\productMasterModel;
use App\gstMasterModel;
use App\auditProductMasterModel;

class productMasterController extends Controller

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

        $data1 = productMasterModel::where('pd_status', '=', 0)->get();
        $lclProduct = productMasterModel::where('pd_status', '=', 0)->get();
        $lclGST = gstMasterModel::where('gst_status', '=', 0)->get();

        $data = encrypt($data1);

        return view('product_master', compact('data', 'lclProduct', 'lclGST'))->with('sl_no', 1);

    }

    public function insert(Request $request) {

        $data = productMasterModel::where('pd_product_name', '=', $request->selProductName)->first();

        if ($data === null) {

            $lclObj = new productMasterModel();
            $lclObjAudit = new auditProductMasterModel();

            $lclObj->pd_product_name = $request->selProductName;
            $lclObj->pd_hsn_sac = $request->txtHSN;
            $lclObj->pd_sqft_sqmt = $request->txtSqFt;
            $lclObj->pd_gst = $request->selGST;
            // $lclObj->pd_company_id = Auth::user()->company_id;
            $lclObj->pd_user_name = Auth::user()->name;
            $lclObj->pd_user_email = Auth::user()->email;
            $lclObj->save();

            $lclObjAudit->au_pd_product_name = $request->selProductName;
            $lclObjAudit->au_pd_hsn_sac = $request->txtHSN;
            $lclObjAudit->au_pd_sqft_sqmt = $request->txtSqFt;
            $lclObjAudit->au_pd_gst = $request->selGST;
            $lclObjAudit->au_pd_action = "insert";
            // $lclObjAudit->au_pd_company_id = Auth::user()->company_id;
            $lclObjAudit->au_pd_user_name = Auth::user()->name;
            $lclObjAudit->au_pd_user_email = Auth::user()->email;
            $lclObjAudit->save();
            return response()->json('1');

        } else {
            return response()->json("100");
        }
    }

    public function update(Request $request) {
        // make sure field should have integer, otherwise convert
        $lclAddQTY = $request->txtAddQTY1 == "" ? 0 : $request->txtAddQTY1;
        $lclRemoveQTY = $request->txtRemoveQTY1 == "" ? 0 : $request->txtRemoveQTY1;
        // echo $request->id;
        // get total qty respect to product
        $lclTotalPreviousQTY = productMasterModel::where("pd_product_name", '=', $request->selProductName1)->first();

        if($request->txtRemoveQTY1 != "") {

            if($lclRemoveQTY > $lclTotalPreviousQTY->pd_qty) {

                return response()->json('20');
            } else {
                // remove qty to previous qty
                $lclTotalRemoveQty = $lclTotalPreviousQTY->pd_qty - $lclRemoveQTY;

                $form_data_remove_qty = array(
                    'pd_product_name' => $request->selProductName1,
                    'pd_hsn_sac' => $request->txtHSN1,
                    'pd_sqft_sqmt' => $request->txtSqFt1,
                    'pd_gst' => $request->selGST1,
                    'pd_qty' => $lclTotalRemoveQty

                );

                productMasterModel::wherepd_id($request->id)->update($form_data_remove_qty);

                $lclObjAudit = new auditProductMasterModel();
                $lclObjAudit->au_pd_product_name = $request->selProductName1;
                $lclObjAudit->au_pd_hsn_sac = $request->txtHSN1;
                $lclObjAudit->au_pd_sqft_sqmt = $request->txtSqFt1;
                $lclObjAudit->au_pd_gst = $request->selGST1;
                $lclObjAudit->au_pd_qty = $lclTotalRemoveQty;
                $lclObjAudit->au_pd_action = "removing qty";
                // $lclObjAudit->au_pd_company_id = Auth::user()->company_id;
                $lclObjAudit->au_pd_user_name = Auth::user()->name;
                $lclObjAudit->au_pd_user_email = Auth::user()->email;
                $lclObjAudit->save();
            }

        }

        if($request->txtAddQTY1 != "") {

            // add qty to previous qty 
            $lclTotalAddQty = $lclTotalPreviousQTY->pd_qty + $lclAddQTY;
            $form_data_add_qty = array(
                'pd_product_name' => $request->selProductName1,
                'pd_hsn_sac' => $request->txtHSN1,
                'pd_sqft_sqmt' => $request->txtSqFt1,
                'pd_gst' => $request->selGST1,
                'pd_qty' => $lclTotalAddQty
            );
            productMasterModel::wherepd_id($request->id)->update($form_data_add_qty);

            $lclObjAudit = new auditProductMasterModel();
            $lclObjAudit->au_pd_product_name = $request->selProductName1;
            $lclObjAudit->au_pd_hsn_sac = $request->txtHSN1;
            $lclObjAudit->au_pd_sqft_sqmt = $request->txtSqFt1;
            $lclObjAudit->au_pd_gst = $request->selGST1;
            $lclObjAudit->au_pd_qty = $lclTotalAddQty;
            $lclObjAudit->au_pd_action = "adding qty";
            // $lclObjAudit->au_pd_company_id = Auth::user()->company_id;
            $lclObjAudit->au_pd_user_name = Auth::user()->name;
            $lclObjAudit->au_pd_user_email = Auth::user()->email;
            $lclObjAudit->save();

            return response()->json('1');

        }

    }

    public function updateStock(Request $request) {

        // get total qty respect to product
        $lclTotalPreviousQTY = productMasterModel::where("pd_product_name", '=', $request->selProductNameStock)->first();

        // add qty to previous qty 
        $lclTotalAddQty = $lclTotalPreviousQTY->pd_qty + $request->txtQTYStock;

        $form_data_add_qty = array(
            'pd_qty' => $lclTotalAddQty

        );

        productMasterModel::where("pd_product_name", '=', $request->selProductNameStock)->where('pd_status', '=', 0)->update($form_data_add_qty);

        $lclObjAudit = new auditProductMasterModel();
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
            'pd_status' => 1

        );

        $data1 = productMasterModel::wherepd_id($request->id)->first();

        $lclObjAudit = new auditProductMasterModel();
        $lclObjAudit->au_pd_product_name = $data1->pd_product_name;
        $lclObjAudit->au_pd_hsn_sac = $data1->pd_hsn_sac;
        $lclObjAudit->au_pd_sqft_sqmt = $data1->pd_sqft_sqmt;
        $lclObjAudit->au_pd_gst = $data1->pd_gst;
        $lclObjAudit->au_pd_qty = $data1->pd_qty;
        $lclObjAudit->au_pd_action = "delete";
        // $lclObjAudit->au_pd_company_id = Auth::user()->company_id;
        $lclObjAudit->au_pd_user_name = Auth::user()->name;
        $lclObjAudit->au_pd_user_email = Auth::user()->email;
        $lclObjAudit->save();

        productMasterModel::wherepd_id($request->id)->update($form_data);
        
    }

    public function getLastUpdatedProducts() {

        $data1 = productMasterModel::whereDate('updated_at', '<=', date('Y-m-d', strtotime('-15 days')))->where('pd_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('last_update_product', compact('data'))->with('sl_no', 1);
    }

}