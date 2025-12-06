<?php

namespace App\Imports;
use App\BulkProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Session;

class BulkImportProduct implements ToModel,WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */

    // public function transformDate($value, $format = 'Y-m-d') {
    //     try {
    //         return \Carbon\Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value));
    //     } catch (\ErrorException $e) {
    //         return \Carbon\Carbon::createFromFormat($format, $value);
    //     }
    // }

    public function model(array $row)
    {

        return new BulkProduct([
            
            'ptm_product_title' => $row['product_title'],
            'ptm_user_name' =>  Auth::user()->name,
            'ptm_user_email' =>  Auth::user()->email,
            
        ]);

    }
}