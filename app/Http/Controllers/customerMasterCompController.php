<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\customerModel;
use App\categoryModel;
use App\purchaseModel;
use App\productQtyModel;

class customerMasterCompController extends Controller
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

        $data1 = customerModel::where('cu_status', '=', 0)->get();
        $lclCategory = categoryModel::where('cm_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('customer_master_components', compact('data', 'lclCategory'));

    }

    public function insert(Request $request) {

        $lclObj = new customerModel();
        $lclObj->cu_date = $request->date;
        $lclObj->cu_controller_serialno = $request->serialno;
        $lclObj->cu_cus_name = $request->cusname;
        $lclObj->cu_product = $request->product;
        $lclObj->cu_mobile_no = $request->mobile;
        $lclObj->cu_gst_no = $request->gst;
        $lclObj->cu_pan_no = $request->pan;
        $lclObj->cu_bill_no = $request->bill;
        $lclObj->cu_address = $request->address;
        $lclObj->cu_password = $request->password;
        $lclObj->cu_city = $request->city;
        $lclObj->cu_email_id = $request->email;
        $lclObj->cu_website = $request->website;
        $lclObj->cu_user_name = Auth::user()->name;
        $lclObj->cu_user_email = Auth::user()->email;

        $lclCategory = explode("<>", $request->txtCategory1);

        for ($i = 0; $i < count($lclCategory); $i++) {
                    
            $lclCategory = explode("<>", $request->txtCategory1);
            $lclComponent = explode("<>", $request->selComponent1);
            $lclBarcode = explode("<>", $request->txtBarcode1);

            $lclCheckProduct = productQtyModel::where('pq_category', '=', $lclCategory[$i])->where('pq_component', '=', $lclComponent[$i])->first();
            $lclTotalQTY = $lclCheckProduct->pq_qty - 1;

            $form_data = array(
                'pq_qty' => $lclTotalQTY 
            );

            productQtyModel::where('pq_category', '=', $lclCategory[$i])->where('pq_component', '=', $lclComponent[$i])->update($form_data);

        }

        $lclObj->save();
        return response()->json('1');
    }

    public function update(Request $request) {

        $form_data = array(
            'cu_date' => $request->txtDate1,
            'cu_controller_serialno' => $request->txtControllerSerialNo1,
            'cu_cus_name' => $request->txtCusName1,
            'cu_product' => $request->txtProductName1,
            'cu_mobile_no' => $request->txtMobileNo1,
            'cu_gst_no' => $request->txtGST1,
            'cu_pan_no' => $request->txtPAN1,
            'cu_bill_no' => $request->txtBillNo1,
            'cu_address' => $request->txtAddress1,
            'cu_password' => $request->txtPassword1,
            'cu_city' => $request->txtCity1,
            'cu_email_id' => $request->txtEmailID1,
            'cu_website' => $request->txtWebsite1

        );

        customerModel::wherecu_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'cu_status' => 1

        );

        customerModel::wherecu_id($request->id)->update($form_data);
        
    }
}
