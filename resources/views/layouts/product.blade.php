@extends('layouts.app')

@section('title', 'Product')

@section('content')

<h1>{{ $product['name'] }}</h1>
<p>Price: {{ $product['price'] }}</p>

<a href="/products">Back</a>

@endsection