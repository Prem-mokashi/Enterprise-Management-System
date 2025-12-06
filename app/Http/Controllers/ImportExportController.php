<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\BulkImport;
use Maatwebsite\Excel\Facades\Excel;

class ImportExportController extends Controller
{
    /**
    * 
    */
    public function importExportView()
    {
       return view('importexport');
    }
    public function import(Request $request) 
    {

        
        // $path1 = $request->file('file')->store('temp');
        // $path=storage_path('app').'/'.$path1; 
        // $data = \Excel::import(new BulkImport, $path);

        // var_dump($data);
           
        // return back();

        Excel::import(new BulkImport,request()->file('file'));
           
        return back();
    }
}