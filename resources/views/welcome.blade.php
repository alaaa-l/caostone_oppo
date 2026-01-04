@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<h2>Welcome to OpportuGrow</h2>
<p>A platform for members to create posts, get funding, and manage resources.</p>
<a href="{{ route('login') }}">Login</a> | <a href="{{ route('register') }}">Register</a>
@endsection
