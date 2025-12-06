<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\trackModel;
use App\componentModel;
use App\vendorModel;
use App\categoryModel;
use App\purchaseModel;
use App\productQtyModel;

class trackController extends Controller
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

        $data1 = trackModel::where('to_status', '=', 0)->get();
        $lclComponent = componentModel::select('cl_component')->get();
        $lclVendorName = vendorModel::select('vm_name')->get();
        $lclCategory = categoryModel::where('cm_status', '=', 0)->get();

        $data = encrypt($data1);

        return view('track', compact('data', 'lclComponent', 'lclVendorName', 'lclCategory'));

    }

    public function insert(Request $request) {

        $lclObj = new trackModel();
        $lclObj->to_product_name = $request->productname;
        $lclObj->to_qty = $request->qty;
        $lclObj->to_vendor = $request->vendor;
        $lclObj->to_traveller = $request->traveller;
        $lclObj->to_order_date = $request->orderdate;
        $lclObj->to_shipped_date = $request->shippeddate;
        $lclObj->to_website = $request->website;
        $lclObj->to_amount = $request->amount;

        $lclCategory = explode("<>", $request->txtCategory1);

        for ($i = 0; $i < count($lclCategory); $i++) {

                $lclObjBarCode = new purchaseModel();
                    
                $lclCategory = explode("<>", $request->txtCategory1);
                $lclComponent = explode("<>", $request->selComponent1);
                $lclBarcode = explode("<>", $request->txtBarcode1);

                $lclObjBarCode->cm_category = $lclCategory[$i];
                $lclObjBarCode->cm_component = $lclComponent[$i];
                $lclObjBarCode->cm_barcode_no = $lclBarcode[$i];
                $lclObjBarCode->cm_user_name = Auth::user()->name;
                $lclObjBarCode->cm_user_email = Auth::user()->email;

                $lclObjBarCode->save();

                $lclObjProductQty = new productQtyModel();

                $lclCheckProductCount = productQtyModel::where('pq_category', '=', $lclCategory[$i])->where('pq_component', '=', $lclComponent[$i])->count();

                if($lclCheckProductCount == 0) {
                    $lclObjProductQty->pq_category = $lclCategory[$i];
                    $lclObjProductQty->pq_component = $lclComponent[$i];
                    $lclObjProductQty->pq_qty = 1;
                    $lclObjProductQty->save();
                    
                } else {

                    $lclCheckProduct = productQtyModel::where('pq_category', '=', $lclCategory[$i])->where('pq_component', '=', $lclComponent[$i])->first();

                    $lclTotalQTY = $lclCheckProduct->pq_qty + 1;

                    $form_data = array(
                        'pq_qty' => $lclTotalQTY 
                    );

                    productQtyModel::where('pq_category', '=', $lclCategory[$i])->where('pq_component', '=', $lclComponent[$i])->update($form_data);
                }

            }
        
        $lclObj->save();
        return response()->json('1');
    }

    public function searchComponent(Request $request) {
        $data = componentModel::where('cl_status', '=', 0)->where('cl_category', '=', $request->txtCategory)->get();

        return encrypt(json_encode($data));
    }
}
