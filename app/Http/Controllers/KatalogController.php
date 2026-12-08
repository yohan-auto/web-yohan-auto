<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Brand;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $brandId = $request->input('brand');
        $priceRange = $request->input('price');

        $allowedPriceRanges = [
            'under100',
            '100-200',
            '200-300',
            '300-500',
            '500-1000',
            'over1000',
        ];

        if (! in_array($priceRange, $allowedPriceRanges, true)) {
            $priceRange = null;
        }

        $brands = Brand::orderBy('nama_merek')->get();

        $mobils = Mobil::with(['brand', 'images'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_mobil', 'like', "%{$search}%")
                        ->orWhereHas('brand', function ($brandQuery) use ($search) {
                            $brandQuery->where(
                                'nama_merek',
                                'like',
                                "%{$search}%"
                            );
                        });
                });
            })
            ->when($brandId, function ($query) use ($brandId) {
                $query->where('brand_id', $brandId);
            })
            ->when($priceRange, function ($query) use ($priceRange) {
                switch ($priceRange) {
                    case 'under100':
                        $query->where('harga', '<', 100000000);
                        break;

                    case '100-200':
                        $query->whereBetween('harga', [
                            100000000,
                            200000000,
                        ]);
                        break;

                    case '200-300':
                        $query->where('harga', '>', 200000000)
                            ->where('harga', '<=', 300000000);
                        break;

                    case '300-500':
                        $query->where('harga', '>', 300000000)
                            ->where('harga', '<=', 500000000);
                        break;

                    case '500-1000':
                        $query->where('harga', '>', 500000000)
                            ->where('harga', '<=', 1000000000);
                        break;

                    case 'over1000':
                        $query->where('harga', '>', 1000000000);
                        break;
                }
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $priceRanges = [
            'under100' => 'Di bawah Rp100 juta',
            '100-200' => 'Rp100 juta – Rp200 juta',
            '200-300' => 'Rp200 juta – Rp300 juta',
            '300-500' => 'Rp300 juta – Rp500 juta',
            '500-1000' => 'Rp500 juta – Rp1 miliar',
            'over1000' => 'Di atas Rp1 miliar',
        ];

        return view('pages.katalog', compact(
            'mobils',
            'brands',
            'search',
            'brandId',
            'priceRange',
            'priceRanges'
        ));
    }

    // Menampilkan detail mobil
    public function show(Mobil $mobil)
    {
        $mobil->load(['brand', 'images']);

        return view('pages.detail', compact('mobil'));
    }
}
