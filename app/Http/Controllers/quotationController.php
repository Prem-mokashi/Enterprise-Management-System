<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\quotationModel;
use App\auditquotationModel;
use App\orderCopyModel;
use App\advanceAmountModel;
use App\Http\Requests;

class quotationController extends Controller
{
    
    public function __construct() {

        $this->middleware("auth");

    }

    public function index() {
        // quotation number
        $lclLastID1 = quotationModel::select('qt_id')->orderBy('qt_id', 'desc')->limit(1)->get();

        if($lclLastID1->isEmpty()) {
            $lclLastID2 = "1";
        } else {
            $lclLastID2 = strval($lclLastID1[0]['qt_id']+1);
        }

        if(strlen($lclLastID2) == 2) {
            $lclLastID = "0".$lclLastID2;
        } else {
            $lclLastID = "00".$lclLastID2;
        }

        // elevator number
        $lclLastOrderCopyNol = orderCopyModel::select('oc_id')->orderBy('oc_id', 'desc')->limit(1)->get();

        if($lclLastOrderCopyNol->isEmpty()) {
            $lclLastOrderCopyNo2 = "1";
        } else {
            $lclLastOrderCopyNo2 = strval($lclLastOrderCopyNol[0]['oc_id']+1);
        }

        if(strlen($lclLastOrderCopyNo2) == 2) {
            $lclLastOrderCopyNo = "0".$lclLastOrderCopyNo2;
        } else {
            $lclLastOrderCopyNo = "00".$lclLastOrderCopyNo2;
        }

        return view('quotation', compact('lclLastID', 'lclLastOrderCopyNo'));
       
    }

