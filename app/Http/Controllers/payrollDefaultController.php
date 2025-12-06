<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\payrollDefaultModel;
use App\auditPayrollDefaultModel;

class payrollDefaultController extends Controller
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

        $data1 = payrollDefaultModel::where('pd_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('payroll_default', compact('data'));

    }

    public function update(Request $request) {

        $form_data = array(
            'pd_name' => $request->txtName1,
            'pd_em_id' => $request->txtEmpID1,
            'pd_email_id' => $request->txtEmailID1,
            'pd_designation' => $request->txtDesignation1,
            'pd_basic_salary' => $request->txtBasicSalary1,
            'pd_hra' => $request->txtHRA1,
            'pd_bonus' => $request->txtBonus1,
            'pd_other_allowance' => $request->txtOtherAllow1,
            'pd_incentives' => $request->txtIncentive1,
            'pd_pf' => $request->txtPF1,
            'pd_loan' => $request->txtLoan1,
            'pd_tax' => $request->txtTax1,
            'pd_insurance' => $request->txtInsurance1,
            'pd_gross_salary' => $request->txtGrossSalary1
        );

        $lclObjAudit = new auditPayrollDefaultModel();

        $lclObjAudit->au_pd_name = $request->txtName1;
        $lclObjAudit->au_pd_em_id = $request->txtEmpID1;
        $lclObjAudit->au_pd_email_id = $request->txtEmailID1;
        $lclObjAudit->au_pd_designation = $request->txtDesignation1;
        $lclObjAudit->au_pd_basic_salary = $request->txtBasicSalary1;
        $lclObjAudit->au_pd_hra = $request->txtHRA1;
        $lclObjAudit->au_pd_bonus = $request->txtBonus1;
        $lclObjAudit->au_pd_other_allowance = $request->txtOtherAllow1;
        $lclObjAudit->au_pd_incentives = $request->txtIncentive1;
        $lclObjAudit->au_pd_pf = $request->txtPF1;
        $lclObjAudit->au_pd_loan = $request->txtLoan1;
        $lclObjAudit->au_pd_tax = $request->txtTax1;
        $lclObjAudit->au_pd_insurance = $request->txtInsurance1;
        $lclObjAudit->au_pd_gross_salary = $request->txtGrossSalary1;
        $lclObjAudit->au_pd_action = "update";
        $lclObjAudit->au_pd_user_name = Auth::user()->name;
        $lclObjAudit->au_pd_user_email = Auth::user()->email;

        $lclObjAudit->save();

        payrollDefaultModel::wherepd_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'pd_status' => 1
        );
        
        $data1 = payrollDefaultModel::where('pd_id', '=', $request->id)->first();
        $lclObjAudit = new auditPayrollDefaultModel();
         // audit table insertion
        $lclObjAudit->au_pd_name = $data1->pd_name;
        $lclObjAudit->au_pd_em_id = $data1->pd_em_id;
        $lclObjAudit->au_pd_email_id = $data1->pd_email_id;
        $lclObjAudit->au_pd_designation = $data1->pd_designation;
        $lclObjAudit->au_pd_basic_salary = $data1->pd_basic_salary;
        $lclObjAudit->au_pd_hra = $data1->pd_hra;
        $lclObjAudit->au_pd_bonus = $data1->pd_bonus;
        $lclObjAudit->au_pd_other_allowance = $data1->pd_other_allowance;
        $lclObjAudit->au_pd_incentives = $data1->pd_incentives;
        $lclObjAudit->au_pd_pf = $data1->pd_pf;
        $lclObjAudit->au_pd_loan = $data1->pd_loan;
        $lclObjAudit->au_pd_tax = $data1->pd_tax;
        $lclObjAudit->au_pd_insurance = $data1->pd_insurance;
        $lclObjAudit->au_pd_gross_salary = $data1->pd_gross_salary;
        $lclObjAudit->au_pd_action = "delete";
        $lclObjAudit->au_pd_user_name = Auth::user()->name;
        $lclObjAudit->au_pd_user_email = Auth::user()->email;

        $lclObjAudit->save();

        payrollDefaultModel::wherepd_id($request->id)->update($form_data);
        
    }

    public function audit() {

        $data1 = auditPayrollDefaultModel::get();
        $data = encrypt($data1);

        return view('audit_payroll_default', compact('data'));

    }
}
