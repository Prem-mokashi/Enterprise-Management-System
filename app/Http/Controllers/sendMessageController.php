<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use Illuminate\Support\Facades\Mail;


class sendMessageController extends Controller
{
    //
    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */
    public function __construct() {

        $this->middleware("auth");

    }

    public function index() {


        return view('send_message');

    }

    public function insert(Request $request) {

        // $lclObj = new sendMessageModel();

            // $lclAllEmail = array();
        
            // // main table insertion
            // $lclObj->sm_msg = $request->txtMessage;
            // $lclObj->sm_date = date("d-m-Y");
            // $lclObj->sm_user_name = Auth::user()->name;
            // $lclObj->sm_user_email = Auth::user()->email;

            // $lclATLSchoolEmail = atlLabSetupModel::selectRaw('atl_scl_email_id AS schoolEmail')->get();
            // $lclATLSchoolMobile = atlLabSetupModel::selectRaw('atl_scl_mobile_no AS schoolMobileNo')->get();

            // foreach($lclATLSchoolEmail as $username) {
            //     $lclAllEmail[] = $username->schoolEmail;
            // }

            // foreach($lclATLSchoolMobile as $mobileNo) {
            //     $lclATLSchoolMobile .= ",". $mobileNo->schoolMobileNo;
            // }

            // $authKey = "189678ATYLB2IE0rc5a40d957";

            // //Multiple mobiles numbers separated by comma
            // $mobileNumber = $lclATLSchoolMobile;

            // //Sender ID,While using route4 sender id should be 6 characters long.
            // $senderId = "ROBOTS";

            // //Your message to send, Add URL encoding here.
            // $lclMessage = $request->txtMessage;;
            // $message = urlencode($lclMessage);

            // //Define route 
            // $route = "4";
            // //Prepare you post parameters
            // $postData = array(
            //     'authkey' => $authKey,
            //     'mobiles' => $mobileNumber,
            //     'message' => $message,
            //     'sender'  => $senderId,
            //     'route'   => $route
            // );

            // //API URL
            // $url = "http://api.msg91.com/api/sendhttp.php";

            // // init the resource
            // $ch = curl_init();
            //       curl_setopt_array($ch, array(
            //       CURLOPT_URL => $url,
            //       CURLOPT_RETURNTRANSFER => true,
            //       CURLOPT_POST => true,
            //       CURLOPT_POSTFIELDS => $postData
            //     //,CURLOPT_FOLLOWLOCATION => true
            // ));


            // //Ignore SSL certificate verification
            // curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);


            // //get response
            // $output = curl_exec($ch);

            // //Print error if any
            // if(curl_errno($ch))
            // {
            //     echo 'error:' . curl_error($ch);
            // }

            // curl_close($ch);

            // var_dump($lclAllEmail);

            $lclMessage = "Hello";
            // mail sending code starts
            $to_name = "Robotics";
            // $to_email = $request->selManagers;
            $to_name = "Robotics";
            // $to_email = $request->selManagers;
            $to_email = "karthikhanasi123@gmail.com";
            $data = array(  'name'=>'Dear sir/madam,',
                            'body' => $lclMessage
                          );

                   
              Mail::send('emails.mail', $data, function($message) use ($to_name, $to_email) {
                  $message->to($to_email, $to_name)
                  ->subject('Notification from Robotics');
                  $message->from('infysky.test@gmail.com', 'Notification from Robotics');
              });
            // mail sending code ends

            // $lclObj->save();
        
            return response()->json('1');
        
        }

    public function update(Request $request) {

        $form_data = array(
            'sm_msg' => $request->txtMessage1
        );

        sendMessageModel::wheresm_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'sm_status' => 1
        );

        sendMessageModel::wheresm_id($request->id)->update($form_data);
        
    }

    
}
