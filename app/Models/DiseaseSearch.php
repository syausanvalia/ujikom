<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiseaseSearch extends Model
{
    protected $table = 'disease_searches';

    protected $fillable = [
        'disease_id',
    ];

    public function disease()
    {
        return $this->belongsTo(DiseaseCategory::class, 'disease_id');
    }
}
