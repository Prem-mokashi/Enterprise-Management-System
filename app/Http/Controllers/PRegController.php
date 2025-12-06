<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\PRegModel;
use App\proPayModel;
use App\collageMasterModel;
use App\departmentMasterModel;
use App\courseMasterModel;
use App\paymentModel;
use App\auditPRegModel;
use App\addressMasterModel;
use App\studentDetailsModel;
use App\smsConfigModel;
use App\smsAccountMasterModel;
use App\auditstudentDetailsModel;
use Illuminate\Support\Facades\Mail;


class PRegController extends Controller
{
    //
    public function __construct() {

        $this->middleware("auth");

    }

    public function index() {

        $data1 = PRegModel::where('pro_status', '!=', 1)->get();
        $lclCollage = collageMasterModel::select('clg_name')->where('clg_status','=', 0)->get();
        $lclDepartment = departmentMasterModel::select('dp_department_name')->where('dp_status','=', 0)->get();
	    $lclCourse = courseMasterModel::where('cr_status','=', 0)->get();
        $lclPayment = paymentModel::where('pm_status','=', 0)->get();
        $lclAddress = addressMasterModel::where('adm_status','=', 0)->get();

        $data = encrypt($data1);
        return view("project_reg", compact('data', 'lclCollage', 'lclDepartment' , 'lclCourse', 'lclPayment', 'lclAddress'))->with('sl_no', 1);

    }

