<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\IRegModel;
use App\IPayModel;
use App\paymentModel;
use App\auditIRegModel;
use App\auditIPayModel;
use App\collageMasterModel;
use App\departmentMasterModel;
use App\addressMasterModel;
use App\studentDetailsModel;
use App\auditstudentDetailsModel;
use App\smsConfigModel;
use App\smsAccountMasterModel;
use App\courseMasterModel;

use Illuminate\Support\Facades\Mail;


class IRegController extends Controller
{
    //
    public function __construct() {

        $this->middleware("auth");

    }

    public function index() {

       $data1 = IRegModel::where('in_status', '!=', 1)->get();
       $data3 = IPayModel::where('ipay_id' , '=' , 'ipay_ig_id')->first();
       $lclCPayment = paymentModel::where('pm_status','=', 0)->get();
       $lclEducation = departmentMasterModel::select("dp_higher_education")->where('dp_status','=', 0)->get();
       $lclDepartment = departmentMasterModel::select("dp_department_name")->where('dp_status','=', 0)->get();
       $lclCollage = collageMasterModel::select('clg_name')->where('clg_status','=', 0)->get();
       $lclCourse = courseMasterModel::where('cr_status','=', 0)->get();
       $lclAddress = addressMasterModel::where('adm_status','=', 0)->get();
       $data = encrypt($data1);
       $data2 = encrypt($data3);
        return view("internship_reg", compact('data' , 'lclCPayment' , 'data2', 'lclCollage', 'lclAddress', 'lclEducation', 'lclDepartment', 'lclCourse'))->with('sl_no', 1);

    }

