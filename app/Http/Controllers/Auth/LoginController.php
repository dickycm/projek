<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CenterMkks\User;
use App\Models\CMSMkks\MDomain;
use App\Providers\RouteServiceProvider;

use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('guest')->except('logout');
        $this->middleware('guest:mkks')->except('logout');
    }

    protected function login(Request $request)
    {
        $this->validateLogin($request);

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }
        // dd($this->attemptLogin($request));
        /* if ($this->attemptLogin($request)) {
            return $this->sendLoginResponse($request);
        } */
        // $mkks = false;
        // if ($request->has('mkks'))
        //     $mkks = true;
        // $creds = $this->credentials($request);
        // $creds = ['email' => 'admin@admin.com', 'password' => bcrypt('admin')];
        $creds = $request->only(['email', 'password']);
        auth()->setDefaultDriver('mkks');

        $getDomain = request()->getHost();
        // $domain = DB::connection('pgsql_mkks')->table('admins')->where('email', $request->email)->first();
        // $checkDomain = MDomain::where('domain', $getDomain)->where('id', $domain->domain_id)->first();

        // if( $checkDomain != null  ){
            $auth = Auth::attempt($creds);
            $mkks = true;
            if ($auth) {
                return redirect()->route('backsite-mkks.index');
            }
        // }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }
}
