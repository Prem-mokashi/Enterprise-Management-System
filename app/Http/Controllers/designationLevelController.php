<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\designationLevelModel;
use App\auditDesignationLevelModel;

class designationLevelController extends Controller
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

        $data1 = designationLevelModel::where('dl_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('designation_levels', compact('data'));

    }

    public function insert(Request $request) {

        $lclObj = new designationLevelModel();
        $lclObjAudit = new auditDesignationLevelModel();

        $lclDesignation = designationLevelModel::select('dl_name')->where('dl_status', '=', 0)->where('dl_name', '=', $request->txtDesLevel)->first();
        if($lclDesignation === null) {
            $lclDesignatioCode1 = designationLevelModel::select('dl_id')->orderBy('dl_id', 'desc')->limit(1)->get();

            if($lclDesignatioCode1->isEmpty()) {
                $lclDesignatioCode = "DL-1";
            } else {
                $lclDesignatioCode2 = strval($lclDesignatioCode1[0]['dl_id']+1);
                $lclDesignatioCode = "DL-".$lclDesignatioCode2;
            }
            // main table insertion
            $lclObj->dl_name = $request->txtDesLevel;
            $lclObj->dl_number = $request->txtDesLevelNo;
            $lclObj->dl_code = $lclDesignatioCode;
            $lclObj->dl_user_name = Auth::user()->name;
            $lclObj->dl_user_email = Auth::user()->email;

            // audit table insertion

            $lclObjAudit->au_dl_name = $request->txtDesLevel;
            $lclObjAudit->au_dl_code = $lclDesignatioCode;
            $lclObjAudit->au_dl_action = "insert";
            $lclObjAudit->au_dl_user_name = Auth::user()->name;
            $lclObjAudit->au_dl_user_email = Auth::user()->email;

            $lclObj->save();
            $lclObjAudit->save();
            return response()->json('1');
        } else {
            return response()->json('10');
        }

        
    }

    public function update(Request $request) {

        $form_data = array(
            'dl_name' => $request->txtDesLevel1,
            'dl_number' => $request->txtDesLevelNo1

        );

        $lclObjAudit = new auditDesignationLevelModel();

        $lclDesignatioCode1 = "DL-".$request->id;

        $lclObjAudit->au_dl_name = $request->txtDesLevel1;
        $lclObjAudit->au_dl_code = $lclDesignatioCode1;
        $lclObjAudit->au_dl_action = "update";
        $lclObjAudit->au_dl_user_name = Auth::user()->name;
        $lclObjAudit->au_dl_user_email = Auth::user()->email;

        $lclObjAudit->save();

        designationLevelModel::wheredl_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'dl_status' => 1
        );
        
        $data1 = designationLevelModel::where('dl_id', '=', $request->id)->first();
        $lclObjAudit = new auditDesignationLevelModel();
         // audit table insertion
        $lclObjAudit->au_dl_name = $data1->dl_name;
        $lclObjAudit->au_dl_code = $data1->dl_code;
        $lclObjAudit->au_dl_action = "delete";
        $lclObjAudit->au_dl_user_name = Auth::user()->name;
        $lclObjAudit->au_dl_user_email = Auth::user()->email;

        $lclObjAudit->save();

        designationLevelModel::wheredl_id($request->id)->update($form_data);
        
    }

    public function audit() {

        $data1 = auditDesignationLevelModel::get();
        $data = encrypt($data1);

        return view('audit_designation_level', compact('data'));

    }
}