    public function insert(Request $request) {

         //Unique Id
        $lclLastID1 = IRegModel::selectRaw('count(*) as total')->first();

         if($lclLastID1->count() >0) {
            
                $lclId = $lclLastID1->total + 1;
                $lclID1 = '000000'.$lclId;
                $lclUniID = 'INFIR0'.$lclId;

               } else{
                $lclUniID = 'INFIR01';
                $lclId = 1;

               }
 
    //Inserting Student Photo
        $lclLocation = "";

        //after putting txtIImage image is inserting
         $request->txtIImage;
            $lclNewImageName = $lclUniID.'.jpg';
            move_uploaded_file($_FILES["intimage"]["tmp_name"],"uploaded-images/internship/student-photo/".$lclNewImageName);
            $lclLocation = "../infysky_modules/uploaded-images/internship/student-photo/".$lclNewImageName;
        
        $lclObj = new IRegModel();
        $lclObj1 = new IPayModel();
        $lclObjAudit = new auditIRegModel();
        $lclObjAudit1 = new auditIPayModel();
        $lclStudentDetails = new studentDetailsModel();
        $lclStudentDetailsAudit = new auditstudentDetailsModel();

        //Feedback URL Link
        $lclFeedbackLink = "../infysky_modules/feedback_login?regtype=2&reg=".$request->selField;


          // course_registration table insertion
        $lclObj->in_reg_id = $lclUniID;
        $lclObj->in_student_fullname = $request->txtIFullName;
        $lclObj->in_stu_email = $request->txtIEmail;
        $lclObj->in_stu_phone_no = $request->txtIMobile;
        $lclObj->in_stu_photo = $lclLocation;
        $lclObj->in_field_name = $request->selField;
        $lclObj->in_clg_name = $request->selCollage;
        $lclObj->in_department = $request->selDepartment;
        $lclObj->in_semester = $request->selSem;
        $lclObj->in_company_name = $request->selCompanyAddress;
        $lclObj->in_gstin = $request->txtGstin;
        $lclObj->in_email = $request->txtEmail;
        $lclObj->in_contact = $request->txtContact;
        $lclObj->in_company_address = $request->txtCompanyAddress;
        $lclObj->in_area = $request->txtArea;
        $lclObj->in_city = $request->txtCity;
        $lclObj->in_pincode = $request->txtPinCode;
        $lclObj->in_state = $request->txtState;
        $lclObj->in_country = $request->txtCountry;
        $lclObj->in_per_area = $request->txtPerArea;
        $lclObj->in_per_city = $request->txtPerCity;
        $lclObj->in_per_pincode = $request->txtPerPinCode;
        $lclObj->in_per_state = $request->txtPerState;
        $lclObj->in_per_country = $request->txtPerCountry;
        $lclObj->in_internship_plan = $request->txtIntPlan;
        $lclObj->in_duration = $request->txtIDuration;
        $lclObj->in_reg_date = $request->txtIRegDate;
        $lclObj->in_feedback_link = $lclFeedbackLink;
        $lclObj->in_reg_status = $request->selRegStatus;
        $lclObj->in_total_fees = $request->txtITotalFees;
        $lclObj->in_fees_paid = $request->txtIPaidFees;
        $lclObj->in_fees_bal = $request->txtIBalance;
        $lclObj->in_user_name = Auth::user()->name;
        $lclObj->in_user_email = Auth::user()->email;

        //Registartion mail sending
          $to_name = "Internship Registration";
            // $to_email = $request->selManagers;
            $to_email = $request->txtIEmail;
            $data = array(  'name'=>'Hi,',
                            'body' => "Thank you for Internship Registration your ID is " . $lclUniID . " and Registration Date is " . $request->txtIRegDate
                          );
     
              Mail::send('emails.mail', $data, function($message) use ($to_name, $to_email) {
              $message->to($to_email, $to_name)
              ->subject('Notification from Registration');
              $message->from('infysky.test@gmail.com', 'Notification from Registration');
              });

          // audit_internship_registration table insertion
        $lclObjAudit->au_in_reg_id = $lclUniID;
        $lclObjAudit->au_in_student_fullname = $request->txtIFullName;
        $lclObjAudit->au_in_stu_email = $request->txtIEmail;
        $lclObjAudit->au_in_stu_phone_no = $request->txtIMobile;
        $lclObjAudit->au_in_stu_photo = $lclLocation;
        $lclObjAudit->au_in_field_name = $request->selField;
        $lclObjAudit->au_in_clg_name = $request->selCollage;
        $lclObjAudit->au_in_department = $request->selDepartment;
        $lclObjAudit->au_in_semester = $request->selSem;
        $lclObjAudit->au_in_company_name = $request->selCompanyAddress;
        $lclObjAudit->au_in_gstin = $request->txtGstin;
        $lclObjAudit->au_in_email = $request->txtEmail;
        $lclObjAudit->au_in_contact = $request->txtContact;
        $lclObjAudit->au_in_company_address = $request->txtCompanyAddress;
        $lclObjAudit->au_in_area = $request->txtArea;
        $lclObjAudit->au_in_city = $request->txtCity;
        $lclObjAudit->au_in_pincode = $request->txtPinCode;
        $lclObjAudit->au_in_state = $request->txtState;
        $lclObjAudit->au_in_country = $request->txtCountry;
        $lclObjAudit->au_in_per_area = $request->txtPerArea;
        $lclObjAudit->au_in_per_city = $request->txtPerCity;
        $lclObjAudit->au_in_per_pincode = $request->txtPerPinCode;
        $lclObjAudit->au_in_per_state = $request->txtPerState;
        $lclObjAudit->au_in_per_country = $request->txtPerCountry;
        $lclObjAudit->au_in_internship_plan = $request->txtIntPlan;
        $lclObjAudit->au_in_duration = $request->txtIDuration;
        $lclObjAudit->au_in_reg_date = $request->txtIRegDate;
        $lclObjAudit->au_in_feedback_link = $lclFeedbackLink;
        $lclObjAudit->au_in_reg_status = $request->selRegStatus;
        $lclObjAudit->au_in_total_fees = $request->txtITotalFees;
        $lclObjAudit->au_in_fees_paid = $request->txtIPaidFees;
        $lclObjAudit->au_in_fees_bal = $request->txtIBalance;
        $lclObjAudit->au_in_user_name = Auth::user()->name;
        $lclObjAudit->au_in_user_email = Auth::user()->email;
        $lclObjAudit->au_in_action = "add";

          // payment table insertion
        // Inserting Payment Image
        $lclIPLocation = "";
        if($request->selIPayMode != ""){
         
         if($request->IPimagePath == "") {
            $lclIPNewImageName = $lclUniID.".jpg";
             move_uploaded_file($_FILES["ipimage"]["tmp_name"],"uploaded-images/internship/payment/".$lclIPNewImageName.".jpg");
            $lclIPLocation = "../infysky_modules/uploaded-images/internship/payment/".$lclIPNewImageName.".jpg";
        } else {
            $lclIPLocation = $request->IPimagePath;
        }

        //payment table insertion
        $lclObj1->ipay_ig_id = $lclId;
        $lclObj1->ipay_payment_mode = $request->selIPayMode;
        $lclObj1->ipay_transaction_id = $request->txtITranId;
        $lclObj1->ipay_pay_date =$request->txtIPayDate;
        $lclObj1->ipay_amount = $request->txtIPayAmount;
        $lclObj1->ipay_pay_image = $lclIPLocation;
        $lclObj1->ipay_user_name = Auth::user()->name;
        $lclObj1->ipay_user_email = Auth::user()->email;

    }
          // audit_payment table insertion
        $lclObjAudit1->au_ipay_ig_id = $lclId;
        $lclObjAudit1->au_ipay_payment_mode = $request->selIPayMode;
        $lclObjAudit1->au_ipay_transaction_id = $request->txtITranId;
        $lclObjAudit1->au_ipay_pay_date =$request->txtIPayDate;
        $lclObjAudit1->au_ipay_amount = $request->txtIPayAmount;
        $lclObjAudit1->au_ipay_pay_image = $lclIPLocation;
        $lclObjAudit1->au_ipay_user_name = Auth::user()->name;
        $lclObjAudit1->au_ipay_user_email = Auth::user()->email;
        $lclObjAudit1->au_ipay_action = "add";

        //student_details table insertion
        $lclStudentDetails->sd_name = $request->txtIFullName;
        $lclStudentDetails->sd_email = $request->txtIEmail;
        $lclStudentDetails->sd_mobile_no = $request->txtIMobile;
        $lclStudentDetails->sd_college_name = $request->selCollage;
        $lclStudentDetails->sd_department = $request->selDepartment;
        $lclStudentDetails->sd_sem = $request->selSem;
        $lclStudentDetails->sd_reg_date = $request->txtIRegDate;  
        $lclStudentDetails->sd_user_name = Auth::user()->name;
        $lclStudentDetails->sd_user_email = Auth::user()->email;
        $lclStudentDetails->save();

        //audit_student_details table insertion
        $lclStudentDetailsAudit->au_sd_name = $request->txtIFullName;
        $lclStudentDetailsAudit->au_sd_email = $request->txtIEmail;
        $lclStudentDetailsAudit->au_sd_mobile_no =$request->txtIMobile;
        $lclStudentDetailsAudit->au_sd_college_name = $request->selCollage;
        $lclStudentDetailsAudit->au_sd_department = $request->selDepartment;
        $lclStudentDetailsAudit->au_sd_sem = $request->selSem;
        $lclStudentDetailsAudit->au_sd_reg_date = $request->txtIRegDate1;  
        $lclStudentDetailsAudit->au_sd_user_name = Auth::user()->name;
        $lclStudentDetailsAudit->au_sd_user_email = Auth::user()->email;
        $lclStudentDetailsAudit->au_sd_action = "add";
        $lclStudentDetailsAudit->save();

        $lclObjAudit->save();
        $lclObjAudit1->save();
        $lclObj1->save();
        $lclObj->save();
     

    //  //Registration SMS sending
    //     $mobileNumber = $request->txtIMobile;

    //     $lclMessage = "Thank you for Internship Registration your ID is " . $lclUniID . " and Registration Date is " . $request->txtIRegDate;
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

    //  public function msg91($paramMobileNo, $paramMessage, $paramAuthKey) {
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
    //     // $param[method]= "sendMessage";
    //     // $param[send_to] = $paramMobileNo;
    //     // $param[msg] = $paramMessage;
    //     // $param[userid] = $paramUserID;
    //     // $param[password] = $paramUserPassword;
    //     // $param[v] = "1.1";
    //     // $param[msg_type] = "TEXT"; //Can be "FLASH”/"UNICODE_TEXT"/”BINARY”
    //     // $param[auth_scheme] = "PLAIN";
    //     // //Have to URL encode the values
    //     // foreach($param as $paramAuthKey=>$val) {
    //     // $request.= $paramAuthKey."=".urlencode($val);
    //     // //we have to urlencode the values
    //     // $request.= "&";
    //     // //append the ampersand (&) sign after each
    //     // // parameter/value pair
    //     // }
    //     // $request = substr($request, 0, strlen($request)-1);
    //     // //remove final (&) sign from the request
    //     // $url =
    //     // "http://enterprise.smsgupshup.com/GatewayAPI/rest?".$request;
    //     // $ch = curl_init($url);
    //     // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     // $curl_scraped_page = curl_exec($ch);
    //     // curl_close($ch);
    //     // // echo $curl_scraped_page;
    //     // return response()->json('1');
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
        
    //Updating Student Photo
        if($request->IimagePath1 == "") {

            // ud_image1
            $lclName1 = explode(".", $_FILES["intimage1"]["name"]);
            $lclImageName1 = $lclName1[1];
            $lclNewImageName1 = "INFIR0".$request->edit_id."Update.".$lclImageName1;
            move_uploaded_file($_FILES["intimage1"]["tmp_name"],"uploaded-images/internship/student-photo/" . $lclNewImageName1);
            $lclLocation = "../infysky_modules/uploaded-images/internship/student-photo/".$lclNewImageName1;

    } else {

            $lclLocation = $request->IimagePath1;

    } 


      //Updating Internship_Registration Details
        $form_data = array(

            'in_student_fullname' => $request->txtIFullName1,
            'in_stu_email' => $request->txtIEmail1,
            'in_stu_phone_no' => $request->txtIMobile1,
            'in_stu_photo' => $lclLocation,
            'in_field_name' => $request->selField1,
            'in_clg_name' => $request->selCollage1,
            'in_department' => $request->selDepartment1,
            'in_semester' => $request->selSem1,
            'in_company_name' => $request->txtCompanyName1,
            'in_gstin' => $request->txtGstin1,
            'in_email' => $request->txtEmail1,
            'in_contact' => $request->txtContact1,
            'in_company_address' => $request->txtCompanyAddress1,
            'in_area' => $request->txtArea1,
            'in_city' => $request->txtCity1,
            'in_pincode' => $request->txtPinCode1,
            'in_state' => $request->txtState1,
            'in_country' => $request->txtCountry1,
            'in_per_area' => $request->txtPerArea1,
            'in_per_city' => $request->txtPerCity1,
            'in_per_pincode' => $request->txtPerPinCode1,
            'in_per_state' => $request->txtPerState1,
            'in_per_country' => $request->txtPerCountry1,           
            'in_internship_plan' => $request->txtIntPlan1,
            'in_duration' => $request->txtIDuration1,
            'in_reg_date' => $request->txtIRegDate1,
            'in_reg_status' => $request->selRegStatus1,
            'in_total_fees' => $request->txtITotalFees1,
            'in_fees_paid' => $request->txtIEPaidFees1,
            'in_fees_bal' => $request->txtIBalance1
        );

    //Audit table Insertion
        $lclObjAudit = new auditIRegModel();
        $lclObjAudit->au_in_reg_id = $request->txtIUniqueId1;
        $lclObjAudit->au_in_student_fullname = $request->txtIFullName1;
        $lclObjAudit->au_in_stu_email = $request->txtIEmail1;
        $lclObjAudit->au_in_stu_phone_no = $request->txtIMobile1;
        $lclObjAudit->au_in_stu_photo = $lclLocation;
        $lclObjAudit->au_in_field_name = $request->selField1;
        $lclObjAudit->au_in_clg_name = $request->selCollage1;
        $lclObjAudit->au_in_department = $request->selDepartment1;
        $lclObjAudit->au_in_semester = $request->selSem1;
        $lclObjAudit->au_in_company_name = $request->txtCompanyName1;
        $lclObjAudit->au_in_gstin = $request->txtGstin1;
        $lclObjAudit->au_in_email = $request->txtEmail1;
        $lclObjAudit->au_in_contact = $request->txtContact1;
        $lclObjAudit->au_in_company_address = $request->txtCompanyAddress1;
        $lclObjAudit->au_in_area = $request->txtArea1;
        $lclObjAudit->au_in_city = $request->txtCity1;
        $lclObjAudit->au_in_pincode = $request->txtPinCode1;
        $lclObjAudit->au_in_state = $request->txtState1;
        $lclObjAudit->au_in_country = $request->txtCountry1;
        $lclObjAudit->au_in_per_area = $request->txtPerArea1;
        $lclObjAudit->au_in_per_city = $request->txtPerCity1;
        $lclObjAudit->au_in_per_pincode = $request->txtPerPinCode1;
        $lclObjAudit->au_in_per_state = $request->txtPerState1;
        $lclObjAudit->au_in_per_country = $request->txtPerCountry1;
        $lclObjAudit->au_in_internship_plan = $request->txtIntPlan1;
        $lclObjAudit->au_in_duration = $request->txtIDuration1;
        $lclObjAudit->au_in_reg_date = $request->txtIRegDate1;
        $lclObjAudit->au_in_reg_status = $request->selRegStatus1;
        $lclObjAudit->au_in_total_fees = $request->txtITotalFees1;
        $lclObjAudit->au_in_fees_paid = $request->txtIEPaidFees1;
        $lclObjAudit->au_in_fees_bal = $request->txtIBalance1;
        $lclObjAudit->au_in_user_name = Auth::user()->name;
        $lclObjAudit->au_in_user_email = Auth::user()->email;
        $lclObjAudit->au_in_action = "edit";
        $lclObjAudit->save();

        // student_details table Insertion
        $lclStudentDetails = new studentDetailsModel(); 
        $lclStudentDetails->sd_name = $request->txtIFullName1;
        $lclStudentDetails->sd_email = $request->txtIEmail1;
        $lclStudentDetails->sd_mobile_no = $request->txtIMobile1;
        $lclStudentDetails->sd_college_name = $request->selCollage1;
        $lclStudentDetails->sd_department = $request->selDepartment1;
        $lclStudentDetails->sd_sem = $request->selSem1; 
        $lclStudentDetails->sd_user_name = Auth::user()->name;
        $lclStudentDetails->sd_user_email = Auth::user()->email;
        $lclStudentDetails->save();

        //Audit student_details table Insertion
        $lclStudentDetailsAudit = new auditstudentDetailsModel();
        $lclStudentDetailsAudit->au_sd_name = $request->txtIFullName1;
        $lclStudentDetailsAudit->au_sd_email = $request->txtIEmail1;
        $lclStudentDetailsAudit->au_sd_mobile_no =$request->txtIMobile1;
        $lclStudentDetailsAudit->au_sd_college_name = $request->selCollage1;
        $lclStudentDetailsAudit->au_sd_department = $request->selDepartment1;
        $lclStudentDetailsAudit->au_sd_sem = $request->selSem1;
        $lclStudentDetailsAudit->au_sd_user_name = Auth::user()->name;
        $lclStudentDetailsAudit->au_sd_user_email = Auth::user()->email;
        $lclStudentDetailsAudit->au_sd_action = "edit";
        $lclStudentDetailsAudit->save();

    //adding Payment Details
        if($request->selIPayMode1 != ""){
            if($request->IPimagePath1 == "") {  

        $lclIpName1 = explode(".", $_FILES["ipimage1"]["name"]);
        $lclIPImageName1 = $lclIpName1[1];
        $lclIPNewImageName1 = "INFCR0".$request->edit_id."Update.".$lclIPImageName1;
            move_uploaded_file($_FILES["ipimage1"]["tmp_name"],"uploaded-images/internship/payment/" . $lclIPNewImageName1);
        $lclIPLocation = "../infysky_modules/uploaded-images/internship/payment/".$lclIPNewImageName1;
       } else {
             $lclIPLocation = "";
        }

    //Payment Insertion
        $lclObj1 = new IPayModel();
        $lclObj1->ipay_ig_id = $request->edit_id;
        $lclObj1->ipay_payment_mode = $request->selIPayMode1;
        $lclObj1->ipay_transaction_id = $request->txtITranId1;
        $lclObj1->ipay_pay_date =$request->txtIPayDate1;
        $lclObj1->ipay_amount = $request->txtIPayAmount1;
        $lclObj1->ipay_pay_image = $lclIPLocation;
        $lclObj1->ipay_user_name = Auth::user()->name;
        $lclObj1->ipay_user_email = Auth::user()->email;
        $lclObj1->save();

    //Audit Payment Insertion
        $lclObjAudit1 = new auditIPayModel();
        $lclObjAudit1->au_ipay_ig_id = $request->edit_id;
        $lclObjAudit1->au_ipay_payment_mode = $request->selIPayMode1;
        $lclObjAudit1->au_ipay_transaction_id = $request->txtITranId1;
        $lclObjAudit1->au_ipay_pay_date =$request->txtIPayDate1;
        $lclObjAudit1->au_ipay_amount = $request->txtIPayAmount1;
        $lclObjAudit1->au_ipay_pay_image = $lclIPLocation;
        $lclObjAudit1->au_ipay_user_name = Auth::user()->name;
        $lclObjAudit1->au_ipay_user_email = Auth::user()->email;
        $lclObjAudit1->au_ipay_action = "edit";
        $lclObjAudit1->save();
    }
        IRegModel::wherein_id($request->edit_id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'in_status' => 1

        );
         IRegModel::wherein_id($request->id)->update($form_data);

        $data1 = IRegModel::where('in_id', '=', $request->id)->first();
        $data1->in_id;
        $lclObjAudit = new auditIRegModel();
         // audit table insertion
        $lclObjAudit->au_in_reg_id = $data1->in_reg_id;
        $lclObjAudit->au_in_student_fullname = $data1->in_student_fullname;
        $lclObjAudit->au_in_stu_email = $data1->in_stu_email;
        $lclObjAudit->au_in_stu_phone_no =$data1->in_stu_phone_no;
        $lclObjAudit->au_in_stu_photo = $data1->in_stu_photo;
        $lclObjAudit->au_in_field_name = $data1->in_field_name;
        $lclObjAudit->au_in_area = $data1->in_area;
        $lclObjAudit->au_in_city = $data1->in_city;
        $lclObjAudit->au_in_pincode = $data1->in_pincode;
        $lclObjAudit->au_in_state = $data1->in_state;
        $lclObjAudit->au_in_country = $data1->in_country;
        $lclObjAudit->au_in_per_area = $data1->in_per_area;
        $lclObjAudit->au_in_per_city = $data1->in_per_city;
        $lclObjAudit->au_in_per_pincode = $data1->in_per_pincode;
        $lclObjAudit->au_in_per_state = $data1->in_per_state;
        $lclObjAudit->au_in_per_country = $data1->in_per_country;
        $lclObjAudit->au_in_internship_plan = $data1->in_internship_plan;
        $lclObjAudit->au_in_duration = $data1->in_duration;
        $lclObjAudit->au_in_reg_date = $data1->in_reg_date;
        $lclObjAudit->au_in_company_name = $data1->in_company_name;
        $lclObjAudit->au_in_gstin = $data1->in_gstin;
        $lclObjAudit->au_in_email = $data1->email;
        $lclObjAudit->au_in_contact = $data1->in_contact;
        $lclObjAudit->au_in_company_address = $data1->in_company_address;
        $lclObjAudit->au_in_total_fees = $data1->in_total_fees;
        $lclObjAudit->au_in_fees_paid = $data1->in_fees_paid;
        $lclObjAudit->au_in_fees_bal = $data1->in_fees_bal;
        $lclObjAudit->au_in_user_name = Auth::user()->name;
        $lclObjAudit->au_in_user_email = Auth::user()->email;
        $lclObjAudit->au_in_action = "delete";
        $lclObjAudit->save();
    }

