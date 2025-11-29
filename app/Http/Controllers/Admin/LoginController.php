<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Admin\LoginRequest;

class LoginController extends Controller
{

    var $guard = 'admin';

    public function showLoginForm()
    {
        if (isset(Auth::guard($this->guard)->user()->id)) {
            return redirect()->route('dashboard');
        }
        return view('admin.login');
    }

    public function doLogin(LoginRequest $request)
    {
        $credentials = $request->only(['email', 'password']);

        if (Auth::guard($this->guard)->attempt($credentials)) {

            if (Auth::guard($this->guard)->user()->role_id == 1)
                return redirect()->route('welcome');

            if (Auth::guard($this->guard)->user()->is_active != 1) {
                Auth::guard($this->guard)->logout();
                return back()->with('failure', 'Your account has been deactivated, please contact system admin.');
            }

            return redirect()->route('welcome');
        } else {
            return back()->with('failure', 'The credentials does not match our records');
        }
    }

    public function logout()
    {
        Auth::guard($this->guard)->logout();
        return redirect()->route('admin.login');
    }
}
