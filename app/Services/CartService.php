<?php

namespace App\Services;

use App\Models\StokBarang;
use Illuminate\Support\Collection;

class CartService
{
    private const string SESSION_KEY = 'barokah_keranjang';

    /**
     * @return array<int, int>
     */
    public function raw(): array
    {
        /** @var array<int, int> $items */
        $items = session()->get(self::SESSION_KEY, []);

        return $items;
    }

    public function totalQuantity(): int
    {
        return array_sum($this->raw());
    }

    /**
     * @return array{items: Collection<int, array{barang: StokBarang, jumlah: int, subtotal: float}>, estimasi_biaya: float}
     */
    public function details(): array
    {
        $raw = $this->raw();
        if ($raw === []) {
            return [
                'items' => collect(),
                'estimasi_biaya' => 0.0,
            ];
        }

        $barangs = StokBarang::query()
            ->whereIn('id_barang', array_keys($raw))
            ->get()
            ->keyBy('id_barang');

        $items = collect();
        $total = 0.0;
        $cleaned = [];

        foreach ($raw as $idBarang => $jumlah) {
            $barang = $barangs->get((int) $idBarang);
            if (! $barang || $jumlah <= 0) {
                continue;
            }

            $qty = min($jumlah, max(0, $barang->jumlah_stok));
            if ($qty <= 0) {
                continue;
            }

            $cleaned[(int) $idBarang] = $qty;
            $subtotal = (float) $barang->harga_satuan * $qty;
            $total += $subtotal;

            $items->push([
                'barang' => $barang,
                'jumlah' => $qty,
                'subtotal' => $subtotal,
            ]);
        }

        if ($cleaned !== $raw) {
            session()->put(self::SESSION_KEY, $cleaned);
        }

        return [
            'items' => $items,
            'estimasi_biaya' => $total,
        ];
    }

    public function add(StokBarang $barang, int $jumlah): void
    {
        $cart = $this->raw();
        $current = $cart[$barang->id_barang] ?? 0;
        $next = min($barang->jumlah_stok, $current + max(1, $jumlah));

        if ($next > 0) {
            $cart[$barang->id_barang] = $next;
            session()->put(self::SESSION_KEY, $cart);
        }
    }

    public function update(StokBarang $barang, int $jumlah): void
    {
        $cart = $this->raw();

        if ($jumlah <= 0) {
            unset($cart[$barang->id_barang]);
        } else {
            $cart[$barang->id_barang] = min($barang->jumlah_stok, $jumlah);
        }

        session()->put(self::SESSION_KEY, $cart);
    }

    public function remove(int $idBarang): void
    {
        $cart = $this->raw();
        unset($cart[$idBarang]);
        session()->put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }
}