    //geting Course Data For editing
    public function getInternshipData(Request $request) {
        $dataTable = IRegModel::where('in_id', '=', $request->inputVal)->get();
        return encrypt(json_encode($dataTable));
    }

   //geting Course Payment Data For editing
    public function getIntPaymentData(Request $request) {
        $dataTable = IPayModel::where('ipay_ig_id', '=', $request->edit_id)->orderBy('ipay_pay_date' , 'DESC')->get();
        return encrypt(json_encode($dataTable));
    }

    //updating payment image
    public function UpdatePaymentTransactionImage(Request $request) {
        $lclName1 = explode(".", $_FILES["iphimage1"]["name"]);
        $lclImageName1 = $lclName1[1];
        $lclNewImageName1 = "INFIR0".$request->payment_edit_id."Update.".$lclImageName1;
        move_uploaded_file($_FILES["iphimage1"]["tmp_name"],"uploaded-images/internship/payment/" . $lclNewImageName1);
        $lclIPHLocation = "../infysky_modules/uploaded-images/internship/payment/".$lclNewImageName1;

        $form_data = array(
            'ipay_pay_image' => $lclIPHLocation

        );
        IPayModel::whereipay_id($request->payment_edit_id)->update($form_data);

        return encrypt(json_encode('1'));
    }

