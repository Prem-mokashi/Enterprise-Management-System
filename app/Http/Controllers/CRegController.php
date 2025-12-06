<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\CRegModel;
use App\paymentModel;
use App\CPayModel;
use App\collageMasterModel;
use App\departmentMasterModel;
use App\courseMasterModel;
use App\auditCRegModel;
use App\auditCPayModel;
use App\addressMasterModel;
use App\studentDetailsModel;
use App\smsConfigModel;
use App\smsAccountMasterModel;
use App\auditstudentDetailsModel;
use Illuminate\Support\Facades\Mail;


class CRegController extends Controller
{
    //
    public function __construct() {

        $this->middleware("auth");

    }

    public function index() {

        $data1 = CRegModel::where('creg_status', '!=', 1)->get();
        $data3 = CPayModel::where('cpay_id' , '=' , 'cpay_cg_id')->first();
        $lclCollage = collageMasterModel::select('clg_name')->where('clg_status','=', 0)->get();
        $lclEducation = departmentMasterModel::where('dp_status','=', 0)->groupBy('dp_department_name')->get();
        $lclDepartment = departmentMasterModel::where('dp_status','=', 0)->get();
	    $lclCourse = courseMasterModel::where('cr_status','=', 0)->get();
        $lclCPayment = paymentModel::where('pm_status','=', 0)->get();
        $lclAddress = addressMasterModel::where('adm_status','=', 0)->get();

        $data = encrypt($data1);
        $data2 = encrypt($data3);

        return view("course_reg", compact('data', 'lclCollage', 'lclEducation' , 'lclDepartment', 'lclCourse' , 'lclCPayment' , 'data2', 'lclAddress'))->with('sl_no', 1);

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

               } else {
                $lclUniID = 'INFCR01';
                $lclId = 1;
 
            }
 
    //Inserting Student Photo
        $lclLocation = "";

        $lclNewImageName = $lclUniID.".jpg";

            move_uploaded_file($_FILES["image"]["tmp_name"],"uploaded-images/course/student-photo/".$lclNewImageName.".jpg");
            $lclLocation = "../infysky_modules/uploaded-images/course/student-photo/".$lclNewImageName.".jpg";

       

        $lclObj = new CRegModel();
        $lclObj1 = new CPayModel();
        $lclObjAudit = new auditCRegModel();
        $lclObjAudit1 = new auditCPayModel(); 
        $lclStudentDetails = new studentDetailsModel();
        $lclStudentDetailsAudit = new auditstudentDetailsModel();

        //Feedback URL link
        $lclFeedbackLink = "../infysky_modules/feedback_login?regtype=1&reg=".$lclCheckbox;

          // course_registration table insertion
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
        $lclObj->creg_company_name = $request->selCompanyAddress;
        $lclObj->creg_gstin = $request->txtGstin;
        $lclObj->creg_email = $request->txtEmail;
        $lclObj->creg_contact = $request->txtContact;
        $lclObj->creg_company_address = $request->txtCompanyAddress;
        $lclObj->creg_area = $request->txtArea;
        $lclObj->creg_city = $request->txtCity;
        $lclObj->creg_pincode = $request->txtPinCode;
        $lclObj->creg_state = $request->txtState;
        $lclObj->creg_country = $request->txtCountry;
        $lclObj->creg_per_area = $request->txtPerArea;
        $lclObj->creg_per_city = $request->txtPerCity;
        $lclObj->creg_per_pincode = $request->txtPerPinCode;
        $lclObj->creg_per_state = $request->txtPerState;
        $lclObj->creg_per_country = $request->txtPerCountry;
        $lclObj->creg_course_name = $lclCheckbox;
        $lclObj->creg_duration = $request->txtCDuration;
        $lclObj->creg_reg_date = $request->txtCRegDate;
        $lclObj->creg_reg_status = $request->selRegStatus;
        $lclObj->creg_feedback_link = $lclFeedbackLink;
        $lclObj->creg_total_fees = $request->txtCTotalFees;
        $lclObj->creg_fees_paid = $request->txtCPaidFees;
        $lclObj->creg_fees_bal = $request->txtCBalance;
        $lclObj->creg_user_name = Auth::user()->name;
        $lclObj->creg_user_email = Auth::user()->email;

