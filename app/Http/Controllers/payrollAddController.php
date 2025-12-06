<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\payrollAddModel;
use App\auditPayrollAddModel;
use App\designationLevelModel;

class payrollAddController extends Controller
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

        $data1 = payrollAddModel::where('pa_status', '=', 0)->get();
        $lclLevel = designationLevelModel::select('dl_name')->where('dl_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('payroll_add', compact('data', 'lclLevel'));

    }

    public function insert(Request $request) {

        $lclObj = new payrollAddModel();
        $lclObjAudit = new auditPayrollAddModel();

        $lclPayroll = payrollAddModel::select('pa_level')->where('pa_status', '=', 0)->where('pa_level', '=', $request->selLevel)->first();
        if($lclPayroll === null) {

            // main table insertion
            $lclObj->pa_level = $request->selLevel;
            $lclObj->pa_basic_salary = $request->txtBasicSalary;
            $lclObj->pa_hra = $request->txtHRA;
            $lclObj->pa_bonus = $request->txtBonus;
            $lclObj->pa_other_allowances = $request->txtOtherAllow;
            $lclObj->pa_incentives = $request->txtIncentive;
            $lclObj->pa_pf = $request->txtPF;
            $lclObj->pa_loan = $request->txtLoan;
            $lclObj->pa_tax = $request->txtTax;
            $lclObj->pa_insurance = $request->txtInsurance;
            $lclObj->pa_gross_salary = $request->txtGrossSalary;
            $lclObj->pa_user_name = Auth::user()->name;
            $lclObj->pa_user_email = Auth::user()->email;

            // audit table insertion
            $lclObjAudit->au_pa_level = $request->selLevel;
            $lclObjAudit->au_pa_basic_salary = $request->txtBasicSalary;
            $lclObjAudit->au_pa_hra = $request->txtHRA;
            $lclObjAudit->au_pa_bonus = $request->txtBonus;
            $lclObjAudit->au_pa_other_allowances = $request->txtOtherAllow;
            $lclObjAudit->au_pa_incentives = $request->txtIncentive;
            $lclObjAudit->au_pa_pf = $request->txtPF;
            $lclObjAudit->au_pa_loan = $request->txtLoan;
            $lclObjAudit->au_pa_tax = $request->txtTax;
            $lclObjAudit->au_pa_insurance = $request->txtInsurance;
            $lclObjAudit->au_pa_gross_salary = $request->txtGrossSalary;
            $lclObjAudit->au_pa_action = "insert";
            $lclObjAudit->au_pa_user_name = Auth::user()->name;
            $lclObjAudit->au_pa_user_email = Auth::user()->email;

            $lclObj->save();
            $lclObjAudit->save();
            return response()->json('1');
        } else {
            return response()->json('10');
        }
        
    }

    public function update(Request $request) {

        $form_data = array(
            'pa_level' => $request->selLevel1,
            'pa_basic_salary' => $request->txtBasicSalary1,
            'pa_hra' => $request->txtHRA1,
            'pa_bonus' => $request->txtBonus1,
            'pa_other_allowances' => $request->txtOtherAllow1,
            'pa_incentives' => $request->txtIncentive1,
            'pa_pf' => $request->txtPF1,
            'pa_loan' => $request->txtLoan1,
            'pa_tax' => $request->txtTax1,
            'pa_insurance' => $request->txtInsurance1,
            'pa_gross_salary' => $request->txtGrossSalary1
        );

        $lclObjAudit = new auditPayrollAddModel();

        $lclObjAudit->au_pa_level = $request->selLevel1;
        $lclObjAudit->au_pa_basic_salary = $request->txtBasicSalary1;
        $lclObjAudit->au_pa_hra = $request->txtHRA1;
        $lclObjAudit->au_pa_bonus = $request->txtBonus1;
        $lclObjAudit->au_pa_other_allowances = $request->txtOtherAllow1;
        $lclObjAudit->au_pa_incentives = $request->txtIncentive1;
        $lclObjAudit->au_pa_pf = $request->txtPF1;
        $lclObjAudit->au_pa_loan = $request->txtLoan1;
        $lclObjAudit->au_pa_tax = $request->txtTax1;
        $lclObjAudit->au_pa_insurance = $request->txtInsurance1;
        $lclObjAudit->au_pa_gross_salary = $request->txtGrossSalary1;
        $lclObjAudit->au_pa_action = "update";
        $lclObjAudit->au_pa_user_name = Auth::user()->name;
        $lclObjAudit->au_pa_user_email = Auth::user()->email;

        $lclObjAudit->save();

        payrollAddModel::wherepa_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'pa_status' => 1
        );
        
        $data1 = payrollAddModel::where('pa_id', '=', $request->id)->first();
        $lclObjAudit = new auditPayrollAddModel();
         // audit table insertion
        $lclObjAudit->au_pa_level = $data1->pa_level;
        $lclObjAudit->au_pa_basic_salary = $data1->pa_basic_salary;
        $lclObjAudit->au_pa_hra = $data1->pa_hra;
        $lclObjAudit->au_pa_bonus = $data1->pa_bonus;
        $lclObjAudit->au_pa_other_allowances = $data1->pa_other_allowances;
        $lclObjAudit->au_pa_incentives = $data1->pa_incentives;
        $lclObjAudit->au_pa_pf = $data1->pa_pf;
        $lclObjAudit->au_pa_loan = $data1->pa_loan;
        $lclObjAudit->au_pa_tax = $data1->pa_tax;
        $lclObjAudit->au_pa_insurance = $data1->pa_insurance;
        $lclObjAudit->au_pa_gross_salary = $data1->pa_gross_salary;
        $lclObjAudit->au_pa_action = "delete";
        $lclObjAudit->au_pa_user_name = Auth::user()->name;
        $lclObjAudit->au_pa_user_email = Auth::user()->email;

        $lclObjAudit->save();

        payrollAddModel::wherepa_id($request->id)->update($form_data);
        
    }

    public function audit() {

        $data1 = auditPayrollAddModel::get();
        $data = encrypt($data1);

        return view('audit_payroll_add', compact('data'));

    }
}
