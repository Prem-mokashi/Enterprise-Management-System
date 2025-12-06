<?php

namespace App\Imports;
use App\Bulk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Session;
use App\WRegModel;

class BulkImport implements ToModel,WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // var_dump($request->id);
        $session = new Session();
        // echo $value = session()->get('workshpId');
        $value = Session::get('workshpId');

            $form_data = array(

                'wreg_excel_status' => 2

            );

        WRegModel::wherewreg_id($value)->update($form_data);
        // print_r($value);//sd_user_name

        return new Bulk([
            
            'sd_name'    => $row['student_name'],
            'sd_email'    => $row['email_id'],
            'sd_mobile_no'    => $row['mobile_no'],
            'sd_college_name'    => $row['college_name'],
            'sd_qualification'    => $row['qualification'],
            'sd_department'    => $row['department'],
            'sd_sem'    => $row['semester'],
            'sd_reg_date'    => $row['date_of_registration'],
            'sd_user_name' =>  Auth::user()->name,
            'sd_user_email' =>  Auth::user()->email,
            'sd_workshop_id' => $value,
            
        ]);


        // sizeof($row);
    }
}