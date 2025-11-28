<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Arsip;

class StorePeminjamanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'arsip_id' => ['required', 'exists:arsip,id'],
            'peminjam_nama' => ['required', 'string', 'max:255'],
            'peminjam_unit' => ['required', 'string', 'max:255'],
            'tanggal_pinjam' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->arsip_id) {
                $arsip = Arsip::find($this->arsip_id);
                
                if ($arsip && $arsip->status_peminjaman !== 'Tersedia') {
                    $validator->errors()->add(
                        'arsip_id',
                        "Arsip tidak tersedia untuk dipinjam. Status saat ini: {$arsip->status_peminjaman}"
                    );
                }
            }
        });
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'arsip_id.required' => 'Arsip harus dipilih',
            'arsip_id.exists' => 'Arsip yang dipilih tidak valid',
            'peminjam_nama.required' => 'Nama peminjam harus diisi',
            'peminjam_nama.max' => 'Nama peminjam maksimal 255 karakter',
            'peminjam_unit.required' => 'Unit peminjam harus diisi',
            'peminjam_unit.max' => 'Unit peminjam maksimal 255 karakter',
            'tanggal_pinjam.required' => 'Tanggal pinjam harus diisi',
            'tanggal_pinjam.date' => 'Format tanggal pinjam tidak valid',
        ];
    }
}
