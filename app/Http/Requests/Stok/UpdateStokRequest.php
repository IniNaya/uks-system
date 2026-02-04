<?php

namespace App\Http\Requests\Stok;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStokRequest extends FormRequest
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
            'obat_id' => 'required|exists:obats,id',
            'jumlah_masuk' => 'required|integer|min:0',
            'jumlah_keluar' => 'nullable|integer|min:0',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'obat_id.required' => 'Obat wajib dipilih.',
            'obat_id.exists' => 'Obat yang dipilih tidak valid.',
            'jumlah_masuk.required' => 'Jumlah masuk wajib diisi.',
            'jumlah_masuk.integer' => 'Jumlah masuk harus berupa angka.',
            'jumlah_masuk.min' => 'Jumlah masuk tidak boleh negatif.',
            'jumlah_keluar.integer' => 'Jumlah keluar harus berupa angka.',
            'jumlah_keluar.min' => 'Jumlah keluar tidak boleh negatif.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
        ];
    }
}

