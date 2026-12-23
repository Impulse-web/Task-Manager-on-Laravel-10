<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller{

    public function Show(){
		if(Auth::check()){
			return redirect('/tasks');
		}else{
			return view('login');
		}		
    }

    public function Auth(Request $request){
		
        $success = auth()->attempt([
            'email' => request('email'),
            'password' => request('password')
        ], request()->has('remember'));

        if($success){
            return redirect('/tasks');
        }

        return back()->withErrors([
            'email' => 'Такого E-mail адреса не существует!',
            'password' => 'Неверный пароль!',
        ])->onlyInput('email');
    }
	
	public function Logout(Request $request){
		
        auth()->logout();
		
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->withSuccess('Вы успешно вышли из своего личного кабинета');		
	}
}