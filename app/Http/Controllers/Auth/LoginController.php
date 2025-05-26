<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CenterMkks\Admin;
use App\Models\CenterMkks\User;
use App\Models\CMSMkks\MDomain;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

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
        $this->middleware('guest:mkks')->except('logout');
    }

    protected function login(Request $request)
    {
        $this->validateLogin($request);

        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        $creds = $request->only(['email', 'password']);

        $getDomain = $request->getHost();

        Log::debug('Percobaan login dimulai', [
            'email' => $request->email,
            'domain' => $getDomain,
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin) {
            Log::debug('Admin tidak ditemukan untuk email: ' . $request->email);
            $this->incrementLoginAttempts($request);
            return $this->sendFailedLoginResponse($request);
        }

        Log::debug('Admin ditemukan', [
            'admin_id' => $admin->id,
            'domain_id' => $admin->domain_id,
        ]);

        $checkDomain = MDomain::where('domain', $getDomain)
            ->where('id', $admin->domain_id)
            ->first();

        if (!$checkDomain) {
            Log::debug('Domain tidak cocok atau tidak ditemukan.', [
                'domain' => $getDomain,
                'expected_domain_id' => $admin->domain_id,
            ]);
        } else {
            Log::debug('Domain valid, mencoba login dengan guard mkks.', [
                'credentials' => $creds
            ]);
    
            $authSuccess = Auth::guard('mkks')->attempt($creds);
    
            if ($authSuccess) {
                Log::debug('Login berhasil untuk user: ' . $request->email);
                $request->session()->regenerate();
                return redirect()->route('backsite-mkks.index');
            } else {
                Log::debug('Login gagal: kredensial salah.', [
                    'email' => $request->email,
                ]);
            }
        }

        $this->incrementLoginAttempts($request);
        return $this->sendFailedLoginResponse($request);
    }
}
