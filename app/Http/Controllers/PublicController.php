<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home(Request $request)
    {
        // Fitur search and filter
        $query = Obat::where('status', 'aktif');

        if ($request->filled('search')) {
            $query->where('NmObat', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('jenis')) {
            $query->where('Jenis', $request->jenis);
        }

        if ($request->filled('disease_id')) {
            $query->whereHas('diseases', function ($q) use ($request) {
                $q->where('disease_categories.id', $request->disease_id);
            });
        }

        if ($request->filled('supplier_id')) {
            $query->where('KdSuplier', $request->supplier_id);
        }

        if ($request->filled('price_min')) {
            $query->where('HargaJual', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('HargaJual', '<=', $request->price_max);
        }

        if ($request->filled('stok_status')) {
            if ($request->stok_status === 'tersedia') {
                $query->where('Stok', '>', 0);
            } elseif ($request->stok_status === 'habis') {
                $query->where('Stok', '=', 0);
            }
        }

        $obats = $query->paginate(12)->withQueryString();

        // Total jumlah obat aktif
        $totalObat = Obat::where('status', 'aktif')->count();

        // Obat paling banyak terjual
        $obatPalingLaku = Obat::where('status', 'aktif')
            ->join('penjualan_detail', 'obat.KdObat', '=', 'penjualan_detail.KdObat')
            ->select('obat.*', \DB::raw('SUM(penjualan_detail.Jumlah) as total_terjual'))
            ->groupBy('obat.KdObat')
            ->orderByDesc('total_terjual')
            ->limit(4)
            ->get();

        // If there are no sales details yet, fallback to top stock or just empty
        if ($obatPalingLaku->isEmpty()) {
            $obatPalingLaku = Obat::where('status', 'aktif')->orderByDesc('Stok')->limit(4)->get();
        }

        // Get unique options for filter dropdowns
        $jenisList = Obat::where('status', 'aktif')->select('Jenis')->distinct()->pluck('Jenis');
        $diseaseList = \App\Models\DiseaseCategory::orderBy('nama_penyakit')->get();
        $supplierList = \App\Models\Supplier::orderBy('NmSupler')->get();

        return view('public.index', compact('obats', 'totalObat', 'obatPalingLaku', 'jenisList', 'diseaseList', 'supplierList'));
    }

    public function detail($kdObat)
    {
        $obat = Obat::with('supplier')->findOrFail($kdObat);
        return view('public.detail', compact('obat'));
    }
}
