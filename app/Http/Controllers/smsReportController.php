<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


use App\departmentMasterModel;
use App\studentDetailsModel;
use App\smsConfigModel;
use App\smsAccountMasterModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Auth\RegistersUsers;

class smsReportController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */
    public function __construct() {

        $this->middleware("auth");

    }

    public function reportRegistration(Request $request) {

       
        $lclDepartment = departmentMasterModel::select("dp_department_name")->where('dp_status','=', 0)->get();
        $lclSem = studentDetailsModel::where('sd_status','=', 0)->GROUPBY("sd_sem")->get();
        $lclQualification = studentDetailsModel::where('sd_status','=', 0)->GROUPBY("sd_qualification")->get();
        $lclDepartment = studentDetailsModel::where('sd_status','=', 0)->GROUPBY("sd_department")->get();

       return view('sms_report', compact('lclDepartment', 'lclSem', 'lclQualification', 'lclDepartment'));

    }

 

    public function reportRegistrationDetails(Request $request) {

       
        // if($request->selSem != "" && $request->selYear == "" && $request->selQualification == "" && $request->selDepartment == "") {

                // echo "2";
            $lclStudentDetails = studentDetailsModel::where('sd_sem', '=', $request->selSem)->where('sd_qualification', '=', $request->selQualification)->where('sd_department', '=', $request->selDepartment)->where("sd_status", "!=", 1)->GROUPBY("sd_email", "sd_mobile_no")->get();

                return encrypt(json_encode($lclStudentDetails));
        
                
        // }
        
    }

     public function sendSmsMail(Request $request) {

            $lclAllEmail = array();
        
            $lclEmail = studentDetailsModel::selectRaw('sd_email AS studentEmail')->where('sd_sem', '=', $request->selSem)->where('sd_qualification', '=', $request->selQualification)->where('sd_department', '=', $request->selDepartment)->where("sd_status", "!=", 1)->get();

            $lclMobile = studentDetailsModel::selectRaw('sd_mobile_no AS studentMobileNo')->where('sd_sem', '=', $request->selSem)->where('sd_qualification', '=', $request->selQualification)->where('sd_department', '=', $request->selDepartment)->where("sd_status", "!=", 1)->get();

            foreach($lclEmail as $username) {
                $lclAllEmail[] = $username->studentEmail;
            }

            foreach($lclMobile as $mobileNo) {
                $lclMobile .= ",". $mobileNo->studentMobileNo;
            }

            //mail sending
            $to_name = "Registration";
            // $to_email = $request->selManagers;
            $to_email = $lclAllEmail;
            $data = array(  'name'=>'Dear sir/madam,',
                            'body' => $request->txtsmsMail
                          );

                   
              Mail::send('emails.mail', $data, function($message) use ($to_name, $to_email) {
              $message->to($to_email, $to_name)
              ->subject('Notification from Registration');
              $message->from('karthikhanasi123@gmail.com', 'Notification from Registration');
              });
              
                
            //message sending
            $mobileNumber = $lclMobile;
            $lclMessage = $request->txtsmsMail;

          //   $lclActiveAccount = smsConfigModel::select("msg_account_name")->where('msg_status','=', 0)->first();
          //   $lclAccount = smsAccountMasterModel::where('ac_email_id','=', $lclActiveAccount->msg_account_name)->first();
          //   $lclAuthKey = $lclAccount->ac_auth_key;
          //   $lclAccount->ac_msg_provider_name;

          //   $lclUserId = $lclAccount->ac_email_id;
          //   $lclUserPassword = $lclAccount->ac_password;

          // // check message provider

          // switch ($lclAccount->ac_msg_provider_name) {
          //     case "msg91":
          //           return $this->msg91($mobileNumber, $lclMessage, $lclAuthKey);
          //           break;

          //     case "TextLocal":
          //           return $this->TextLocal($mobileNumber, $lclMessage, $lclAuthKey);
          //           break;

          //    case "GupShup":
          //           return $this->GupShup($mobileNumber, $lclMessage, $lclAuthKey, $lclUserId, $lclUserPassword);
          //           break;

          //    case "SpringEdge":
          //           return $this->SpringEdge($mobileNumber, $lclMessage, $lclAuthKey);
          //           break;

          //    case "Kaleyra":
          //           return $this->Kaleyra($mobileNumber, $lclMessage, $lclAuthKey);
          //           break;

          //   case "TwoFactor":
          //           return $this->TwoFactor($mobileNumber, $lclMessage, $lclAuthKey);
          //           break;
              
          // }
        
          //  }
         
        

        // public function msg91($paramMobileNo, $paramMessage, $paramAuthKey) {
        //         //sms sending
        //         $authKey = $paramAuthKey;

        //         //Multiple mobiles numbers separated by comma
        //         $mobileNumber = $paramMobileNo;

        //         //Sender ID,While using route4 sender id should be 6 characters long.
        //         // $senderId = "INFREG";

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
        //             // 'sender'  => $senderId,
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
            
    

    public function getPendingDetails(Request $request) {

        $lclDate1 = date("Y-m-d", strtotime($request->txtFromDate));
        $lclDate2 = date("Y-m-d", strtotime("+1 day", strtotime($request->txtToDate)));
        
        if($request->selRegistration == "1") {

            if($request->txtFromDate == "" && $request->txtToDate == "" && $request->txtRegId == "" && $request->selStatus == "") {

                $lclTotalPending = CRegModel::where("creg_status", "!=", 1)->where("creg_reg_status", "=", 2)->selectRaw('count(*) as total, creg_collage_name, creg_working_details')->GROUPBY("creg_collage_name", "creg_working_details")->get();

            

            } else if($request->txtRegId != "") {
                $lclTotalPending = CRegModel::where("creg_status", "!=", 1)->where("creg_reg_status", "=", 2)->selectRaw('count(*) as total, creg_collage_name')->where("creg_reg_id", "=", $request->txtRegId)->GROUPBY("creg_collage_name")->get();
            } else {

                $lclTotalPending = CRegModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where("creg_status", "!=", 1)->where("creg_reg_status", "=", 2)->selectRaw('count(*) as total, creg_collage_name')->GROUPBY("creg_collage_name")->get();
            }

            return encrypt(json_encode($lclTotalPending));

        } else if($request->selRegistration == "2") {

            if($request->txtFromDate == "" && $request->txtToDate == "" && $request->txtRegId == "" && $request->selStatus == "") {
                $lclTotalPending = IRegModel::where("in_status", "!=", 1)->where("in_reg_status", "=", 2)->selectRaw('count(*) as total, in_clg_name')->GROUPBY("in_clg_name")->get();
            } else if($request->txtRegId != "") {
                
                $lclTotalPending = IRegModel::where("in_status", "!=", 1)->where("in_reg_status", "=", 2)->selectRaw('count(*) as total, in_clg_name')->where("in_reg_id", "=", $request->txtRegId)->GROUPBY("in_clg_name")->get();
            } else if($request->selStatus != "") {
                
                $lclTotalPending = IRegModel::where("in_status", "!=", 1)->where("in_reg_status", "=", 2)->selectRaw('count(*) as total, in_clg_name')->where("in_reg_id", "=", $request->txtRegId)->GROUPBY("in_clg_name")->get();
            } else {
                $lclTotalPending = IRegModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where("in_status", "!=", 1)->where("in_reg_status", "=", 2)->selectRaw('count(*) as total, in_clg_name')->GROUPBY("in_clg_name")->get();
            }

            return encrypt(json_encode($lclTotalPending));
        } else if($request->selRegistration == "3") {

            if($request->txtFromDate == "" && $request->txtToDate == "" && $request->txtRegId == "" && $request->selStatus == "") {
                $lclTotalPending = PRegModel::where("pro_status", "!=", 1)->where("pro_reg_status", "=", 2)->selectRaw('count(*) as total, pro_stu_clg_name')->GROUPBY("pro_stu_clg_name")->get();
            } else if($request->txtRegId != "") {
                
                $lclTotalPending = PRegModel::where("pro_status", "!=", 1)->where("pro_reg_status", "=", 2)->selectRaw('count(*) as total, pro_stu_clg_name')->where("pro_reg_id", "=", $request->txtRegId)->GROUPBY("pro_stu_clg_name")->get();
            } else if($request->selStatus != "") {
                
                $lclTotalPending = PRegModel::where("pro_status", "!=", 1)->where("pro_reg_status", "=", 2)->selectRaw('count(*) as total, pro_stu_clg_name')->where("pro_reg_id", "=", $request->txtRegId)->GROUPBY("pro_stu_clg_name")->get();
            } else {
                $lclTotalPending = PRegModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where("pro_status", "!=", 1)->where("pro_reg_status", "=", 2)->selectRaw('count(*) as total, pro_stu_clg_name')->GROUPBY("pro_stu_clg_name")->get();
            }

            return encrypt(json_encode($lclTotalPending));
        } else if($request->selRegistration == "4") {

            if($request->txtFromDate == "" && $request->txtToDate == "" && $request->txtRegId == "" && $request->selStatus == "") {
                $lclTotalPending = WRegModel::where("wreg_status", "!=", 1)->where("wreg_reg_status", "=", 2)->selectRaw('count(*) as total, wreg_name_of_clg')->GROUPBY("wreg_name_of_clg")->get();
            } else if($request->txtRegId != "") {
                
                $lclTotalPending = WRegModel::where("wreg_status", "!=", 1)->where("wreg_reg_status", "=", 2)->selectRaw('count(*) as total, wreg_name_of_clg')->where("wreg_reg_id", "=", $request->txtRegId)->GROUPBY("wreg_name_of_clg")->get();
            } else if($request->selStatus != "") {
                
                $lclTotalPending = WRegModel::where("wreg_status", "!=", 1)->where("wreg_reg_status", "=", 2)->selectRaw('count(*) as total, wreg_name_of_clg')->where("wreg_reg_id", "=", $request->txtRegId)->GROUPBY("wreg_name_of_clg")->get();
            } else {
                $lclTotalPending = WRegModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where("wreg_status", "!=", 1)->where("wreg_reg_status", "=", 2)->selectRaw('count(*) as total, wreg_name_of_clg')->GROUPBY("wreg_name_of_clg")->get();
            }

            return encrypt(json_encode($lclTotalPending));
        }

    }

    public function getEnquiryDetails(Request $request) {

        $lclDate1 = date("Y-m-d", strtotime($request->txtFromDate));
        $lclDate2 = date("Y-m-d", strtotime("+1 day", strtotime($request->txtToDate)));
        
        if($request->selRegistration == "1") {

            if($request->txtFromDate == "" && $request->txtToDate == "" && $request->txtRegId == "") {


                $lclTotalPending = CRegModel::where("creg_status", "!=", 1)->where("creg_reg_status", "=", 1)->selectRaw('count(*) as total, creg_collage_name, creg_working_details')->GROUPBY("creg_collage_name", "creg_working_details")->get();

            } else if($request->txtRegId != "") {

                $lclTotalPending = CRegModel::where("creg_status", "!=", 1)->where("creg_reg_status", "=", 1)->selectRaw('count(*) as total, creg_collage_name')->where("creg_reg_id", "=", $request->txtRegId)->GROUPBY("creg_collage_name")->get();

            } else {

                $lclTotalPending = CRegModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where("creg_status", "!=", 1)->where("creg_reg_status", "=", 1)->selectRaw('count(*) as total, creg_collage_name')->GROUPBY("creg_collage_name")->get();
            }

            return encrypt(json_encode($lclTotalPending));

        } else if($request->selRegistration == "2") {

            if($request->txtFromDate == "" && $request->txtToDate == "" && $request->txtRegId == "") {

                $lclTotalPending = IRegModel::where("in_status", "!=", 1)->where("in_reg_status", "=", 1)->selectRaw('count(*) as total, in_clg_name')->GROUPBY("in_clg_name")->get();
            } else if($request->txtRegId != "") {
                
                $lclTotalPending = IRegModel::where("in_status", "!=", 1)->where("in_reg_status", "=", 1)->selectRaw('count(*) as total, in_clg_name')->where("wreg_reg_id", "=", $request->txtRegId)->GROUPBY("in_clg_name")->get();
            } else if($request->selStatus != "") {
                
                $lclTotalPending = IRegModel::where("in_status", "!=", 1)->where("in_reg_status", "=", 1)->selectRaw('count(*) as total, in_clg_name')->where("wreg_reg_id", "=", $request->txtRegId)->GROUPBY("in_clg_name")->get();
            } else {
                $lclTotalPending = IRegModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where("in_status", "!=", 1)->where("in_reg_status", "=", 2)->selectRaw('count(*) as total, in_clg_name')->GROUPBY("in_clg_name")->get();
            }

            return encrypt(json_encode($lclTotalPending));

        } else if($request->selRegistration == "3") {

            if($request->txtFromDate == "" && $request->txtToDate == "" && $request->txtRegId == "") {

                $lclTotalPending = PRegModel::where("pro_status", "!=", 1)->where("pro_reg_status", "=", 1)->selectRaw('count(*) as total, pro_stu_clg_name')->GROUPBY("pro_stu_clg_name")->get();
            } else if($request->txtRegId != "") {
                
                $lclTotalPending = PRegModel::where("pro_status", "!=", 1)->where("pro_reg_status", "=", 1)->selectRaw('count(*) as total, pro_stu_clg_name')->where("pro_reg_id", "=", $request->txtRegId)->GROUPBY("pro_stu_clg_name")->get();
            } else if($request->selStatus != "") {
                
                $lclTotalPending = PRegModel::where("pro_status", "!=", 1)->where("pro_reg_status", "=", 1)->selectRaw('count(*) as total, pro_stu_clg_name')->where("pro_reg_id", "=", $request->txtRegId)->GROUPBY("pro_stu_clg_name")->get();
            } else {
                $lclTotalPending = PRegModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where("pro_status", "!=", 1)->where("pro_reg_status", "=", 2)->selectRaw('count(*) as total, pro_stu_clg_name')->GROUPBY("pro_stu_clg_name")->get();
            }

            return encrypt(json_encode($lclTotalPending));

        } else {

            if($request->txtFromDate == "" && $request->txtToDate == "" && $request->txtRegId == "") {
                $lclTotalPending = WRegModel::where("wreg_status", "!=", 1)->where("wreg_reg_status", "=", 1)->selectRaw('count(*) as total, wreg_name_of_clg')->GROUPBY("wreg_name_of_clg")->get();
            } else if($request->txtRegId != "") {
                
                $lclTotalPending = WRegModel::where("wreg_status", "!=", 1)->where("wreg_reg_status", "=", 1)->selectRaw('count(*) as total, wreg_name_of_clg')->where("wreg_reg_id", "=", $request->txtRegId)->GROUPBY("wreg_name_of_clg")->get();
            } else if($request->selStatus != "") {
                
                $lclTotalPending = WRegModel::where("wreg_status", "!=", 1)->where("wreg_reg_status", "=", 1)->selectRaw('count(*) as total, pro_stu_clg_name')->where("wreg_reg_id", "=", $request->txtRegId)->GROUPBY("wreg_name_of_clg")->get();
            } else {
                $lclTotalPending = WRegModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where("wreg_status", "!=", 1)->where("wreg_reg_status", "=", 1)->selectRaw('count(*) as total, wreg_name_of_clg')->GROUPBY("wreg_name_of_clg")->get();
            }

            return encrypt(json_encode($lclTotalPending));
        }

    }

    public function getPaidDetails(Request $request) {

        $lclDate1 = date("Y-m-d", strtotime($request->txtFromDate));
        $lclDate2 = date("Y-m-d", strtotime("+1 day", strtotime($request->txtToDate)));
        
        if($request->selRegistration == "1") {

            if($request->txtFromDate == "" && $request->txtToDate == "" && $request->txtRegId == "") {

                 $lclTotalPending = CRegModel::where("creg_status", "!=", 1)->where("creg_reg_status", "=", 3)->selectRaw('count(*) as total, creg_collage_name, creg_working_details')->GROUPBY("creg_collage_name", "creg_working_details")->get();

            } else if($request->txtRegId != "") {
                $lclTotalPending = CRegModel::where("creg_status", "!=", 1)->where("creg_reg_status", "=", 3)->selectRaw('count(*) as total, creg_collage_name')->where("creg_reg_id", "=", $request->txtRegId)->GROUPBY("creg_collage_name")->get();
            } else {

                $lclTotalPending = CRegModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where("creg_status", "!=", 1)->where("creg_reg_status", "=", 3)->selectRaw('count(*) as total, creg_collage_name')->GROUPBY("creg_collage_name")->get();
            }

            return encrypt(json_encode($lclTotalPending));

        } else if($request->selRegistration == "2") {

            if($request->txtFromDate == "" && $request->txtToDate == "" && $request->txtRegId == "") {

                $lclTotalPending = IRegModel::where("in_status", "!=", 1)->where("in_reg_status", "=", 3)->selectRaw('count(*) as total, in_clg_name')->GROUPBY("in_clg_name")->get();
            } else if($request->txtRegId != "") {
                
                $lclTotalPending = IRegModel::where("in_status", "!=", 1)->where("in_reg_status", "=", 3)->selectRaw('count(*) as total, in_clg_name')->where("in_reg_id", "=", $request->txtRegId)->GROUPBY("in_clg_name")->get();
            } else if($request->selStatus != "") {
                
                $lclTotalPending = IRegModel::where("in_status", "!=", 1)->where("in_reg_status", "=", 3)->selectRaw('count(*) as total, in_clg_name')->where("in_reg_id", "=", $request->txtRegId)->GROUPBY("in_clg_name")->get();
            } else {
                $lclTotalPending = IRegModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where("in_status", "!=", 1)->where("in_reg_status", "=", 2)->selectRaw('count(*) as total, in_clg_name')->GROUPBY("in_clg_name")->get();
            }

            return encrypt(json_encode($lclTotalPending));

        } else if($request->selRegistration == "3") {

            if($request->txtFromDate == "" && $request->txtToDate == "" && $request->txtRegId == "") {

                $lclTotalPending = PRegModel::where("pro_status", "!=", 1)->where("pro_reg_status", "=", 3)->selectRaw('count(*) as total, pro_stu_clg_name')->GROUPBY("pro_stu_clg_name")->get();
            } else if($request->txtRegId != "") {
                
                $lclTotalPending = PRegModel::where("pro_status", "!=", 1)->where("pro_reg_status", "=", 3)->selectRaw('count(*) as total, pro_stu_clg_name')->where("pro_reg_id", "=", $request->txtRegId)->GROUPBY("pro_stu_clg_name")->get();
            } else if($request->selStatus != "") {
                
                $lclTotalPending = PRegModel::where("pro_status", "!=", 1)->where("pro_reg_status", "=", 3)->selectRaw('count(*) as total, pro_stu_clg_name')->where("pro_reg_id", "=", $request->txtRegId)->GROUPBY("pro_stu_clg_name")->get();
            } else {
                $lclTotalPending = PRegModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where("pro_status", "!=", 1)->where("pro_reg_status", "=", 2)->selectRaw('count(*) as total, pro_stu_clg_name')->GROUPBY("pro_stu_clg_name")->get();
            }

            return encrypt(json_encode($lclTotalPending));

        } else {

            if($request->txtFromDate == "" && $request->txtToDate == "" && $request->txtRegId == "") {
                $lclTotalPending = WRegModel::where("wreg_status", "!=", 1)->where("wreg_reg_status", "=", 3)->selectRaw('count(*) as total, wreg_name_of_clg')->GROUPBY("wreg_name_of_clg")->get();
            } else if($request->txtRegId != "") {
                
                $lclTotalPending = WRegModel::where("wreg_status", "!=", 1)->where("wreg_reg_status", "=", 3)->selectRaw('count(*) as total, wreg_name_of_clg')->where("wreg_reg_id", "=", $request->txtRegId)->GROUPBY("wreg_name_of_clg")->get();
            } else if($request->selStatus != "") {
                
                $lclTotalPending = WRegModel::where("wreg_status", "!=", 1)->where("wreg_reg_status", "=", 3)->selectRaw('count(*) as total, wreg_name_of_clg')->where("wreg_reg_status", "=", $request->selStatus)->GROUPBY("wreg_name_of_clg")->get();
            } else {
                $lclTotalPending = WRegModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where("wreg_status", "!=", 1)->where("wreg_reg_status", "=", 3)->selectRaw('count(*) as total, wreg_name_of_clg')->GROUPBY("wreg_name_of_clg")->get();
            }

            return encrypt(json_encode($lclTotalPending));
        }

    }

    public function getAllDetails(Request $request) {

        $lclDate1 = date("Y-m-d", strtotime($request->txtFromDate));
        $lclDate2 = date("Y-m-d", strtotime("+1 day", strtotime($request->txtToDate)));
        
        if($request->selRegistration == "1") {

            if($request->txtFromDate == "" && $request->txtToDate == "" && $request->txtRegId == "") {


                $lclTotalPending = CRegModel::where("creg_status", "!=", 1)->selectRaw('count(*) as total, creg_collage_name, creg_working_details')->GROUPBY("creg_collage_name", "creg_working_details")->get();

            } else if($request->txtRegId != "") {

                $lclTotalPending = CRegModel::where("creg_status", "!=", 1)->selectRaw('count(*) as total, creg_collage_name')->where("creg_reg_id", "=", $request->txtRegId)->GROUPBY("creg_collage_name")->get();
                
            } else {

                $lclTotalPending = CRegModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where("creg_status", "!=", 1)->selectRaw('count(*) as total, creg_collage_name')->GROUPBY("creg_collage_name")->get();
            }

            return encrypt(json_encode($lclTotalPending));

        } if($request->selRegistration == "2") {

            if($request->txtFromDate == "" && $request->txtToDate == "" && $request->txtRegId == "") {

                $lclTotalPending = IRegModel::where("in_status", "!=", 1)->selectRaw('count(*) as total, in_clg_name')->GROUPBY("in_clg_name")->get();

            } else if($request->txtRegId != "") {

                $lclTotalPending = IRegModel::where("in_status", "!=", 1)->selectRaw('count(*) as total, in_clg_name')->where("in_reg_id", "=", $request->txtRegId)->GROUPBY("in_clg_name")->get();
                
            } else {

                $lclTotalPending = IRegModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where("in_status", "!=", 1)->selectRaw('count(*) as total, in_clg_name')->GROUPBY("in_clg_name")->get();
            }

            return encrypt(json_encode($lclTotalPending));

        } if($request->selRegistration == "3") {

            if($request->txtFromDate == "" && $request->txtToDate == "" && $request->txtRegId == "") {

                $lclTotalPending = IRegModel::where("in_status", "!=", 1)->selectRaw('count(*) as total, in_clg_name')->GROUPBY("in_clg_name")->get();

            } else if($request->txtRegId != "") {

                $lclTotalPending = IRegModel::where("in_status", "!=", 1)->selectRaw('count(*) as total, in_clg_name')->where("in_reg_id", "=", $request->txtRegId)->GROUPBY("in_clg_name")->get();
                
            } else {

                $lclTotalPending = IRegModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where("in_status", "!=", 1)->selectRaw('count(*) as total, in_clg_name')->GROUPBY("in_clg_name")->get();
            }

            return encrypt(json_encode($lclTotalPending));

        } else {

            if($request->txtFromDate == "" && $request->txtToDate == "" && $request->txtRegId == "") {

                $lclTotalPending = WRegModel::where("wreg_status", "!=", 1)->selectRaw('count(*) as total, wreg_name_of_clg')->GROUPBY("wreg_name_of_clg")->get();

            } else if($request->txtRegId != "") {
                $lclTotalPending = WRegModel::where("wreg_status", "!=", 1)->selectRaw('count(*) as total, wreg_name_of_clg')->where("wreg_reg_id", "=", $request->txtRegId)->GROUPBY("wreg_name_of_clg")->get();
            } else if($request->selStatus != "") {
                $lclTotalPending = WRegModel::where("wreg_status", "!=", 1)->selectRaw('count(*) as total, wreg_name_of_clg')->where("wreg_reg_status", "=", $request->selStatus)->GROUPBY("wreg_name_of_clg")->get();
            } else {

                $lclTotalPending = WRegModel::whereBetween('created_at', [$lclDate1, $lclDate2])->where("wreg_status", "!=", 1)->selectRaw('count(*) as total, wreg_name_of_clg')->GROUPBY("wreg_name_of_clg")->get();
            }

            return encrypt(json_encode($lclTotalPending));
        }

    }

    public function getSchoolDetails(Request $request) {

        $lclDate1 = date("Y-m-d", strtotime($request->txtFromDate));
        $lclDate2 = date("Y-m-d", strtotime("+1 day", strtotime($request->txtToDate)));

        if($request->selRegistration == "1") {

            $lclSchoolDetails = CRegModel::where('creg_collage_name', '=', $request->txtID)->where("creg_status", "!=", 1)->where('creg_reg_status', '=', $request->txtRegStatus)->get();
            

        }  if($request->selRegistration == "2") {

            $lclSchoolDetails = IRegModel::where('in_clg_name', '=', $request->txtID)->where("in_status", "!=", 1)->where('in_reg_status', '=', $request->txtRegStatus)->get();
            

        } else if($request->selRegistration == "3"){
            $lclSchoolDetails = PRegModel::where('pro_stu_clg_name', '=', $request->txtID)->where("pro_status", "!=", 1)->where('pro_reg_status', '=', $request->txtRegStatus)->get();
           
        } else if($request->selRegistration == "4") {
            $lclSchoolDetails = WRegModel::where('wreg_name_of_clg', '=', $request->txtID)->where("wreg_status", "!=", 1)->where('wreg_reg_status', '=', $request->txtRegStatus)->get();
        }

        return encrypt(json_encode($lclSchoolDetails));
    }

    public function getSchoolDetailsOccupation(Request $request) {

        $lclDate1 = date("Y-m-d", strtotime($request->txtFromDate));
        $lclDate2 = date("Y-m-d", strtotime("+1 day", strtotime($request->txtToDate)));

        if($request->selRegistration == "1") {

            $lclSchoolDetails = CRegModel::where('creg_working_details', '=', $request->txtID)->where("creg_status", "!=", 1)->where('creg_reg_status', '=', $request->txtRegStatus)->get();
            

        }  if($request->selRegistration == "2") {

            $lclSchoolDetails = IRegModel::where('in_clg_name', '=', $request->txtID)->where("in_status", "!=", 1)->where('in_reg_status', '=', $request->txtRegStatus)->get();
            

        } else if($request->selRegistration == "3"){
            $lclSchoolDetails = PRegModel::where('pro_stu_clg_name', '=', $request->txtID)->where("pro_status", "!=", 1)->where('pro_reg_status', '=', $request->txtRegStatus)->get();
           
        } else if($request->selRegistration == "4") {
            $lclSchoolDetails = WRegModel::where('wreg_name_of_clg', '=', $request->txtID)->where("wreg_status", "!=", 1)->where('wreg_reg_status', '=', $request->txtRegStatus)->get();
        }

        return encrypt(json_encode($lclSchoolDetails));
    }

    public function updateCourseReg(Request $request) {

         $lclcheckbox2 = ($request->proId1) == "null" ? "" : $request->proId1;
        // Remove last commma from the CheckBox
        $lclCheckbox3 = rtrim($lclcheckbox2, ", ");
        
    //Updating Student Photo
        if($request->CimagePath1 == "") {

            // ud_image1
            $lclName1 = explode(".", $_FILES["image1"]["name"]);
            $lclImageName1 = $lclName1[1];
            $lclNewImageName1 = "INFCR0".$request->edit_id."Update.".$lclImageName1;
            move_uploaded_file($_FILES["image1"]["tmp_name"],"../uploaded-images/course/student-photo/" . $lclNewImageName1);
            $lclLocation = "http://$_SERVER[HTTP_HOST]/registration/uploaded-images/course/student-photo/".$lclNewImageName1;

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
//adding Payment Details
        if($request->selCPayMode1 != ""){
            if($request->CPimagePath1 == "") {  

        $lclCpName1 = explode(".", $_FILES["cpimage1"]["name"]);
        $lclCPImageName1 = $lclCpName1[1];
        $lclCPNewImageName1 = "INFCR0".$request->edit_id."Update.".$lclCPImageName1;
            move_uploaded_file($_FILES["cpimage1"]["tmp_name"],"../uploaded-images/course/payment/" . $lclCPNewImageName1);
        $lclCPLocation = "http://$_SERVER[HTTP_HOST]/registration/uploaded-images/course/payment/".$lclCPNewImageName1;
       } else {
             $lclCPLocation = "";
        }
        if($request->selCPayMode1 != "") {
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
        }

    }

    CRegModel::wherecreg_id($request->edit_id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

 public function updateInternshipReg(Request $request) {
        
    //Updating Student Photo
        if($request->IimagePath1 == "") {

            // ud_image1
            $lclName1 = explode(".", $_FILES["intimage1"]["name"]);
            $lclImageName1 = $lclName1[1];
            $lclNewImageName1 = "INFIR0".$request->edit_id."Update.".$lclImageName1;
            move_uploaded_file($_FILES["intimage1"]["tmp_name"],"../uploaded-images/internship/student-photo/" . $lclNewImageName1);
            $lclLocation = "http://$_SERVER[HTTP_HOST]/registration/uploaded-images/internship/student-photo/".$lclNewImageName1;

    } else {

            $lclLocation = $request->IimagePath1;

    } 

  

      //Updating Course_Registration Details
        $form_data = array(

            'in_student_fullname' => $request->txtIFullName2,
            'in_stu_email' => $request->txtIEmail2,
            'in_stu_phone_no' => $request->txtIMobile2,
            'in_stu_photo' => $lclLocation,
            'in_field_name' => $request->selField2,
            'in_clg_name' => $request->selCollage2,
            'in_area' => $request->txtArea2,
            'in_city' => $request->txtCity2,
            'in_pincode' => $request->txtPinCode2,
            'in_state' => $request->txtState2,
            'in_country' => $request->txtCountry2,
            'in_per_area' => $request->txtPerArea2,
            'in_per_city' => $request->txtPerCity2,
            'in_per_pincode' => $request->txtPerPinCode2,
            'in_per_state' => $request->txtPerState2,
            'in_per_country' => $request->txtPerCountry2,           
            'in_internship_plan' => $request->txtIntPlan2,
            'in_duration' => $request->txtIDuration2,
            'in_reg_date' => $request->txtIRegDate2,
            'in_reg_status' => $request->selRegStatus2,
            'in_total_fees' => $request->txtITotalFees2,
            'in_fees_paid' => $request->txtIEPaidFees2,
            'in_fees_bal' => $request->txtIBalance2
        );

    //adding Payment Details
       if($request->selCPayMode1 != ""){
            if($request->CPimagePath1 == "") {  

        $lclCpName1 = explode(".", $_FILES["cpimage1"]["name"]);
        $lclCPImageName1 = $lclCpName1[1];
        $lclCPNewImageName1 = "INFIR0".$request->edit_id."Update.".$lclCPImageName1;
            move_uploaded_file($_FILES["cpimage1"]["tmp_name"],"../uploaded-images/internship/payment/" . $lclCPNewImageName1);
        $lclCPLocation = "http://$_SERVER[HTTP_HOST]/registration/uploaded-images/internship/payment/".$lclCPNewImageName1;
       } else {
             $lclCPLocation = "";
        }
        if($request->selCPayMode1 != "") {

            $lclObj1 = new IPayModel();

            $lclObj1->ipay_ig_id = $request->edit_id;
            $lclObj1->ipay_payment_mode = $request->selCPayMode1;
            $lclObj1->ipay_transaction_id = $request->txtCTranId1;
            $lclObj1->ipay_pay_date =$request->txtCPayDate1;
            $lclObj1->ipay_amount = $request->txtCPayAmount1;
            $lclObj1->ipay_pay_image = $lclCPLocation;
            $lclObj1->ipay_user_name = Auth::user()->name;
            $lclObj1->ipay_user_email = Auth::user()->email;
            $lclObj1->save();

        }
    }
        IRegModel::wherein_id($request->edit_id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
 }




public function updateProjectReg(Request $request) {
        
     $lclcheckbox2 = ($request->proId1) == "null" ? "" : $request->proId1;
        // Remove last commma from the CheckBox
        $lclCheckbox3 = rtrim($lclcheckbox2, ", ");
        
        if($request->LedimagePath1 == "") {

            // ud_image1
            $lclName1 = explode(".", $_FILES["limage1"]["name"]);
            $lclImageName1 = $lclName1[1];
            $lclNewImageName1 = "INFPR0".$request->edit_id."Update.".$lclImageName1;
            move_uploaded_file($_FILES["limage1"]["tmp_name"],"../uploaded-images/project/student-photo/" . $lclNewImageName1);
            $lclLocation = "http://$_SERVER[HTTP_HOST]/registration/uploaded-images/project/student-photo/".$lclNewImageName1;

        } else {

                $lclLocation = $request->LedimagePath1;

        } 
        

        // echo $request->txtNewAssoName;
        $lclAssoName = $request->txtNewAssoName1;
        $lclAssoName1 = ltrim($lclAssoName, ",");

        $lclAssoEmail = $request->txtNewAssoEmail1;
        $lclAssoEmail1 = ltrim($lclAssoEmail, ",");

        $lclAssoMobile = $request->txtNewAssoMobile1;
        $lclAssoMobile1 = ltrim($lclAssoMobile, ",");

        $lclAssoName2 = explode(',', $lclAssoName1);
        $lclAssoEmail2 = explode(',', $lclAssoEmail1);
        $lclAssoMobile2 = explode(',', $lclAssoMobile1);

        if(count($lclAssoName2) == 1 || count($lclAssoName2) == 2 || count($lclAssoName2) == 3 || count($lclAssoName2) == 4) {
            $lclImageLocation1 = "http://$_SERVER[HTTP_HOST]/registration/uploaded-images/project/asso-image/".$request->edit_id."-1.jpg";

                $lclPath = "../uploaded-images/project/asso-image/".$request->edit_id."-1.jpg";

                $baseContent = file_get_contents($request->txtImageURL11);
                file_put_contents($lclPath, $baseContent);
            } else {
                $lclImageLocation1 = "";
            }

        if(count($lclAssoName2) == 2 || count($lclAssoName2) == 3 || count($lclAssoName2) == 4) {
            $lclImageLocation2 = "http://$_SERVER[HTTP_HOST]/registration/uploaded-images/project/asso-image/".$request->edit_id."-2.jpg";

                $lclPath = "../uploaded-images/project/asso-image/".$request->edit_id."-2.jpg";

                $baseContent = file_get_contents($request->txtImageURL12);
                file_put_contents($lclPath, $baseContent);
            } else {
                $lclImageLocation2 = "";
            }

        if(count($lclAssoName2) == 3 || count($lclAssoName2) == 4) {
            $lclImageLocation3 = "http://$_SERVER[HTTP_HOST]/registration/uploaded-images/project/asso-image/".$request->edit_id."-3.jpg";

                $lclPath = "../uploaded-images/project/asso-image/".$request->edit_id."-3.jpg";

                $baseContent = file_get_contents($request->txtImageURL13);
                file_put_contents($lclPath, $baseContent);
            } else {
                $lclImageLocation3 = "";
            }

        if(count($lclAssoName2) == 4) {
            $lclImageLocation4 = "http://$_SERVER[HTTP_HOST]/registration/uploaded-images/project/asso-image/".$request->edit_id."-4.jpg";

                $lclPath = "../uploaded-images/project/asso-image/".$request->edit_id."-4.jpg";

                $baseContent = file_get_contents($request->txtImageURL14);
                file_put_contents($lclPath, $baseContent);
            } else {
                $lclImageLocation4 = "";
            }
        // }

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

  

       //Updating Project_Registration Details
        $form_data = array(

            'pro_led_fullname' => $request->txtLedFullname3,
            'pro_led_email' => $request->txtLedEmail3,
            'pro_led_mobile_no' => $request->txtLedMobile3,
            'pro_led_photo' => $lclLocation,
            'pro_stu_clg_name' => $request->selCollage3,
            'pro_stu_department_name' => $request->selDepartment3,
            'pro_stud_sem' => $request->selSem3,
            'pro_title' => $request->txtProTitle3,
            'pro_reg_date' => $request->txtProRegDate3,
            'pro_reg_status' => $request->selRegStatus3,
            'pro_total_fees' => $request->txtPTotalFees3,
            'pro_fees_paid' => $request->txtPEPaidFees3,
            'pro_fees_bal' => $request->txtPBalance3,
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


    //adding Payment Details
       if($request->selCPayMode1 != ""){
            if($request->CPimagePath1 == "") {  

        $lclCpName1 = explode(".", $_FILES["cpimage1"]["name"]);
        $lclCPImageName1 = $lclCpName1[1];
        $lclCPNewImageName1 = "INFPR0".$request->edit_id."Update.".$lclCPImageName1;
            move_uploaded_file($_FILES["cpimage1"]["tmp_name"],"../uploaded-images/project/payment/" . $lclCPNewImageName1);
        $lclCPLocation = "http://$_SERVER[HTTP_HOST]/registration/uploaded-images/project/payment/".$lclCPNewImageName1;
       } else {
             $lclCPLocation = "";
        }
        if($request->selCPayMode1 != "") {

            $lclObj1 = new proPayModel();

            $lclObj1->pro_pay_pg_id = $request->edit_id;
            $lclObj1->pro_pay_payment_mode = $request->selCPayMode1;
            $lclObj1->pro_pay_transaction_id = $request->txtCTranId1;
            $lclObj1->pro_pay_date =$request->txtCPayDate1;
            $lclObj1->pro_pay_amount = $request->txtCPayAmount1;
            $lclObj1->pro_pay_image = $lclCPLocation;
            $lclObj1->pro_pay_user_name = Auth::user()->name;
            $lclObj1->pro_pay_user_email = Auth::user()->email;
            $lclObj1->save();

        }
    }
        PRegModel::wherepro_id($request->edit_id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
 }


 public function updateWorkshopReg(Request $request) {
        
    
  

      //Updating Course_Registration Details
        $form_data = array(


            'wreg_title' => $request->txtWsTitle4,
            'wreg_name_of_clg' => $request->selWClgName4,
            'wreg_clg_address' => $request->txtWClgAddress4,
            'wreg_con_per_name' => $request->txtConPerName4,
            'wreg_con_email' => $request->txtConEmail4,
            'wreg_con_mobile_no' => $request->txtConMobile4,
            'wreg_start_date' => $request->txtWStartDate4,
            'wreg_end_date' => $request->txtWEndDate4,
            'wreg_hrs_or_day' => $request->txtWDays4,
            'wreg_no_of_student' => $request->txtWStudent4,
            'wreg_reg_date' => $request->txtWRegDate4,
            'wreg_reg_status' => $request->selRegStatus4,
            'wreg_total_fees' => $request->txtWTotalFees4,
            'wreg_fees_paid' => $request->txtWEPaidFees4,
            'wreg_fees_bal' => $request->txtWBalance4

        );

    //adding Payment Details
       if($request->selCPayMode1 != ""){
            if($request->CPimagePath1 == "") {  

        $lclCpName1 = explode(".", $_FILES["cpimage1"]["name"]);
        $lclCPImageName1 = $lclCpName1[1];
        $lclCPNewImageName1 = "INFWS0".$request->edit_id."Update.".$lclCPImageName1;
            move_uploaded_file($_FILES["cpimage1"]["tmp_name"],"../uploaded-images/workshop/payment/" . $lclCPNewImageName1);
        $lclCPLocation = "http://$_SERVER[HTTP_HOST]/registration/uploaded-images/workshop/payment/".$lclCPNewImageName1;
       } else {
             $lclCPLocation = "";
        }
        if($request->selCPayMode1 != "") {

            $lclObj1 = new WPayModel();

            $lclObj1->wpay_wg_id = $request->edit_id;
            $lclObj1->wpay_payment_mode = $request->selCPayMode1;
            $lclObj1->wpay_transaction_id = $request->txtCTranId1;
            $lclObj1->wpay_date =$request->txtCPayDate1;
            $lclObj1->wpay_amount = $request->txtCPayAmount1;
            $lclObj1->wpay_pay_image = $lclCPLocation;
            $lclObj1->wpay_user_name = Auth::user()->name;
            $lclObj1->wpay_user_email = Auth::user()->email;
            $lclObj1->save();

        }
    }
        WRegModel::wherewreg_id($request->edit_id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
 }

}
 
