<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\WRegModel;
use App\WPayModel;
use App\auditWRegModel;
use App\auditWPayModel;
use App\collageMasterModel;
use App\paymentModel;
use App\addressMasterModel;
use App\customerModel;
use App\smsConfigModel;
use App\smsAccountMasterModel;
use App\studentDetailsModel;
use App\workshopMasterModel;
use App\auditstudentDetailsModel;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Mail;

// use Excel;


class WRegController extends Controller
{
    //
    public function __construct() {

        $this->middleware("auth");

    }

    public function index() {

        $data1 = WRegModel::where('wreg_status', '!=', 1)->get();
        $lclWorkshopTitle = workshopMasterModel::select('ws_title')->where('ws_status','=', 0)->get();
        $lclCollage = collageMasterModel::select('clg_name')->where('clg_status','=', 0)->get();
        $lclWPayment = paymentModel::where('pm_status','=', 0)->get();
        $lclAddress = addressMasterModel::where('adm_status','=', 0)->get();

        $data = encrypt($data1);
        return view("workshop_reg", compact('data' , 'lclCollage' ,'lclWPayment', 'lclAddress', 'lclWorkshopTitle'))->with('sl_no', 1);

    }

    public function insert(Request $request) {


        //Unique Id
    	$lclLastID1 = WRegModel::selectRaw('count(*) as total')->first();

         if($lclLastID1->count() >0) {
            
                $lclId = $lclLastID1->total + 1;
                $lclID1 = '000000'.$lclId;
                $lclUniID = 'INFWS0'.$lclId;

               } else{
                $lclUniID = 'INFWS01';
                $lclId = 1;

               }

        // $lclFeedbackLink = WRegModel::where('wreg_id', '=', $request->inputVal)->first();
        $lclFeedbackLink = "../infysky_modules/feedback_login?regtype=4&reg=".$request->txtWsTitle;


        $lclObj = new WRegModel();
        $lclObj1 = new WPayModel();

        $lclObj->wreg_reg_id = $lclUniID;
        $lclObj->wreg_title = $request->txtWsTitle;
        $lclObj->wreg_name_of_clg = $request->selWClgName;
        $lclObj->wreg_clg_address =$request->txtWClgAddress;
        $lclObj->wreg_con_per_name = $request->txtConPerName;
        $lclObj->wreg_con_email = $request->txtConEmail;
        $lclObj->wreg_con_mobile_no = $request->txtConMobile;
        $lclObj->wreg_company_name = $request->selCompanyAddress;
        $lclObj->wreg_gstin = $request->txtGstin;
        $lclObj->wreg_email = $request->txtEmail;
        $lclObj->wreg_contact = $request->txtContact;
        $lclObj->wreg_company_address = $request->txtCompanyAddress;
        $lclObj->wreg_start_date = $request->txtWStartDate;
        $lclObj->wreg_end_date = $request->txtWEndDate;
        $lclObj->wreg_hrs_or_day = $request->txtWDays;
        $lclObj->wreg_no_of_student = $request->txtWStudent;
        $lclObj->wreg_reg_date = $request->txtWRegDate;
        $lclObj->wreg_feedback_link = $lclFeedbackLink;
        $lclObj->wreg_reg_status = $request->selRegStatus;
        $lclObj->wreg_total_fees = $request->txtWTotalFees;
        $lclObj->wreg_fees_paid = $request->txtWPaidFees;
        $lclObj->wreg_fees_bal = $request->txtWBalance;
        $lclObj->wreg_user_name = Auth::user()->name;
        $lclObj->wreg_user_email = Auth::user()->email;

        //registration mail sending
        $to_name = "Workshop Registration";
            // $to_email = $request->selManagers;
            $to_email = $request->txtConEmail;
            $data = array(  'name'=>'Hi,',
                            'body' => "Thank you for Workshop Registration your ID is " . $lclUniID . "and your Workshop Title is " . $request->txtWsTitle . " and Registration Date is " . $request->txtWRegDate
                          );

                   
              Mail::send('emails.mail', $data, function($message) use ($to_name, $to_email) {
              $message->to($to_email, $to_name)
              ->subject('Notification from Registration');
              $message->from('infysky.test@gmail.com', 'Notification from Registration');
              });

        //audit_workshop_reg table insertion
        $lclObjAudit = new auditWRegModel();
        $lclObjAudit->au_wreg_reg_id = $lclUniID;
        $lclObjAudit->au_wreg_title = $request->txtWsTitle;
        $lclObjAudit->au_wreg_name_of_clg = $request->selWClgName;
        $lclObjAudit->au_wreg_clg_address =$request->txtWClgAddress;
        $lclObjAudit->au_wreg_con_per_name = $request->txtConPerName;
        $lclObjAudit->au_wreg_con_email = $request->txtConEmail;
        $lclObjAudit->au_wreg_con_mobile_no = $request->txtConMobile;
        $lclObjAudit->au_wreg_company_name = $request->selCompanyAddress;
        $lclObjAudit->au_wreg_gstin = $request->txtGstin;
        $lclObjAudit->au_wreg_email = $request->txtEmail;
        $lclObjAudit->au_wreg_contact = $request->txtContact;
        $lclObjAudit->au_Wreg_company_address = $request->txtCompanyAddress;
        $lclObjAudit->au_wreg_start_date = $request->txtWStartDate;
        $lclObjAudit->au_wreg_end_date = $request->txtWEndDate;
        $lclObjAudit->au_wreg_hrs_or_day = $request->txtWDays;
        $lclObjAudit->au_wreg_no_of_student = $request->txtWStudent;
        $lclObjAudit->au_wreg_reg_date = $request->txtWRegDate;
        $lclObjAudit->au_wreg_feedback_link = $lclFeedbackLink;
        $lclObjAudit->au_wreg_reg_status = $request->selRegStatus;
        $lclObjAudit->au_wreg_total_fees = $request->txtWTotalFees;
        $lclObjAudit->au_wreg_fees_paid = $request->txtWPaidFees;
        $lclObjAudit->au_wreg_fees_bal = $request->txtWBalance;
        $lclObjAudit->au_wreg_user_name = Auth::user()->name;
        $lclObjAudit->au_wreg_user_email = Auth::user()->email;
        $lclObjAudit->au_wreg_action = "add";

        //studemt_details table insertion
        $lclStudentDetails = new studentDetailsModel(); 
        $lclStudentDetails->sd_name = $request->txtConPerName;
        $lclStudentDetails->sd_email = $request->txtConEmail;
        $lclStudentDetails->sd_mobile_no = $request->txtConMobile;
        $lclStudentDetails->sd_college_name = $request->txtWClgAddress;
        $lclStudentDetails->sd_reg_date = $request->txtWRegDate; 
        $lclStudentDetails->sd_user_name = Auth::user()->name;
        $lclStudentDetails->sd_user_email = Auth::user()->email;
        $lclStudentDetails->save();

        //audit_studemt_details table insertion
        $lclStudentDetailsAudit = new auditstudentDetailsModel();
        $lclStudentDetailsAudit->au_sd_name = $request->txtConPerName;
        $lclStudentDetailsAudit->au_sd_email = $request->txtConEmail;
        $lclStudentDetailsAudit->au_sd_mobile_no =$request->txtConMobile;
        $lclStudentDetailsAudit->au_sd_college_name = $request->txtWClgAddress;
        $lclStudentDetailsAudit->au_sd_reg_date = $request->txtWRegDate;  
        $lclStudentDetailsAudit->au_sd_user_name = Auth::user()->name;
        $lclStudentDetailsAudit->au_sd_user_email = Auth::user()->email;
        $lclStudentDetailsAudit->au_sd_action = "edit";
        $lclStudentDetailsAudit->save();

        $lclWPLocation = "";

        if($request->selWPayMode != ""){
        if($request->WPimagePath == "") {
            $lclWPNewImageName = $lclUniID.".jpg";
             move_uploaded_file($_FILES["wpimage"]["tmp_name"],"uploaded-images/workshop/payment/".$lclWPNewImageName.".jpg");
            $lclWPLocation = "../infysky_modules/uploaded-images/workshop/payment/".$lclWPNewImageName.".jpg";
        } else {
            $lclWPLocation = $request->WPimagePath;
        }

        //payment table insertion

        $lclObj1->wpay_wg_id = $lclId;
        $lclObj1->wpay_payment_mode = $request->selWPayMode;
        $lclObj1->wpay_transaction_id = $request->txtWTranId;
        $lclObj1->wpay_date =$request->txtWPayDate;
        $lclObj1->wpay_amount = $request->txtWPayAmount;
        $lclObj1->wpay_pay_image = $lclWPLocation;
        $lclObj1->wpay_user_name = Auth::user()->name;
        $lclObj1->wpay_user_email = Auth::user()->email;
        $lclObj1->save();

        }

        //audit_payment table insertion
        $lclObjAudit1 = new auditWPayModel();
        $lclObjAudit1->au_wpay_wg_id = $lclId;
        $lclObjAudit1->au_wpay_payment_mode = $request->selWPayMode;
        $lclObjAudit1->au_wpay_transaction_id = $request->txtWTranId;
        $lclObjAudit1->au_wpay_date =$request->txtWPayDate;
        $lclObjAudit1->au_wpay_amount = $request->txtWPayAmount;
        $lclObjAudit1->au_wpay_pay_image = $lclWPLocation;
        $lclObjAudit1->au_wpay_pay_image = $lclWPLocation;
        $lclObjAudit1->au_wpay_user_name = Auth::user()->name;
        $lclObjAudit1->au_wpay_user_email = Auth::user()->email;
        $lclObjAudit1->au_wpay_action = "add";

        $lclObj->save();
        $lclObjAudit->save();
        $lclObjAudit1->save();
 
    //Registartion sms sending
      //Multiple mobiles numbers separated by comma
    //   $mobileNumber = $request->txtConMobile;

    //  // Your message to send, Add URL encoding here.
    //   $lclMessage = "Thank you for Workshop Registration your ID is " . $lclUniID . "and your Workshop Title is " . $request->txtWsTitle . " and Registration Date is " . $request->txtWRegDate;
    //   $lclActiveAccount = smsConfigModel::select("msg_account_name")->where('msg_status','=', 0)->first();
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
    
   
        $form_data = array(

            'wreg_title' => $request->txtWsTitle1,
            'wreg_name_of_clg' => $request->selWClgName1,
            'wreg_clg_address' => $request->txtWClgAddress1,
            'wreg_con_per_name' => $request->txtConPerName1,
            'wreg_con_email' => $request->txtConEmail1,
            'wreg_con_mobile_no' => $request->txtConMobile1,
            'wreg_company_name' => $request->selCompanyAddress1,
            'wreg_gstin' => $request->txtGstin1,
            'wreg_email' => $request->txtEmail1,
            'wreg_contact' => $request->txtContact1,
            'wreg_company_address' => $request->txtCompanyAddress1,
            'wreg_start_date' => $request->txtWStartDate1,
            'wreg_end_date' => $request->txtWEndDate1,
            'wreg_hrs_or_day' => $request->txtWDays1,
            'wreg_no_of_student' => $request->txtWStudent1,
            'wreg_reg_date' => $request->txtWRegDate1,
            'wreg_reg_status' => $request->selRegStatus1,
            'wreg_total_fees' => $request->txtWTotalFees1,
            'wreg_fees_paid' => $request->txtWEPaidFees1,
            'wreg_fees_bal' => $request->txtWBalance1


        );

        $lclObjAudit = new auditWRegModel();
        $lclObjAudit->au_wreg_reg_id = $request->txtWUniqueId1;
        $lclObjAudit->au_wreg_title = $request->txtWsTitle1;
        $lclObjAudit->au_wreg_name_of_clg = $request->selWClgName1;
        $lclObjAudit->au_wreg_clg_address =$request->txtWClgAddress1;
        $lclObjAudit->au_wreg_con_per_name = $request->txtConPerName1;
        $lclObjAudit->au_wreg_con_email = $request->txtConEmail1;
        $lclObjAudit->au_wreg_con_mobile_no = $request->txtConMobile1;
        $lclObjAudit->au_wreg_company_name = $request->selCompanyAddress1;
        $lclObjAudit->au_wreg_gstin = $request->txtGstin1;
        $lclObjAudit->au_wreg_email = $request->txtEmail1;
        $lclObjAudit->au_wreg_contact = $request->txtContact1;
        $lclObjAudit->au_wreg_company_address = $request->txtCompanyAddress1;
        $lclObjAudit->au_wreg_start_date = $request->txtWStartDate1;
        $lclObjAudit->au_wreg_end_date = $request->txtWEndDate1;
        $lclObjAudit->au_wreg_hrs_or_day = $request->txtWDays1;
        $lclObjAudit->au_wreg_no_of_student = $request->txtWStudent1;
        $lclObjAudit->au_wreg_reg_date = $request->txtWRegDate1;
        $lclObjAudit->au_wreg_reg_status = $request->selRegStatus1;
        $lclObjAudit->au_wreg_total_fees = $request->txtWTotalFees1;
        
        $lclObjAudit->au_wreg_fees_paid = $request->txtWEPaidFees1;
        $lclObjAudit->au_wreg_fees_bal = $request->txtWBalance1;
        $lclObjAudit->au_wreg_user_name = Auth::user()->name;
        $lclObjAudit->au_wreg_user_email = Auth::user()->email;
        $lclObjAudit->au_wreg_action = "edit";
        $lclObjAudit->save();

         //adding Payment Details
        if($request->selWPayMode1 != ""){
            if($request->WPimagePath1 == "") {  

        $lclWpName1 = explode(".", $_FILES["wpimage1"]["name"]);
        $lclWPImageName1 = $lclWpName1[1];
        $lclWPNewImageName1 = "INFWS0".$request->edit_id."Update.".$lclWPImageName1;
            move_uploaded_file($_FILES["wpimage1"]["tmp_name"],"uploaded-images/workshop/payment/" . $lclWPNewImageName1);
        $lclWPLocation = "../infysky_modules/uploaded-images/workshop/payment/".$lclWPNewImageName1;
       } else {
             $lclWPLocation = "";
        }

        $lclObj1 = new WPayModel();

        $lclObj1->wpay_wg_id = $request->edit_id;
        $lclObj1->wpay_payment_mode = $request->selWPayMode1;
        $lclObj1->wpay_transaction_id = $request->txtWTranId1;
        $lclObj1->wpay_date =$request->txtWPayDate1;
        $lclObj1->wpay_amount = $request->txtWPayAmount1;
        $lclObj1->wpay_pay_image = $lclWPLocation;
        $lclObj1->wpay_user_name = Auth::user()->name;
        $lclObj1->wpay_user_email = Auth::user()->email;
        $lclObj1->save();

    //Audit Payment Insertion
        $lclObjAudit1 = new auditWPayModel();
        $lclObjAudit1->au_wpay_wg_id = $request->edit_id;
        $lclObjAudit1->au_wpay_payment_mode = $request->selWPayMode1;
        $lclObjAudit1->au_wpay_transaction_id = $request->txtWTranId1;
        $lclObjAudit1->au_wpay_date =$request->txtWPayDate1;
        $lclObjAudit1->au_wpay_amount = $request->txtWPayAmount1;
        $lclObjAudit1->au_wpay_pay_image = $lclWPLocation;
        $lclObjAudit1->au_wpay_user_name = Auth::user()->name;
        $lclObjAudit1->au_wpay_user_email = Auth::user()->email;
        $lclObjAudit1->au_wpay_action = "edit";
        $lclObjAudit1->save();
    }
        WRegModel::wherewreg_id($request->edit_id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }


    public function delete(Request $request) {

        $form_data = array(
            'wreg_status' => 1

        );
        WRegModel::wherewreg_id($request->id)->update($form_data);

        $data1 = WRegModel::where('wreg_id', '=', $request->id)->first();
        $data1->wreg_id;
        $lclObjAudit = new auditWRegModel();
         // audit table insertion
        $lclObjAudit->au_wreg_reg_id = $data1->wreg_reg_id;
        $lclObjAudit->au_wreg_title = $data1->wreg_title;
        $lclObjAudit->au_wreg_name_of_clg = $data1->wreg_name_of_clg;
        $lclObjAudit->au_wreg_clg_address =$data1->wreg_clg_address;
        $lclObjAudit->au_wreg_con_per_name = $data1->wreg_con_per_name;
        $lclObjAudit->au_wreg_con_email = $data1->wreg_con_email;
        $lclObjAudit->au_wreg_con_mobile_no = $data1->wreg_con_mobile_no;
        $lclObjAudit->au_wreg_start_date = $data1->wreg_start_date;
        $lclObjAudit->au_wreg_end_date = $data1->wreg_end_date;
        $lclObjAudit->au_wreg_hrs_or_day = $data1->wreg_hrs_or_day;
        $lclObjAudit->au_wreg_no_of_student = $data1->wreg_no_of_student;
        $lclObjAudit->au_wreg_company_name = $data1->wreg_company_name;
        $lclObjAudit->au_wreg_gstin = $data1->wreg_gstin;
        $lclObjAudit->au_wreg_email = $data1->wreg_email;
        $lclObjAudit->au_wreg_contact = $data1->wreg_contact;
        $lclObjAudit->au_Wreg_company_address = $data1->Wreg_company_address;
        $lclObjAudit->au_wreg_total_fees = $data1->wreg_total_fees;
        $lclObjAudit->au_wreg_fees_paid = $data1->wreg_fees_paid;
        $lclObjAudit->au_wreg_fees_bal = $data1->wreg_fees_bal;
        $lclObjAudit->au_wreg_user_name = Auth::user()->name;
        $lclObjAudit->au_wreg_user_email = Auth::user()->email;
        $lclObjAudit->au_wreg_action = "delete";
      
        $lclObjAudit->save();
    }

     //geting Course Payment Data For editing
    public function getWsPaymentData(Request $request) {
        $dataTable = WPayModel::where('wpay_wg_id', '=', $request->edit_id)->orderBy('wpay_date' , 'DESC')->get();
        return encrypt(json_encode($dataTable));
    }

     //audit_workshop_reg
    public function WorkshopRegView(){
        $data1 = auditWRegModel::where('au_wreg_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('audit_workshop_reg')->withData($data)->with('sl_no', 1);
    }

    public function getWorkshopData(Request $request) {
        $dataTable = WRegModel::where('Wreg_id', '=', $request->inputVal)->get();
        return encrypt(json_encode($dataTable));
    }

    //updating payment image
    public function UpdatePaymentTransactionImage(Request $request) {
        $lclName1 = explode(".", $_FILES["wphimage1"]["name"]);
        $lclImageName1 = $lclName1[1];
        $lclNewImageName1 = "INFWS0".$request->payment_edit_id."Update.".$lclImageName1;
        move_uploaded_file($_FILES["wphimage1"]["tmp_name"],"uploaded-images/workshop/payment/" . $lclNewImageName1);
        $lclWPHLocation = "../infysky_modules/uploaded-images/workshop/payment/".$lclNewImageName1;

        $form_data = array(
            'Wpay_pay_image' => $lclWPHLocation

        );
        WPayModel::wherewpay_id($request->payment_edit_id)->update($form_data);

        return encrypt(json_encode('1'));
    }

   
    public function searchCollageAddress(Request $request) {
        $dataTable = collageMasterModel::where('clg_name', '=', $request->selWClgName)->get();

        return encrypt(json_encode($dataTable));
    }

    //company address
    public function searchAddress(Request $request) {

        $data = addressMasterModel::where('adm_status', '=', 0)->where('adm_company_name', '=', $request->selCompanyAddress)->get();

        return encrypt(json_encode($data));
    }

    //URL sending
    public function smsDetails(Request $request) {

         $lclFeedbackLink = WRegModel::where('wreg_id', '=', $request->inputVal)->first();
        // return (json_encode($dataTable));
         $lclAllEmail = array();
          $lclStudentEmail = studentDetailsModel::selectRaw('sd_email AS schoolEmail')->where('sd_workshop_id', '=', $request->inputVal)->get();

          foreach($lclStudentEmail as $username) {
                $lclAllEmail[] = $username->schoolEmail;
            }

        // print_r($lclAllEmail);

       //URL through sms sending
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


      //URL through mail sending

        $to_name = "Workshop Registration";
        $aLink = $lclFeedbackLink->wreg_feedback_link;
        $link = 'Give your valuable Feedback Here';

        $to_email = $lclAllEmail;
 

        $data = array(  'name'=>'Hi,',
                        'aLink'=> $aLink,
                        'body' => $link
                    );

                   
        Mail::send('emails.mail_feedback_link', $data, function($message) use ($to_name, $to_email) {
        $message->to($to_email, $to_name)
        ->subject('Notification from Workshop Registration');
        $message->from('infysky.test@gmail.com', 'Notification from Workshop Registration');
        });

     // updating status = 3 after sending feedback url
        $form_data = array(
            'wreg_status' => 3

        );

        WRegModel::wherewreg_id($request->inputVal)->update($form_data);
        return response()->json('11');

}

    public function setWorkshopID(Request $request) {
        Session::put('workshpId', $request->id);
    }

}
