<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\saleModel;
use App\componentModel;
use App\categoryModel;
use App\purchaseModel;
use App\productQtyModel;

class saleCompController extends Controller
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

        $data1 = saleModel::where('sc_status', '=', 0)->get();
        $lclComponent = componentModel::select('cl_component')->get();
        $lclCategory = categoryModel::where('cm_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('sale_component', compact('data', 'lclComponent', 'lclCategory'));

    }

    public function insert(Request $request) {

        $lclObj = new saleModel();
        $lclObj->sc_component = $request->component;
        $lclObj->sc_barcode = $request->barcode;
        $lclObj->sc_qty = $request->qty;
        $lclObj->sc_remarks = $request->remarks;
        $lclObj->sc_user_name = $request->username;

        $lclCategory = explode("<>", $request->txtCategory1);

        for ($i = 0; $i < count($lclCategory); $i++) {
            
            $lclCategory = explode("<>", $request->txtCategory1);
            $lclComponent = explode("<>", $request->selComponentMul1);
            $lclBarcode = explode("<>", $request->txtBarcode1);
            
            $lclCheckProduct = productQtyModel::where('pq_category', '=', $lclCategory[$i])->where('pq_component', '=', $lclComponent[$i])->first();
            // echo $lclCategory[$i];
            // echo $lclComponent[$i];
            $lclTotalQTY = $lclCheckProduct->pq_qty;
            
            $form_data = array(
                'pq_qty' => $lclTotalQTY 
            );

            productQtyModel::where('pq_category', '=', $lclCategory[$i])->where('pq_component', '=', $lclComponent[$i])->update($form_data);

        }

        $lclObj->save();
        return response()->json('2');
    }

    public function update(Request $request) {

        $form_data = array(
            'sc_component' => $request->selComponent1


        );

        saleModel::wheresc_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'sc_status' => 1

        );

        saleModel::wheresc_id($request->id)->update($form_data);
        
    }
}
