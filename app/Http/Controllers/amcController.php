<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\amcModel;
use App\auditamcModel;
use App\Http\Requests;

class amcController extends Controller
{
    
    public function __construct() {

        $this->middleware("auth");

    }

    public function index() {

        // $lclLastID = quotationModel::select('qt_id')->orderBy('qt_id', 'desc')->limit(1)->get();
        $lclAMCNo1 = amcModel::select('amc_id')->orderBy('amc_id', 'desc')->limit(1)->get();
        

        if($lclAMCNo1->isEmpty()) {
            $lclAMCNo = "AMC-1";
        } else {
            $lclAMCNo = "AMC-".strval($lclAMCNo1[0]['amc_id']+1);
        }
        return view('amc', compact('lclAMCNo'));
       
    }

    public function insert(Request $request) {

        $lclAMCNo = amcModel::where('amc_no', '=', $request->txtAMCNo)->get();

        if ($lclAMCNo->isEmpty()) {

            $lclObj = new amcModel();
            $lclObjAudit = new auditamcModel();
              
            // normal table insertion
            $lclObj->amc_date = $request->txtDate;
            $lclObj->amc_no = $request->txtAMCNo;
            $lclObj->amc_customer_name = $request->txtToCustomerName;
            $lclObj->amc_email_id = $request->txtToEmailID;
            $lclObj->amc_mobile_no = $request->txtToMobileNo;
            $lclObj->amc_area = $request->txtToArea;
            $lclObj->amc_city = $request->txtToCity;
            $lclObj->amc_subject = $request->txtSubject;
            $lclObj->amc_name_of_building = $request->txtNameofBuilding;
            $lclObj->amc_no_of_units = $request->txtNoOfLifts;
            $lclObj->amc_travels = $request->txtTravels;
            $lclObj->amc_type_of_lift = $request->txtTypeOfLift;
            $lclObj->amc_no_of_floors = $request->txtNoOfFloors;
            $lclObj->amc_contract_period_from = $request->txtContractFrom;
            $lclObj->amc_contract_period_to = $request->txtContractTo;
            $lclObj->amc_charges = $request->txtAMCCharge;
            $lclObj->amc_total_no_of_lifts = $request->txtTotalLifts;
            $lclObj->amc_total_year_maintenance = $request->txtYearsMaintenance;
            $lclObj->amc_sgst = $request->txtSGST;
            $lclObj->amc_cgst = $request->txtCGST;
            $lclObj->amc_gross_amount = $request->txtTotalGross;
            $lclObj->amc_user_name = Auth::user()->name;
            $lclObj->amc_user_email = Auth::user()->email;

            // audit table insertion
            // $lclObjAudit->au_fr_franchise_no = "FR".$insertedId;
            $lclObjAudit->au_amc_date = $request->txtDate;
            $lclObjAudit->au_amc_no = $request->txtAMCNo;
            $lclObjAudit->au_amc_customer_name = $request->txtToCustomerName;
            $lclObjAudit->au_amc_email_id = $request->txtToEmailID;
            $lclObjAudit->au_amc_mobile_no = $request->txtToMobileNo;
            $lclObjAudit->au_amc_area = $request->txtToArea;
            $lclObjAudit->au_amc_city = $request->txtToCity;
            $lclObjAudit->au_amc_subject = $request->txtSubject;
            $lclObjAudit->au_amc_name_of_building = $request->txtNameofBuilding;
            $lclObjAudit->au_amc_no_of_units = $request->txtNoOfLifts;
            $lclObjAudit->au_amc_travels = $request->txtTravels;
            $lclObjAudit->au_amc_type_of_lift = $request->txtTypeOfLift;
            $lclObjAudit->au_amc_no_of_floors = $request->txtNoOfFloors;
            $lclObjAudit->au_amc_contract_period_from = $request->txtContractFrom;
            $lclObjAudit->au_amc_contract_period_to = $request->txtContractTo;
            $lclObjAudit->au_amc_charges = $request->txtAMCCharge;
            $lclObjAudit->au_amc_total_no_of_lifts = $request->txtTotalLifts;
            $lclObjAudit->au_amc_total_year_maintenance = $request->txtYearsMaintenance;
            $lclObjAudit->au_amc_sgst = $request->txtSGST;
            $lclObjAudit->au_amc_cgst = $request->txtCGST;
            $lclObjAudit->au_amc_gross_amount = $request->txtTotalGross;
            $lclObjAudit->au_amc_user_name = Auth::user()->name;
            $lclObjAudit->au_amc_user_email = Auth::user()->email;
            $lclObjAudit->au_amc_action = "add";

            $lclObj->save();
            $lclObjAudit->save();
            return response()->json('Data Saved Successfully');
        
    } else {

        $form_data = array(
            'amc_date' => $request->txtDate,
            'amc_customer_name' => $request->txtToCustomerName,
            'amc_email_id' => $request->txtToEmailID,
            'amc_mobile_no' => $request->txtToMobileNo,
            'amc_area' => $request->txtToArea,
            'amc_city' => $request->txtToCity,
            'amc_subject' => $request->txtSubject,
            'amc_name_of_building' => $request->txtNameofBuilding,
            'amc_no_of_units' => $request->txtNoOfLifts,
            'amc_travels' => $request->txtTravels,
            'amc_type_of_lift' => $request->txtTypeOfLift,
            'amc_no_of_floors' => $request->txtNoOfFloors,
            'amc_contract_period_from' => $request->txtContractFrom,
            'amc_contract_period_to' => $request->txtContractTo,
            'amc_charges' => $request->txtAMCCharge,
            'amc_total_no_of_lifts' => $request->txtTotalLifts,
            'amc_total_year_maintenance' => $request->txtYearsMaintenance,
            'amc_sgst' => $request->txtSGST,
            'amc_cgst' => $request->txtCGST,
            'amc_gross_amount' => $request->txtTotalGross

        );

         amcModel::whereamc_no($request->txtAMCNo)->update($form_data);

         $lclObjAudit = new auditamcModel();

            $lclObjAudit->au_amc_date = $request->txtDate;
            $lclObjAudit->au_amc_no = $request->txtAMCNo;
            $lclObjAudit->au_amc_customer_name = $request->txtToCustomerName;
            $lclObjAudit->au_amc_email_id = $request->txtToEmailID;
            $lclObjAudit->au_amc_mobile_no = $request->txtToMobileNo;
            $lclObjAudit->au_amc_area = $request->txtToArea;
            $lclObjAudit->au_amc_city = $request->txtToCity;
            $lclObjAudit->au_amc_subject = $request->txtSubject;
            $lclObjAudit->au_amc_name_of_building = $request->txtNameofBuilding;
            $lclObjAudit->au_amc_no_of_units = $request->txtNoOfLifts;
            $lclObjAudit->au_amc_travels = $request->txtTravels;
            $lclObjAudit->au_amc_type_of_lift = $request->txtTypeOfLift;
            $lclObjAudit->au_amc_no_of_floors = $request->txtNoOfFloors;
            $lclObjAudit->au_amc_contract_period_from = $request->txtContractFrom;
            $lclObjAudit->au_amc_contract_period_to = $request->txtContractTo;
            $lclObjAudit->au_amc_charges = $request->txtAMCCharge;
            $lclObjAudit->au_amc_total_no_of_lifts = $request->txtTotalLifts;
            $lclObjAudit->au_amc_total_year_maintenance = $request->txtYearsMaintenance;
            // $lclObjAudit->au_amc_total_amount = $request->txtTotalAmount;
            $lclObjAudit->au_amc_sgst = $request->txtSGST;
            $lclObjAudit->au_amc_cgst = $request->txtCGST;
            $lclObjAudit->au_amc_gross_amount = $request->txtTotalGross;
            $lclObjAudit->au_amc_user_name = $request->txtUserName;
            $lclObjAudit->au_amc_user_email = $request->txtUserEmail;
            $lclObjAudit->au_amc_action = "update";

            $lclObjAudit->save();
            return response()->json('AMC Updated Successfully');

        }
    }

    public function searchAMC(Request $request) {

        $data = amcModel::where('amc_no', '=', $request->txtSearchAMC)->get();

        return encrypt(json_encode($data));
       
    }

    public function amcView() {
        $data1 = amcModel::where('amc_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('amc_view')->withData($data);
    }

}