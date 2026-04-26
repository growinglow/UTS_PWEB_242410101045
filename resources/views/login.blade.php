@extends('layouts.loginlayout')
@section('title', 'Masuk - Lirelle')
@section('content')
<div style="max-width:500px; padding:3rem; border-radius:16px; background:white; margin:5rem auto; border:2px solid #334EAC">
    <h2 style="text-align:center; margin-bottom:0.5rem;color:#081F5C">Selamat Datang</h2>
    <p style="text-align:center; font-size:1rem; margin-bottom: 2rem;color:#081F5C">Masuk Ke Lirelle</p>

    <form method="POST" action="/login">
        @csrf
        <div style="margin-bottom:1rem;color:#081F5C">
            <label style="font-size=1rem; display:block; margin-bottom:0.5rem">
                Username
            </label>
            <input type="text" name="username" placeholder="Masukkan username" style="width:100%; outline:none; border-radius:8px; border:2px solid #334EAC; padding:1rem 1rem">
        </div>
        <div style="margin-bottom:2rem;color:#081F5C">
            <label style="font-size=1rem; display:block">
                Password
            </label>
            <input type="password" name="password" placeholder="Masukkan password" style=" width:100%; outline:none; border-radius:8px; border:2px solid #334EAC; padding:1rem 1rem">
        </div>        
        <button type="submit" style="border:none; background-color:#334EAC; width:100%; border-radius:10px; padding:0.8rem; font-weight:bold; color:#F7F2EB; cursor:pointer ">Masuk</button>
    </form>
</div>
@endsection
