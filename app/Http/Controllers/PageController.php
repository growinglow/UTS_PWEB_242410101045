<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login()
    {
        return view('login');
    }
    public function loginProses(Request $request)
    {
        $usn = trim($request->input('username'));
        $pw = trim($request->input('password'));

        if ($usn === '' || $pw === '') {
            return redirect('/')->with('error', 'Username & password tidak boleh kosong.');
        }

        if ($usn !== 'kanin') {
            return redirect('/')->with('error', 'Username tidak terdaftar.');
        }

        if ($pw !== 'nina246') {
            return redirect('/')->with('error', 'Password salah.');
        }

        session(['username'=>$usn]);
        return redirect('/dashboard');
    }
    public function dashboard()
    {
        $usn = session('username');
        // dd($usn);
        return view('dashboard', compact('usn'));
    }
    public function review()
    {
        $usn = session('username');
        $reviews = [
            [
                'judul'=>'Hujan',
                'penulis'=>'Tere Liye',
                'review'=>'Awalnya nggak terlalu paham alurnya, karna tiap bab selalu di awali "Ruangan 4x4". Tapi semakin ke belakang makin tau alur ceritanya gimana. Novel pertama bikin ketagihan baca punya Tere Liye',
                'rating'=>4.5,
            ],
            [
                'judul'=>'Night Library',
                'penulis'=>'Matt Haig',
                'review'=>'Ekspektasi tinggi di awal karna menang nominasi Goodreads Choice Awards. Baguss. Ceritanya tentang perempuan yang diambang kematian habis bund-r tapi tiba-tiba dia di perpustakaan dan diperlihatkan kalau misalnya dia milih pilihan lain semasa hidupnya',
                'rating'=>4,
            ],
            [
                'judul'=>'Nightingale',
                'penulis'=>'Kristin Hannah',
                'review'=>'Awal bosen, tapi di bab waktu tentara Jerman datang buat jajah Perancis itu mulai seru, karna Isabelle, adiknya Vianne, agak pemberontak daripada kakaknya',
                'rating'=>4.6,
            ],
            [
                'judul'=>'City of Evils',
                'penulis'=>'Lexie Xu',
                'review'=>'Baru nemu penulis indo selain Tere Liye yang tata penulisannya bagus. Awalnya kirain lebih ke action kalo diliat dari covernya. Masih baru seri pertama dan series Nemesis',
                'rating'=> 4.5,
            ],
            [
                'judul'   => 'Pasta Kacang Merah',
                'penulis' => 'Durian Sukegawa',
                'review'  => 'Sampulnya cantik, bookmarknya lucu, kesan pertamanya bagus. Tapi pas dibaca, ceritanya kurang, alurnya lambat, endingnya plain. Mungkin karena terlalu realistis, jadi kurang wah. Agak menyesal tapi okelah sampulnya cantik kok.',
                'rating'  => 2,
            ],              
        ];
        return view('review', compact('usn', 'reviews'));
    }
    public function profile()
    {
        $usn = session('username');
        return view('profile', compact('usn'));
    }
    public function logout()
    {
        session()->flush();
        return redirect('/');
    }    
}