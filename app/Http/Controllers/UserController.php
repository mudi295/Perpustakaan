<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function login(){
        return view('login');
    }

    public function postlogin(Request $request){
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if(Auth::attempt($credentials)){
            $user = Auth::user();

            if($user->role === 'admin'){
                return redirect()
                    ->route('admin.dashboard')
                    ->with('status','Selamat Datang: '.$user->nama);
            }

            return redirect()
                ->route('home')
                ->with('status','Selamat Datang: '.$user->nama);
        }

        return back()->with('error','Username atau Password Salah!');
    }

    public function register(){
        return view('register');
    }

    public function postreg(Request $request){
        $request->validate([
            'NIM' => 'required|min:10',
            'nama' => 'required',
            'username' => 'required|unique:users',
            'password' => 'required|min:6'
        ]);

        User::create([
            'NIM' => $request->NIM,
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'role' => 'pengunjung'
        ]);

        return redirect()
            ->route('login')
            ->with('status','Berhasil Registrasi!');
    }

    /* ===============================
       UPDATE NAMA (MODAL PROFILE)
    =============================== */
    public function updateName(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255'
        ]);

        $user = Auth::user();
        $user->nama = $request->nama;
        $user->save();

        return back()->with('status','Nama berhasil diperbarui');
    }

    /* ===============================
       UPDATE PASSWORD (MODAL)
    =============================== */
    public function updatePassword(Request $request)
    {
        $request->validate([
    'current_password' => 'required',
    'password' => 'required|min:6|confirmed'
]);


        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error','Password lama salah');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('status','Password berhasil diperbarui');
    }

    public function logout(){
        Auth::logout();
        return redirect()->route('home')->with('status','Berhasil Logout');
    }
}