    public function insert(Request $request) {

        //Unique Id
    	$lclLastID1 = PRegModel::selectRaw('count(*) as total')->first();

         if($lclLastID1->count() >0) {
            
                $lclId = $lclLastID1->total + 1;
                $lclID1 = '000000'.$lclId;
                $lclUniID = 'INFPR0'.$lclId;

               } else{
                $lclUniID = 'INFPR01';
                $lclId = 1;

               }

        //student image
        $lclLocation = "";

         $request->txtLedImage;
            $lclNewImageName = $lclUniID.'.jpg';
            move_uploaded_file($_FILES["limage"]["tmp_name"],"uploaded-images/project/student-photo/".$lclNewImageName);
            $lclLocation = "../infysky_modules/uploaded-images/project/student-photo/".$lclNewImageName;

        //Feedback URL
        $lclFeedbackLink = "../infysky_modules/feedback_login?regtype=3&reg=".$request->txtProTitle;

        //Remove left , from project associate details
      // echo $request->txtNewAssoName;
        $lclAssoName = $request->txtNewAssoName;
        $lclAssoName1 = ltrim($lclAssoName, ",");

        $lclAssoEmail = $request->txtNewAssoEmail;
        $lclAssoEmail1 = ltrim($lclAssoEmail, ",");

        $lclAssoMobile = $request->txtNewAssoMobile;
        $lclAssoMobile1 = ltrim($lclAssoMobile, ",");

        $lclImageURL = $request->txtImageURL1;
        $lclAssoName2 = explode(',', $lclAssoName1);
        $lclAssoEmail2 = explode(',', $lclAssoEmail1);
        $lclAssoMobile2 = explode(',', $lclAssoMobile1);

        if($request->txtNewAssoName != ""){

        if(count($lclAssoName2) == 1 || count($lclAssoName2) == 2 || count($lclAssoName2) == 3 || count($lclAssoName2) == 4) {
            $lclImageLocation1 = "../infysky_modules/uploaded-images/project/asso-image/".$lclId."-1.jpg";

                $lclPath = "uploaded-images/project/asso-image/".$lclId."-1.jpg";

                $baseContent = file_get_contents($request->txtImageURL1);
                file_put_contents($lclPath, $baseContent);
            } else {
                $lclImageLocation1 = "";
            }
        } else {
                $lclImageLocation1 = "";
            }

        if(count($lclAssoName2) == 2 || count($lclAssoName2) == 3 || count($lclAssoName2) == 4) {
            $lclImageLocation2 = "../infysky_modules/uploaded-images/project/asso-image/".$lclId."-2.jpg";

                $lclPath = "uploaded-images/project/asso-image/".$lclId."-2.jpg";

                $baseContent = file_get_contents($request->txtImageURL2);
                file_put_contents($lclPath, $baseContent);
            } else {
                $lclImageLocation2 = "";
            }

        if(count($lclAssoName2) == 3 || count($lclAssoName2) == 4) {
            $lclImageLocation3 = "../infysky_modules/uploaded-images/project/asso-image/".$lclId."-3.jpg";

                $lclPath = "uploaded-images/project/asso-image/".$lclId."-3.jpg";

                $baseContent = file_get_contents($request->txtImageURL3);
                file_put_contents($lclPath, $baseContent);
            } else {
                $lclImageLocation3 = "";
            }

        if(count($lclAssoName2) == 4) {
            $lclImageLocation4 = "../infysky_modules/uploaded-images/project/asso-image/".$lclId."-4.jpg";

                $lclPath = "uploaded-images/project/asso-image/".$lclId."-4.jpg";

                $baseContent = file_get_contents($request->txtImageURL4);
                file_put_contents($lclPath, $baseContent);
            } else {
                $lclImageLocation4 = "";
            }

      if(count($lclAssoName2) == 1){
        // echo "1st count";
        $lclAssoNewName1 = $lclAssoName2[0];
        $lclAssoNewName2 = "";
        $lclAssoNewName3 = "";
        $lclAssoNewName4 = "";
        $lclAssoNewEmail1 = $lclAssoEmail2[0];
        $lclAssoNewEmail2 = "";
        $lclAssoNewEmail3 = "";
        $lclAssoNewEmail4 = "";
        $lclAssoNewMobile1 = $lclAssoMobile2[0];
        $lclAssoNewMobile2 = "";
        $lclAssoNewMobile3 = "";
        $lclAssoNewMobile4 = "";
      } 

      if(count($lclAssoName2) == 2){
        $lclAssoNewName1 = $lclAssoName2[0];
        $lclAssoNewName2 = $lclAssoName2[1];
        $lclAssoNewName3 = "";
        $lclAssoNewName4 = "";
        $lclAssoNewEmail1 = $lclAssoEmail2[0];
        $lclAssoNewEmail2 = $lclAssoEmail2[1];
        $lclAssoNewEmail3 = "";
        $lclAssoNewEmail4 = "";
        $lclAssoNewMobile1 = $lclAssoMobile2[0];
        $lclAssoNewMobile2 = $lclAssoMobile2[1];
        $lclAssoNewMobile3 = "";
        $lclAssoNewMobile4 = "";
      } 

      if(count($lclAssoName2) == 3){
        $lclAssoNewName1 = $lclAssoName2[0];
        $lclAssoNewName2 = $lclAssoName2[1];
        $lclAssoNewName3 = $lclAssoName2[2];
        $lclAssoNewName4 = "";
        $lclAssoNewEmail1 = $lclAssoEmail2[0];
        $lclAssoNewEmail2 = $lclAssoEmail2[1];
        $lclAssoNewEmail3 = $lclAssoEmail2[2];
        $lclAssoNewEmail4 = "";
        $lclAssoNewMobile1 = $lclAssoMobile2[0];
        $lclAssoNewMobile2 = $lclAssoMobile2[1];
        $lclAssoNewMobile3 = $lclAssoMobile2[2];
        $lclAssoNewMobile4 = "";
      } 

      if(count($lclAssoName2) == 4){
        $lclAssoNewName1 = $lclAssoName2[0];
        $lclAssoNewName2 = $lclAssoName2[1];
        $lclAssoNewName3 = $lclAssoName2[2];
        $lclAssoNewName4 = $lclAssoName2[3];
        $lclAssoNewEmail1 = $lclAssoEmail2[0];
        $lclAssoNewEmail2 = $lclAssoEmail2[1];
        $lclAssoNewEmail3 = $lclAssoEmail2[2];
        $lclAssoNewEmail4 = $lclAssoEmail2[3];
        $lclAssoNewMobile1 = $lclAssoMobile2[0];
        $lclAssoNewMobile2 = $lclAssoMobile2[1];
        $lclAssoNewMobile3 = $lclAssoMobile2[2];
        $lclAssoNewMobile4 = $lclAssoMobile2[3];
      } 

      //project_reg table insertion
        $lclObj = new PRegModel();

        $lclObj->pro_reg_id = $lclUniID;
        $lclObj->pro_led_fullname = $request->txtLedFullname;
        $lclObj->pro_led_email = $request->txtLedEmail;
        $lclObj->pro_led_mobile_no =$request->txtLedMobile;
        $lclObj->pro_led_photo = $lclLocation;
        $lclObj->pro_stu_clg_name = $request->selCollage;
        $lclObj->pro_stu_department_name = $request->selDepartment;
        $lclObj->pro_stud_sem = $request->selSem;
        $lclObj->pro_title = $request->txtProTitle;
        $lclObj->pro_reg_date = $request->txtProRegDate;
        $lclObj->pro_reg_status = $request->selRegStatus;
        $lclObj->pro_company_name = $request->selCompanyAddress;
        $lclObj->pro_gstin = $request->txtGstin;
        $lclObj->pro_email = $request->txtEmail;
        $lclObj->pro_contact = $request->txtContact;
        $lclObj->pro_company_address = $request->txtCompanyAddress;
        $lclObj->pro_total_fees = $request->txtPTotalFees;
        $lclObj->pro_fees_paid = $request->txtPPaidFees;
        $lclObj->pro_feedback_link = $lclFeedbackLink;
        $lclObj->pro_fees_bal = $request->txtPBalance;
        $lclObj->pro_asso_fullname1 = $lclAssoNewName1;
        $lclObj->pro_asso_fullname2 = $lclAssoNewName2;
        $lclObj->pro_asso_fullname3 = $lclAssoNewName3;
        $lclObj->pro_asso_fullname4 = $lclAssoNewName4;
        $lclObj->pro_asso_email1 = $lclAssoNewEmail1;
        $lclObj->pro_asso_email2 = $lclAssoNewEmail2;
        $lclObj->pro_asso_email3 = $lclAssoNewEmail3;
        $lclObj->pro_asso_email4 = $lclAssoNewEmail4;
        $lclObj->pro_asso_mobile_no1 = $lclAssoNewMobile1;
        $lclObj->pro_asso_mobile_no2 = $lclAssoNewMobile2;
        $lclObj->pro_asso_mobile_no3 = $lclAssoNewMobile3;
        $lclObj->pro_asso_mobile_no4 = $lclAssoNewMobile4;
        $lclObj->pro_asso_photo1 = $lclImageLocation1;
        $lclObj->pro_asso_photo2 = $lclImageLocation2;
        $lclObj->pro_asso_photo3 = $lclImageLocation3;
        $lclObj->pro_asso_photo4 = $lclImageLocation4;
        $lclObj->pro_user_name = Auth::user()->name;
        $lclObj->pro_user_email = Auth::user()->email;
    
       // Registration mail sending
        $to_name = "Project Registration";
            // $to_email = $request->selManagers;
            $to_email = $request->txtLedEmail;
            $data = array(  'name'=>'Hi,',
                            'body' => "Thank you for Project Registration your ID is " . $lclUniID . "and your Project Title is " . $request->txtProTitle . " and Registration Date is " . $request->txtProRegDate
                          );

                   
              Mail::send('emails.mail', $data, function($message) use ($to_name, $to_email) {
              $message->to($to_email, $to_name)
              ->subject('Notification from Registration');
              $message->from('infysky.test@gmail.com', 'Notification from Registration');
              });
        $lclObj->save();

        // audit_project_registration table insertion
        $lclObjAudit = new auditPRegModel();
        $lclObjAudit->au_pro_reg_id = $lclUniID;
        $lclObjAudit->au_pro_led_fullname = $request->txtLedFullname;
        $lclObjAudit->au_pro_led_email = $request->txtLedEmail;
        $lclObjAudit->au_pro_led_mobile_no =$request->txtLedMobile;
        $lclObjAudit->au_pro_led_photo = $lclLocation;
        $lclObjAudit->au_pro_stu_clg_name = $request->selCollage;
        $lclObjAudit->au_pro_stu_department_name = $request->selDepartment;
        $lclObjAudit->au_pro_stud_sem = $request->selSem;
        $lclObjAudit->au_pro_title = $request->txtProTitle;
        $lclObjAudit->au_pro_reg_date = $request->txtProRegDate;
        $lclObjAudit->au_pro_reg_status = $request->selRegStatus;
        $lclObjAudit->au_pro_company_name = $request->selCompanyAddress;
        $lclObjAudit->au_pro_gstin = $request->txtGstin;
        $lclObjAudit->au_pro_email = $request->txtEmail;
        $lclObjAudit->au_pro_contact = $request->txtContact;
        $lclObjAudit->au_pro_company_address = $request->txtCompanyAddress;
        $lclObjAudit->au_pro_total_fees = $request->txtPTotalFees;
        $lclObjAudit->au_pro_fees_paid = $request->txtPPaidFees;
        $lclObjAudit->au_pro_feedback_link = $lclFeedbackLink;
        $lclObjAudit->au_pro_fees_bal = $request->txtPBalance;
        $lclObjAudit->au_pro_asso_fullname1 = $lclAssoNewName1;
        $lclObjAudit->au_pro_asso_fullname2 = $lclAssoNewName2;
        $lclObjAudit->au_pro_asso_fullname3 = $lclAssoNewName3;
        $lclObjAudit->au_pro_asso_fullname4 = $lclAssoNewName4;
        $lclObjAudit->au_pro_asso_email1 = $lclAssoNewEmail1;
        $lclObjAudit->au_pro_asso_email2 = $lclAssoNewEmail2;
        $lclObjAudit->au_pro_asso_email3 = $lclAssoNewEmail3;
        $lclObjAudit->au_pro_asso_email4 = $lclAssoNewEmail4;
        $lclObjAudit->au_pro_asso_mobile_no1 = $lclAssoNewMobile1;
        $lclObjAudit->au_pro_asso_mobile_no2 = $lclAssoNewMobile2;
        $lclObjAudit->au_pro_asso_mobile_no3 = $lclAssoNewMobile3;
        $lclObjAudit->au_pro_asso_mobile_no4 = $lclAssoNewMobile4;
        $lclObjAudit->au_pro_asso_photo1 = $lclImageLocation1;
        $lclObjAudit->au_pro_asso_photo2 = $lclImageLocation2;
        $lclObjAudit->au_pro_asso_photo3 = $lclImageLocation3;
        $lclObjAudit->au_pro_asso_photo4 = $lclImageLocation4;
        $lclObjAudit->au_pro_user_name = Auth::user()->name;
        $lclObjAudit->au_pro_user_email = Auth::user()->email;
        $lclObjAudit->au_pro_action = "add";
        $lclObjAudit->save();

        //student_details table insertion 
        $lclStudentDetails = new studentDetailsModel();
        $lclStudentDetails->sd_name = $request->txtLedFullname;
        $lclStudentDetails->sd_email = $request->txtLedEmail;
        $lclStudentDetails->sd_mobile_no = $request->txtLedMobile;
        $lclStudentDetails->sd_college_name = $request->selCollage;
        $lclStudentDetails->sd_department = $request->selDepartment;
        $lclStudentDetails->sd_sem = $request->selSem;
        $lclStudentDetails->sd_reg_date = $request->txtProRegDate;  
        $lclStudentDetails->sd_user_name = Auth::user()->name;
        $lclStudentDetails->sd_user_email = Auth::user()->email;
        $lclStudentDetails->save();

        //audit_student_details table insertion 
        $lclStudentDetailsAudit = new auditstudentDetailsModel();
        $lclStudentDetailsAudit->au_sd_name = $request->txtLedFullname;
        $lclStudentDetailsAudit->au_sd_email = $request->txtLedEmail;
        $lclStudentDetailsAudit->au_sd_mobile_no =$request->txtLedMobile;
        $lclStudentDetailsAudit->au_sd_college_name = $request->selCollage;
        $lclStudentDetailsAudit->au_sd_department = $request->selDepartment;
        $lclStudentDetailsAudit->au_sd_sem = $request->selSem;
        $lclStudentDetails->sd_reg_date = $request->txtProRegDate1;   
        $lclStudentDetailsAudit->au_sd_user_name = Auth::user()->name;
        $lclStudentDetailsAudit->au_sd_user_email = Auth::user()->email;
        $lclStudentDetailsAudit->au_sd_action = "add";
        $lclStudentDetailsAudit->save();

        //payment image
        $lclPLocation = "";
        if($request->selPayMode != ""){
        if($request->PimagePath == ""){
            $lclPNewImageName = $lclUniID.".jpg";

            move_uploaded_file($_FILES["pimage"]["tmp_name"],"uploaded-images/project/payment/".$lclPNewImageName.".jpg");
            $lclPLocation = "../infysky_modules/uploaded-images/project/payment/".$lclPNewImageName.".jpg"; 
        } else{
            $lclPLocation =  $request->PimagePath;
        } 

        //payment table insertion
        $lclObj1 = new proPayModel();
        $lclObj1->pro_pay_pg_id  = $lclId;
        $lclObj1->pro_pay_payment_mode  = $request->selPayMode;
        $lclObj1->pro_pay_transaction_id  = $request->txtTranId;
        $lclObj1->pro_pay_date  =$request->txtPayDate;
        $lclObj1->pro_pay_amount = $request->txtPayAmount;
        $lclObj1->pro_pay_image  = $lclPLocation;
        $lclObj1->pro_pay_user_name  = Auth::user()->name;
        $lclObj1->pro_pay_user_email  = Auth::user()->email;
        $lclObj1->save();
       } 

       //registration sms Sending
       //Multiple mobiles numbers separated by comma
    //     $mobileNumber = $request->txtLedMobile;
    //   //Your message to send, Add URL encoding here.
    //     $lclMessage = "Thank you for Project Registration your ID is " . $lclUniID . "and your Project Title is " . $request->txtProTitle . " and Registration Date is " . $request->txtProRegDate;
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
    	
        //project leader image
    	if($request->LedimagePath1 == "") {
            $lclName1 = explode(".", $_FILES["limage1"]["name"]);
            $lclImageName1 = $lclName1[1];
            $lclNewImageName1 = "INFPR0".$request->edit_id."Update.".$lclImageName1;
            move_uploaded_file($_FILES["limage1"]["tmp_name"],"uploaded-images/project/student-photo/" . $lclNewImageName1);
            $lclLocation = "../infysky_modules/uploaded-images/project/student-photo/".$lclNewImageName1;

        } else {

                $lclLocation = $request->LedimagePath1;

        } 
        
        // Remove left commma from the Associate 
        $lclAssoName = $request->txtNewAssoName1;
        $lclAssoName1 = ltrim($lclAssoName, ",");

        $lclAssoEmail = $request->txtNewAssoEmail1;
        $lclAssoEmail1 = ltrim($lclAssoEmail, ",");

        $lclAssoMobile = $request->txtNewAssoMobile1;
        $lclAssoMobile1 = ltrim($lclAssoMobile, ",");

       $lclAssoName2 = explode(',', $lclAssoName1);
       $lclAssoEmail2 = explode(',', $lclAssoEmail1);
       $lclAssoMobile2 = explode(',', $lclAssoMobile1);
       // echo count($lclAssoName2);

        if($request->txtNewAssoName1 != ""){

       
        if(count($lclAssoName2) == 1 || count($lclAssoName2) == 2 || count($lclAssoName2) == 3 || count($lclAssoName2) == 4) {
            
            $lclImageLocation1 = "../infysky_modules/uploaded-images/project/asso-image/".$request->edit_id."-1.jpg";

                $lclPath = "uploaded-images/project/asso-image/".$request->edit_id."-1.jpg";
                // echo $request->txtImageURL11;
                $baseContent = file_get_contents($request->txtImageURL11);
                file_put_contents($lclPath, $baseContent);
            } else {
                $lclImageLocation1 = "";
            }
        } else {
                $lclImageLocation1 = "";
            }

        if(count($lclAssoName2) == 2 || count($lclAssoName2) == 3 || count($lclAssoName2) == 4) {
            $lclImageLocation2 = "../infysky_modules/uploaded-images/project/asso-image/".$request->edit_id."-2.jpg";

                $lclPath = "uploaded-images/project/asso-image/".$request->edit_id."-2.jpg";
                echo $request->txtImageURL12;
                $baseContent = file_get_contents($request->txtImageURL12);
                file_put_contents($lclPath, $baseContent);
            } else {
                $lclImageLocation2 = "";
            }

        if(count($lclAssoName2) == 3 || count($lclAssoName2) == 4) {
            $lclImageLocation3 = "../infysky_modules/uploaded-images/project/asso-image/".$request->edit_id."-3.jpg";

                $lclPath = "uploaded-images/project/asso-image/".$request->edit_id."-3.jpg";

                $baseContent = file_get_contents($request->txtImageURL13);
                file_put_contents($lclPath, $baseContent);
            } else {
                $lclImageLocation3 = "";
            }

        if(count($lclAssoName2) == 4) {
            $lclImageLocation4 = "../infysky_modules/uploaded-images/project/asso-image/".$request->edit_id."-4.jpg";

                $lclPath = "uploaded-images/project/asso-image/".$request->edit_id."-4.jpg";

                $baseContent = file_get_contents($request->txtImageURL14);
                file_put_contents($lclPath, $baseContent);
            } else {
                $lclImageLocation4 = "";
            }

      if(count($lclAssoName2) == 1){
        // echo "1st count";
        $lclAssoNewName1 = $lclAssoName2[0];
        $lclAssoNewName2 = "";
        $lclAssoNewName3 = "";
        $lclAssoNewName4 = "";
        $lclAssoNewEmail1 = $lclAssoEmail2[0];
        $lclAssoNewEmail2 = "";
        $lclAssoNewEmail3 = "";
        $lclAssoNewEmail4 = "";
        $lclAssoNewMobile1 = $lclAssoMobile2[0];
        $lclAssoNewMobile2 = "";
        $lclAssoNewMobile3 = "";
        $lclAssoNewMobile4 = "";
      } 

      if(count($lclAssoName2) == 2){
        $lclAssoNewName1 = $lclAssoName2[0];
        $lclAssoNewName2 = $lclAssoName2[1];
        $lclAssoNewName3 = "";
        $lclAssoNewName4 = "";
        $lclAssoNewEmail1 = $lclAssoEmail2[0];
        $lclAssoNewEmail2 = $lclAssoEmail2[1];
        $lclAssoNewEmail3 = "";
        $lclAssoNewEmail4 = "";
        $lclAssoNewMobile1 = $lclAssoMobile2[0];
        $lclAssoNewMobile2 = $lclAssoMobile2[1];
        $lclAssoNewMobile3 = "";
        $lclAssoNewMobile4 = "";
      } 

      if(count($lclAssoName2) == 3){
        $lclAssoNewName1 = $lclAssoName2[0];
        $lclAssoNewName2 = $lclAssoName2[1];
        $lclAssoNewName3 = $lclAssoName2[2];
        $lclAssoNewName4 = "";
        $lclAssoNewEmail1 = $lclAssoEmail2[0];
        $lclAssoNewEmail2 = $lclAssoEmail2[1];
        $lclAssoNewEmail3 = $lclAssoEmail2[2];
        $lclAssoNewEmail4 = "";
        $lclAssoNewMobile1 = $lclAssoMobile2[0];
        $lclAssoNewMobile2 = $lclAssoMobile2[1];
        $lclAssoNewMobile3 = $lclAssoMobile2[2];
        $lclAssoNewMobile4 = "";
      } 

      if(count($lclAssoName2) == 4){
        $lclAssoNewName1 = $lclAssoName2[0];
        $lclAssoNewName2 = $lclAssoName2[1];
        $lclAssoNewName3 = $lclAssoName2[2];
        $lclAssoNewName4 = $lclAssoName2[3];
        $lclAssoNewEmail1 = $lclAssoEmail2[0];
        $lclAssoNewEmail2 = $lclAssoEmail2[1];
        $lclAssoNewEmail3 = $lclAssoEmail2[2];
        $lclAssoNewEmail4 = $lclAssoEmail2[3];
        $lclAssoNewMobile1 = $lclAssoMobile2[0];
        $lclAssoNewMobile2 = $lclAssoMobile2[1];
        $lclAssoNewMobile3 = $lclAssoMobile2[2];
        $lclAssoNewMobile4 = $lclAssoMobile2[3];
      } 


      $form_data = array(

            'pro_led_fullname' => $request->txtLedFullname1,
            'pro_led_email' => $request->txtLedEmail1,
            'pro_led_mobile_no' => $request->txtLedMobile1,
            'pro_led_photo' => $lclLocation,
            'pro_stu_clg_name' => $request->selCollage1,
            'pro_stu_department_name' => $request->selDepartment1,
            'pro_stud_sem' => $request->selSem1,
            'pro_title' => $request->txtProTitle1,
            'pro_reg_date' => $request->txtProRegDate1,
            'pro_reg_status' => $request->selRegStatus1,
            'pro_company_name' => $request->selCompanyAddress1,
            'pro_gstin' => $request->txtGstin1,
            'pro_email' => $request->txtEmail1,
            'pro_contact' => $request->txtContact1,
            'pro_company_address' => $request->txtCompanyAddress1,
            'pro_total_fees' => $request->txtPTotalFees1,
            'pro_fees_paid' => $request->txtPEPaidFees1,
            'pro_fees_bal' => $request->txtPBalance1,
            'pro_asso_fullname1' => $lclAssoNewName1,
            'pro_asso_fullname2' => $lclAssoNewName2,
            'pro_asso_fullname3' => $lclAssoNewName3,
            'pro_asso_fullname4' => $lclAssoNewName4,
            'pro_asso_email1' => $lclAssoNewEmail1,
            'pro_asso_email2' => $lclAssoNewEmail2,
            'pro_asso_email3' => $lclAssoNewEmail3,
            'pro_asso_email4' => $lclAssoNewEmail4,
            'pro_asso_mobile_no1' => $lclAssoNewMobile1,
            'pro_asso_mobile_no2' => $lclAssoNewMobile2,
            'pro_asso_mobile_no3' => $lclAssoNewMobile3,
            'pro_asso_mobile_no4' => $lclAssoNewMobile4,
            'pro_asso_photo1' => $lclImageLocation1,
            'pro_asso_photo2' => $lclImageLocation2,
            'pro_asso_photo3' => $lclImageLocation3,
            'pro_asso_photo4' => $lclImageLocation4


        );

      // audit_project_registration table insertion
        $lclObjAudit = new auditPRegModel();
        $lclObjAudit->au_pro_reg_id = $request->txtPUniqueId1;
        $lclObjAudit->au_pro_led_fullname = $request->txtLedFullname1;
        $lclObjAudit->au_pro_led_email = $request->txtLedEmail1;
        $lclObjAudit->au_pro_led_mobile_no =$request->txtLedMobile1;
        $lclObjAudit->au_pro_led_photo = $lclLocation;
        $lclObjAudit->au_pro_stu_clg_name = $request->selCollage1;
        $lclObjAudit->au_pro_stu_department_name = $request->selDepartment1;
        $lclObjAudit->au_pro_stud_sem = $request->selSem1;
        $lclObjAudit->au_pro_title = $request->txtProTitle1;
        $lclObjAudit->au_pro_reg_date = $request->txtProRegDate1;
        $lclObjAudit->au_pro_reg_status = $request->selRegStatus1;
        $lclObjAudit->au_pro_company_name = $request->selCompanyAddress1;
        $lclObjAudit->au_pro_gstin = $request->txtGstin1;
        $lclObjAudit->au_pro_email = $request->txtEmail1;
        $lclObjAudit->au_pro_contact = $request->txtContact1;
        $lclObjAudit->au_pro_company_address = $request->txtCompanyAddress1;
        $lclObjAudit->au_pro_total_fees = $request->txtPTotalFees1;
        $lclObjAudit->au_pro_fees_paid = $request->txtPPaidFees1;
        $lclObjAudit->au_pro_fees_bal = $request->txtPBalance1;
        $lclObjAudit->au_pro_asso_fullname1 = $lclAssoNewName1;
        $lclObjAudit->au_pro_asso_fullname2 = $lclAssoNewName2;
        $lclObjAudit->au_pro_asso_fullname3 = $lclAssoNewName3;
        $lclObjAudit->au_pro_asso_fullname4 = $lclAssoNewName4;
        $lclObjAudit->au_pro_asso_email1 = $lclAssoNewEmail1;
        $lclObjAudit->au_pro_asso_email2 = $lclAssoNewEmail2;
        $lclObjAudit->au_pro_asso_email3 = $lclAssoNewEmail3;
        $lclObjAudit->au_pro_asso_email4 = $lclAssoNewEmail4;
        $lclObjAudit->au_pro_asso_mobile_no1 = $lclAssoNewMobile1;
        $lclObjAudit->au_pro_asso_mobile_no2 = $lclAssoNewMobile2;
        $lclObjAudit->au_pro_asso_mobile_no3 = $lclAssoNewMobile3;
        $lclObjAudit->au_pro_asso_mobile_no4 = $lclAssoNewMobile4;
        $lclObjAudit->au_pro_asso_photo1 = $lclImageLocation1;
        $lclObjAudit->au_pro_asso_photo2 = $lclImageLocation2;
        $lclObjAudit->au_pro_asso_photo3 = $lclImageLocation3;
        $lclObjAudit->au_pro_asso_photo4 = $lclImageLocation4;
        $lclObjAudit->au_pro_user_name = Auth::user()->name;
        $lclObjAudit->au_pro_user_email = Auth::user()->email;
        $lclObjAudit->au_pro_action = "edit";
        $lclObjAudit->save();

        //student_details trable insertion
        $lclStudentDetails = new studentDetailsModel();
        $lclStudentDetails->sd_name = $request->txtLedFullname1;
        $lclStudentDetails->sd_email = $request->txtLedEmail1;
        $lclStudentDetails->sd_mobile_no = $request->txtLedMobile1;
        $lclStudentDetails->sd_college_name = $request->selCollage1;
        $lclStudentDetails->sd_department = $request->selDepartment1;
        $lclStudentDetails->sd_sem = $request->selSem1;
        $lclStudentDetails->sd_user_name = Auth::user()->name;
        $lclStudentDetails->sd_user_email = Auth::user()->email;
        $lclStudentDetails->save();

        //audit_student_details trable insertion
        $lclStudentDetailsAudit = new auditstudentDetailsModel();
        $lclStudentDetailsAudit->au_sd_name = $request->txtLedFullname1;
        $lclStudentDetailsAudit->au_sd_email = $request->txtLedEmail1;
        $lclStudentDetailsAudit->au_sd_mobile_no =$request->txtLedMobile1;
        $lclStudentDetailsAudit->au_sd_college_name = $request->selCollage1;
        $lclStudentDetailsAudit->au_sd_department = $request->selDepartment1;
        $lclStudentDetailsAudit->au_sd_sem = $request->selSem1;
        $lclStudentDetailsAudit->au_sd_user_name = Auth::user()->name;
        $lclStudentDetailsAudit->au_sd_user_email = Auth::user()->email;
        $lclStudentDetailsAudit->au_sd_action = "edit";
        $lclStudentDetailsAudit->save();

        //adding Payment Details
        if($request->selPayMode1 != ""){

        if($request->PimagePath1 == ""){
        $lclPNewImageName = $request->edit_id.".jpg";

        move_uploaded_file($_FILES["pimage1"]["tmp_name"],"uploaded-images/project/payment/".$lclPNewImageName.".jpg");
        $lclPLocation = "../infysky_modules/uploaded-images/project/payment/".$lclPNewImageName.".jpg"; 
        } else{
            $lclPLocation =  $request->PimagePath1;
        } 

        $lclObj1 = new proPayModel();
        $lclObj1->pro_pay_pg_id  = $request->edit_id;
        $lclObj1->pro_pay_payment_mode  = $request->selPayMode1;
        $lclObj1->pro_pay_transaction_id  = $request->txtTranId1;
        $lclObj1->pro_pay_date  =$request->txtPayDate1;
        $lclObj1->pro_pay_amount = $request->txtPayAmount1;
        $lclObj1->pro_pay_image  = $lclPLocation;
        $lclObj1->pro_pay_user_name  = Auth::user()->name;
        $lclObj1->pro_pay_user_email  = Auth::user()->email;
        $lclObj1->save();
    
    }
        PRegModel::wherepro_id($request->edit_id)->update($form_data);
    }

