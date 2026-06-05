<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function register()
    {
        return view('customer.register');
    }

    public function registerProses(Request $request)
    {
        DB::table('clients')->insert([

            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'email' => $request->email,
            'password' => md5($request->password),
            'date_created' => now()

        ]);

        return redirect('/customer-login');
    }

    public function login()
    {
        return view('customer.login');
    }

    public function loginProses(Request $request)
    {
        $customer = DB::table('clients')
            ->where('email', $request->email)
            ->where('password', md5($request->password))
            ->first();

        if($customer){

            session([

                'customer' => true,
                'customer_id' => $customer->id,
                'customer_name' => $customer->firstname

            ]);

            return redirect('/shop');

        }else{

            return redirect('/customer-login');

        }
    }

    public function shop()
    {
        $products = DB::table('products')->get();

        return view('customer.shop', compact('products'));
    }

    public function logout()
    {
        session()->flush();

        return redirect('/customer-login');
    }

    public function addToCart($id)
{
    $inventory = DB::table('inventory')
        ->where('product_id', $id)
        ->first();

    DB::table('carts')->insert([

        'client_id' => session('customer_id'),
        'inventory_id' => $inventory->id,
        'quantity' => 1,
        'date_created' => now()

    ]);

    return redirect('/cart');
}

public function cart()
{
    $cart = DB::table('carts')
        ->join('inventory', 'carts.inventory_id', '=', 'inventory.id')
        ->join('products', 'inventory.product_id', '=', 'products.id')
        ->select(

            'carts.*',
            'products.product_name',
            'inventory.price'

        )
        ->where('client_id', session('customer_id'))
        ->get();

    return view('customer.cart', compact('cart'));
}

public function removeCart($id)
{
    DB::table('carts')
        ->where('id', $id)
        ->delete();

    return redirect('/cart');
}

public function checkout()
{
    $cart = DB::table('carts')
        ->join('inventory', 'carts.inventory_id', '=', 'inventory.id')
        ->join('products', 'inventory.product_id', '=', 'products.id')
        ->select(

            'carts.*',
            'products.product_name',
            'inventory.price'

        )
        ->where('client_id', session('customer_id'))
        ->get();

    return view('customer.checkout', compact('cart'));
}

public function checkoutProses(Request $request)
{
    $cart = DB::table('carts')
        ->join('inventory', 'carts.inventory_id', '=', 'inventory.id')
        ->where('client_id', session('customer_id'))
        ->get();

    $total = 0;

    foreach($cart as $item){

        $total += $item->price * $item->quantity;

    }

    $order_id = DB::table('orders')->insertGetId([

        'client_id' => session('customer_id'),
        'delivery_address' => $request->delivery_address,
        'payment_method' => $request->payment_method,
        'total_amount' => $total,
        'status' => 0,
        'date_created' => now()

    ]);

    foreach($cart as $item){

        DB::table('order_list')->insert([

            'order_id' => $order_id,
            'inventory_id' => $item->inventory_id,
            'quantity' => $item->quantity,
            'price' => $item->price,
            'date_created' => now()

        ]);

    }

    DB::table('carts')
        ->where('client_id', session('customer_id'))
        ->delete();

    return redirect('/shop');
}

public function home()
{
    $products = DB::table('products')
        ->limit(3)
        ->get();

    return view('customer.home', compact('products'));
}
}