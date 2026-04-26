@extends('layouts.app')
@section('title','Profil - Lirelle')
@section('content')

<div style="max-width: 500px; margin: 2rem auto;align-items:center;justify-content:center">
    <div style="background:white;border-radius:16px;padding:2.5rem;text-align:center;align-items:center;justify-content:center">
        <div style="width:72px;height:72px;background:#081F5C;font-size:2rem;color:white;font-weight:bold;border-radius:50%;display:flex;align-items:center;justify-content:center;margin: 0 auto 1.2rem">
            N</div>
        <h2 style="margin-bottom:0.2rem;COLOR:#081F5C;margin: 0 auto 1.2rem">Nina</h2>
        <div style="background:#ebf4f7;text-align:left;font-size:1rem;color:#081f5c;line-height:2;border-radius:10px;padding:1rem 1.2rem;">
            <p style="font-weight:bold">Nama : Nina </p>
            <p style="font-weight: bold">Username : {{ $usn }}</p>
            <p style="font-weight: bold">Wishlist : 100 Novel Gratis</p>
        </div>
        <p style="margin-top:1.5rem;font-style:italic;font-size:1rem;color:#081f5c">
            "So many books, so little time." - Frank Zappa        
        </p>
    </div>
</div>
@endsection
