<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MyPlaceController extends Controller
{
   private $products = [
      ['id' => 1, 'name' => 'Apple', 'price' => 50],
      ['id' => 2, 'name' => 'Banana', 'price' => 150],
      ['id' => 3, 'name' => 'Orange', 'price' => 70],
   ];

   public function home()
   {
      return view('layouts.home');
   }

   public function index()
   {
      return view('layouts.products', ['products' => $this->products]);
   }

   public function show($id)
   {
      foreach ($this->products as $product) {
         if ($product['id'] == $id) {
            return view('layouts.product', ['product' => $product]);
         }
      }

      return "Product not found";
   }

   public function create()
   {
      return view('layouts.create');
   }

   public function store(Request $request)
   {
      return "You created product: " . $request->name;
   }
}