    public function delete(Request $request) {

        $form_data = array(
            'pro_status' => 1

        );
        PRegModel::wherepro_id($request->id)->update($form_data);

        $data1 = PRegModel::where('pro_id', '=', $request->id)->first();
        $data1->pro_id;
        $lclObjAudit = new auditPRegModel();
         // audit table insertion
        $lclObjAudit->au_pro_reg_id = $data1->pro_reg_id;
        $lclObjAudit->au_pro_led_fullname = $data1->pro_led_fullname;
        $lclObjAudit->au_pro_led_email = $data1->pro_led_email;
        $lclObjAudit->au_pro_led_mobile_no =$data1->pro_led_mobile_no;
        $lclObjAudit->au_pro_led_photo = $data1->pro_led_photo;
        $lclObjAudit->au_pro_stu_clg_name = $data1->pro_stu_clg_name;
        $lclObjAudit->au_pro_stu_department_name = $data1->pro_stu_department_name;
        $lclObjAudit->au_pro_stud_sem = $data1->pro_stud_sem;
        $lclObjAudit->au_pro_title = $data1->pro_title;
        $lclObjAudit->au_pro_reg_date = $data1->pro_reg_date;
        $lclObjAudit->au_pro_reg_status = $data1->pro_reg_status;
        $lclObjAudit->au_pro_company_name = $data1->pro_company_name;
        $lclObjAudit->au_pro_gstin = $data1->pro_gstin;
        $lclObjAudit->au_pro_email = $data1->pro_email;
        $lclObjAudit->au_pro_contact = $data1->pro_contact;
        $lclObjAudit->au_pro_company_address = $data1->pro_company_address;
        $lclObjAudit->au_pro_total_fees = $data1->pro_total_fees;
        $lclObjAudit->au_pro_fees_paid = $data1->pro_fees_paid;
        $lclObjAudit->au_pro_fees_bal = $data1->pro_fees_bal;
        $lclObjAudit->au_pro_asso_fullname1 = $data1->pro_asso_fullname1;
        $lclObjAudit->au_pro_asso_fullname2 = $data1->pro_asso_fullname2;
        $lclObjAudit->au_pro_asso_fullname3 = $data1->pro_asso_fullname3;
        $lclObjAudit->au_pro_asso_fullname4 = $data1->pro_asso_fullname4;
        $lclObjAudit->au_pro_asso_email1 = $data1->pro_asso_email1;
        $lclObjAudit->au_pro_asso_email2 = $data1->pro_asso_email2;
        $lclObjAudit->au_pro_asso_email3 = $data1->pro_asso_email3;
        $lclObjAudit->au_pro_asso_email4 = $data1->pro_asso_email4;
        $lclObjAudit->au_pro_asso_mobile_no1 = $data1->pro_asso_mobile_no1;
        $lclObjAudit->au_pro_asso_mobile_no2 = $data1->pro_asso_mobile_no2;
        $lclObjAudit->au_pro_asso_mobile_no3 = $data1->pro_asso_mobile_no3;
        $lclObjAudit->au_pro_asso_mobile_no4 = $data1->pro_asso_mobile_no4;
        $lclObjAudit->au_pro_asso_photo1 = $data1->pro_asso_photo1;
        $lclObjAudit->au_pro_asso_photo2 = $data1->pro_asso_photo2;
        $lclObjAudit->au_pro_asso_photo3 = $data1->pro_asso_photo3;
        $lclObjAudit->au_pro_asso_photo4 = $data1->pro_asso_photo4;
        $lclObjAudit->au_pro_user_name = Auth::user()->name;
        $lclObjAudit->au_pro_user_email = Auth::user()->email;
        $lclObjAudit->au_pro_action = "delete";
        $lclObjAudit->save();
    }

