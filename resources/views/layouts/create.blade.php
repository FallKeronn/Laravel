@extends('layouts.app')

@section('title', 'Create')

@section('content')

<h1>Create product</h1>

<form method="POST" action="/store">
   @csrf
   <input type="text" name="name" placeholder="Product name">
   <button type="submit">Save</button>
</form>

@endsection