        //Registration mail sending
        $to_name = "Course Registration";
            // $to_email = $request->selManagers;
            $to_email = $request->txtCEmail;
            $data = array(  'name'=>'Dear sir/madam,',
                            'body' => "Thank you for Course Registration your ID is " . $lclUniID . " and Registration Date is " . $request->txtCRegDate
                          );

                   
              Mail::send('emails.mail', $data, function($message) use ($to_name, $to_email) {
              $message->to($to_email, $to_name)
              ->subject('Notification from Registration');
              $message->from('infysky.test@gmail.com', 'Notification from Registration');
              });

          // payment table insertion
        // Inserting Payment Image
        $lclCPLocation = "";
        if($request->selCPayMode != "") {

            if($request->CPimagePath == ""){
            $lclCPNewImageName = $lclUniID.".jpg";

                move_uploaded_file($_FILES["cpimage"]["tmp_name"],"uploaded-images/course/payment/".$lclCPNewImageName.".jpg");
                $lclCPLocation = "../infysky_modules/uploaded-images/course/payment/".$lclCPNewImageName.".jpg"; 
            } else{
                $lclCPLocation =  $request->CPimagePath;
            }

            $lclObj1->cpay_cg_id = $lclId;
            $lclObj1->cpay_payment_mode = $request->selCPayMode;
            $lclObj1->cpay_transaction_id = $request->txtCTranId;
            $lclObj1->cpay_pay_date =$request->txtCPayDate;
            $lclObj1->cpay_amount = $request->txtCPayAmount;
            $lclObj1->cpay_pay_image = $lclCPLocation;
            $lclObj1->cpay_user_name = Auth::user()->name;
            $lclObj1->cpay_user_email = Auth::user()->email;
        }

          // audit_course_registration table insertion
        $lclObjAudit->au_creg_reg_id = $lclUniID;
        $lclObjAudit->au_creg_student_fullname = $request->txtCFullName;
        $lclObjAudit->au_creg_stu_email = $request->txtCEmail;
        $lclObjAudit->au_creg_stu_phone_no =$request->txtCMobile;
        $lclObjAudit->au_creg_stu_photo = $lclLocation;
        $lclObjAudit->au_creg_occupation = $request->selOccupation;
        $lclObjAudit->au_creg_collage_name = $request->selCollage;
        $lclObjAudit->au_creg_department = $request->selDepartment;
        $lclObjAudit->au_creg_semester = $request->selSem;
        $lclObjAudit->au_creg_working_details = $request->txtWorkDetails;
        $lclObjAudit->au_creg_company_name = $request->selCompanyAddress;
        $lclObjAudit->au_creg_gstin = $request->txtGstin;
        $lclObjAudit->au_creg_email = $request->txtEmail;
        $lclObjAudit->au_creg_contact = $request->txtContact;
        $lclObjAudit->au_creg_company_address = $request->txtCompanyAddress;
        $lclObjAudit->au_creg_area = $request->txtArea;
        $lclObjAudit->au_creg_city = $request->txtCity;
        $lclObjAudit->au_creg_pincode = $request->txtPinCode;
        $lclObjAudit->au_creg_state = $request->txtState;
        $lclObjAudit->au_creg_country = $request->txtCountry;
        $lclObjAudit->au_creg_per_area = $request->txtPerArea;
        $lclObjAudit->au_creg_per_city = $request->txtPerCity;
        $lclObjAudit->au_creg_per_pincode = $request->txtPerPinCode;
        $lclObjAudit->au_creg_per_state = $request->txtPerState;
        $lclObjAudit->au_creg_per_country = $request->txtPerCountry;
        $lclObjAudit->au_creg_course_name = $lclCheckbox;
        $lclObjAudit->au_creg_duration = $request->txtCDuration;
        $lclObjAudit->au_creg_reg_date = $request->txtCRegDate;
        $lclObjAudit->au_creg_feedback_link = $lclFeedbackLink;
        $lclObjAudit->au_creg_reg_status = $request->selRegStatus;
        $lclObjAudit->au_creg_total_fees = $request->txtCTotalFees;
        $lclObjAudit->au_creg_fees_paid = $request->txtCPaidFees;
        $lclObjAudit->au_creg_fees_bal = $request->txtCBalance;
        $lclObjAudit->au_creg_user_name = Auth::user()->name;
        $lclObjAudit->au_creg_user_email = Auth::user()->email;
        $lclObjAudit->au_creg_action = "add";

