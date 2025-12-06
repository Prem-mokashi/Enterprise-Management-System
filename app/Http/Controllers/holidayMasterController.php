<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\holidayMasterModel;
use App\auditHolidayMasterModel;

class holidayMasterController extends Controller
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

        $data1 = holidayMasterModel::where('lh_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('holidays_master', compact('data'));

    }

    public function insert(Request $request) {

        $lclObj = new holidayMasterModel();
        $lclObjAudit = new auditHolidayMasterModel();

        $lclOccasion = holidayMasterModel::select('lh_occasion')->where('lh_status', '=', 0)->where('lh_occasion', '=', $request->txtOccasion)->where('lh_date', '=', $request->txtDate)->first();
        if($lclOccasion === null) {

            // main table insertion
            $lclObj->lh_occasion = $request->txtOccasion;
            $lclObj->lh_date = $request->txtDate;
            $lclObj->lh_day = $request->txtDay;
            $lclObj->lh_user_name = Auth::user()->name;
            $lclObj->lh_user_email = Auth::user()->email;

            // audit table insertion
            $lclObjAudit->au_lh_occasion = $request->txtOccasion;
            $lclObjAudit->au_lh_date = $request->txtDate;
            $lclObjAudit->au_lh_day = $request->txtDay;
            $lclObjAudit->au_lh_action = "insert";
            $lclObjAudit->au_lh_user_name = Auth::user()->name;
            $lclObjAudit->au_lh_user_email = Auth::user()->email;

            $lclObj->save();
            $lclObjAudit->save();
            return response()->json('1');
        } else {
            return response()->json('10');
        }
        
    }

    public function update(Request $request) {

        $form_data = array(
            'lh_occasion' => $request->txtOccasion1,
            'lh_date' => $request->txtDate1,
            'lh_day' => $request->txtDay1,
        );

        $lclObjAudit = new auditHolidayMasterModel();

        $lclObjAudit->au_lh_occasion = $request->txtOccasion1;
        $lclObjAudit->au_lh_date = $request->txtDate1;
        $lclObjAudit->au_lh_day = $request->txtDay1;
        $lclObjAudit->au_lh_action = "update";
        $lclObjAudit->au_lh_user_name = Auth::user()->name;
        $lclObjAudit->au_lh_user_email = Auth::user()->email;

        $lclObjAudit->save();

        holidayMasterModel::wherelh_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'lh_status' => 1
        );
        
        $data1 = holidayMasterModel::where('lh_id', '=', $request->id)->first();
        $lclObjAudit = new auditHolidayMasterModel();
         // audit table insertion
        $lclObjAudit->au_lh_occasion = $data1->lh_occasion;
        $lclObjAudit->au_lh_date = $data1->lh_date;
        $lclObjAudit->au_lh_day = $data1->lh_day;
        $lclObjAudit->au_lh_action = "delete";
        $lclObjAudit->au_lh_user_name = Auth::user()->name;
        $lclObjAudit->au_lh_user_email = Auth::user()->email;

        $lclObjAudit->save();

        holidayMasterModel::wherelh_id($request->id)->update($form_data);
        
    }

    public function audit() {
        $data1 = auditHolidayMasterModel::get();
        $data = encrypt($data1);

        return view('audit_holiday_master', compact('data'));
    }
}
