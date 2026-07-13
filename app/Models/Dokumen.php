<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dokumen extends Model
{
   use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'user_id',
        'nomor_dokumen',
        'judul',
        'keperluan',
        'tanggal_dokumen',
        'status',
        'logo_barcode',
        'barcode'
    ];

    protected $casts = [
        'tanggal_dokumen' => 'date',
        'logo_barcode' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
