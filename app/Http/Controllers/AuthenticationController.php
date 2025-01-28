<?php

namespace App\Http\Controllers;

use App\Models\Realisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

// use Carbon\Carbon;
// use Carbon\CarbonInterface;


class AuthenticationController extends Controller
{
    public function auth(){
        return view('Backend.Auth.index');
    }

    public function authentication(Request $request){
        $credentials=$request->validate([
            'username' => ['required'],
            'password' =>'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->with('loginError', 'Username atau Password salah !');
    }

    public function authLogout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        return redirect('/');
    }

    public function users(){
        $Users=User::orderBy('id', 'DESC')->get();
        $bagian = Realisasi::where('tahun', date('Y'))->get();
        return view('Backend.Auth.users',[
            'data'=>$Users,
            'bagian'=>$bagian,
        ]);
    }

    public function delete($id)
    {
      DB::table('users')->where('id',$id)->delete();
      return back()->with('success','user berhasil di hapus');

    }

    public function updateUser(Request $request, $id){
        $validator = Validator::make($request->all(), [
            'username'=>'required',
            'name'=>'required',
            'password'=>'required',
            'isAdmin'=>'required',
        ]);

        $passwordNow=$request->password;
        if ($request->newpassword) {
            $passwordNow=Hash::make($request->newpassword);
        }

        if ($validator->fails()) {
            return back()->with('error', $validator->messages()->first());
        } else {

            $update=DB::table('users')->where('id', $id)->update([
                    'username'=>$request->username,
                    'name'=>$request->name,
                    'password'=>$passwordNow,
                    'isAdmin'=>$request->isAdmin,
            ]);
            if ($update) {
                return back()->with('success', 'User Baru berhasil diubah');
            }
        }
    }

    public function add(Request $request){
        $validator = Validator::make($request->all(), [
            'username'=>'required|unique:users,username',
            'name'=>'required',
            'password'=>'required',
            'isAdmin'=>'required',
            'bagian'=>'required',
        ]);

        if ($validator->fails()) {
            return back()->with('error', $validator->messages()->first());
        } else {

            $save=DB::table('users')->insert([
                    'username'=>$request->username,
                    'name'=>$request->name,
                    'password'=>Hash::make($request->password),
                    'isAdmin'=>$request->isAdmin,
                    'bagian'=>$request->bagian,
            ]);
            if ($save) {
                return back()->with('success', 'User Baru berhasil ditambahkan');
            }
        }



    }

    public function privacy() {
        return view('Frontend.Privacy.index');
    }
}
