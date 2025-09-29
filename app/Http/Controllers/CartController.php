<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

use function Ramsey\Uuid\v1;

class CartController extends Controller
{
    // index
    public function index()
    {
        $products = Product::all();


        return view('products', compact('products'));
    }

    public function cart()
    {
        return view('cart.index');
    }

    // show
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('cart.show', compact('product'));
    }

    // add to cart
    public function addToCart($id)
    {
        // find the product by id
        $product = Product::findOrFail($id);
        // get the cart from session
        $cart = Session::get('cart', []);
        // if the product is already in the cart, increment the quantity
        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            // if the product is not in the cart, add it to the cart
            $cart[$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image
            ];


        }

        // save the cart to session
        Session::put('cart', $cart);
        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    public function update(Request $request)
    {
        if($request->id & $request->quantity){
            $cart = session()->get('cart');
            $cart[$request->id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
            session()->flash('success', 'Cart updated successfully');
        }
    }


    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            session()->flash('success', 'Product removed successfully');
        }
    }


}
