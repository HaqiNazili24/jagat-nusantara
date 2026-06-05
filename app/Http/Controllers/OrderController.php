<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct()
    {
        if(!session('login'))
        {
            redirect('/login')->send();
        }
    }

    public function index()
    {
        $orders = DB::table('orders')
            ->leftJoin('clients', 'orders.client_id', '=', 'clients.id')
            ->select(
                'orders.*',
                'clients.firstname',
                'clients.lastname'
            )
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function selesai($id)
    {
        DB::table('orders')
            ->where('id', $id)
            ->update([
                'status' => 1
            ]);

        return redirect('/orders');
    }
}