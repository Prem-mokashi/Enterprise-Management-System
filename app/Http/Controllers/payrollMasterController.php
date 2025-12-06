<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\payrollMasterModel;
use App\auditPayrollMasterModel;

class payrollMasterController extends Controller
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

        $data1 = payrollMasterModel::where('pm_status', '=', 0)->where('pm_email_id', '=', Auth::user()->email)->get();
        $data = encrypt($data1);

        return view('payroll_master', compact('data'));

    }

    public function update(Request $request) {

        $form_data = array(
            'pm_date' => $request->txtDate1,
            'pm_name' => $request->txtName1,
            'pm_designation' => $request->txtDesignation1,
            'pm_basic_salary' => $request->txtBasicSalary1,
            'pm_hra' => $request->txtHRA1,
            'pm_bonus' => $request->txtBonus1,
            'pm_other_allowance' => $request->txtOtherAllow1,
            'pm_incentives' => $request->txtIncentive1,
            'pm_pf' => $request->txtPF1,
            'pm_loan' => $request->txtLoan1,
            'pm_tax' => $request->txtTax1,
            'pm_insurance' => $request->txtInsurance1,
            'pm_gross_salary' => $request->txtGrossSalary1
        );

        $lclObjAudit = new auditPayrollMasterModel();

        $lclObjAudit->au_pm_date = $request->txtDate1;
        $lclObjAudit->au_pm_name = $request->txtName1;
        $lclObjAudit->au_pm_email_id = $request->txtEmailID1;
        $lclObjAudit->au_pm_designation = $request->txtDesignation1;
        $lclObjAudit->au_pm_basic_salary = $request->txtBasicSalary1;
        $lclObjAudit->au_pm_hra = $request->txtHRA1;
        $lclObjAudit->au_pm_bonus = $request->txtBonus1;
        $lclObjAudit->au_pm_other_allowance = $request->txtOtherAllow1;
        $lclObjAudit->au_pm_incentives = $request->txtIncentive1;
        $lclObjAudit->au_pm_pf = $request->txtPF1;
        $lclObjAudit->au_pm_loan = $request->txtLoan1;
        $lclObjAudit->au_pm_tax = $request->txtTax1;
        $lclObjAudit->au_pm_insurance = $request->txtInsurance1;
        $lclObjAudit->au_pm_gross_salary = $request->txtGrossSalary1;
        $lclObjAudit->au_pm_action = "update";
        $lclObjAudit->au_pm_user_name = Auth::user()->name;
        $lclObjAudit->au_pm_user_email = Auth::user()->email;

        $lclObjAudit->save();

        payrollMasterModel::wherepm_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'pm_status' => 1
        );
        
        $data1 = payrollMasterModel::where('pm_id', '=', $request->id)->first();
        $lclObjAudit = new auditPayrollMasterModel();
         // audit table insertion
        $lclObjAudit->au_pm_date = $data1->pm_date;
        $lclObjAudit->au_pm_name = $data1->pm_name;
        $lclObjAudit->au_pm_email_id = $request->pm_email_id;
        $lclObjAudit->au_pm_basic_salary = $data1->pa_basic_salary;
        $lclObjAudit->au_pm_hra = $data1->pa_hra;
        $lclObjAudit->au_pm_bonus = $data1->pa_bonus;
        $lclObjAudit->au_pm_other_allowance = $data1->pa_other_allowances;
        $lclObjAudit->au_pm_incentives = $data1->pa_incentives;
        $lclObjAudit->au_pm_pf = $data1->pa_pf;
        $lclObjAudit->au_pm_loan = $data1->pa_loan;
        $lclObjAudit->au_pm_tax = $data1->pa_tax;
        $lclObjAudit->au_pm_insurance = $data1->pa_insurance;
        $lclObjAudit->au_pm_gross_salary = $data1->pa_gross_salary;
        $lclObjAudit->au_pm_action = "delete";
        $lclObjAudit->au_pm_user_name = Auth::user()->name;
        $lclObjAudit->au_pm_user_email = Auth::user()->email;

        $lclObjAudit->save();

        payrollMasterModel::wherepm_id($request->id)->update($form_data);
        
    }

    public function audit() {

        $data1 = auditPayrollMasterModel::get();
        $data = encrypt($data1);

        return view('audit_payroll_master', compact('data'));

    }
}
