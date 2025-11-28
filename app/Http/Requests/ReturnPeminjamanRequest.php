<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class ReturnPeminjamanRequest extends FormRequest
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
            'tanggal_kembali' => ['required', 'date'],
            'keterangan_kembali' => ['nullable', 'string'],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $peminjaman = $this->route('peminjaman');
            
            if ($peminjaman && $this->tanggal_kembali) {
                $tanggalKembali = Carbon::parse($this->tanggal_kembali);
                $tanggalPinjam = Carbon::parse($peminjaman->tanggal_pinjam);
                
                if ($tanggalKembali->lt($tanggalPinjam)) {
                    $validator->errors()->add(
                        'tanggal_kembali',
                        'Tanggal kembali harus sama atau setelah tanggal pinjam (' . $tanggalPinjam->format('d/m/Y') . ')'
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
            'tanggal_kembali.required' => 'Tanggal kembali harus diisi',
            'tanggal_kembali.date' => 'Format tanggal kembali tidak valid',
        ];
    }
}
