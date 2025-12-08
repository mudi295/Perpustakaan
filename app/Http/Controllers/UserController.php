<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function login(){
        return view('login');
    }

    public function postlogin(Request $request){
        $cek = $request->validate([
            'username'=>'required',
            'password'=>'required'
        ]);

        if(Auth::attempt($cek)){
            $user = auth::user();
            if($user->role == 'admin'){
                return redirect()->route('admin.dashboard')->with('status','Selamat Datang: '.$user->nama);
            }
            return redirect()->route('home')->with('status','Selamat Datang: '.$user->nama);
        }
        return back()->with('status','Username atau Password Salah!');
    }
    public function register(){
        return view('register');
    }

    public function postreg(Request $request){
        $request->validate([
            'NIM'=>'required|min:10',
            'nama'=>'required',
            'username'=>'required',
            'password'=>'required'
        ]);

        User::create([
            'NIM'=>$request->NIM,
            'nama'=>$request->nama,
            'username'=>$request->username,
            'password'=>bcrypt($request->password),
            'role'=>'pengunjung'
        ]);

        return redirect()->route('login')->with('status1','Berhasil Registrasi!');
    }


    public function logout(){
        auth()->logout();
        return redirect()->route('home')->with('status','Berhasil Logout');
    }
}