    //audit_internship_reg
    public function InternshipRegView(){
        $data1 = auditIRegModel::where('au_in_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('audit_internship_reg')->withData($data)->with('sl_no', 1);
    }

    
    //geting Company Address
     public function searchAddress(Request $request) {

        $data = addressMasterModel::where('adm_status', '=', 0)->where('adm_company_name', '=', $request->selCompanyAddress)->get();

        return encrypt(json_encode($data));
    }

    //Feedback URl Sending
     public function smsDetails(Request $request) {

        $lclFeedbackLink = IRegModel::where('in_id', '=', $request->inputVal)->first();
        // echo $request->inputVal;
        $lclStudentEmail = IRegModel::selectRaw('in_stu_email AS studentEmail')->first();
         $lclStudentEmail->studentEmail;

         // //URL Through sms sending
         //    $authKey = "250615AbOas8xcL5c08ccc6";

         //    //Multiple mobiles numbers separated by comma
         //    $mobileNumber = $request->txtCMobile;

         //    //Sender ID,While using route4 sender id should be 6 characters long.
         //    $senderId = "INFREG";

         //    //Your message to send, Add URL encoding here.
         //    $lclMessage = "Thank you for Internship Registration your ID is " . $lclUniID . " and Registration Date is " . $request->in_reg_date;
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


     //URL Through mail sending
        $to_name = "Internship Registration";
        $aLink = $lclFeedbackLink->in_feedback_link;
        $link = 'Give your valuable Feedback Here';
        $to_email = $lclStudentEmail->studentEmail;
            // $to_email = "infysky.test@gmail.com";
        $data = array(  'name'=>'Hi,',
                            'aLink'=> $aLink,
                            'body' => $link
                          );

                   
              Mail::send('emails.mail_feedback_link', $data, function($message) use ($to_name, $to_email) {
              $message->to($to_email, $to_name)
              ->subject('Notification from Internship Registration');
              $message->from('infysky.test@gmail.com', 'Notification from Internship Registration');
              });

        // updating status = 3 after sending feedback url
        $form_data = array(
            'in_status' => 3

        );

        IRegModel::wherein_id($request->inputVal)->update($form_data);
        return response()->json('1');

    }
    
}
