@extends('layouts.app')
@section('title','Beranda - Lirelle')
@section('content')
@include('components.header')

<div style="max-width:700px; margin:2rem auto; text-align:center">
    <div style="background:white; border-radius:16px; padding:5rem 5rem;border:1px solid #081F5C">
        <p style="font-size:1rem; margin-bottom:0.3rem;color:#081F5C">Halo, <strong>{{ $usn }}</strong>!</p>
        <p style="max-width:500px; color:#081F5C;margin:0 auto 2rem">Selamat datang di Lirelle. Buatlah reviewmu menjadi lebih menyenangkan.</p>
        <div style="justify-content:center; display: flex; gap:1rem; flex-wrap:wrap;background:white">
            <a href="/review" style="color:white; background: #334EAC; padding: 0.7rem 1.5rem;font-weight:bold; font-size:1rem; border-radius:10px">Koleksi Review</a>
            <a href="/profile" style="color:#081F5C; background: #BAD6EB; padding: 0.7rem 1.5rem;font-weight:bold; font-size:1rem; border-radius:10px">Profil Saya</a>
        </div>
    </div>
</div>
@endsection