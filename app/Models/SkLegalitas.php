<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SkLegalitas extends Model
{
    use HasFactory, SoftDeletes;

    protected $table='sk_legalitas';

    protected $fillable=[
        'judul',
        'tanggal_sk',
        'nomor_sk',
        'jenis_file',
        'file',
        'keterangan'
    ];

    protected $casts=[
        'tanggal_sk'=>'date'
    ];
}
