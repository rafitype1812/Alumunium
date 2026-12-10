<?php

namespace App\Models;

use Database\Factories\PembayaranFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    /** @use HasFactory<PembayaranFactory> */
    use HasFactory;

    public const string METODE_TRANSFER_BANK = 'Transfer Bank';

    public const string METODE_EWALLET = 'E-Wallet';

    public const string METODE_CASH = 'Cash';

    public const array METODE_LIST = [
        self::METODE_TRANSFER_BANK,
        self::METODE_EWALLET,
        self::METODE_CASH,
    ];

    public const string STATUS_MENUNGGU_VERIFIKASI = 'Menunggu Verifikasi';

    public const string STATUS_LUNAS = 'Lunas';

    public const string STATUS_DITOLAK = 'Ditolak';

    public const array STATUS_LIST = [
        self::STATUS_MENUNGGU_VERIFIKASI,
        self::STATUS_LUNAS,
        self::STATUS_DITOLAK,
    ];

    protected $table = 'pembayaran';

    protected $primaryKey = 'id_pembayaran';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_pesanan',
        'id_admin',
        'metode_pembayaran',
        'jumlah_bayar',
        'bukti_transfer',
        'tanggal_bayar',
        'status_pembayaran',
        'stok_dikurangi',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_bayar' => 'decimal:2',
            'tanggal_bayar' => 'datetime',
            'stok_dikurangi' => 'boolean',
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
     * @return BelongsTo<Admin, $this>
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    public function formatJumlahBayar(): string
    {
        return 'Rp '.number_format((float) $this->jumlah_bayar, 0, ',', '.');
    }
}
