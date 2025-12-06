<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests;
use App\questionMasterModel;
use App\auditQuestionMasterModel;

class questionMasterController extends Controller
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

        $data1 = questionMasterModel::where('qm_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('question_master', compact('data'))->with('sl_no', 1);


    }

    public function insert(Request $request) {

        $question = questionMasterModel::where('qm_question', '=', $request->txtQuestion)->first();
        if ($question === null) {

        $lclObj = new questionMasterModel();
        $lclObjAudit = new auditQuestionMasterModel();

        $lclObj->qm_question = trim($request->txtQuestion);
        $lclObj->qm_option1 = $request->txtOption1;
        $lclObj->qm_option2 = $request->txtOption2;
        $lclObj->qm_option3 = $request->txtOption3;
        $lclObj->qm_option4 = $request->txtOption4;
        $lclObj->qm_option5 = $request->txtOption5;
        $lclObj->qm_chkbox_option = $request->chkOption;
        $lclObj->qm_chkbox_comment = $request->chkComment;
        $lclObj->qm_user_name = Auth::user()->name;
        $lclObj->qm_user_email = Auth::user()->email;

         // audit table insertion
        $lclObjAudit->au_qm_question = $request->txtQuestion;
        $lclObjAudit->au_qm_option1 = $request->txtOption1;
        $lclObjAudit->au_qm_option2 = $request->txtOption2;
        $lclObjAudit->au_qm_option3 = $request->txtOption3;
        $lclObjAudit->au_qm_option4 = $request->txtOption4;
        $lclObjAudit->au_qm_option5 = $request->txtOption5;
        $lclObjAudit->au_qm_chkbox_option = $request->chkOption;
        $lclObjAudit->au_qm_chkbox_comment = $request->chkComment;
        $lclObjAudit->au_qm_user_name = Auth::user()->name;
        $lclObjAudit->au_qm_user_email = Auth::user()->email;
        $lclObjAudit->au_qm_action = "add";

        $lclObj->save();
        $lclObjAudit->save();

        return response()->json('1');
      } else {
            return response()->json("100");
        }
    }

    public function update(Request $request) {

       // $question1 = questionMasterModel::where('qm_question', '=', $request->txtQuestion1)->first();
       //  if ($question1 === null) {

        $form_data = array(
            'qm_question' => $request->txtQuestion1,
            'qm_option1' => $request->txtOption11,
            'qm_option2' => $request->txtOption21,
            'qm_option3' => $request->txtOption31,
            'qm_option4' => $request->txtOption41,
            'qm_option5' => $request->txtOption51,
            'qm_chkbox_option' => $request->chkOption1,
            'qm_chkbox_comment' => $request->chkComment1
        );

        $lclObjAudit = new auditQuestionMasterModel();

        // audit table insertion
        $lclObjAudit->au_qm_question = $request->txtQuestion1;
        $lclObjAudit->au_qm_option1 = $request->txtOption11;
        $lclObjAudit->au_qm_option2 = $request->txtOption21;
        $lclObjAudit->au_qm_option3 = $request->txtOption31;
        $lclObjAudit->au_qm_option4 = $request->txtOption41;
        $lclObjAudit->au_qm_option5 = $request->txtOption51;
        $lclObjAudit->au_qm_chkbox_option = $request->chkOption1;
        $lclObjAudit->au_qm_chkbox_comment = $request->chkComment1;
        $lclObjAudit->au_qm_user_name = Auth::user()->name;
        $lclObjAudit->au_qm_user_email = Auth::user()->email;
        $lclObjAudit->au_qm_action = "edit";
        $lclObjAudit->save();


        questionMasterModel::whereqm_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
        
        // } else {
        //     return response()->json("200");
        // }
    }

    public function delete(Request $request) {

        $form_data = array(
            'qm_status' => 1

        );

        questionMasterModel::whereqm_id($request->id)->update($form_data);


        $data1 = questionMasterModel::where('qm_id', '=', $request->id)->first();
        $data1->qm_id;
        $lclObjAudit = new auditQuestionMasterModel();
         // audit table insertion
        $lclObjAudit->au_qm_question = $data1->qm_question;
        $lclObjAudit->au_qm_option1 = $data1->qm_option1;
        $lclObjAudit->au_qm_option2 = $data1->qm_option2;
        $lclObjAudit->au_qm_option3 = $data1->qm_option3;
        $lclObjAudit->au_qm_option4 = $data1->qm_option4;
        $lclObjAudit->au_qm_option5 = $data1->qm_option5;
        $lclObjAudit->au_qm_chkbox_option = $data1->qm_chkbox_option;
        $lclObjAudit->au_qm_chkbox_comment = $data1->qm_chkbox_comment;
        $lclObjAudit->au_qm_user_name = Auth::user()->name;
        $lclObjAudit->au_qm_user_email = Auth::user()->email;
        $lclObjAudit->au_qm_action = "delete";
        $lclObjAudit->save();
        
    }

    public function audit(){
        $data1 = auditQuestionMasterModel::where('au_qm_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('audit_question_master')->withData($data)->with('sl_no', 1);
    }
}


