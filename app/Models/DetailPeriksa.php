<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Obat; 

class DetailPeriksa extends Model
{
    protected $table = 'detail_periksa';
    
    public $timestamps = false; 

    protected $fillable = [
        'id_periksa',
        'id_obat'
    ];

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat');
    }
}