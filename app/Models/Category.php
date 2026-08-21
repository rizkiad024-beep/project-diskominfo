<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // Mengizinkan kolom ini diisi data
    protected $fillable = ['name', 'description', 'is_active'];

    // Relasi: Satu Kategori punya Banyak Tiket
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}