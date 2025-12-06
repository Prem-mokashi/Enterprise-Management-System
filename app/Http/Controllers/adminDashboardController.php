<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests;
use App\CRegModel;
use App\IRegModel;
use App\PRegModel;
use App\WRegModel;
use App\adminMasterModel;

class adminDashboardController extends Controller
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

        // echo date('Y-m-d H:i:s', strtotime('6 hour'));

        $lclTotalTodaysUserCount = CRegModel::selectRaw('count(*) as total1')->whereDate('created_at', "=", date('Y-m-d', strtotime("0 days")))->get();


        // $lclTotalActiveEmployees = adminMasterModel::selectRaw('count(*) as total1')->where('company_id', '=', Auth::user()->company_id)->where('active_session', '=', 1)->where('role', '=', 4)->get();

        $lclTotalCourseReg = CRegModel::selectRaw('count(*) as total1')->where('creg_status', '!=', 1)->get();

         
        $lclTotalInternshipReg = IRegModel::selectRaw('count(*) as total2')->where('in_status', '!=', 1)->get();

        $lclTotalProjectReg = PRegModel::selectRaw('count(*) as total3')->where('pro_status', '!=', 1)->get();

        $lclTotalWorkshopReg = WRegModel::selectRaw('count(*) as total4')->where('wreg_status', '!=', 1)->get();

 

       // Course Registration graph data starts from here
        $lclTotalCourseRegCount1 = CRegModel::whereMonth('created_at', "=", date('m', strtotime("0 month")))->where('creg_status', '!=', 1)->count();

        $lclTotalCourseRegCount2 = CRegModel::whereMonth('created_at', "=", date('m', strtotime("-1 month")))->where('creg_status', '!=', 1)->count();

        $lclTotalCourseRegCount3 = CRegModel::whereMonth('created_at', "=", date('m', strtotime("-2 month")))->where('creg_status', '!=', 1)->count();

        $lclTotalCourseRegCount4 = CRegModel::whereMonth('created_at', "=", date('m', strtotime("-3 month")))->where('creg_status', '!=', 1)->count();

        $lclTotalCourseRegCount5 = CRegModel::whereMonth('created_at', "=", date('m', strtotime("-4 month")))->where('creg_status', '!=', 1)->count();

        $lclTotalCourseRegCount6 = CRegModel::whereMonth('created_at', "=", date('m', strtotime("-5 month")))->where('creg_status', '!=', 1)->count();

        $lclTotalCourseRegCount7 = CRegModel::whereMonth('created_at', "=", date('m', strtotime("-6 month")))->where('creg_status', '!=', 1)->count();

        $lclTotalCourseRegCount8 = CRegModel::whereMonth('created_at', "=", date('m', strtotime("-7 month")))->where('creg_status', '!=', 1)->count();

        $lclTotalCourseRegCount9 = CRegModel::whereMonth('created_at', "=", date('m', strtotime("-8 month")))->where('creg_status', '!=', 1)->count();

        $lclTotalCourseRegCount10 = CRegModel::whereMonth('created_at', "=", date('m', strtotime("-9 month")))->where('creg_status', '!=', 1)->count();

        $lclTotalCourseRegCount11 = CRegModel::whereMonth('created_at', "=", date('m', strtotime("-10 month")))->where('creg_status', '!=', 1)->count();

        $lclTotalCourseRegCount12 = CRegModel::whereMonth('created_at', "=", date('m', strtotime("-11 month")))->where('creg_status', '!=', 1)->count();



        // Course Registration graph data ends here

        // Internship Registration graph data starts from here
        $lclTotalInternshipRegCount1 = IRegModel::whereMonth('created_at', "=", date('m', strtotime("0 month")))->where('in_status', '!=', 1)->count();

        $lclTotalInternshipRegCount2 = IRegModel::whereMonth('created_at', "=", date('m', strtotime("-1 month")))->where('in_status', '!=', 1)->count();

        $lclTotalInternshipRegCount3 = IRegModel::whereMonth('created_at', "=", date('m', strtotime("-2 month")))->where('in_status', '!=', 1)->count();

        $lclTotalInternshipRegCount4 = IRegModel::whereMonth('created_at', "=", date('m', strtotime("-3 month")))->where('in_status', '!=', 1)->count();

        $lclTotalInternshipRegCount5 = IRegModel::whereMonth('created_at', "=", date('m', strtotime("-4 month")))->where('in_status', '!=', 1)->count();

        $lclTotalInternshipRegCount6 = IRegModel::whereMonth('created_at', "=", date('m', strtotime("-5 month")))->where('in_status', '!=', 1)->count();

        $lclTotalInternshipRegCount7 = IRegModel::whereMonth('created_at', "=", date('m', strtotime("-6 month")))->where('in_status', '!=', 1)->count();

        $lclTotalInternshipRegCount8 = IRegModel::whereMonth('created_at', "=", date('m', strtotime("-7 month")))->where('in_status', '!=', 1)->count();

        $lclTotalInternshipRegCount9 = IRegModel::whereMonth('created_at', "=", date('m', strtotime("-8 month")))->where('in_status', '!=', 1)->count();

        $lclTotalInternshipRegCount10 = IRegModel::whereMonth('created_at', "=", date('m', strtotime("-9 month")))->where('in_status', '!=', 1)->count();

        $lclTotalInternshipRegCount11 = IRegModel::whereMonth('created_at', "=", date('m', strtotime("-10 month")))->where('in_status', '!=', 1)->count();

        $lclTotalInternshipRegCount12 = IRegModel::whereMonth('created_at', "=", date('m', strtotime("-11 month")))->where('in_status', '!=', 1)->count();

        // Internship Registration graph data ends here

        // Project Registration graph data starts from here
        $lclTotalProjectRegCount1 = PRegModel::selectRaw('count(*) as totalProjectRegCount1')->whereMonth('created_at', "=", date('m', strtotime("0 month")))->where('pro_status', '!=', 1)->count();

        $lclTotalProjectRegCount2 = PRegModel::whereMonth('created_at', "=", date('m', strtotime("-1 month")))->count();

        $lclTotalProjectRegCount3 = PRegModel::whereMonth('created_at', "=", date('m', strtotime("-2 month")))->where('pro_status', '!=', 1)->count();

        $lclTotalProjectRegCount4 = PRegModel::whereMonth('created_at', "=", date('m', strtotime("-3 month")))->where('pro_status', '!=', 1)->count();

        $lclTotalProjectRegCount5 = PRegModel::whereMonth('created_at', "=", date('m', strtotime("-4 month")))->where('pro_status', '!=', 1)->count();

        $lclTotalProjectRegCount6 = PRegModel::whereMonth('created_at', "=", date('m', strtotime("-5 month")))->where('pro_status', '!=', 1)->count();

        $lclTotalProjectRegCount7 = PRegModel::whereMonth('created_at', "=", date('m', strtotime("-6 month")))->where('pro_status', '!=', 1)->count();

        $lclTotalProjectRegCount8 = PRegModel::whereMonth('created_at', "=", date('m', strtotime("-7 month")))->where('pro_status', '!=', 1)->count();

        $lclTotalProjectRegCount9 = PRegModel::whereMonth('created_at', "=", date('m', strtotime("-8 month")))->where('pro_status', '!=', 1)->count();

        $lclTotalProjectRegCount10 = PRegModel::whereMonth('created_at', "=", date('m', strtotime("-9 month")))->where('pro_status', '!=', 1)->count();

        $lclTotalProjectRegCount11 = PRegModel::whereMonth('created_at', "=", date('m', strtotime("-10 month")))->where('pro_status', '!=', 1)->count();

        $lclTotalProjectRegCount12 = PRegModel::whereMonth('created_at', "=", date('m', strtotime("-11 month")))->where('pro_status', '!=', 1)->count();

        // Project Registration graph data ends here

        // Workshop Registration graph data starts from here
        $lclTotalWorkshopRegCount1 = WRegModel::whereMonth('created_at', "=", date('m', strtotime("0 month")))->where('wreg_status', '!=', 1)->count();

        $lclTotalWorkshopRegCount2 = WRegModel::whereMonth('created_at', "=", date('m', strtotime("-1 month")))->where('wreg_status', '!=', 1)->count();

        $lclTotalWorkshopRegCount3 = WRegModel::whereMonth('created_at', "=", date('m', strtotime("-2 month")))->where('wreg_status', '!=', 1)->count();

        $lclTotalWorkshopRegCount4 = WRegModel::whereMonth('created_at', "=", date('m', strtotime("-3 month")))->where('wreg_status', '!=', 1)->count();

        $lclTotalWorkshopRegCount5 = WRegModel::whereMonth('created_at', "=", date('m', strtotime("-4 month")))->where('wreg_status', '!=', 1)->count();

        $lclTotalWorkshopRegCount6 = WRegModel::whereMonth('created_at', "=", date('m', strtotime("-5 month")))->where('wreg_status', '!=', 1)->count();

        $lclTotalWorkshopRegCount7 = WRegModel::whereMonth('created_at', "=", date('m', strtotime("-6 month")))->where('wreg_status', '!=', 1)->count();

        $lclTotalWorkshopRegCount8 = WRegModel::whereMonth('created_at', "=", date('m', strtotime("-7 month")))->where('wreg_status', '!=', 1)->count();

        $lclTotalWorkshopRegCount9 = WRegModel::whereMonth('created_at', "=", date('m', strtotime("-8 month")))->where('wreg_status', '!=', 1)->count();

        $lclTotalWorkshopRegCount10 = WRegModel::whereMonth('created_at', "=", date('m', strtotime("-9 month")))->where('wreg_status', '!=', 1)->count();

        $lclTotalWorkshopRegCount11 = WRegModel::whereMonth('created_at', "=", date('m', strtotime("-10 month")))->where('wreg_status', '!=', 1)->count();

        $lclTotalWorkshopRegCount12 = WRegModel::whereMonth('created_at', "=", date('m', strtotime("-11 month")))->where('wreg_status', '!=', 1)->count();

        // Workshop Registration graph data ends here

       
        return view('admin_dashboard', compact(['lclTotalCourseReg', 'lclTotalInternshipReg', 'lclTotalProjectReg', 'lclTotalWorkshopReg', 'lclTotalCourseRegCount1', 'lclTotalCourseRegCount2', 'lclTotalCourseRegCount3', 'lclTotalCourseRegCount4', 'lclTotalCourseRegCount5', 'lclTotalCourseRegCount6', 'lclTotalCourseRegCount7', 'lclTotalCourseRegCount8','lclTotalCourseRegCount9', 'lclTotalCourseRegCount10', 'lclTotalCourseRegCount11', 'lclTotalCourseRegCount12', 'lclTotalInternshipRegCount1', 'lclTotalInternshipRegCount2', 'lclTotalInternshipRegCount3', 'lclTotalInternshipRegCount4', 'lclTotalInternshipRegCount5','lclTotalInternshipRegCount6', 'lclTotalInternshipRegCount7', 'lclTotalInternshipRegCount8','lclTotalInternshipRegCount9', 'lclTotalInternshipRegCount10', 'lclTotalInternshipRegCount11', 'lclTotalInternshipRegCount12', 'lclTotalProjectRegCount1', 'lclTotalProjectRegCount2', 'lclTotalProjectRegCount3', 'lclTotalProjectRegCount4', 'lclTotalProjectRegCount5', 'lclTotalProjectRegCount6', 'lclTotalProjectRegCount7', 'lclTotalProjectRegCount8', 'lclTotalProjectRegCount9', 'lclTotalProjectRegCount10', 'lclTotalProjectRegCount11', 'lclTotalProjectRegCount12', 'lclTotalWorkshopRegCount1', 'lclTotalWorkshopRegCount2', 'lclTotalWorkshopRegCount3', 'lclTotalWorkshopRegCount4', 'lclTotalWorkshopRegCount5', 'lclTotalWorkshopRegCount6', 'lclTotalWorkshopRegCount7', 'lclTotalWorkshopRegCount8', 'lclTotalWorkshopRegCount9', 'lclTotalWorkshopRegCount10', 'lclTotalWorkshopRegCount11', 'lclTotalWorkshopRegCount12']));

        }
}
