<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\categoryModel;

class categoryMasterController extends Controller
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

        $data1 = categoryModel::where('cm_status', '=', 0)->get();
        $data = encrypt($data1);

        // return view('admin_master', compact('data'));
        return view('category_master')->withData($data);

    }

    public function insert(Request $request) {

        $lclObj = new categoryModel();
        $lclObj->cm_category = $request->category;
        $lclObj->cm_user_name = Auth::user()->name;
        $lclObj->cm_user_email = Auth::user()->email;
        $lclObj->save();
        return response()->json('1');
    }

    public function update(Request $request) {

        $form_data = array(
            'cm_category' => $request->txtProductCategory1

        );

        categoryModel::wherecm_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'cm_status' => 1

        );

        categoryModel::wherecm_id($request->id)->update($form_data);
        
    }
}
