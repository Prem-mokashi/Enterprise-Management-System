<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests;
use App\employeeModel;
use App\auditEmployeeModel;
use App\designationLevelModel;
use App\designationMasterModel;
use App\departmentMasterModelHRMS;
use App\leaveBalanceModel;
use App\payrollAddModel;
use App\payrollMasterModel;
use App\auditPayrollMasterModel;
use App\payrollDefaultModel;
use App\auditPayrollDefaultModel;
use App\leaveTypeMasterModel;
use App\adminMasterModel;

class employeeController extends Controller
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

        $data1 = employeeModel::where('em_status', '=', 0)->get();
        $lclDesignation = designationMasterModel::select('dm_designation')->where('dm_status', '=', 0)->get();
        $lclDepartment = departmentMasterModelHRMS::select('dp_department')->where('dp_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('employee_master', compact('data', 'lclDesignation', 'lclDepartment'));

    }

    public function insert(Request $request) {

        $lclEmployee = employeeModel::select('em_email_id')->where('em_status', '=', 0)->where('em_email_id', '=', $request->txtEmailID)->first();
        if($lclEmployee === null) {

            $lclEmployeeCode1 = employeeModel::select('em_id')->orderBy('em_id', 'desc')->limit(1)->get();

                if($lclEmployeeCode1->isEmpty()) {
                    $lclEmployeeCode = "EM-1";
                } else {
                    $lclEmployeeCode2 = strval($lclEmployeeCode1[0]['em_id']+1);
                    $lclEmployeeCode = "EM-".$lclEmployeeCode2;
                }

            $lclDesignation = designationMasterModel::select('dm_level')->where('dm_designation', '=', $request->selDesignation)->first();

            $lclDesigLvl = designationLevelModel::where('dl_name', '=', $lclDesignation->dm_level)->first();

            $lclLeaveType = leaveTypeMasterModel::select('*')->where('lm_level', '=', $lclDesignation->dm_level)->get();

            foreach($lclLeaveType as $leaveType) {
                $lclLeaveAdd = new leaveBalanceModel();
                // echo $leaveType[0]['lm_no_leaves'];
                $lclMonthCount = date("m");
                $lclMonthCount1 = 12 - ($lclMonthCount - 1);
                $lclCalValue = ($leaveType->lm_no_leaves/12 *  $lclMonthCount1);
                $lclCalValue1 = round($lclCalValue);

                $lclLeaveAdd->lb_email = $request->txtEmailID;
                $lclLeaveAdd->lb_designation = $request->selDesignation;
                $lclLeaveAdd->lb_leave_type = $leaveType->lm_leave_type;
                $lclLeaveAdd->lb_short = $leaveType->lm_short;
                $lclLeaveAdd->lb_leave_balance = $lclCalValue1;
                $lclLeaveAdd->save();
            }

            $lclPayrollAdd = payrollAddModel::select('*')->where('pa_level', '=', $lclDesignation->dm_level)->first();
            $lclObjPayroll = new payrollMasterModel();
            $lclObjPayrollAudit = new auditPayrollMasterModel();
            // normal table payroll master inserting
            $lclObjPayroll->pm_em_id = $lclEmployeeCode;
            $lclObjPayroll->pm_date = date("Y-m-d");
            $lclObjPayroll->pm_name = $request->txtFirstName." ".$request->txtLastName;
            $lclObjPayroll->pm_email_id = $request->txtEmailID;
            $lclObjPayroll->pm_designation = $request->selDesignation;
            $lclObjPayroll->pm_basic_salary = $lclPayrollAdd->pa_basic_salary;
            $lclObjPayroll->pm_hra = $lclPayrollAdd->pa_hra;
            $lclObjPayroll->pm_bonus = $lclPayrollAdd->pa_bonus;
            $lclObjPayroll->pm_other_allowance = $lclPayrollAdd->pa_other_allowances;
            $lclObjPayroll->pm_incentives = $lclPayrollAdd->pa_incentives;
            $lclObjPayroll->pm_pf = $lclPayrollAdd->pa_pf;
            $lclObjPayroll->pm_loan = $lclPayrollAdd->pa_loan;
            $lclObjPayroll->pm_tax = $lclPayrollAdd->pa_tax;
            $lclObjPayroll->pm_insurance = $lclPayrollAdd->pa_insurance;
            $lclObjPayroll->pm_gross_salary = $lclPayrollAdd->pa_gross_salary;
            $lclObjPayroll->pm_user_name = Auth::user()->name;
            $lclObjPayroll->pm_user_email = Auth::user()->email;

            // audit table payroll inserting
            $lclObjPayrollAudit->au_pm_em_id = $lclEmployeeCode;
            $lclObjPayrollAudit->au_pm_date = date("Y-m-d");
            $lclObjPayrollAudit->au_pm_name = $request->txtFirstName." ".$request->txtLastName;
            $lclObjPayrollAudit->au_pm_email_id = $request->txtEmailID;
            $lclObjPayrollAudit->au_pm_designation = $request->selDesignation;
            $lclObjPayrollAudit->au_pm_basic_salary = $lclPayrollAdd->pa_basic_salary;
            $lclObjPayrollAudit->au_pm_hra = $lclPayrollAdd->pa_hra;
            $lclObjPayrollAudit->au_pm_bonus = $lclPayrollAdd->pa_bonus;
            $lclObjPayrollAudit->au_pm_other_allowance = $lclPayrollAdd->pa_other_allowances;
            $lclObjPayrollAudit->au_pm_incentives = $lclPayrollAdd->pa_incentives;
            $lclObjPayrollAudit->au_pm_pf = $lclPayrollAdd->pa_pf;
            $lclObjPayrollAudit->au_pm_loan = $lclPayrollAdd->pa_loan;
            $lclObjPayrollAudit->au_pm_tax = $lclPayrollAdd->pa_tax;
            $lclObjPayrollAudit->au_pm_insurance = $lclPayrollAdd->pa_insurance;
            $lclObjPayrollAudit->au_pm_gross_salary = $lclPayrollAdd->pa_gross_salary;
            $lclObjPayrollAudit->au_pm_action = "insert";
            $lclObjPayrollAudit->au_pm_user_name = Auth::user()->name;
            $lclObjPayrollAudit->au_pm_user_email = Auth::user()->email;

            // login credential insertion
            $lclObjAdmin = new adminMasterModel();
            $lclObjAdmin->name = $request->txtFirstName;
            $lclObjAdmin->username = $request->txtEmailID;
            $lclObjAdmin->email = $request->txtEmailID;
            $lclObjAdmin->role = 4;
            $lclObjAdmin->status = 1;
            $lclObjAdmin->status1 = 0;
            $lclObjAdmin->mobile_no = $request->txtMobileNo;
            $lclObjAdmin->postal_address = $request->txtPermanentAddress;
            $lclObjAdmin->super_admin = 0;
            $lclObjAdmin->desig_level = $lclDesigLvl->dl_number;
            $lclObjAdmin->password = Hash::make($request->txtMobileNo);
            $lclObjAdmin->user_name = Auth::user()->name;
            $lclObjAdmin->user_email = Auth::user()->email;

            $lclObjAdmin->save();

            $lclObjPayrollDefault = new payrollDefaultModel();
            $lclObjPayrollDefaultAudit = new auditPayrollDefaultModel();
            // normal table payroll default insertion
            $lclObjPayrollDefault->pd_em_id = $lclEmployeeCode;
            $lclObjPayrollDefault->pd_name = $request->txtFirstName." ".$request->txtLastName;
            $lclObjPayrollDefault->pd_email_id = $request->txtEmailID;
            $lclObjPayrollDefault->pd_designation = $request->selDesignation;
            $lclObjPayrollDefault->pd_basic_salary = $lclPayrollAdd->pa_basic_salary;
            $lclObjPayrollDefault->pd_hra = $lclPayrollAdd->pa_hra;
            $lclObjPayrollDefault->pd_bonus = $lclPayrollAdd->pa_bonus;
            $lclObjPayrollDefault->pd_other_allowance = $lclPayrollAdd->pa_other_allowances;
            $lclObjPayrollDefault->pd_incentives = $lclPayrollAdd->pa_incentives;
            $lclObjPayrollDefault->pd_pf = $lclPayrollAdd->pa_pf;
            $lclObjPayrollDefault->pd_loan = $lclPayrollAdd->pa_loan;
            $lclObjPayrollDefault->pd_tax = $lclPayrollAdd->pa_tax;
            $lclObjPayrollDefault->pd_insurance = $lclPayrollAdd->pa_insurance;
            $lclObjPayrollDefault->pd_gross_salary = $lclPayrollAdd->pa_gross_salary;
            $lclObjPayrollDefault->pd_user_name = Auth::user()->name;
            $lclObjPayrollDefault->pd_user_email = Auth::user()->email;

            // audit table payroll default insertion
            $lclObjPayrollDefaultAudit->au_pd_em_id = $lclEmployeeCode;
            $lclObjPayrollDefaultAudit->au_pd_name = $request->txtFirstName." ".$request->txtLastName;
            $lclObjPayrollDefaultAudit->au_pd_email_id = $request->txtEmailID;
            $lclObjPayrollDefaultAudit->au_pd_designation = $request->selDesignation;
            $lclObjPayrollDefaultAudit->au_pd_basic_salary = $lclPayrollAdd->pa_basic_salary;
            $lclObjPayrollDefaultAudit->au_pd_hra = $lclPayrollAdd->pa_hra;
            $lclObjPayrollDefaultAudit->au_pd_bonus = $lclPayrollAdd->pa_bonus;
            $lclObjPayrollDefaultAudit->au_pd_other_allowance = $lclPayrollAdd->pa_other_allowances;
            $lclObjPayrollDefaultAudit->au_pd_incentives = $lclPayrollAdd->pa_incentives;
            $lclObjPayrollDefaultAudit->au_pd_pf = $lclPayrollAdd->pa_pf;
            $lclObjPayrollDefaultAudit->au_pd_loan = $lclPayrollAdd->pa_loan;
            $lclObjPayrollDefaultAudit->au_pd_tax = $lclPayrollAdd->pa_tax;
            $lclObjPayrollDefaultAudit->au_pd_insurance = $lclPayrollAdd->pa_insurance;
            $lclObjPayrollDefaultAudit->au_pd_gross_salary = $lclPayrollAdd->pa_gross_salary;
            $lclObjPayrollDefaultAudit->au_pd_action = "insert";
            $lclObjPayrollDefaultAudit->au_pd_user_name = Auth::user()->name;
            $lclObjPayrollDefaultAudit->au_pd_user_email = Auth::user()->email;

            $lclObj = new employeeModel();
            $lclObjAudit = new auditEmployeeModel();
            // main table insertion
            $lclObj->em_code = $lclEmployeeCode;
            $lclObj->em_department = $request->selDepartment;
            $lclObj->em_designation = $request->selDesignation;
            $lclObj->em_first_name = $request->txtFirstName;
            $lclObj->em_middle_name = $request->txtMiddleName;
            $lclObj->em_last_name = $request->txtLastName;
            $lclObj->em_gender = $request->selGender;
            $lclObj->em_education = $request->txtEducation;
            $lclObj->em_dob = $request->txtDOB;
            $lclObj->em_doj = $request->txtDOJ;
            $lclObj->em_mobile_no = $request->txtMobileNo;
            $lclObj->em_alternate_mobile_no = $request->txtAlternateMobileNo;
            $lclObj->em_landline_no = $request->txtLandlineNo;
            $lclObj->em_permanent_address = $request->txtPermanentAddress;
            $lclObj->em_corresponding_address = $request->txtCorrespondingAddress;
            $lclObj->em_email_id = $request->txtEmailID;
            $lclObj->em_designation_level = $lclDesigLvl->dl_id;
            $lclObj->em_user_name = Auth::user()->name;
            $lclObj->em_user_email = Auth::user()->email;

            // audit table insertion
            $lclObjAudit->au_em_code = $lclEmployeeCode;
            $lclObjAudit->au_em_department = $request->selDepartment;
            $lclObjAudit->au_em_designation = $request->selDesignation;
            $lclObjAudit->au_em_first_name = $request->txtFirstName;
            $lclObjAudit->au_em_middle_name = $request->txtMiddleName;
            $lclObjAudit->au_em_last_name = $request->txtLastName;
            $lclObjAudit->au_em_gender = $request->selGender;
            $lclObjAudit->au_em_education = $request->txtEducation;
            $lclObjAudit->au_em_dob = $request->txtDOB;
            $lclObjAudit->au_em_doj = $request->txtDOJ;
            $lclObjAudit->au_em_mobile_no = $request->txtMobileNo;
            $lclObjAudit->au_em_alternate_mobile_no = $request->txtAlternateMobileNo;
            $lclObjAudit->au_em_landline_no = $request->txtLandlineNo;
            $lclObjAudit->au_em_permanent_address = $request->txtPermanentAddress;
            $lclObjAudit->au_em_corresponding_address = $request->txtCorrespondingAddress;
            $lclObjAudit->au_em_email_id = $request->txtEmailID;
            $lclObjAudit->au_em_designation_level = $lclDesigLvl->dl_id;
            $lclObjAudit->au_em_user_name = Auth::user()->name;
            $lclObjAudit->au_em_user_email = Auth::user()->email;

            $lclObj->save();
            $lclObjAudit->save();
            $lclLeaveAdd->save();
            $lclObjPayroll->save();
            $lclObjPayrollDefault->save();

            $lclObjPayrollAudit->save();
            $lclObjPayrollDefaultAudit->save();

            return response()->json('1');
        } else {
            return response()->json('10');
        }
        
    }

    public function update(Request $request) {

        $form_data = array(
            'em_department' => $request->selDepartment1,
            'em_designation' => $request->selDesignation1,
            'em_first_name' => $request->txtFirstName1,
            'em_middle_name' => $request->txtMiddleName1,
            'em_last_name' => $request->txtLastName1,
            'em_gender' => $request->selGender1,
            'em_education' => $request->txtEducation1,
            'em_dob' => $request->txtDOB1,
            'em_doj' => $request->txtDOJ1,
            'em_permanent_address' => $request->txtPermanentAddress1,
            'em_alternate_mobile_no' => $request->txtAlternateMobileNo1,
            'em_email_id' => $request->txtEmailID1,
            'em_corresponding_address' => $request->txtCorrespondingAddress1,
            'em_landline_no' => $request->txtLandlineNo1,
            'em_mobile_no' => $request->txtMobileNo1
        );

        $lclObjAudit = new auditEmployeeModel();

        // audit table insertion
            $lclObjAudit->au_em_code = "EM-".$request->id;
            $lclObjAudit->au_em_department = $request->selDepartment1;
            $lclObjAudit->au_em_designation = $request->selDesignation1;
            $lclObjAudit->au_em_first_name = $request->txtFirstName1;
            $lclObjAudit->au_em_middle_name = $request->txtMiddleName1;
            $lclObjAudit->au_em_last_name = $request->txtLastName1;
            $lclObjAudit->au_em_gender = $request->selGender1;
            $lclObjAudit->au_em_education = $request->txtEducation1;
            $lclObjAudit->au_em_dob = $request->txtDOB1;
            $lclObjAudit->au_em_doj = $request->txtDOJ1;
            $lclObjAudit->au_em_mobile_no = $request->txtMobileNo1;
            $lclObjAudit->au_em_alternate_mobile_no = $request->txtAlternateMobileNo1;
            $lclObjAudit->au_em_landline_no = $request->txtLandlineNo1;
            $lclObjAudit->au_em_permanent_address = $request->txtPermanentAddress1;
            $lclObjAudit->au_em_corresponding_address = $request->txtCorrespondingAddress1;
            $lclObjAudit->au_em_email_id = $request->txtEmailID1;
            $lclObjAudit->au_em_action = "update";
            $lclObjAudit->au_em_user_name = Auth::user()->name;
            $lclObjAudit->au_em_user_email = Auth::user()->email;

        $lclObjAudit->save();

        employeeModel::whereem_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'em_status' => 1
        );
        
        $data1 = employeeModel::where('em_id', '=', $request->id)->first();
        $lclObjAudit = new auditEmployeeModel();
         // audit table insertion
        $lclObjAudit->au_em_code = "EM-".$request->id;
        $lclObjAudit->au_em_department = $data1->em_department;
        $lclObjAudit->au_em_designation = $data1->em_designation;
        $lclObjAudit->au_em_first_name = $data1->em_first_name;
        $lclObjAudit->au_em_middle_name = $data1->em_middle_name;
        $lclObjAudit->au_em_last_name = $data1->em_last_name;
        $lclObjAudit->au_em_gender = $data1->em_gender;
        $lclObjAudit->au_em_education = $data1->em_education;
        $lclObjAudit->au_em_dob = $data1->em_dob;
        $lclObjAudit->au_em_doj = $data1->em_doj;
        $lclObjAudit->au_em_mobile_no = $data1->em_mobile_no;
        $lclObjAudit->au_em_alternate_mobile_no = $data1->em_alternate_mobile_no;
        $lclObjAudit->au_em_landline_no = $data1->em_landline_no;
        $lclObjAudit->au_em_permanent_address = $data1->em_permanent_address;
        $lclObjAudit->au_em_corresponding_address = $data1->em_corresponding_address;
        $lclObjAudit->au_em_email_id = $data1->em_email_id;
        $lclObjAudit->au_em_action = "delete";
        $lclObjAudit->au_em_user_name = Auth::user()->name;
        $lclObjAudit->au_em_user_email = Auth::user()->email;

        $lclObjAudit->save();

        employeeModel::whereem_id($request->id)->update($form_data);
        
    }

    public function getDesignation(Request $request) {
        $data = designationMasterModel::where('dm_department', '=', $request->selDepartment)->get();
        return encrypt(json_encode($data));
    }

    public function audit() {
        $data1 = auditEmployeeModel::get();
        $data = encrypt($data1);

        return view('audit_employee_master', compact('data'));
    }
}
