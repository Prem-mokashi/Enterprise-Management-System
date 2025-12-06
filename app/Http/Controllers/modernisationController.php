<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\modernDataModel;
use App\auditModernDataModel;
use App\modernTableModel;
use App\Http\Requests;

class modernisationController extends Controller
{
    
    public function __construct() {

        $this->middleware("auth");

    }

    public function index() {

        // $lclLastID = quotationModel::select('qt_id')->orderBy('qt_id', 'desc')->limit(1)->get();
        $lclMDNo1 = modernDataModel::select('md_id')->orderBy('md_id', 'desc')->limit(1)->get();
        $lclCustomerName = modernDataModel::select('md_customer_name')->get();

        if($lclMDNo1->isEmpty()) {
            $lclMDNo = "MD-1";
        } else {
            $lclMDNo = "MD-".strval($lclMDNo1[0]['md_id']+1);
        }
        
        return view('modernization', compact('lclMDNo', 'lclCustomerName'));
       
    }

    public function insert(Request $request) {

        $lclModernNo = modernDataModel::where('md_modern_no', $request->txtModernNo)->get();

        if ($lclModernNo->isEmpty()) {

            $lclObj = new modernDataModel();
            $lclObjAudit = new auditModernDataModel();

            // normal table insertion
            $lclObj->md_date = $request->txtDate;
            $lclObj->md_modern_no = $request->txtModernNo;
            $lclObj->md_customer_name = $request->txtToCustomerName;
            $lclObj->md_area = $request->txtToArea;
            $lclObj->md_city = $request->txtToCity;
            $lclObj->md_subject = $request->txtSubject;
            $lclObj->md_name_of_building = $request->txtNameofBuilding;
            $lclObj->md_no_of_lifts = $request->txtNoOfLifts;
            $lclObj->md_travels = $request->txtTravels;
            $lclObj->md_type_of_lift = $request->txtTypeOfLift;
            $lclObj->md_no_of_floors = $request->txtNoOfFloors;
            $lclObj->md_sub_total = $request->txtSubTotal;
            $lclObj->md_gst = $request->txtGSTValue;
            $lclObj->md_grand_total = $request->txtGrandTotal;
            $lclObj->md_user_name = Auth::user()->name;
            $lclObj->md_user_name = Auth::user()->email;

                //table values
                $lclPerticular = explode(",", $request->txtPerticulars1);

                for ($i = 0; $i < count($lclPerticular); $i++) {
                    // echo $i."Next";
                    $lclObjTable = new modernTableModel();
                    
                    $lclPerticular1 = explode(",", $request->txtPerticulars1);
                    // var_dump($lclPerticular1);
                    $lclQTY = explode(",", $request->txtQty1);
                    $lclPrice = explode(",", $request->txtPrice1);
                    $lclAmount = explode(",", $request->txtAmount1);

                    $lclObjTable->mt_modern_no = $request->txtModernNo;
                    $lclObjTable->mt_particular = $lclPerticular1[$i];
                    $lclObjTable->mt_quantity = $lclQTY[$i];
                    $lclObjTable->mt_price = $lclPrice[$i];
                    $lclObjTable->mt_amount = $lclAmount[$i];

                    $lclObjTable->save();

                }

            // audit table insertion
            $lclObjAudit->au_md_date = $request->txtDate;
            $lclObjAudit->au_md_modern_no = $request->txtModernNo;
            $lclObjAudit->au_md_customer_name = $request->txtToCustomerName;
            $lclObjAudit->au_md_area = $request->txtToArea;
            $lclObjAudit->au_md_city = $request->txtToCity;
            $lclObjAudit->au_md_subject = $request->txtSubject;
            $lclObjAudit->au_md_name_of_building = $request->txtNameofBuilding;
            $lclObjAudit->au_md_no_of_lifts = $request->txtNoOfLifts;
            $lclObjAudit->au_md_travels = $request->txtTravels;
            $lclObjAudit->au_md_type_of_lift = $request->txtTypeOfLift;
            $lclObjAudit->au_md_no_of_floors = $request->txtNoOfFloors;
            $lclObjAudit->au_md_sub_total = $request->txtSubTotal;
            $lclObjAudit->au_md_gst = $request->txtGSTValue;
            $lclObjAudit->au_md_grand_total = $request->txtGrandTotal;
            $lclObjAudit->au_md_user_name = $request->txtUserName;
            $lclObjAudit->au_md_user_email = $request->txtUserEmail;
            $lclObjAudit->au_md_action = "add";

            $lclObj->save();
            $lclObjTable->save();
            
            $lclObjAudit->save();
            return response()->json('Data Saved Successfully');
        
    } else {

        $form_data = array(
            'md_date' => $request->txtDate,
            'md_customer_name' => $request->txtToCustomerName,
            'md_area' => $request->txtToArea,
            'md_city' => $request->txtToCity,
            'md_subject' => $request->txtSubject,
            'md_name_of_building' => $request->txtNameofBuilding,
            'md_no_of_lifts' => $request->txtNoOfLifts,
            'md_travels' => $request->txtTravels,
            'md_type_of_lift' => $request->txtTypeOfLift,
            'md_no_of_floors' => $request->txtNoOfFloors,
            'md_sub_total' => $request->txtSubTotal,
            'md_gst' => $request->txtGSTValue,
            'md_grand_total' => $request->txtGrandTotal

        );

        modernDataModel::wheremd_modern_no($request->txtModernNo)->update($form_data);

        modernTableModel::where('mt_modern_no','=', $request->txtModernNo)->delete();
          //table values
                $lclPerticular = explode(",", $request->txtPerticulars1);

                  for ($i = 0; $i < count($lclPerticular); $i++) {
                    // echo $i."Next";
                    $lclObjTable = new modernTableModel();
                    
                    $lclPerticular1 = explode(",", $request->txtPerticulars1);
                    // var_dump($lclPerticular1);
                    $lclQTY = explode(",", $request->txtQty1);
                    $lclPrice = explode(",", $request->txtPrice1);
                    $lclAmount = explode(",", $request->txtAmount1);

                    $lclObjTable->mt_modern_no = $request->txtModernNo;
                    $lclObjTable->mt_particular = $lclPerticular1[$i];
                    $lclObjTable->mt_quantity = $lclQTY[$i];
                    $lclObjTable->mt_price = $lclPrice[$i];
                    $lclObjTable->mt_amount = $lclAmount[$i];

                    $lclObjTable->save();

                   }

         $lclObjAudit = new auditModernDataModel();

            $lclObjAudit->au_md_date = $request->txtDate;
            $lclObjAudit->au_md_modern_no = $request->txtModernNo;
            $lclObjAudit->au_md_customer_name = $request->txtToCustomerName;
            $lclObjAudit->au_md_area = $request->txtToArea;
            $lclObjAudit->au_md_city = $request->txtToCity;
            $lclObjAudit->au_md_subject = $request->txtSubject;
            $lclObjAudit->au_md_name_of_building = $request->txtNameofBuilding;
            $lclObjAudit->au_md_no_of_lifts = $request->txtNoOfLifts;
            $lclObjAudit->au_md_travels = $request->txtTravels;
            $lclObjAudit->au_md_type_of_lift = $request->txtTypeOfLift;
            $lclObjAudit->au_md_no_of_floors = $request->txtNoOfFloors;
            $lclObjAudit->au_md_sub_total = $request->txtSubTotal;
            $lclObjAudit->au_md_gst = $request->txtGSTValue;
            $lclObjAudit->au_md_grand_total = $request->txtGrandTotal;
            $lclObjAudit->au_md_user_name = $request->txtUserName;
            $lclObjAudit->au_md_user_email = $request->txtUserEmail;
            $lclObjAudit->au_md_action = "update";
            $lclObjAudit->save();
            return response()->json('Modernization of Lift Updated Successfully');

        }
    }

    // public function confirm(Request $request) {

    //     $lclModernNo = modernDataModel::where('md_modern_no', '=', $request->txtModernNo)->get();

    //     if ($lclModernNo->count() > 0) {
    //         echo "Present";
    //     } else {
    //         echo "Not Present";
    //     }
    // }

    public function searchModern(Request $request) {

        $data = modernDataModel::where('md_customer_name', '=', $request->txtSearchModern)->get();

        return encrypt(json_encode($data));

    }

    public function searchModernTable(Request $request) {

        $data = modernDataModel::where('md_customer_name', '=', $request->txtSearchModern)->first();
        $dataTable = modernTableModel::where('mt_modern_no', '=', $data->md_modern_no)->get();
        
        return encrypt(json_encode($dataTable));
    }

    public function modernisationView() {
        $data1 = modernDataModel::where('md_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('modernization_view')->withData($data);
    }

}