<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Obat;

class DiseaseCategory extends Model
{
    protected $table = 'disease_categories';

    protected $fillable = [
        'nama_penyakit',
        'deskripsi',
    ];

    public function medicines()
    {
        return $this->belongsToMany(Obat::class, 'disease_medicines', 'disease_id', 'medicine_id', 'id', 'KdObat');
    }
}
