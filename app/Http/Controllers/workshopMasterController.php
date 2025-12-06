<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests;
use App\workshopMasterModel;
use App\auditworkshopMasterModel;

class workshopMasterController extends Controller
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

        $data1 = workshopMasterModel::where('ws_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('workshop_master', compact('data'))->with('sl_no', 1);


    }

    public function insert(Request $request) {

        $title = workshopMasterModel::where('ws_title', '=', $request->txtTitle)->first();
        if ($title === null) {

        $lclObj = new workshopMasterModel();
        $lclObjAudit = new auditworkshopMasterModel();

        $lclObj->ws_title = $request->txtTitle;
        $lclObj->ws_user_name = Auth::user()->name;
        $lclObj->ws_user_email = Auth::user()->email;

         // audit table insertion
        $lclObjAudit->au_ws_title = $request->txtTitle;
        $lclObjAudit->au_ws_user_name = Auth::user()->name;
        $lclObjAudit->au_ws_user_email = Auth::user()->email;
        $lclObjAudit->au_ws_action = "add";

        $lclObj->save();
        $lclObjAudit->save();

        return response()->json('1');
      } else {
            return response()->json("100");
        }
    }

    public function update(Request $request) {

        // $title1 = workshopMasterModel::where('ws_title', '=', $request->txtTitle1)->first();
        // if ($title1 === null) {

        $form_data = array(
            'ws_title' => $request->txtTitle1
        );

        $lclObjAudit = new auditworkshopMasterModel();

        // audit table insertion
        $lclObjAudit->au_ws_title = $request->txtTitle1;
		$lclObjAudit->au_ws_user_name = Auth::user()->name;
        $lclObjAudit->au_ws_user_email = Auth::user()->email;
        $lclObjAudit->au_ws_action = "edit";
        $lclObjAudit->save();


        workshopMasterModel::wherews_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        // } else {
        //     return response()->json("200");
        // }
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'ws_status' => 1

        );

        workshopMasterModel::wherews_id($request->id)->update($form_data);


        $data1 = workshopMasterModel::where('ws_id', '=', $request->id)->first();
        $data1->ws_id;
        $lclObjAudit = new auditworkshopMasterModel();
         // audit table insertion
        $lclObjAudit->au_ws_title = $data1->ws_title;
		$lclObjAudit->au_ws_user_name = Auth::user()->name;
        $lclObjAudit->au_ws_user_email = Auth::user()->email;
        $lclObjAudit->au_ws_action = "delete";
        $lclObjAudit->save();
        
    }

    public function workshopView(){
        $data1 = auditworkshopMasterModel::where('au_ws_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('audit_workshop_master')->withData($data)->with('sl_no', 1);
    }
}
