<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\finalBillDataModel;
use App\finalBillTableModel;
use App\addressMasterModel;
use App\componentModel;
use App\Http\Requests;

class finalBillController extends Controller
{
    
    public function __construct() {

        $this->middleware("auth");

    }

    public function index() {

        $lclLastID = finalBillDataModel::select('sd_id')->orderBy('sd_id', 'desc')->limit(1)->get();
        $lclAddress = addressMasterModel::where('adm_status', '=', 0)->get();
        $lclCusName = finalBillDataModel::select('sd_cus_name')->groupBy('sd_cus_name')->get();
        $lclProduct = componentModel::select('cl_component')->groupBy('cl_component')->get();

        if($lclLastID->isEmpty()) {
            $lclIDNo = "1";
        } else {
            $lclIDNo = strval($lclLastID[0]['sd_id']+1);
        }
        
        return view('final_bill', compact('lclIDNo', 'lclCusName', 'lclAddress', 'lclProduct'));
       
    }

    public function insert(Request $request) {

        $lclModernNo = finalBillDataModel::where('sd_sale_no', '=', $request->txtUniqueNo)->get();

        if ($lclModernNo->isEmpty()) {

            $lclObj = new finalBillDataModel();

            // normal table insertion
            $lclObj->sd_sale_no = $request->txtUniqueNo;
            $lclObj->sd_cus_name = $request->txtCusName;
            $lclObj->sd_gstin = $request->txtGSTIN;
            $lclObj->sd_mobile_no = $request->txtMobile;
            $lclObj->sd_email_id = $request->txtEmail;
            $lclObj->sd_sale_date = $request->txtSaleDate;
            $lclObj->sd_warranty = $request->txtWarranty;
            $lclObj->sd_address = $request->txtAddress;
            $lclObj->sd_address1 = $request->txtAddress1;
            $lclObj->sd_sub_total = $request->txtSubTotal;
            $lclObj->sd_cgst = $request->txtCGST;
            $lclObj->sd_sgst = $request->txtSGST;
            $lclObj->sd_igst = $request->txtIGST;
            $lclObj->sd_is_igst = $request->radIGST;
            $lclObj->sd_total = $request->txtTotal;
            $lclObj->sd_discount = $request->txtDiscount;
            $lclObj->sd_beneficiary_name = $request->txtBeneficiaryName;
            $lclObj->sd_account_no = $request->txtAccountNo;
            $lclObj->sd_ifsc_code = $request->txtIFSCCode;
            $lclObj->sd_company_name = $request->txtCompanyName;
            $lclObj->sd_company_address = $request->txtCompanyAddress;
            $lclObj->sd_company_gstin = $request->txtCompanyGSTIN;
            $lclObj->sd_company_email = $request->txtCompanyEmail;
            $lclObj->sd_company_contact = $request->txtCompanyContact;
            $lclObj->sd_user_name = Auth::user()->name;
            $lclObj->sd_user_email = Auth::user()->email;

                //table values
                $lclPerticular = explode(",", $request->txtProductDesc1);

                  for ($i = 0; $i < count($lclPerticular); $i++) {
                        $lclObjTable = new finalBillTableModel();
                        
                        $lclPerticular = explode(",", $request->txtProductDesc1);
                        $lclQTY = explode(",", $request->txtQTY1);
                        $lclRate = explode(",", $request->txtRate1);
                        $lclGST = explode(",", $request->txtGST1);

                        if($request->radIGST == 1) {
                            $lclIGST = explode(",", $request->txtIGST1);
                            $lclObjTable->st_igst = $lclIGST[$i];
                        } else {
                            $lclCGST = explode(",", $request->txtCGST1);
                            $lclSGST = explode(",", $request->txtSGST1);

                            $lclObjTable->st_cgst = $lclCGST[$i];
                            $lclObjTable->st_sgst = $lclSGST[$i];
                        }
                        
                        $lclAmount = explode(",", $request->txtAmount1);

                        $lclObjTable->st_sale_no = $request->txtUniqueNo;
                        $lclObjTable->st_product_desc = $lclPerticular[$i];
                        $lclObjTable->st_qty = $lclQTY[$i];
                        $lclObjTable->st_rate = $lclRate[$i];
                        $lclObjTable->st_gst = $lclGST[$i];
                        $lclObjTable->st_is_igst = $request->radIGST;
                        $lclObjTable->st_total = $lclAmount[$i];

                        $lclObjTable->save();

                   }

            
            $lclObj->save();
            $lclObjTable->save();
            
            // $lclObjAudit->save();
            return response()->json('Bill Generated Successfully');
        
    } else {

        $form_data = array(
            'sd_cus_name' => $request->txtCusName,
            'sd_gstin' => $request->txtGSTIN,
            'sd_mobile_no' => $request->txtMobile,
            'sd_email_id' => $request->txtEmail,
            'sd_sale_date' => $request->txtSaleDate,
            'sd_warranty' => $request->txtWarranty,
            'sd_address' => $request->txtAddress,
            'sd_address1' => $request->txtAddress1,
            'sd_sub_total' => $request->txtSubTotal,
            'sd_cgst' => $request->txtCGST,
            'sd_sgst' => $request->txtSGST,
            'sd_igst' => $request->txtIGST,
            'sd_total' => $request->txtTotal,
            'sd_discount' => $request->txtDiscount,
            'sd_beneficiary_name' => $request->txtBeneficiaryName,
            'sd_account_no' => $request->txtAccountNo,
            'sd_ifsc_code' => $request->txtIFSCCode
            
        );

        finalBillDataModel::wheresd_sale_no($request->txtUniqueNo)->update($form_data);

        finalBillTableModel::where('st_sale_no', '=', $request->txtUniqueNo)->delete();
          //table values
                $lclPerticular = explode(",", $request->txtProductDesc1);

                  for ($i = 0; $i < count($lclPerticular); $i++) {

                    $lclObjTable = new finalBillTableModel();

                        $lclPerticular = explode(",", $request->txtProductDesc1);
                        $lclQTY = explode(",", $request->txtQTY1);
                        $lclRate = explode(",", $request->txtRate1);
                        $lclGST = explode(",", $request->txtGST1);

                        if($request->radIGST == 1) {
                            $lclIGST = explode(",", $request->txtIGST1);
                            $lclObjTable->st_igst = $lclIGST[$i];
                        } else {
                            $lclCGST = explode(",", $request->txtCGST1);
                            $lclSGST = explode(",", $request->txtSGST1);

                            $lclObjTable->st_cgst = $lclCGST[$i];
                            $lclObjTable->st_sgst = $lclSGST[$i];
                        }
                        
                        $lclAmount = explode(",", $request->txtAmount1);

                        $lclObjTable->st_sale_no = $request->txtUniqueNo;
                        $lclObjTable->st_product_desc = $lclPerticular[$i];
                        $lclObjTable->st_qty = $lclQTY[$i];
                        $lclObjTable->st_rate = $lclRate[$i];
                        $lclObjTable->st_gst = $lclGST[$i];
                        $lclObjTable->st_is_igst = $request->radIGST;
                        $lclObjTable->st_total = $lclAmount[$i];

                        $lclObjTable->save();

                   }

         
            return response()->json('Bill Updated Successfully');

        }
    }

    public function searchBill(Request $request) {

        $data = finalBillDataModel::where('sd_sale_no', '=', $request->txtSearch)->get();
        return encrypt(json_encode($data));

    }

    public function searchBillTable(Request $request) {

        $dataTable = finalBillTableModel::where('st_sale_no', '=', $request->txtSearch)->get();
        return encrypt(json_encode($dataTable));
    }

    public function getCustomer(Request $request) {
        $dataCustomer = finalBillDataModel::where('sd_cus_name', '=', $request->txtCusName)->orderBy('sd_id', 'desc')->limit(1)->get();
        return encrypt(json_encode($dataCustomer));
    }

    public function getCompanyAddress(Request $request) {
        $lclCompanyAddress = addressMasterModel::where('adm_company_name', '=', $request->selAddress)->get();
        return encrypt(json_encode($lclCompanyAddress));
    }

}