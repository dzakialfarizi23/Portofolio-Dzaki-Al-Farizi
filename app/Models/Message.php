<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    // Tabel ini menerima input langsung dari pengunjung website (formulir kontak),
    // sehingga memakai whitelist $fillable. Kolom "is_read" TIDAK boleh diisi dari luar.
    protected $fillable = ['sender_name', 'sender_email', 'subject', 'body'];

    protected $casts = [
        'is_read' => 'boolean',
    ];
}
