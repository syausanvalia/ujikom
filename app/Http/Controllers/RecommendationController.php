<?php

namespace App\Http\Controllers;

use App\Models\DiseaseCategory;
use App\Models\DiseaseSearch;
use App\Models\Obat;
use Illuminate\Http\Request;

class RecommendationController extends Controller
{
    public function index(Request $request)
    {
        $categories = DiseaseCategory::orderBy('nama_penyakit')->get();
        $obats = collect();
        $selectedCategory = null;
        $searchQuery = $request->query('query');
        $diseaseId = $request->query('disease_id');

        if ($request->filled('disease_id')) {
            $selectedCategory = DiseaseCategory::with('medicines')->find($diseaseId);
            if ($selectedCategory) {
                $obats = $selectedCategory->medicines()->where('status', 'aktif')->get();
                // Log search hit for analytics
                DiseaseSearch::create(['disease_id' => $selectedCategory->id]);
            }
        } elseif ($request->filled('query')) {
            // Smart search parsing
            // 1. Try to match disease categories by name or description
            $matchedCategory = null;
            foreach ($categories as $cat) {
                if (stripos($searchQuery, $cat->nama_penyakit) !== false || 
                    ($cat->deskripsi && stripos($searchQuery, $cat->deskripsi) !== false)) {
                    $matchedCategory = $cat;
                    break;
                }
            }

            if ($matchedCategory) {
                $selectedCategory = DiseaseCategory::with('medicines')->find($matchedCategory->id);
                $obats = $selectedCategory->medicines()->where('status', 'aktif')->get();
                // Log search hit for analytics
                DiseaseSearch::create(['disease_id' => $selectedCategory->id]);
            } else {
                // Fallback: search obat name directly
                $obats = Obat::where('status', 'aktif')
                    ->where('NmObat', 'like', '%' . $searchQuery . '%')
                    ->get();
            }
        }

        return view('public.recommendation', compact('categories', 'obats', 'selectedCategory', 'searchQuery', 'diseaseId'));
    }
}
