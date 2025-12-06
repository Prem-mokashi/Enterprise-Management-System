<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\adminMasterModel;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\RegistersUsers;

class profileController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */
    public function __construct() {

        $this->middleware("auth");

    }

    public function profileMaster(Request $request) {

        return view('profile_master');

    }

    public function profileUpdate(Request $request) {

        if($request->txtImage === null) {
            $file = $request->file('image1');
            $lclName = Auth::user()->id ."-". $request->txtUser.'.jpg';
            $image['filePath'] = $lclName;
            $file->move(public_path().'/uploaded-images/profile/', $lclName);
            $lclProfile = "http://$_SERVER[HTTP_HOST]/infysky_modules/public/uploaded-images/profile/".$lclName;
        } else {
            $lclProfile = $request->txtImage;
        }

        Session::put('photo', $lclProfile);
        Session::put('mobile_no', $request->txtMobileNo);
        Session::put('postal_address', $request->txtAddress);
        $form_data = array(
            'email' => $request->txtEmailID,
            'mobile_no' => $request->txtMobileNo,
            'postal_address' => $request->txtAddress,
            'photo' => $lclProfile

        );

        adminMasterModel::whereid(Auth::user()->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('1');
        }
    }

    public function passwordUpdate(Request $request) {

        $lclPrePassword = Hash::make($request->txtPrevPassword);
        $lclPassword = Hash::make($request->txtPassword);
       
        $lclCheckPassword = Hash::check($request->txtPrevPassword, Auth::user()->password);
        if($lclCheckPassword) {
            Session::put('password', $lclPassword);
            $form_data = array(
                'password' => $lclPassword

            );

            adminMasterModel::whereid(Auth::user()->id)->update($form_data);
                if ($request->ajax()) {
                    return response()->json('1');
                }
        } else {
            return response()->json('10');
        }

    }

}