          // audit_payment table insertion
        $lclObjAudit1->au_cpay_cg_id = $lclId;
        $lclObjAudit1->au_cpay_payment_mode = $request->selCPayMode;
        $lclObjAudit1->au_cpay_transaction_id = $request->txtCTranId;
        $lclObjAudit1->au_cpay_pay_date =$request->txtCPayDate;
        $lclObjAudit1->au_cpay_amount = $request->txtCPayAmount;
        $lclObjAudit1->au_cpay_pay_image = $lclCPLocation;
        $lclObjAudit1->au_cpay_user_name = Auth::user()->name;
        $lclObjAudit1->au_cpay_user_email = Auth::user()->email;
        $lclObjAudit1->au_cpay_action = "add";

        // $lclStudentDetails->sd_fd_id = $lclId;
        $lclStudentDetails->sd_name = $request->txtCFullName;
        $lclStudentDetails->sd_email = $request->txtCEmail;
        $lclStudentDetails->sd_mobile_no = $request->txtCMobile;
        $lclStudentDetails->sd_qualification = $request->selOccupation;
        $lclStudentDetails->sd_college_name = $request->selCollage;
        $lclStudentDetails->sd_department = $request->selDepartment;
        $lclStudentDetails->sd_sem = $request->selSem;
        $lclStudentDetails->sd_working_details = $request->txtWorkDetails; 
        $lclStudentDetails->sd_reg_date = $request->txtCRegDate; 
        $lclStudentDetails->sd_user_name = Auth::user()->name;
        $lclStudentDetails->sd_user_email = Auth::user()->email;
        $lclStudentDetails->save();

        $lclStudentDetailsAudit->au_sd_name = $request->txtCFullName;
        $lclStudentDetailsAudit->au_sd_email = $request->txtCEmail;
        $lclStudentDetailsAudit->au_sd_mobile_no =$request->txtCMobile;
        $lclStudentDetailsAudit->au_sd_qualification = $request->selOccupation;
        $lclStudentDetailsAudit->au_sd_college_name = $request->selCollage;
        $lclStudentDetailsAudit->au_sd_department = $request->selDepartment;
        $lclStudentDetailsAudit->au_sd_sem = $request->selSem;
        $lclStudentDetailsAudit->au_sd_working_details = $request->txtWorkDetails; 
        $lclStudentDetailsAudit->au_sd_reg_date = $request->txtCRegDate; 
        $lclStudentDetailsAudit->au_sd_user_name = Auth::user()->name;
        $lclStudentDetailsAudit->au_sd_user_email = Auth::user()->email;
        $lclStudentDetailsAudit->au_sd_action = "add";
        $lclStudentDetailsAudit->save();

        $lclObjAudit->save();
        $lclObjAudit1->save();
        $lclObj1->save();
        $lclObj->save();

    //     //Registration Sms Sending
    //     $mobileNumber = $request->txtCMobile;
    //     $lclMessage = "Thank you for Course Registration your ID is " . $lclUniID . " and Registration Date is " . $request->txtCRegDate;

    //     $lclActiveAccount = smsConfigModel::select("msg_account_name")->where('msg_status','=', 0)->first();
    //     $lclAccount = smsAccountMasterModel::where('ac_email_id','=', $lclActiveAccount->msg_account_name)->first();
    //     $lclAuthKey = $lclAccount->ac_auth_key;
    //     $lclAccount->ac_msg_provider_name;

    //     $lclUserId = $lclAccount->ac_email_id;
    //     $lclUserPassword = $lclAccount->ac_password;

    //   // check message provider

    //   switch ($lclAccount->ac_msg_provider_name) {
    //       case "msg91":
    //             return $this->msg91($mobileNumber, $lclMessage, $lclAuthKey);
    //             break;

    //       case "TextLocal":
    //             return $this->TextLocal($mobileNumber, $lclMessage, $lclAuthKey);
    //             break;

    //      case "GupShup":
    //             return $this->GupShup($mobileNumber, $lclMessage, $lclAuthKey, $lclUserId, $lclUserPassword);
    //             break;

    //      case "SpringEdge":
    //             return $this->SpringEdge($mobileNumber, $lclMessage, $lclAuthKey);
    //             break;

    //      case "Kaleyra":
    //             return $this->Kaleyra($mobileNumber, $lclMessage, $lclAuthKey);
    //             break;

    //     case "TwoFactor":
    //             return $this->TwoFactor($mobileNumber, $lclMessage, $lclAuthKey);
    //             break;
          
    //   }
    
    //     return response()->json('1');
     
    // }

    // public function msg91($paramMobileNo, $paramMessage, $paramAuthKey) {
    //         //sms sending
    //         $authKey = $paramAuthKey;

    //         //Multiple mobiles numbers separated by comma
    //         $mobileNumber = $paramMobileNo;

    //         //Sender ID,While using route4 sender id should be 6 characters long.
    //         $senderId = "INFREG";

