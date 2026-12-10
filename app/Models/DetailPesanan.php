<?php

namespace App\Models;

use Database\Factories\DetailPesananFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPesanan extends Model
{
    /** @use HasFactory<DetailPesananFactory> */
    use HasFactory;

    protected $table = 'detail_pesanan';

    protected $primaryKey = 'id_detail';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_pesanan',
        'id_barang',
        'jumlah',
        'subtotal',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'subtotal' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Pesanan, $this>
     */
    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    /**
     * @return BelongsTo<StokBarang, $this>
     */
    public function barang(): BelongsTo
    {
        return $this->belongsTo(StokBarang::class, 'id_barang', 'id_barang');
    }

    public function formatSubtotal(): string
    {
        return 'Rp '.number_format((float) $this->subtotal, 0, ',', '.');
    }
}
