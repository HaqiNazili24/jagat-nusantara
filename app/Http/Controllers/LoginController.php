<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $email = $request->email;
        $password = md5($request->password);

        $user = DB::table('users')
            ->where('email', $email)
            ->where('password', $password)
            ->first();

        if($user){

            session([
                'login' => true,
                'nama' => $user->firstname
            ]);

            return redirect('/dashboard');

        }else{

            return redirect('/login')
                ->with('error', 'Email atau password salah');

        }
    }

    public function dashboard()
{
    if(!session('login')){
        return redirect('/login');
    }

    $totalProduk = DB::table('products')->count();

    $totalCustomer = DB::table('clients')->count();

    $totalOrder = DB::table('orders')->count();

    return view('dashboard', compact(
        'totalProduk',
        'totalCustomer',
        'totalOrder'
    ));
}

    public function logout()
    {
        session()->flush();

        return redirect('/login');
    }
}