    public function insert(Request $request) {

        $lclQuotationNo = quotationModel::where('qt_quotation_no', '=', $request->txtQuotationNo)->get();

        if ($lclQuotationNo->isEmpty()) {

            $lclObj = new quotationModel();
            $lclObjAudit = new auditquotationModel();
              
            // normal table insertion
            $lclObj->qt_cus_name = $request->txtToCustomerName;
            $lclObj->qt_area = $request->txtToArea;
            $lclObj->qt_city = $request->txtToCity;
            $lclObj->qt_mobile_no = $request->txtToMobileNumber;
            $lclObj->qt_alternate_mobile = $request->txtToAlternateMobile;
            $lclObj->qt_quotation_no = $request->txtQuotationNo;
            $lclObj->qt_date = $request->txtDate;
            $lclObj->qt_subject = $request->txtSubject;
            $lclObj->qt_elevator_no = $request->txtElevatorNumber;
            $lclObj->qt_no_of_units = $request->txtNumberofUnits;
            $lclObj->qt_clear_shift_dimension = $request->txtClearShaft;
            $lclObj->qt_pit_depth = $request->txtPitDepth;
            $lclObj->qt_min_floor_height = $request->txtMinFloor;
            $lclObj->qt_overhead_height = $request->txtOverheadHeight;
            $lclObj->qt_lintel_height = $request->txtLintelHeight;
            $lclObj->qt_lockable_storage_room = $request->txtLockableStorageRoom;
            $lclObj->qt_still_area_under_roof = $request->txtStiltArea;
            $lclObj->qt_rated_load = $request->txtRatedLoad;
            $lclObj->qt_no_of_passengers = $request->txtNumberPassenger;
            $lclObj->qt_no_of_stop = $request->txtNumberofStops;
            $lclObj->qt_speed_of_travel = $request->txtSpeedofTravel;
            $lclObj->qt_drive_system = $request->txtDriveSystem;
            $lclObj->qt_control = $request->txtControl;
            $lclObj->qt_control_operation = $request->txtControlOperations;
            $lclObj->qt_indicators = $request->txtIndicators;
            $lclObj->qt_position_of_opening = $request->txtPositionOpening;
            $lclObj->qt_clear_car_size = $request->txtClearCarSize;
            $lclObj->qt_car_cabin_finishing = $request->txtCarCabinFinishing;
            $lclObj->qt_car_cabin_door = $request->txtCarCabinDoor;
            $lclObj->qt_landing_door = $request->txtLandingDoor;
            $lclObj->qt_clear_opening = $request->txtClearOpening;
            $lclObj->qt_car_cabin_flooring = $request->txtCarCabinFlooring;
            $lclObj->qt_entrance_door_frame = $request->txtEntranceDoorFrame;
            $lclObj->qt_safety_system = $request->txtSafetySystem;
            $lclObj->qt_major_guide_rails = $request->txtMajorGuideRailsCar;
            $lclObj->qt_minor_guide_rails = $request->txtMinorGuideRailCounter;
            $lclObj->qt_power_requirement = $request->txtPowerRequirement;
            $lclObj->qt_conformity = $request->txtConformity;
            $lclObj->qt_list_of_items = $request->txtListofItems;
            $lclObj->qt_product_line = $request->txtProductLine;
            $lclObj->qt_passenger = $request->txtPassenger;
            $lclObj->qt_stops = $request->txtStops;
            $lclObj->qt_qty = $request->txtQTY;
            $lclObj->qt_price_validity = $request->txtPriceValidity;
            $lclObj->qt_handover_validity = $request->txtHandoverValidity;
            $lclObj->qt_basic_value = $request->txtBasicValue;
            $lclObj->qt_gst = $request->txtGST;
            $lclObj->qt_total_price = $request->txtTotalPrice;

            $lclObj->qt_basic_value_ms = $request->txtBasicValueMS;
            $lclObj->qt_gst_ms = $request->txtGSTMS;
            $lclObj->qt_total_price_ms = $request->txtTotalPriceMS;

            $lclObj->qt_total_material_value = $request->txtTotalMaterialValue;
            $lclObj->qt_total_material_gst = $request->txtTotalMaterialGST;
            $lclObj->qt_transportation = $request->txtTransportationValue;
            $lclObj->qt_transportation_gst = $request->txtTransportationGSTValue;
            $lclObj->qt_installation_testing = $request->txtInstallationTesting;
            $lclObj->qt_grand_total = $request->txtGrandTotal;
            $lclObj->qt_name_of_customer = $request->txtNameofCustomer;
            $lclObj->qt_mobile_table_no = $request->txtMobileNumber;
            $lclObj->qt_project_name = $request->txtProjectName;
            $lclObj->qt_permanent_address = $request->txtPermanentAddress;
            $lclObj->qt_site_address = $request->txtSiteAddress;
            $lclObj->qt_type_of_lift = $request->txtTypeOfLift;
            $lclObj->qt_user_name = Auth::user()->name;
            $lclObj->qt_user_email = Auth::user()->email;

            // audit table insertion
            $lclObjAudit->au_qt_cus_name = $request->txtToCustomerName;
            $lclObjAudit->au_qt_area = $request->txtToArea;
            $lclObjAudit->au_qt_city = $request->txtToCity;
            $lclObjAudit->au_qt_quotation_no = $request->txtQuotationNo;
            $lclObjAudit->au_qt_date = $request->txtDate;
            $lclObjAudit->au_qt_subject = $request->txtSubject;
            $lclObjAudit->au_qt_elevator_no = $request->txtElevatorNumber;
            $lclObjAudit->au_qt_no_of_units = $request->txtNumberofUnits;
            $lclObjAudit->au_qt_clear_shift_dimension = $request->txtClearShaft;
            $lclObjAudit->au_qt_pit_depth = $request->txtPitDepth;
            $lclObjAudit->au_qt_min_floor_height = $request->txtMinFloor;
            $lclObjAudit->au_qt_overhead_height = $request->txtOverheadHeight;
            $lclObjAudit->au_qt_lintel_height = $request->txtLintelHeight;
            $lclObjAudit->au_qt_lockable_storage_room = $request->txtLockableStorageRoom;
            $lclObjAudit->au_qt_still_area_under_roof = $request->txtStiltArea;
            $lclObjAudit->au_qt_rated_load = $request->txtRatedLoad;
            $lclObjAudit->au_qt_no_of_passengers = $request->txtNumberPassenger;
            $lclObjAudit->au_qt_no_of_stop = $request->txtNumberofStops;
            $lclObjAudit->au_qt_speed_of_travel = $request->txtSpeedofTravel;
            $lclObjAudit->au_qt_drive_system = $request->txtDriveSystem;
            $lclObjAudit->au_qt_control = $request->txtControl;
            $lclObjAudit->au_qt_control_operation = $request->txtControlOperations;
            $lclObjAudit->au_qt_indicators = $request->txtIndicators;
            $lclObjAudit->au_qt_position_of_opening = $request->txtPositionOpening;
            $lclObjAudit->au_qt_clear_car_size = $request->txtClearCarSize;
            $lclObjAudit->au_qt_car_cabin_finishing = $request->txtCarCabinFinishing;
            $lclObjAudit->au_qt_car_cabin_door = $request->txtCarCabinDoor;
            $lclObjAudit->au_qt_landing_door = $request->txtLandingDoor;
            $lclObjAudit->au_qt_clear_opening = $request->txtClearOpening;
            $lclObjAudit->au_qt_car_cabin_flooring = $request->txtCarCabinFlooring;
            $lclObjAudit->au_qt_entrance_door_frame = $request->txtEntranceDoorFrame;
            $lclObjAudit->au_qt_safety_system = $request->txtSafetySystem;
            $lclObjAudit->au_qt_major_guide_rails = $request->txtMajorGuideRailsCar;
            $lclObjAudit->au_qt_minor_guide_rails = $request->txtMinorGuideRailCounter;
            $lclObjAudit->au_qt_power_requirement = $request->txtPowerRequirement;
            $lclObjAudit->au_qt_conformity = $request->txtConformity;
            $lclObjAudit->au_qt_list_of_items = $request->txtListofItems;
            $lclObjAudit->au_qt_product_line = $request->txtProductLine;
            $lclObjAudit->au_qt_passenger = $request->txtPassenger;
            $lclObjAudit->au_qt_stops = $request->txtStops;
            $lclObjAudit->au_qt_qty = $request->txtQTY;
            $lclObjAudit->au_qt_price_validity = $request->txtPriceValidity;
            $lclObjAudit->au_qt_handover_validity = $request->txtHandoverValidity;
            $lclObjAudit->au_qt_basic_value = $request->txtBasicValue;
            $lclObjAudit->au_qt_gst = $request->txtGST;
            $lclObjAudit->au_qt_total_price = $request->txtTotalPrice;
            $lclObjAudit->au_qt_user_name = Auth::user()->name;
            $lclObjAudit->au_qt_user_email =Auth::user()->email;
            $lclObjAudit->au_qt_action = "add";

            $lclObj->save();
            $lclObjAudit->save();
            return response()->json('Data Saved Successfully');
       
        } else {

        $form_data = array(
            'qt_cus_name' => $request->txtToCustomerName,
            'qt_area' => $request->txtToArea,
            'qt_city' => $request->txtToCity,
            'qt_date' => $request->txtDate,
            'qt_subject' => $request->txtSubject,
            'qt_no_of_units' => $request->txtNumberofUnits,
            'qt_clear_shift_dimension' => $request->txtClearShaft,
            'qt_pit_depth' => $request->txtPitDepth,
            'qt_min_floor_height' => $request->txtMinFloor,
            'qt_overhead_height' => $request->txtOverheadHeight,
            'qt_lintel_height' => $request->txtLintelHeight,
            'qt_lockable_storage_room' => $request->txtLockableStorageRoom,
            'qt_still_area_under_roof' => $request->txtStiltArea,
            'qt_rated_load' => $request->txtRatedLoad,
            'qt_no_of_passengers' => $request->txtNumberPassenger,
            'qt_no_of_stop' => $request->txtNumberofStops,
            'qt_speed_of_travel' => $request->txtSpeedofTravel,
            'qt_drive_system' => $request->txtDriveSystem,
            'qt_control' => $request->txtControl,
            'qt_control_operation' => $request->txtControlOperations,
            'qt_indicators' => $request->txtIndicators,
            'qt_position_of_opening' => $request->txtPositionOpening,
            'qt_clear_car_size' => $request->txtClearCarSize,
            'qt_car_cabin_finishing' => $request->txtCarCabinFinishing,
            'qt_car_cabin_door' => $request->txtCarCabinDoor,
            'qt_landing_door' => $request->txtLandingDoor,
            'qt_clear_opening' => $request->txtClearOpening,
            'qt_car_cabin_flooring' => $request->txtCarCabinFlooring,
            'qt_entrance_door_frame' => $request->txtEntranceDoorFrame,
            'qt_safety_system' => $request->txtSafetySystem,
            'qt_major_guide_rails' => $request->txtMajorGuideRailsCar,
            'qt_minor_guide_rails' => $request->txtMinorGuideRailCounter,
            'qt_power_requirement' => $request->txtPowerRequirement,
            'qt_conformity' => $request->txtConformity,
            'qt_list_of_items' => $request->txtListofItems,
            'qt_product_line' => $request->txtProductLine,
            'qt_passenger' => $request->txtPassenger,
            'qt_stops' => $request->txtStops,
            'qt_qty' => $request->txtQTY,
            'qt_price_validity' => $request->txtPriceValidity,
            'qt_handover_validity' => $request->txtHandoverValidity,
            'qt_basic_value' => $request->txtBasicValue,
            'qt_gst' => $request->txtGST,
            'qt_total_price' => $request->txtTotalPrice,
            'qt_name_of_customer' => $request->txtNameofCustomer,
            'qt_mobile_table_no' => $request->txtMobileNumber,
            'qt_project_name' => $request->txtProjectName,
            'qt_permanent_address' => $request->txtPermanentAddress,
            'qt_site_address' => $request->txtSiteAddress

        );

        quotationModel::whereqt_quotation_no($request->txtQuotationNo)->update($form_data);

        // update total amount to order copy
        $lclOrderQuotNo = orderCopyModel::where('oc_quotation_no', '=', $request->txtQuotationNo)->get();
        $lclObjOrderCopy = new orderCopyModel();
        if(!$lclOrderQuotNo->isEmpty()) {
            $form_data_order_copy = array(
                'oc_total_amount' => $request->txtTotalPrice
            );
            orderCopyModel::whereoc_quotation_no($request->txtQuotationNo)->update($form_data_order_copy);
        }

        

        // update total amount to advance amount
        $data = orderCopyModel::where('oc_quotation_no', '=', $request->txtQuotationNo)->first();
        if($data) {
        $dataAdvance = advanceAmountModel::where('aa_order_no', '=', $data->oc_order_no)->get();

        $lclObjAdvanceTotalAmt = new advanceAmountModel();
        if(!$dataAdvance->isEmpty()) {
            $form_data_advance_amt = array(
                'aa_total_amount' => $request->txtTotalPrice
            );
            advanceAmountModel::whereaa_order_no($data->oc_order_no)->update($form_data_advance_amt);
        }
        }  

        $lclObjAudit = new auditquotationModel();
            // audit table insertion
            $lclObjAudit->au_qt_cus_name = $request->txtToCustomerName;
            $lclObjAudit->au_qt_area = $request->txtToArea;
            $lclObjAudit->au_qt_city = $request->txtToCity;
            $lclObjAudit->au_qt_quotation_no = $request->txtQuotationNo;
            $lclObjAudit->au_qt_date = $request->txtDate;
            $lclObjAudit->au_qt_subject = $request->txtSubject;
            $lclObjAudit->au_qt_elevator_no = $request->txtElevatorNumber;
            $lclObjAudit->au_qt_no_of_units = $request->txtNumberofUnits;
            $lclObjAudit->au_qt_clear_shift_dimension = $request->txtClearShaft;
            $lclObjAudit->au_qt_pit_depth = $request->txtPitDepth;
            $lclObjAudit->au_qt_min_floor_height = $request->txtMinFloor;
            $lclObjAudit->au_qt_overhead_height = $request->txtOverheadHeight;
            $lclObjAudit->au_qt_lintel_height = $request->txtLintelHeight;
            $lclObjAudit->au_qt_lockable_storage_room = $request->txtLockableStorageRoom;
            $lclObjAudit->au_qt_still_area_under_roof = $request->txtStiltArea;
            $lclObjAudit->au_qt_rated_load = $request->txtRatedLoad;
            $lclObjAudit->au_qt_no_of_passengers = $request->txtNumberPassenger;
            $lclObjAudit->au_qt_no_of_stop = $request->txtNumberofStops;
            $lclObjAudit->au_qt_speed_of_travel = $request->txtSpeedofTravel;
            $lclObjAudit->au_qt_drive_system = $request->txtDriveSystem;
            $lclObjAudit->au_qt_control = $request->txtControl;
            $lclObjAudit->au_qt_control_operation = $request->txtControlOperations;
            $lclObjAudit->au_qt_indicators = $request->txtIndicators;
            $lclObjAudit->au_qt_position_of_opening = $request->txtPositionOpening;
            $lclObjAudit->au_qt_clear_car_size = $request->txtClearCarSize;
            $lclObjAudit->au_qt_car_cabin_finishing = $request->txtCarCabinFinishing;
            $lclObjAudit->au_qt_car_cabin_door = $request->txtCarCabinDoor;
            $lclObjAudit->au_qt_landing_door = $request->txtLandingDoor;
            $lclObjAudit->au_qt_clear_opening = $request->txtClearOpening;
            $lclObjAudit->au_qt_car_cabin_flooring = $request->txtCarCabinFlooring;
            $lclObjAudit->au_qt_entrance_door_frame = $request->txtEntranceDoorFrame;
            $lclObjAudit->au_qt_safety_system = $request->txtSafetySystem;
            $lclObjAudit->au_qt_major_guide_rails = $request->txtMajorGuideRailsCar;
            $lclObjAudit->au_qt_minor_guide_rails = $request->txtMinorGuideRailCounter;
            $lclObjAudit->au_qt_power_requirement = $request->txtPowerRequirement;
            $lclObjAudit->au_qt_conformity = $request->txtConformity;
            $lclObjAudit->au_qt_list_of_items = $request->txtListofItems;
            $lclObjAudit->au_qt_product_line = $request->txtProductLine;
            $lclObjAudit->au_qt_passenger = $request->txtPassenger;
            $lclObjAudit->au_qt_stops = $request->txtStops;
            $lclObjAudit->au_qt_qty = $request->txtQTY;
            $lclObjAudit->au_qt_price_validity = $request->txtPriceValidity;
            $lclObjAudit->au_qt_handover_validity = $request->txtHandoverValidity;
            $lclObjAudit->au_qt_basic_value = $request->txtBasicValue;
            $lclObjAudit->au_qt_gst = $request->txtGST;
            $lclObjAudit->au_qt_total_price = $request->txtTotalPrice;
            $lclObjAudit->au_qt_user_name = Auth::user()->name;
            $lclObjAudit->au_qt_user_email =Auth::user()->email;
            $lclObjAudit->au_qt_action = "update";

            $lclObjAudit->save();
            return response()->json('Quotation Updated Successfully');

        }
    }

    public function search(Request $request) {

        $data = quotationModel::where('qt_quotation_no', '=', $request->txtQuotationNoSearch)->get();

        return encrypt(json_encode($data));
        
    }

    public function quotationView() {
        $data1 = quotationModel::where('qt_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('quotation_view')->withData($data);
    }

}