    //         //Your message to send, Add URL encoding here.
    //         // $lclMessage = "Thank you for Course Registration your ID is " . $lclUniID . " and Registration Date is " . $request->txtCRegDate;
    //         $lclMessage = $paramMessage;
    //         $message = urlencode($lclMessage);

    //         //Define route 
    //         $route = "4";
    //         //Prepare you post parameters
    //         $postData = array(
    //             'authkey' => $authKey,
    //             'mobiles' => $mobileNumber,
    //             'message' => $message,
    //             'sender'  => $senderId,
    //             'route'   => $route
    //         );

    //         //API URL
    //         $url = "http://api.msg91.com/api/sendhttp.php";

    //         // init the resource
    //         $ch = curl_init();
    //               curl_setopt_array($ch, array(
    //               CURLOPT_URL => $url,
    //               CURLOPT_RETURNTRANSFER => true,
    //               CURLOPT_POST => true,
    //               CURLOPT_POSTFIELDS => $postData
    //             //,CURLOPT_FOLLOWLOCATION => true
    //         ));


    //         //Ignore SSL certificate verification
    //         curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    //         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);


    //         //get response
    //         $output = curl_exec($ch);

    //         //Print error if any
    //         if(curl_errno($ch))
    //         {
    //             echo 'error:' . curl_error($ch);
    //         }

    //         curl_close($ch);
    //         return response()->json('1');
    // }

    // public function TextLocal($paramMobileNo, $paramMessage, $paramAuthKey) {
    //         $apiKey =  $paramAuthKey;
    //         // Message details
    //         $numbers = $paramMobileNo;
    //         $sender = urlencode(‘TXTLCL’);
    //         $message = $paramMessage;
             
    //         $numbers = implode(‘,’, $numbers);
             
    //         // Prepare data for POST request
    //         $data = array(‘apikey’ => $apiKey, 'numbers' => $numbers, “sender” => $sender, “message” => $message);
    //         // Send the POST request with cURL
    //         $ch = curl_init('https://api.textlocal.in/send/');
    //         curl_setopt($ch, CURLOPT_POST, true);
    //         curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    //         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //         $response = curl_exec($ch);
    //         curl_close($ch);
    //         // Process your response here
    //         // echo $response;
    //         return response()->json('1');

    // }

    // public function GupShup($paramMobileNo, $paramMessage, $paramAuthKey, $paramUserID, $paramUserPassword) {
    //     $request =""; //initialise the request variable
    //     $param[method]= "sendMessage";
    //     $param[send_to] = $paramMobileNo;
    //     $param[msg] = $paramMessage;
    //     $param[userid] = $paramUserID;
    //     $param[password] = $paramUserPassword;
    //     $param[v] = "1.1";
    //     $param[msg_type] = "TEXT"; //Can be "FLASH”/"UNICODE_TEXT"/”BINARY”
    //     $param[auth_scheme] = "PLAIN";
    //     //Have to URL encode the values
    //     foreach($param as $paramAuthKey=>$val) {
    //     $request.= $paramAuthKey."=".urlencode($val);
    //     //we have to urlencode the values
    //     $request.= "&";
    //     //append the ampersand (&) sign after each
    //     // parameter/value pair
    //     }
    //     $request = substr($request, 0, strlen($request)-1);
    //     //remove final (&) sign from the request
    //     $url =
    //     "http://enterprise.smsgupshup.com/GatewayAPI/rest?".$request;
    //     $ch = curl_init($url);
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     $curl_scraped_page = curl_exec($ch);
    //     curl_close($ch);
    //     // echo $curl_scraped_page;
    //     return response()->json('1');
    // }

    // public function SpringEdge($paramMobileNo, $paramMessage, $paramAuthKey) {
    //     $message = $paramMessage;
    //     $sender = 'SEDEMO'; 
    //     $apikey = $paramAuthKey;
    //     $baseurl = 'https://instantalerts.co/api/web/send?apikey='.$apikey;

    //     $url = $baseurl.'&sender='.$sender.'&to='.$paramMobileNo.'&message='.$message;    
    //     $ch = curl_init();
    //     curl_setopt($ch, CURLOPT_POST, false);
    //     curl_setopt($ch, CURLOPT_URL, $url);
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     $response = curl_exec($ch);
    //     curl_close($ch);

    //     // Use file get contents when CURL is not installed on server.
    //     if(!$response){
    //         $response = file_get_contents($url);
    //     }

    //     return response()->json('1');
    // }

