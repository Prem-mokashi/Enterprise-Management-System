<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    // public function __construct() {

    //     $this->middleware("auth");

    // }
    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    // protected $redirectTo = '/admin_master';
        // $route = Route::currentRouteName();



    protected function authenticated(Request $request, $user) {
         if ($user->role == 1) {
            return redirect('/audit_address_master');
         } else if ($user->role == 2) {
            return redirect('/admin_master');
         } else if ($user->role == 3) {
            return redirect('/admin_master');
         } else if ($user->role == 4) {
            return redirect('/leave_master');
         } else if ($user->role == 5) {
            return redirect('/course_reg');
         } else if($user->role == 6) {
            return redirect('/purchase_master');
         }
    }
   

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
}
