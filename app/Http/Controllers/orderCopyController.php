<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\orderCopyModel;
use App\quotationModel;
use App\auditOrderCopyModel;
use App\Http\Requests;

class orderCopyController extends Controller
{
    
    public function __construct() {

        $this->middleware("auth");

    }

    public function index() {

        $lclLastID1 = orderCopyModel::select('oc_id')->orderBy('oc_id', 'desc')->limit(1)->get();
        // $lclLastID = ;
        if($lclLastID1->isEmpty()) {
            $lclLastID2 = "1";
        } else {
            $lclLastID2 = strval($lclLastID1[0]['oc_id']+1);
        }

        if(strlen($lclLastID2) == 2) {
            $lclLastID = "0".$lclLastID2;
        } else {
            $lclLastID = "00".$lclLastID2;
        }
        return view('order_copy', compact('lclLastID'));
       
    }

    public function insert(Request $request) {

        $lclOrderNo = orderCopyModel::where('oc_quotation_no', '=', $request->txtQuotation)->get();

        if ($lclOrderNo->isEmpty()) {

            $lclObj = new orderCopyModel();
            $lclObjAudit = new auditOrderCopyModel();
              
            // normal table insertion
            $lclObj->oc_quotation_no = $request->txtQuotation;
            $lclObj->oc_order_no = $request->txtOrderNo;
            $lclObj->oc_dated = $request->txtDated;
            $lclObj->oc_date = $request->txtDate;
            $lclObj->oc_customer_name = $request->txtToCustomerName;
            $lclObj->oc_area = $request->txtToArea;
            $lclObj->oc_city = $request->txtToCity;
            $lclObj->oc_sub = $request->txtSubject;
            $lclObj->oc_body1 = $request->txtBody1;
            $lclObj->oc_body2 = $request->txtBody2;
            $lclObj->oc_total_amount = $request->txtTotalAmount;
            $lclObj->oc_user_name = Auth::user()->name;
            $lclObj->oc_user_email = Auth::user()->email;

            // audit table insertion
            $lclObjAudit->au_oc_quotation_no = $request->txtQuotation;
            $lclObjAudit->au_oc_order_no = $request->txtOrderNo;
            $lclObjAudit->au_oc_dated = $request->txtDated;
            $lclObjAudit->au_oc_date = $request->txtDate;
            $lclObjAudit->au_oc_customer_name = $request->txtToCustomerName;
            $lclObjAudit->au_oc_area = $request->txtToArea;
            $lclObjAudit->au_oc_city = $request->txtToCity;
            $lclObjAudit->au_oc_sub = $request->txtSubject;
            $lclObjAudit->au_oc_body1 = $request->txtBody1;
            $lclObjAudit->au_oc_body2 = $request->txtBody2;
            $lclObjAudit->au_oc_user_name = Auth::user()->name;
            $lclObjAudit->au_oc_user_email = Auth::user()->email;
            $lclObjAudit->au_oc_action = "add";

            $form_data = array(
                'qt_elevator_no' => $request->orderNo

            );

        quotationModel::whereqt_quotation_no($request->txtQuotation)->update($form_data);

            $lclObj->save();
            $lclObjAudit->save();
            return response()->json('Order Copy Saved Successfully');
       
        } else {

            $form_data = array(
            'oc_dated' => $request->txtDated,
            'oc_date' => $request->txtDate,
            'oc_customer_name' => $request->txtToCustomerName,
            'oc_area' => $request->txtToArea,
            'oc_city' => $request->txtToCity,
            'oc_sub' => $request->txtSubject,
            'oc_body1' => $request->txtBody1,
            'oc_body2' => $request->txtBody2

        );

        $lclObjAudit = new auditOrderCopyModel();

            // audit table insertion
            $lclObjAudit->au_oc_quotation_no = $request->txtQuotation;
            $lclObjAudit->au_oc_order_no = $request->txtOrderNo;
            $lclObjAudit->au_oc_dated = $request->txtDated;
            $lclObjAudit->au_oc_date = $request->txtDate;
            $lclObjAudit->au_oc_customer_name = $request->txtToCustomerName;
            $lclObjAudit->au_oc_area = $request->txtToArea;
            $lclObjAudit->au_oc_city = $request->txtToCity;
            $lclObjAudit->au_oc_sub = $request->txtSubject;
            $lclObjAudit->au_oc_body1 = $request->txtBody1;
            $lclObjAudit->au_oc_body2 = $request->txtBody2;
            $lclObjAudit->au_oc_action = "update";

            $lclObjAudit->save();

        orderCopyModel::whereoc_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('Order Copy Updated Successfully');
        }

        }
    }

    public function searchQuotation(Request $request) {

        $lclOrderQuotationNo = orderCopyModel::where('oc_quotation_no', '=', $request->txtSearchOrderQuotation)->get();

        if ($lclOrderQuotationNo->isEmpty()) {

            $data = quotationModel::where('qt_quotation_no', '=', $request->txtSearchOrderQuotation)->get();

            return encrypt(json_encode($data));
            
        } else {
            return response()->json('10');
        }
        
        
    }

    public function searchOrderCopy(Request $request) {

        $lclOrderQuotationNo1 = orderCopyModel::where('oc_order_no', '=', $request->txtSearchOrderQuotation)->get();

        if ($lclOrderQuotationNo1->isEmpty()) {

            return response()->json('20');
        } else {

            $data = orderCopyModel::where('oc_order_no', '=', $request->txtSearchOrderQuotation)->get();

            return encrypt(json_encode($data));
            
        }
       
    }

    public function ordercopyView(){
        $data1 = orderCopyModel::where('oc_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('ordercopy_view')->withData($data);
    }

}