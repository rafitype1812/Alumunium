<?php

namespace App\Models;

use Database\Factories\PesananFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    /** @use HasFactory<PesananFactory> */
    use HasFactory;

    public const string STATUS_MENUNGGU_VERIFIKASI = 'Menunggu Verifikasi';

    public const string STATUS_PROSES = 'Proses';

    public const string STATUS_SELESAI = 'Selesai';

    public const array STATUS_LIST = [
        self::STATUS_MENUNGGU_VERIFIKASI,
        self::STATUS_PROSES,
        self::STATUS_SELESAI,
    ];

    protected $table = 'pesanan';

    protected $primaryKey = 'id_pesanan';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_pelanggan',
        'kode_pesanan',
        'tanggal_pesanan',
        'estimasi_biaya',
        'status_pesanan',
        'catatan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_pesanan' => 'datetime',
            'estimasi_biaya' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Pelanggan, $this>
     */
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    /**
     * @return HasMany<DetailPesanan, $this>
     */
    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    /**
     * @return HasOne<Pembayaran, $this>
     */
    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }

    public function formatEstimasiBiaya(): string
    {
        return 'Rp '.number_format((float) $this->estimasi_biaya, 0, ',', '.');
    }
}
