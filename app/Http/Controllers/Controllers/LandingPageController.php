<?php

namespace App\Http\Controllers\Controllers;

use App\Models\Cart;
use App\Models\Obat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LandingPageController extends Controller
{
    public function index()
    {
        // Ambil data obat populer, misalnya stok tertinggi atau terbaru
        $popularProducts = Obat::orderBy('stok', 'desc')->limit(8)->get();

        // Tambahkan properti is_sale untuk tiap item jika perlu (contoh: harga lama lebih tinggi)
        $popularProducts->transform(function ($product) {
            $product->is_sale = $product->harga_beli < $product->harga_jual;
            return $product;
        });

        // Dummy testimonial (jika belum ada model)
        $testimonials = [
            [
                'name' => 'Morgan Tampan pakek banget',
                'content' => 'Alhamdulillah dengan apotek ini saya mendapatkan penawar racun untuk python main.py',
                'image' => 'morgan.png'
            ],
            [
                'name' => 'Nur Filsa Akshanida',
                'content' => 'yekkk..perbaiki UI/UX mas',
                'image' => 'filza.jpg'
            ],


            [
                'name' => 'Putri Rahayu',
                'content' => 'Apotek terlengkap yang pernah saya temui, mantap nih',
                'image' => 'putri.jpg'
            ],
            [
                'name' => 'Agnes Monika',
                'content' => 'Pengiriman cepat dan aman. Obat sangat lengkap',
                'image' => 'agnes.jpg'
            ]
        ];



        return view('index', compact('popularProducts', 'testimonials'));
    }
}