    //getting Project Data For editing
    public function getProjectData(Request $request) {
        $dataTable = PRegModel::where('pro_id', '=', $request->inputVal)->get();
        return encrypt(json_encode($dataTable));
    }

     //geting Course Payment Data For editing
    public function getProPaymentData(Request $request) {
        $dataTable = proPayModel::where('pro_pay_pg_id', '=', $request->edit_id)->orderBy('pro_pay_date' , 'DESC')->get();
        return encrypt(json_encode($dataTable));
    }

    //updating payment image
    public function UpdatePaymentTransactionImage(Request $request) {
        $lclName1 = explode(".", $_FILES["phimage1"]["name"]);
        $lclImageName1 = $lclName1[1];
        $lclNewImageName1 = "INFPR0".$request->payment_edit_id."Update.".$lclImageName1;
        move_uploaded_file($_FILES["phimage1"]["tmp_name"],"uploaded-images/project/payment/" . $lclNewImageName1);
        $lclPHLocation = "../infysky_modules/uploaded-images/project/payment/".$lclNewImageName1;

        $form_data = array(
            'pro_pay_image' => $lclPHLocation

        );
        proPayModel::wherepro_pay_id($request->payment_edit_id)->update($form_data);

        return encrypt(json_encode('1'));
    }

    //audit_project_reg
    public function ProjectRegView(){
        $data1 = auditPRegModel::where('au_pro_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('audit_project_reg')->withData($data)->with('sl_no', 1);
    }

    //geting company address
    public function searchAddress(Request $request) {

        $data = addressMasterModel::where('adm_status', '=', 0)->where('adm_company_name', '=', $request->selCompanyAddress)->get();

        return encrypt(json_encode($data));
    }

    //feedback Url Sending
    public function smsDetails(Request $request) {
        $lclFeedbackLink = PRegModel::where('pro_id', '=', $request->inputVal)->first();

        $lclStudentEmail = PRegModel::selectRaw('pro_led_email AS studentEmail')->first();
        $lclAllEmail = array();
        
        $lclEmail = PRegModel::selectRaw('pro_asso_email1, pro_asso_email2, pro_asso_email3, pro_asso_email4')->where('pro_id', '=', $request->inputVal)->get();

        $lclAllEmail = $lclEmail[0]['pro_asso_email1'];
        $lclAllEmail = $lclEmail[0]['pro_asso_email2'];
        $lclAllEmail = $lclEmail[0]['pro_asso_email3'];
        $lclAllEmail = $lclEmail[0]['pro_asso_email4'];
        

         //Url Through sms sending
         //    $authKey = "189678ATYLB2IE0rc5a40d957";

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


     //URL through mail sending
    for ($i=0; $i <=4; $i++) { 
        # code...

        $to_name = "Project Registration";
        $aLink = $lclFeedbackLink->pro_feedback_link;
        $link = 'Give your valuable Feedback Here';

        if($i == 0) {
            $to_email = $lclStudentEmail->studentEmail;
        } else {
            $to_email = $lclEmail[0]['pro_asso_email'.$i];
        }

            // $to_email = "infysky.test@gmail.com";
        
        $data = array(  'name'=>'Hi,',
                            'aLink'=> $aLink,
                            'body' => $link
                    );

                   
        Mail::send('emails.mail_feedback_link', $data, function($message) use ($to_name, $to_email) {
        $message->to($to_email, $to_name)
         
         ->subject('Notification from Project Registration');
        $message->from('infysky.test@gmail.com', 'Notification from Project Registration');
        });

        // updating status = 3 after sending feedback url
        $form_data = array(
            'pro_status' => 3

        );

        PRegModel::wherepro_id($request->inputVal)->update($form_data);
        return response()->json('1');

    }

 }
}
