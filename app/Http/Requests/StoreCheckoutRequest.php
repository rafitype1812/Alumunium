<?php

namespace App\Http\Requests;

use App\Models\Pembayaran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCheckoutRequest extends FormRequest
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
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'alamat' => ['required', 'string', 'max:1000'],
            'metode_pembayaran' => ['required', 'string', Rule::in(Pembayaran::METODE_LIST)],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_pelanggan.required' => 'Nama lengkap wajib diisi.',
            'no_telepon.required' => 'Nomor telepon / WhatsApp wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'alamat.required' => 'Alamat lengkap pengiriman wajib diisi.',
            'metode_pembayaran.required' => 'Pilih metode pembayaran terlebih dahulu.',
        ];
    }
}
