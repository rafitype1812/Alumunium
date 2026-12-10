<?php

namespace App\Models;

use Database\Factories\StokBarangFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StokBarang extends Model
{
    /** @use HasFactory<StokBarangFactory> */
    use HasFactory;

    public const array KATEGORI_LIST = [
        'Profil Aluminium',
        'Kaca & Lembaran',
        'Pintu & Jendela',
        'Aksesoris',
    ];

    public const array SATUAN_LIST = [
        'batang',
        'lembar',
        'unit',
        'meter',
        'set',
    ];

    public const int STOK_MENIPIS_THRESHOLD = 10;

    protected $table = 'stok_barang';

    protected $primaryKey = 'id_barang';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_admin',
        'nama_barang',
        'kategori',
        'deskripsi',
        'jumlah_stok',
        'satuan',
        'harga_satuan',
        'gambar',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_stok' => 'integer',
            'harga_satuan' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Admin, $this>
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    /**
     * @return HasMany<DetailPesanan, $this>
     */
    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_barang', 'id_barang');
    }

    #[Scope]
    protected function tersedia(Builder $query): Builder
    {
        return $query->where('jumlah_stok', '>', 0);
    }

    #[Scope]
    protected function stokMenipis(Builder $query): Builder
    {
        return $query->where('jumlah_stok', '<=', self::STOK_MENIPIS_THRESHOLD);
    }

    public function statusStokLabel(): string
    {
        if ($this->jumlah_stok <= 0) {
            return 'Habis';
        }

        if ($this->jumlah_stok <= self::STOK_MENIPIS_THRESHOLD) {
            return 'Stok Terbatas';
        }

        return 'Tersedia';
    }

    public function formatHarga(): string
    {
        return 'Rp '.number_format((float) $this->harga_satuan, 0, ',', '.');
    }
}
