<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <-- INI BARIS YANG HILANG TADI
use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    use HasFactory;

    // Mengizinkan kolom ini diisi secara massal dari form
    protected $fillable = ['nama', 'email', 'isi_pesan'];
}