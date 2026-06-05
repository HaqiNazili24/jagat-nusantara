<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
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
        $products = DB::table('products')->get();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        DB::table('products')->insert([

            'product_name' => $request->product_name,
            'description' => $request->description,
            'price' => $request->price,
            'date_created' => now()

        ]);

        return redirect('/products');
    }

    public function edit($id)
    {
        $product = DB::table('products')
            ->where('id', $id)
            ->first();

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        DB::table('products')
            ->where('id', $id)
            ->update([

                'product_name' => $request->product_name,
                'description' => $request->description,
                'price' => $request->price

            ]);

        return redirect('/products');
    }

    public function delete($id)
    {
        DB::table('products')
            ->where('id', $id)
            ->delete();

        return redirect('/products');
    }
}