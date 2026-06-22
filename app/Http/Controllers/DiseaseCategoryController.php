<?php

namespace App\Http\Controllers;

use App\Models\DiseaseCategory;
use App\Models\Obat;
use Illuminate\Http\Request;

class DiseaseCategoryController extends Controller
{
    public function index()
    {
        $categories = DiseaseCategory::with('medicines')->orderBy('nama_penyakit')->paginate(10);
        $obats = Obat::orderBy('NmObat')->get();
        return view('admin.disease.index', compact('categories', 'obats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_penyakit' => 'required|string|max:255|unique:disease_categories,nama_penyakit',
            'deskripsi' => 'nullable|string',
            'medicines' => 'nullable|array',
            'medicines.*' => 'exists:obat,KdObat'
        ]);

        $category = DiseaseCategory::create([
            'nama_penyakit' => $request->nama_penyakit,
            'deskripsi' => $request->deskripsi,
        ]);

        if ($request->has('medicines')) {
            $category->medicines()->attach($request->medicines);
        }

        return redirect()->route('admin.disease.index')->with('success', 'Kategori penyakit berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $category = DiseaseCategory::findOrFail($id);

        $request->validate([
            'nama_penyakit' => 'required|string|max:255|unique:disease_categories,nama_penyakit,' . $category->id,
            'deskripsi' => 'nullable|string',
            'medicines' => 'nullable|array',
            'medicines.*' => 'exists:obat,KdObat'
        ]);

        $category->update([
            'nama_penyakit' => $request->nama_penyakit,
            'deskripsi' => $request->deskripsi,
        ]);

        // Sync many-to-many relationship
        $category->medicines()->sync($request->medicines ?? []);

        return redirect()->route('admin.disease.index')->with('success', 'Kategori penyakit berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $category = DiseaseCategory::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.disease.index')->with('success', 'Kategori penyakit berhasil dihapus.');
    }
}
