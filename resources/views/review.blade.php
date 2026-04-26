@extends('layouts.app')
@section('title','Koleksi Buku -Lirelle')
@section('content')
<div style="max-width:1240px; margin: 2rem auto">
    <h2 style="margin-bottom: 0.5rem;COLOR:#112b71">Koleksi Buku</h2>
    <p style="color:#334EAC; font-size:1rem; margin-bottom:1.5rem;">Buku-buku yang pernah kamu baca</p>
    <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:3rem">
        @forelse ($reviews as $item)
        <div style="background:white; border-radius:15px; padding:1.5rem; border: 2px solid #7096D1; display:flex; flex-direction:column; justify-content:space-between">
            <div>
                <h3 style="font-size:1rem;margin-bottom:0.2rem;COLOR:#334EAC">{{ $item['judul'] }}</h3>
                <p style="font-size:0.8rem;color:#7096D1; margin-bottom:0.5rem">{{ $item['penulis'] }}</p>
                <p style="font-size:0.8rem;color:#081F5C; line-height:1.5">{{ $item['review'] }}</p>
            </div>
            <p style="margin-top:0.6rem; font-size: 1rem; color:#e2ab4d;FONT-WEIGHT:BOLD">
                @for ($star = 1; $star <= 5; $star++)
                    @if ($star <= $item['rating'])
                        ⚝
                    @else
                        
                    @endif
                @endfor
            </p>
        </div>
        @empty
        <p style="color: #a07870; font-size:0.9rem">Belum ada buku yang pernah dibaca</p>
        @endforelse
    </div>
</div>
@endsection