<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\barcodeGeneratorModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\RegistersUsers;

class barcodeGeneratorController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */
    public function __construct() {

        $this->middleware("auth");

    }

    public function index(Request $request) {

        return view('barcode_generator');

    }

    public function insert(Request $request) {

        $lclLastID1 = barcodeGeneratorModel::selectRaw('count(*) as total')->first();

         if($lclLastID1->count() > 0) {
            
                $lclId = $lclLastID1->total + 1;
                $lclID1 = '000000'.$lclId;
                $lclUniID = $lclId;

               } else {
                $lclUniID = '1';
                $lclId = 1;
 
            }   

        $lclObj = new barcodeGeneratorModel();
        $lclBarcodeValue = explode(" ", $request->sheet_contents);

        if($request->content != ""){
            $lclObj->bg_symbology = $request->symbology;
            $lclObj->bg_include_text = $request->text;
            $lclObj->bg_image_size = $request->size;
            $lclObj->bg_imgae_format = $request->format;
            $lclObj->bg_barcode_values = $request->content; 
            $lclObj->bg_user_name = Auth::user()->name;
            $lclObj->bg_user_email = Auth::user()->email;

            $lclObj->save();
        } else if($request->sheet_contents != "") {
            // for ($i = 0; $i < count($lclBarcodeValue); $i++) {
                $lclObj->bg_symbology = $request->symbology;
                $lclObj->bg_include_text = $request->text;
                $lclObj->bg_image_size = $request->size;
                $lclObj->bg_imgae_format = $request->format;
                $lclObj->bg_barcode_values = $request->sheet_contents;
                $lclObj->bg_user_name = Auth::user()->name;
                $lclObj->bg_user_email = Auth::user()->email;

                $lclObj->save();
            }
        // }
        
        

        return response()->json('1');   
    }
}