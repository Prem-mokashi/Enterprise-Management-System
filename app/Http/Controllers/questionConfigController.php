<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests;
use App\configQuestionModel;
use App\auditConfigQuestionModel;
use App\questionMasterModel;
use App\CRegModel;
use App\IRegModel;
use App\PRegModel;
use App\WRegModel;
class questionConfigController extends Controller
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

        $data1 = configQuestionModel::where('con_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('question_config', compact('data'))->with('sl_no', 1);


    }

    public function insert(Request $request) {

        $lclQuestions = explode("[]", $request->txtQuestions);
            
            for ($val = 0; $val < count($lclQuestions); $val++) {
                $lclQuestions1 = explode("[]", $request->txtQuestions);
                $lclQuestions2 = questionMasterModel::where('qm_question', '=', $lclQuestions1[$val])->first();

                //main table insertion
                $lclObj = new configQuestionModel();
                            
                $lclObj->con_reg_type = $request->selRegType;
                $lclObj->con_title = $request->selTitle;
                $lclObj->con_question = $lclQuestions1[$val];
                $lclObj->con_option1 = $lclQuestions2->qm_option1;
                $lclObj->con_option2 = $lclQuestions2->qm_option2;
                $lclObj->con_option3 = $lclQuestions2->qm_option3;
                $lclObj->con_option4 = $lclQuestions2->qm_option4;
                $lclObj->con_option5 = $lclQuestions2->qm_option5;
                $lclObj->con_chk_option = $lclQuestions2->qm_chkbox_option;
                $lclObj->con_chk_comment = $lclQuestions2->qm_chkbox_comment;
                $lclObj->con_user_name = Auth::user()->name;
                $lclObj->con_user_email = Auth::user()->email;

                $lclObj->save();

                //audit table insertion

                $lclObjAudit = new auditConfigQuestionModel();
                    
                $lclObjAudit->au_con_reg_type = $request->selRegType;
                $lclObjAudit->au_con_title = $request->selTitle;
                $lclObjAudit->au_con_question = $lclQuestions1[$val];
                $lclObjAudit->au_con_option1 = $lclQuestions2->qm_option1;
                $lclObjAudit->au_con_option2 = $lclQuestions2->qm_option2;
                $lclObjAudit->au_con_option3 = $lclQuestions2->qm_option3;
                $lclObjAudit->au_con_option4 = $lclQuestions2->qm_option4;
                $lclObjAudit->au_con_option5 = $lclQuestions2->qm_option5;
                $lclObjAudit->au_con_chk_option = $lclQuestions2->qm_chkbox_option;
                $lclObjAudit->au_con_chk_comment = $lclQuestions2->qm_chkbox_comment;
                $lclObjAudit->au_con_user_name = Auth::user()->name;
                $lclObjAudit->au_con_user_email = Auth::user()->email;
                $lclObjAudit->au_con_action = "add";

                $lclObjAudit->save();

            }

        return response()->json('1');
      
    }

  

    public function delete(Request $request) {

        $form_data = array(
            'con_status' => 1

        );

        configQuestionModel::wherecon_id($request->id)->update($form_data);


        $data1 = configQuestionModel::where('con_id', '=', $request->id)->first();
        $data1->con_id;
        $lclObjAudit = new auditConfigQuestionModel();

         // audit table insertion
        $lclObjAudit->au_con_reg_type = $data1->con_reg_type;
        $lclObjAudit->au_con_title = $data1->con_title;
        $lclObjAudit->au_con_question = $data1->con_question;
        $lclObjAudit->au_con_option1 = $data1->con_option1;
        $lclObjAudit->au_con_option2 = $data1->con_option2;
        $lclObjAudit->au_con_option3 = $data1->con_option3;
        $lclObjAudit->au_con_option4 = $data1->con_option4;
        $lclObjAudit->au_con_option5 = $data1->con_option5;
        $lclObjAudit->au_con_chk_option = $data1->con_chkbox_option;
        $lclObjAudit->au_con_chk_comment = $data1->con_chkbox_comment;
        $lclObjAudit->au_con_user_name = Auth::user()->name;
        $lclObjAudit->au_con_user_email = Auth::user()->email;
        $lclObjAudit->au_con_action = "delete";
        $lclObjAudit->save();
        
    }

    public function audit(){
        $data1 = auditConfigQuestionModel::where('au_con_status', '=', 0)->get();
        $data = encrypt($data1);
        return view('audit_question_config')->withData($data)->with('sl_no', 1);
    }

     public function searchRegStatus(Request $request) {

        if($request->selRegType == "1"){
            $lclData = CRegModel::selectRaw('creg_course_name as title')->where("creg_status", "!=", 1)->groupby("creg_course_name")->get();
        } else if($request->selRegType == "2"){
            $lclData = IRegModel::selectRaw('in_field_name as title')->where("in_status", "!=", 1)->groupby("in_field_name")->get();
        } else if($request->selRegType == "3"){
            $lclData = PRegModel::selectRaw('pro_title as title')->where("pro_status", "!=", 1)->groupby("pro_title")->get();
        } else if($request->selRegType == "4"){
            $lclData = WRegModel::selectRaw('wreg_title as title')->where("wreg_status", "!=", 1)->groupby("wreg_title")->get();
        }

        $lclQuestions = questionMasterModel::where('qm_status', '=', 0)->get();
        
        return encrypt(json_encode(array('data' => $lclData, 'questions' => $lclQuestions)));

    }
}


