<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    // Tabel master yang diisi lewat seeder: semua kolom boleh diisi massal kecuali "id"
    protected $guarded = ['id'];
}