    // public function Kaleyra($paramMobileNo, $paramMessage, $paramAuthKey) {
    //     $curl = curl_init();

    //     curl_setopt_array($curl, array(
    //       CURLOPT_URL => "https://api-global.kaleyra.com/v4/?api_key=$paramAuthKey&message=$paramMessage%20to%20Kaleyra%20API&sender=KALERA&to=$paramMobileNo&method=sms",
    //       CURLOPT_RETURNTRANSFER => true,
    //       CURLOPT_ENCODING => "",
    //       CURLOPT_MAXREDIRS => 10,
    //       CURLOPT_TIMEOUT => 0,
    //       CURLOPT_FOLLOWLOCATION => true,
    //       CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //       CURLOPT_CUSTOMREQUEST => "GET",
    //     ));

    //     $response = curl_exec($curl);

    //     curl_close($curl);
    //     // echo $response;
    //     return response()->json('1');
    // }

    // public function TwoFactor($paramMobileNo, $paramMessage, $paramAuthKey) {
    //       curl_setopt_array($curl, array(
    //       CURLOPT_URL => "http://2factor.in/API/V1/{api_key}/ADDON_SERVICES/SEND/TSMS",
    //       CURLOPT_RETURNTRANSFER => true,
    //       CURLOPT_ENCODING => "",
    //       CURLOPT_MAXREDIRS => 10,
    //       CURLOPT_TIMEOUT => 30,
    //       CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //       CURLOPT_CUSTOMREQUEST => "POST",
    //       CURLOPT_POSTFIELDS => "{\"From\": \"{SenderId}\",\"To\": \"{$paramMobileNo}\", \"Msg\": \"{$paramMessage}\", \"SendAt\": \"{OptionScheduleTime}\"}",
    //     ));

    //     $response = curl_exec($curl);
    //     $err = curl_error($curl);

    //     curl_close($curl);

    //     if ($err) {
    //       echo "cURL Error #:" . $err;
    //     } else {
    //       // echo $response;
    //     }  

