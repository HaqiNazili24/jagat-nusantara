<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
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
        $inventory = DB::table('inventory')
            ->join('products', 'inventory.product_id', '=', 'products.id')
            ->select('inventory.*', 'products.product_name')
            ->get();

        return view('inventory.index', compact('inventory'));
    }

    public function create()
    {
        $products = DB::table('products')->get();

        return view('inventory.create', compact('products'));
    }

    public function store(Request $request)
    {
        DB::table('inventory')->insert([

            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'stock' => $request->stock,
            'date_created' => now()

        ]);

        return redirect('/inventory');
    }
}