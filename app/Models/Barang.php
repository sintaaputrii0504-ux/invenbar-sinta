<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Barang extends Model
{
     protected $guarded = ['id'];

    public function kategori(): BelongsTo
    {
        return $this->BelongsTo(kategori::class, 'kategori_id');
    }

    public function lokasi(): BelongsTo
    {
        return $this->BelongsTo(Lokasi::class, 'lokasi_id');
    }
}