        return response()->json('1');
    }

    public function update(Request $request) {
    	 $lclcheckbox2 = ($request->proId1) == "null" ? "" : $request->proId1;
        // Remove last commma from the CheckBox
        $lclCheckbox3 = rtrim($lclcheckbox2, ", ");
    	
    //Updating Student Photo
        if($request->CimagePath1 == "") {

            // ud_image1
            $lclName1 = explode(".", $_FILES["image1"]["name"]);
            $lclImageName1 = $lclName1[1];
            $lclNewImageName1 = "INFCR0".$request->edit_id."Update.".$lclImageName1;
            move_uploaded_file($_FILES["image1"]["tmp_name"],"uploaded-images/course/student-photo/" . $lclNewImageName1);
            $lclLocation = "../infysky_modules/uploaded-images/course/student-photo/".$lclNewImageName1;

    } else {

            $lclLocation = $request->CimagePath1;

    } 

      //Updating Course_Registration Details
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
            'creg_company_name' => $request->selCompanyAddress1,
            'creg_gstin' => $request->txtGstin1,
            'creg_email' => $request->txtEmail1,
            'creg_contact' => $request->txtContact1,
            'creg_company_address' => $request->txtCompanyAddress1,
            'creg_area' => $request->txtArea1,
            'creg_city' => $request->txtCity1,
            'creg_pincode' => $request->txtPinCode1,
            'creg_state' => $request->txtState1,
            'creg_country' => $request->txtCountry1,
            'creg_per_area' => $request->txtPerArea1,
            'creg_per_city' => $request->txtPerCity1,
            'creg_per_pincode' => $request->txtPerPinCode1,
            'creg_per_state' => $request->txtPerState1,
            'creg_per_country' => $request->txtPerCountry1,
            'creg_course_name' => $lclCheckbox3,
            'creg_duration' => $request->txtCDuration1,
            'creg_reg_date' => $request->txtCRegDate1,
            'creg_reg_status' => $request->selRegStatus1,
            'creg_total_fees' => $request->txtCTotalFees1,
            'creg_fees_paid' => $request->txtCEPaidFees1,
            'creg_fees_bal' => $request->txtCBalance1


        );

    //Audit table Insertion
        $lclObjAudit = new auditCRegModel();
        $lclObjAudit->au_creg_reg_id = $request->txtCUniqueId1;
        $lclObjAudit->au_creg_student_fullname = $request->txtCFullName1;
        $lclObjAudit->au_creg_stu_email = $request->txtCEmail1;
        $lclObjAudit->au_creg_stu_phone_no =$request->txtCMobile1;
        $lclObjAudit->au_creg_stu_photo = $lclLocation;
        $lclObjAudit->au_creg_occupation = $request->selOccupation1;
        $lclObjAudit->au_creg_collage_name = $request->selCollage1;
        $lclObjAudit->au_creg_department = $request->selDepartment1;
        $lclObjAudit->au_creg_semester = $request->selSem1;
        $lclObjAudit->au_creg_working_details = $request->txtWorkDetails1;
        $lclObjAudit->au_creg_company_name = $request->selCompanyAddress1;
        $lclObjAudit->au_creg_gstin = $request->txtGstin1;
        $lclObjAudit->au_creg_email = $request->txtEmail1;
        $lclObjAudit->au_creg_contact = $request->txtContact1;
        $lclObjAudit->au_creg_company_address = $request->txtCompanyAddress1;
        $lclObjAudit->au_creg_area = $request->txtArea1;
        $lclObjAudit->au_creg_city = $request->txtCity1;
        $lclObjAudit->au_creg_pincode = $request->txtPinCode1;
        $lclObjAudit->au_creg_state = $request->txtState1;
        $lclObjAudit->au_creg_country = $request->txtCountry1;
        $lclObjAudit->au_creg_per_area = $request->txtPerArea1;
        $lclObjAudit->au_creg_per_city = $request->txtPerCity1;
        $lclObjAudit->au_creg_per_pincode = $request->txtPerPinCode1;
        $lclObjAudit->au_creg_per_state = $request->txtPerState1;
        $lclObjAudit->au_creg_per_country = $request->txtPerCountry1;
        $lclObjAudit->au_creg_course_name = $lclCheckbox3;
        $lclObjAudit->au_creg_duration = $request->txtCDuration1;
        $lclObjAudit->au_creg_reg_date = $request->txtCRegDate1;
        $lclObjAudit->au_creg_reg_status = $request->selRegStatus1;
        $lclObjAudit->au_creg_total_fees = $request->txtCTotalFees1;
        $lclObjAudit->au_creg_fees_paid = $request->txtCEPaidFees1;
        $lclObjAudit->au_creg_fees_bal = $request->txtCBalance1;
        $lclObjAudit->au_creg_user_name = Auth::user()->name;
        $lclObjAudit->au_creg_user_email = Auth::user()->email;
        $lclObjAudit->au_creg_action = "edit";
        $lclObjAudit->save();

        $lclStudentDetails = new studentDetailsModel(); 
        $lclStudentDetails->sd_name = $request->txtCFullName1;
        $lclStudentDetails->sd_email = $request->txtCEmail1;
        $lclStudentDetails->sd_mobile_no = $request->txtCMobile1;
        $lclStudentDetails->sd_qualification = $request->selOccupation1;
        $lclStudentDetails->sd_college_name = $request->selCollage1;
        $lclStudentDetails->sd_department = $request->selDepartment1;
        $lclStudentDetails->sd_sem = $request->selSem1;
        $lclStudentDetails->sd_working_details = $request->txtWorkDetails1;
        $lclStudentDetails->sd_reg_date = $request->txtCRegDate1; 
        $lclStudentDetails->sd_user_name = Auth::user()->name;
        $lclStudentDetails->sd_user_email = Auth::user()->email;
        $lclStudentDetails->save();

        $lclStudentDetailsAudit = new auditstudentDetailsModel();
        $lclStudentDetailsAudit->au_sd_name = $request->txtCFullName1;
        $lclStudentDetailsAudit->au_sd_email = $request->txtCEmail1;
        $lclStudentDetailsAudit->au_sd_mobile_no =$request->txtCMobile1;
        $lclStudentDetailsAudit->au_sd_qualification = $request->selOccupation1;
        $lclStudentDetailsAudit->au_sd_college_name = $request->selCollage1;
        $lclStudentDetailsAudit->au_sd_department = $request->selDepartment1;
        $lclStudentDetailsAudit->au_sd_sem = $request->selSem1;
        $lclStudentDetailsAudit->au_sd_working_details = $request->txtWorkDetails1; 
        $lclStudentDetailsAudit->au_sd_reg_date = $request->txtCRegDate1; 
        $lclStudentDetailsAudit->au_sd_user_name = Auth::user()->name;
        $lclStudentDetailsAudit->au_sd_user_email = Auth::user()->email;
        $lclStudentDetailsAudit->au_sd_action = "edit";
        $lclStudentDetailsAudit->save();

    //adding Payment Details
        if($request->selCPayMode1 != ""){
            if($request->CPimagePath1 == "") {  

        $lclCpName1 = explode(".", $_FILES["cpimage1"]["name"]);
        $lclCPImageName1 = $lclCpName1[1];
        $lclCPNewImageName1 = "INFCR0".$request->edit_id."Update.".$lclCPImageName1;
            move_uploaded_file($_FILES["cpimage1"]["tmp_name"],"uploaded-images/course/payment/" . $lclCPNewImageName1);
        $lclCPLocation = "../infysky_modules/uploaded-images/course/payment/".$lclCPNewImageName1;
       } else {
             $lclCPLocation = "";
        }

        //payment insertion
        $lclObj1 = new CPayModel();

        $lclObj1->cpay_cg_id = $request->edit_id;
        $lclObj1->cpay_payment_mode = $request->selCPayMode1;
        $lclObj1->cpay_transaction_id = $request->txtCTranId1;
        $lclObj1->cpay_pay_date =$request->txtCPayDate1;
        $lclObj1->cpay_amount = $request->txtCPayAmount1;
        $lclObj1->cpay_pay_image = $lclCPLocation;
        $lclObj1->cpay_user_name = Auth::user()->name;
        $lclObj1->cpay_user_email = Auth::user()->email;
        $lclObj1->save();

    //Audit Payment Insertion
        $lclObjAudit1 = new auditCPayModel();
        $lclObjAudit1->au_cpay_cg_id = $request->edit_id;
        $lclObjAudit1->au_cpay_payment_mode = $request->selCPayMode1;
        $lclObjAudit1->au_cpay_transaction_id = $request->txtCTranId1;
        $lclObjAudit1->au_cpay_pay_date =$request->txtCPayDate1;
        $lclObjAudit1->au_cpay_amount = $request->txtCPayAmount1;
        $lclObjAudit1->au_cpay_pay_image = $lclCPLocation;
        $lclObjAudit1->au_cpay_user_name = Auth::user()->name;
        $lclObjAudit1->au_cpay_user_email = Auth::user()->email;
        $lclObjAudit1->au_cpay_action = "edit";
        $lclObjAudit1->save();

       
    }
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

        $data1 = CRegModel::where('creg_id', '=', $request->id)->first();
        $data1->creg_id;
        $lclObjAudit = new auditCRegModel();
         // audit table insertion
        $lclObjAudit->au_creg_reg_id = $data1->creg_reg_id;
        $lclObjAudit->au_creg_student_fullname = $data1->creg_student_fullname;
        $lclObjAudit->au_creg_stu_email = $data1->creg_stu_email;
        $lclObjAudit->au_creg_stu_phone_no =$data1->creg_stu_phone_no;
        $lclObjAudit->au_creg_stu_photo = $data1->creg_stu_photo;
        $lclObjAudit->au_creg_occupation = $data1->creg_occupation;
        $lclObjAudit->au_creg_collage_name = $data1->creg_collage_name;
        $lclObjAudit->au_creg_department = $data1->creg_department;
        $lclObjAudit->au_creg_semester = $data1->creg_semester;
        $lclObjAudit->au_creg_working_details = $data1->creg_working_details;
        $lclObjAudit->au_creg_course_name = $data1->creg_course_name;
        $lclObjAudit->au_creg_company_name = $data1->creg_company_name;
        $lclObjAudit->au_creg_gstin = $data1->creg_gstin;
        $lclObjAudit->au_creg_email = $data1->creg_email;
        $lclObjAudit->au_creg_contact = $data1->creg_contact;
        $lclObjAudit->au_creg_company_address = $data1->creg_company_address;
        $lclObjAudit->au_creg_duration = $data1->creg_duration;
        $lclObjAudit->au_creg_reg_date = $data1->creg_reg_date;
        $lclObjAudit->au_creg_total_fees = $data1->creg_total_fees;
        $lclObjAudit->au_creg_fees_paid = $data1->creg_fees_paid;
        $lclObjAudit->au_creg_fees_bal = $data1->creg_fees_bal;
        $lclObjAudit->au_creg_user_name = Auth::user()->name;
        $lclObjAudit->au_creg_user_email = Auth::user()->email;
        $lclObjAudit->au_creg_action = "delete";
        $lclObjAudit->save();
    }

    //geting Course Data For editing
    public function getCourseData(Request $request) {
        $dataTable = CRegModel::where('creg_id', '=', $request->inputVal)->get();
        return encrypt(json_encode($dataTable));
    }

   //geting Course Payment Data For editing
    public function getCoursePaymentData(Request $request) {
        $dataTable = CPayModel::where('cpay_cg_id', '=', $request->edit_id)->orderBy('cpay_pay_date' , 'DESC')->get();
        return encrypt(json_encode($dataTable));
    }

    //updating payment image
    public function UpdatePaymentTransactionImage(Request $request) {
         $lclName1 = explode(".", $_FILES["cphimage1"]["name"]);
        $lclImageName1 = $lclName1[1];
        $lclNewImageName1 = "INFCR0".$request->payment_edit_id."Update.".$lclImageName1;
        move_uploaded_file($_FILES["cphimage1"]["tmp_name"],"uploaded-images/course/payment/" . $lclNewImageName1);
        $lclCPHLocation = "../infysky_modules/uploaded-images/course/payment/".$lclNewImageName1;

        $form_data = array(
            'cpay_pay_image' => $lclCPHLocation

        );
        CPayModel::wherecpay_id($request->payment_edit_id)->update($form_data);

        return encrypt(json_encode('1'));
    }

    //audit_course_reg
    public function CourseRegView(){
        $data1 = auditCRegModel::where('au_creg_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('audit_course_reg')->withData($data)->with('sl_no', 1);
    }

    //audit_course_payment
    public function CoursePaymentView(){
        $data1 = auditCPayModel::where('au_cpay_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('audit_course_payment')->withData($data);
    }

    //geting company address
    public function searchAddress(Request $request) {
        $data = addressMasterModel::where('adm_status', '=', 0)->where('adm_company_name', '=', $request->selCompanyAddress)->get();

        return encrypt(json_encode($data));
    }
    
    //sending feedback Url 
    public function smsDetails(Request $request) {

        $lclFeedbackLink = CRegModel::where('creg_id', '=', $request->inputVal)->first();

        $lclStudentEmail = CRegModel::selectRaw('creg_stu_email AS studentEmail')->first();
  
         // //URL through sms sending
         //    $authKey = "189678ATYLB2IE0rc5a40d957";

         //    //Multiple mobiles numbers separated by comma
         //    $mobileNumber = $request->txtCMobile;

         //    //Sender ID,While using route4 sender id should be 6 characters long.
         //    $senderId = "INFREG";

         //    //Your message to send, Add URL encoding here.
         //    $lclMessage = "Thank you for Course Registration your ID is " . $lclUniID . " and Registration Date is " . $request->txtCRegDate;
         //    $message = urlencode($lclMessage);

         //    //Define route 
         //    $route = "4";
         //    //Prepare you post parameters
         //    $postData = array(
         //        'authkey' => $authKey,
         //        'mobiles' => $mobileNumber,
         //        'message' => $message,
         //        'sender'  => $senderId,
         //        'route'   => $route
         //    );

         //    //API URL
         //    $url = "http://api.msg91.com/api/sendhttp.php";

         //    // init the resource
         //    $ch = curl_init();
         //          curl_setopt_array($ch, array(
         //          CURLOPT_URL => $url,
         //          CURLOPT_RETURNTRANSFER => true,
         //          CURLOPT_POST => true,
         //          CURLOPT_POSTFIELDS => $postData
         //        //,CURLOPT_FOLLOWLOCATION => true
         //    ));


         //    //Ignore SSL certificate verification
         //    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
         //    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);


         //    //get response
         //    $output = curl_exec($ch);

         //    //Print error if any
         //    if(curl_errno($ch))
         //    {
         //        echo 'error:' . curl_error($ch);
         //    }

         //    curl_close($ch);

        // echo  $request->txtCEmail;

      //URL Through mail sending
        $to_name = "Course Registration";
        $aLink = $lclFeedbackLink->creg_feedback_link;
        $link = 'Give your valuable Feedback Here';
        $to_email = $lclStudentEmail->studentEmail;
            // $to_email = "infysky.test@gmail.com";
        $data = array(  'name'=>'Hi,',
                            'aLink'=> $aLink,
                            'body' => $link
                    );

                   
              Mail::send('emails.mail_feedback_link', $data, function($message) use ($to_name, $to_email) {
              $message->to($to_email, $to_name)
              ->subject('Notification from Course Registration');
              $message->from('infysky.test@gmail.com', 'Notification from Course Registration');
              });

        // updating status = 3 after sending feedback url
        $form_data = array(
            'creg_status' => 3

        );

        CRegModel::wherecreg_id($request->inputVal)->update($form_data);
        return response()->json('1');
     
        
    }
}


