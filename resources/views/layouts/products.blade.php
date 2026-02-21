@extends('layouts.app')

@section('title', 'Products')

@section('content')

<h1>Products</h1>

@foreach($products as $product)
<p>
   <a href="/products/{{ $product['id'] }}">
      {{ $product['name'] }}
   </a>

   @if($product['price'] > 100)
   - Expensive
   @endif
</p>

@endforeach

<a href="/create">Create product</a>

@endsection