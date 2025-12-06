<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\componentModel;
use App\categoryModel;

class componentMasterController extends Controller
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

    public function index(Request $request) {

        $data1 = componentModel::where('cl_status', '=', 0)->get();
        $lclComponent = categoryModel::select('cm_category')->where('cm_status', '=', 0)->get();
        $data = encrypt($data1);

        return view('component_master', compact('data', 'lclComponent'));

    }

    public function insert(Request $request) {

        $data = componentModel::where('cl_category', '=', $request->category)->where('cl_component', '=', $request->component)->first();

        if ($data === null) {

            $lclObj = new componentModel();
            $lclObj->cl_category = $request->category;
            $lclObj->cl_component = $request->component;
            $lclObj->cl_user_name = Auth::user()->name;
            $lclObj->cl_user_email = Auth::user()->email;

            $lclObj->save();
            return response()->json('1');

        } else {
            return response()->json('10');
        }
    }

    public function update(Request $request) {

        $form_data = array(
            'cl_category' => $request->selCategory1,
            'cl_component' => $request->txtComponent1

        );

        componentModel::wherecl_id($request->id)->update($form_data);
        if ($request->ajax()) {
            return response()->json('10');
        }
    }

    public function delete(Request $request) {

        $form_data = array(
            'cl_status' => 1

        );

        componentModel::wherecl_id($request->id)->update($form_data);
        
    }

}
