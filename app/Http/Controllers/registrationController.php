<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\CRegModel;
use App\collageMasterModel;
use App\departmentMasterModel;
use App\courseMasterModel;
use App\auditCRegModel;


class registrationController extends Controller
{
    public function __construct() {

        $this->middleware("auth");

    }

    public function index() {

        $data1 = CRegModel::where('creg_status', '=', 0)->get();
        $lclCollage = collageMasterModel::select('clg_name')->where('clg_status','=', 0)->get();
        $lclDepartment = departmentMasterModel::select('de_department_name')->where('de_status','=', 0)->get();
	    $lclCourse = courseMasterModel::where('cr_status','=', 0)->get();
        $data = encrypt($data1);
        return view("registration", compact('data', 'lclCollage', 'lclDepartment' , 'lclCourse'));

    }

    public function insert(Request $request) {

     	$lclcheckbox1 = ($request->proId) == "null" ? "" : $request->proId;
        // Remove last commma from the CheckBox
        $lclCheckbox = rtrim($lclcheckbox1, ", ");

        //Unique Id
    	$lclLastID1 = CRegModel::selectRaw('count(*) as total')->first();

         if($lclLastID1->count() >0) {
            
                $lclId = $lclLastID1->total + 1;
                $lclID1 = '000000'.$lclId;
                $lclUniID = 'INFCR0'.$lclId;

               } else{
                $lclUniID = 'INFCR01';

               }

        $lclLocation = "";

        $lclNewImageName = $lclUniID.".jpg";

            move_uploaded_file($_FILES["image"]["tmp_name"],"../../uploaded-images/course/".$lclNewImageName.".jpg");
            $lclLocation = "http://$_SERVER[HTTP_HOST]/uploaded-images/course/".$lclNewImageName.".jpg";

        $lclObj = new CRegModel();

        $lclObj->creg_reg_id = $lclUniID;
        $lclObj->creg_student_fullname = $request->txtCFullName;
        $lclObj->creg_stu_email = $request->txtCEmail;
        $lclObj->creg_stu_phone_no =$request->txtCMobile;
        $lclObj->creg_stu_photo = $lclLocation;
        $lclObj->creg_occupation = $request->selOccupation;
        $lclObj->creg_collage_name = $request->selCollage;
        $lclObj->creg_department = $request->selDepartment;
        $lclObj->creg_semester = $request->selSem;
        $lclObj->creg_working_details = $request->txtWorkDetails;
        $lclObj->creg_course_name = $lclCheckbox;
        $lclObj->creg_duration = $request->txtCDuration;
        $lclObj->creg_reg_date = $request->txtCRegDate;
        $lclObj->creg_total_fees = $request->txtCTotalFees;
        $lclObj->creg_fees_paid = $request->txtCPaidFees;
        $lclObj->creg_fees_bal = $request->txtCBalance;
        $lclObj->creg_user_name = Auth::user()->name;
        $lclObj->creg_user_email = Auth::user()->email;
        $lclObj->save();

        return response()->json('1');
     
    }

    public function update(Request $request) {
    	 $lclcheckbox2 = ($request->proId1) == "null" ? "" : $request->proId1;
        // Remove last commma from the CheckBox
        $lclCheckbox3 = rtrim($lclcheckbox2, ", ");
    	
    	if($request->CimagePath1 == "") {

            // ud_image1
            $lclName1 = explode(".", $_FILES["image1"]["name"]);
            $lclImageName1 = $lclName1[1];
            $lclNewImageName1 = "INFCR0".$request->edit_id."Update.".$lclImageName1;
            move_uploaded_file($_FILES["image1"]["tmp_name"],"../../uploaded-images/course/" . $lclNewImageName1);
            $lclLocation = "http://$_SERVER[HTTP_HOST]/uploaded-images/course/".$lclNewImageName1;

    } else {

            $lclLocation = $request->CimagePath1;

    } 
        $form_data = array(

            'creg_student_fullname' => $request->txtCFullName1,
            'creg_stu_email' => $request->txtCEmail1,
            'creg_stu_phone_no' => $request->txtCMobile1,
            'creg_stu_photo' => $lclLocation,
            'creg_occupation' => $request->selOccupation1,
            'creg_collage_name' => $request->selCollage1,
            'creg_department' => $request->selDepartment1,
            'creg_semester' => $request->selSem1,
            'creg_working_details' => $request->txtWorkDetails1,
            'creg_course_name' => $lclCheckbox3,
            'creg_duration' => $request->txtCDuration1,
            'creg_reg_date' => $request->txtCRegDate1,
            'creg_total_fees' => $request->txtCTotalFees1,
            'creg_fees_paid' => $request->txtCPaidFees1,
            'creg_fees_bal' => $request->txtCBalance1


        );

        CRegModel::wherecreg_id($request->edit_id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'creg_status' => 1

        );
        CRegModel::wherecreg_id($request->id)->update($form_data);
    }

    public function getCourseData(Request $request) {
        $dataTable = CRegModel::where('creg_id', '=', $request->inputVal)->get();
        return encrypt(json_encode($dataTable));
    }
}

