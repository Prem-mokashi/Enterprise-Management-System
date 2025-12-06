<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\productTitleMasterModel;
use App\auditProductTitleMasterModel;

class productTitleMasterController extends Controller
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

        // as_status = 0 asset is present, as_status = 1 delete, as_status = 2 asset damaged, as_status = 3 asset depreciation
        $data1 = productTitleMasterModel::where('ptm_status', '=', 0)->get();
       
      
        $data = encrypt($data1);

        return view('product_title_master', compact('data'))->with('sl_no', 1);

    }

    public function insert(Request $request) {

        $lclProductTitle = productTitleMasterModel::where('ptm_product_title', '=', $request->txtProductTitle)->where("ptm_status", '=', 0)->count();
        if ($lclProductTitle === 0) {

        $lclObj = new productTitleMasterModel();
        $lclObjAudit = new auditProductTitleMasterModel();

        $lclObj->ptm_product_title = $request->txtProductTitle;
        $lclObj->ptm_user_name = Auth::user()->name;
        $lclObj->ptm_user_email = Auth::user()->email;

         // audit table insertion
        $lclObjAudit->au_ptm_product_title = $request->txtProductTitle;
        $lclObjAudit->au_ptm_user_name = Auth::user()->name;
        $lclObjAudit->au_ptm_user_email = Auth::user()->email;
        $lclObjAudit->au_ptm_action = "insert";

        $lclObj->save();
        $lclObjAudit->save();

        return response()->json('1');
      } else {
            return response()->json("100");
        }
    }


    public function update(Request $request) {

        // $payment1 = gstMasterModel::where('ptm_product_title', '=', $request->txtPayment1)->first();
        // if ($payment1 === null) {

        $form_data = array(
            'ptm_product_title' => $request->txtProductTitle1
        );

        $lclObjAudit = new auditProductTitleMasterModel();

        // audit table insertion
        $lclObjAudit->au_ptm_product_title = $request->txtProductTitle1;
        $lclObjAudit->au_ptm_user_name = Auth::user()->name;
        $lclObjAudit->au_ptm_user_email = Auth::user()->email;
        $lclObjAudit->au_ptm_action = "update";
        $lclObjAudit->save();

        productTitleMasterModel::whereptm_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        // } else {
        //     return response()->json("200");
        // }
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'ptm_status' => 1
        );
        
        $data1 = productTitleMasterModel::where('ptm_id', '=', $request->id)->first();
        $lclObjAudit = new auditProductTitleMasterModel();
        // audit table insertion
        $lclObjAudit->au_ptm_product_title = $data1->ptm_product_title;
        $lclObjAudit->au_ptm_action = "delete";
        $lclObjAudit->au_ptm_user_name = Auth::user()->name;
        $lclObjAudit->au_ptm_user_email = Auth::user()->email;

        $lclObjAudit->save();

        productTitleMasterModel::whereptm_id($request->id)->update($form_data);
        
    }

    public function audit() {
        $data1 = auditProductTitleMasterModel::get();
        $data = encrypt($data1);

        return view('audit_asset_details', compact('data'));
    }

    public function getCommodity(Request $request) {

        $lclCommodity = commodityMasterModel::where("cd_status", '=', 0)->where("cd_category", '=', $request->selCategory)->get();
        return encrypt(json_encode($lclCommodity));

    }

    public function checkBarcode(Request $request) {
        $lclCheckBarcode = productTitleMasterModel::where('as_status', '=', 0)->where('as_asset_tag', '=', $request->txtAssetTagNo)->count();

        if($lclCheckBarcode > 0) {
            echo "1";
        } else {
            echo "0";
        }
    }
}
