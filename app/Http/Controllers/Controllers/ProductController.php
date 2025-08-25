<?php

namespace App\Http\Controllers\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Obat::query();
        if ($search = $request->search) {
            $query->where('nama_obat', 'like', "%$search%")->orWhere('brand', 'like', "%$search%")
                ->orWhere('kategori', 'like', "%$search%");
        }
        if ($category = $request->category) {
            $query->where('kategori', $category);
        }
        if ($brand = $request->brand) {
            $query->where('brand', $brand);
        }
        if ($range = $request->price_range) {
            if ($range === '51000+') {
                $query->where('harga_jual', '>', 51000);
            } elseif (preg_match('/^(\d+)-(\d+)$/', $range, $matches)) {
                $min = (int)$matches[1];
                $max = (int)$matches[2];
                $query->whereBetween('harga_jual', [$min, $max]);
            }
        }
        switch ($request->sort_by) {
            case 'price_low':
                $query->orderBy('harga_jual', 'asc');
                break;
            case 'price_high':
                $query->orderBy('harga_jual', 'desc');
                break;
            default:
                $query->orderBy('nama_obat', 'asc');
                break;
        }
        $filteredProducts = $query->get();
        $categories = Obat::distinct()->pluck('kategori');
        $brands = Obat::distinct()->pluck('brand');
        return view('products-sale.layouts.all-product', [
            'filteredProducts' => $filteredProducts,
            'categories' => $categories,
            'brands' => $brands,
            'search' => $request->search,
            'category' => $request->category,
            'brand' => $request->brand,
            'priceRange' => $request->price_range,
            'sortBy' => $request->sort_by,
        ]);
    }

    public function show($id)
    {
        $obat = Obat::with('spesifikasi')->findOrFail($id);

        $specifications = [];

        if ($obat->spesifikasi) {
            $specifications = [
                'Kandungan'       => $obat->spesifikasi->kandungan ?? '-',
                'Bentuk Sediaan'  => $obat->spesifikasi->bentuk_sediaan ?? '-',
                'Kemasan'         => $obat->spesifikasi->kemasan ?? '-',
                'Satuan'          => $obat->spesifikasi->satuan ?? '-',
                'Cara Kerja'      => $obat->spesifikasi->cara_kerja ?? '-',
                'Penyimpanan'     => $obat->spesifikasi->penyimpanan ?? '-',
            ];
        }

        $product = [
            'id'            => $obat->id_obat,
            'name'          => $obat->nama_obat,
            'image'         => $obat->image_url ?? 'default.png',
            'category'      => $obat->kategori ?? 'Umum',
            'brand'         => $obat->brand ?? 'Apotek',
            'description'   => $obat->deskripsi ?? '-',
            'price'         => $obat->harga_jual ?? 0,
            'old_price'     => $obat->harga_beli ?? null,
            'stock'         => $obat->stok ?? 0,
            'specifications' => $specifications,
        ];

        return view('products-sale.layouts.detail-product', compact('product'));
    }
}
