<?php

namespace App\Http\Requests;

use App\Models\Pembayaran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KonfirmasiPembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'metode_pembayaran' => ['required', 'string', Rule::in(Pembayaran::METODE_LIST)],
            'jumlah_bayar' => ['required', 'numeric', 'min:1'],
            'bukti_transfer' => [
                Rule::requiredIf(fn () => $this->input('metode_pembayaran') !== Pembayaran::METODE_CASH && ! $this->route('pesanan')?->pembayaran?->bukti_transfer),
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:4096',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'metode_pembayaran.required' => 'Pilih metode pembayaran.',
            'jumlah_bayar.required' => 'Nominal pembayaran wajib diisi.',
            'jumlah_bayar.min' => 'Nominal pembayaran minimal Rp 1.',
            'bukti_transfer.required' => 'Unggah bukti transfer untuk metode Transfer Bank atau E-Wallet.',
            'bukti_transfer.mimes' => 'Bukti transfer harus berupa gambar (JPG, PNG, WEBP) atau PDF.',
            'bukti_transfer.max' => 'Ukuran berkas bukti transfer maksimal 4 MB.',
        ];
    }
}
