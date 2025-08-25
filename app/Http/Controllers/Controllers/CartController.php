<?php

namespace App\Http\Controllers\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Cart;
use App\Models\Obat;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        if (!Session::get('customer_logged_in')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $request->validate([
            'id_obat' => 'required|exists:obat,id_obat',
        ]);

        $idPelanggan = Session::get('customer_id');
        $idObat = $request->id_obat;

        // Cek apakah obat sudah ada di cart pelanggan
        $cartItem = Cart::where('id_pelanggan', $idPelanggan)
            ->where('id_obat', $idObat)
            ->first();

        if ($cartItem) {
            // Jika sudah ada, tambahkan jumlah
            $cartItem->increment('jumlah');
        } else {
            // Jika belum ada, buat entri baru
            Cart::create([
                'id_pelanggan' => $idPelanggan,
                'id_obat' => $idObat,
                'jumlah' => 1,
                'tanggal' => Carbon::now(),
            ]);
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function viewCart()
    {
        // Pastikan user sudah login
        if (!Session::get('customer_logged_in')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $idPelanggan = Session::get('customer_id');

        // Ambil item cart beserta relasi obat
        $cartItems = Cart::with('obat')
            ->where('id_pelanggan', $idPelanggan)
            ->get();

        // Ubah struktur data agar cocok dengan blade view kamu
        $formattedCartItems = $cartItems->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->obat->nama_obat ?? 'Tidak diketahui',
                'brand' => $item->obat->merk ?? '-',
                'price' => $item->obat->harga_jual ?? 0,
                'quantity' => $item->jumlah,
                'stock' => $item->obat->stok ?? 0,
                'image' => $item->obat->gambar ?? 'default.jpg',
            ];
        });

        // Hitung total
        $total = $formattedCartItems->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        // Sales tax dan shipping (dummy)
        $salesTax = 0;
        $shipping = 0;

        return view('products-sale.layouts.cart-user', [
            'cartItems' => $formattedCartItems,
            'total' => $total,
            'salesTax' => $salesTax,
            'shipping' => $shipping,
        ]);
    }
    public function removeItem($id): JsonResponse
    {
        if (!Session::get('customer_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $idPelanggan = Session::get('customer_id');

        $cartItem = Cart::where('id', $id)
            ->where('id_pelanggan', $idPelanggan)
            ->first();

        if (!$cartItem) {
            return response()->json(['message' => 'Item tidak ditemukan'], 404);
        }

        $cartItem->delete();

        return response()->json(['message' => 'Item berhasil dihapus']);
    }

    public function updateQuantity(Request $request, $id): JsonResponse
    {
        if (!Session::get('customer_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $cartItem = Cart::where('id', $id)
            ->where('id_pelanggan', Session::get('customer_id'))
            ->first();

        if (!$cartItem) {
            return response()->json(['message' => 'Item tidak ditemukan'], 404);
        }

        $cartItem->jumlah = $request->jumlah;
        $cartItem->save();

        return response()->json(['message' => 'Jumlah berhasil diperbarui']);
    }

    /**
     * Process cart checkout and create penjualan
     */
    public function store(Request $request)
    {
        if (!Session::get('customer_logged_in')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $idPelanggan = Session::get('customer_id');

        // Get cart items for this customer
        $cartItems = Cart::with('obat')
            ->where('id_pelanggan', $idPelanggan)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.view')->with('error', 'Keranjang kosong. Tambahkan produk terlebih dahulu.');
        }

        DB::beginTransaction();
        try {
            // Calculate total
            $totalHarga = 0;
            $stockErrors = [];

            // Validate stock availability first
            foreach ($cartItems as $cartItem) {
                if (!$cartItem->obat) {
                    throw new \Exception("Produk tidak ditemukan dalam keranjang.");
                }

                if ($cartItem->obat->stok < $cartItem->jumlah) {
                    $stockErrors[] = "Stok {$cartItem->obat->nama_obat} tidak mencukupi. Stok tersedia: {$cartItem->obat->stok}, diminta: {$cartItem->jumlah}";
                }

                $totalHarga += $cartItem->obat->harga_jual * $cartItem->jumlah;
            }

            // If there are stock errors, show them
            if (!empty($stockErrors)) {
                throw new \Exception("Stok tidak mencukupi:\n" . implode("\n", $stockErrors) . "\n\nSilakan kurangi jumlah pesanan atau hubungi apotek.");
            }

            // Create penjualan with status 'diproses'
            $penjualan = Penjualan::create([
                'tanggal' => Carbon::now(),
                'id_pelanggan' => $idPelanggan,
                'total_harga' => $totalHarga,
                'diskon' => 0,
                'status' => 'diproses', // Cart checkout gets 'diproses' status
            ]);

            // Create penjualan details and update stock
            foreach ($cartItems as $cartItem) {
                // Create detail
                PenjualanDetail::create([
                    'id_penjualan' => $penjualan->id_penjualan,
                    'id_obat' => $cartItem->id_obat,
                    'jumlah' => $cartItem->jumlah,
                ]);

                // Update stock - REDUCE stock for sales
                $cartItem->obat->update([
                    'stok' => $cartItem->obat->stok - $cartItem->jumlah
                ]);
            }

            // Clear cart after successful checkout
            Cart::where('id_pelanggan', $idPelanggan)->delete();

            DB::commit();

            return redirect()->route('cart.view')->with('success', 'Pesanan berhasil dibuat! Silakan ambil pesanan obat di apotek dalam 1x24 jam. Jika melebihi waktu, pesanan akan diberikan kepada pelanggan lain jika stok menipis.');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error in CartController@store: ' . $e->getMessage());
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display customer's order history
     */
    public function customerOrders()
    {
        if (!Session::get('customer_logged_in')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $idPelanggan = Session::get('customer_id');

        try {
            // Get customer orders with details
            $orders = Penjualan::with(['penjualanDetail.obat', 'pelanggan'])
                ->where('id_pelanggan', $idPelanggan)
                ->orderBy('tanggal', 'desc')
                ->get();

            return view('products-sale.layouts.customer-orders', compact('orders'));

        } catch (\Exception $e) {
            Log::error('Error in CartController@customerOrders: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memuat riwayat pesanan.');
        }
    }
}
