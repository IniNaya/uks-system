<?php

namespace App\Http\Requests\Obat;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateObatRequest extends FormRequest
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
        $obatId = $this->route('obat');
        
        return [
            'nama' => 'required|string|max:255',
            'kode_obat' => [
                'required',
                'string',
                'max:50',
                Rule::unique('obats', 'kode_obat')->ignore($obatId),
            ],
            'satuan' => 'required|string|max:50',
            'kategori' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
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
            'nama.required' => 'Nama obat wajib diisi.',
            'kode_obat.required' => 'Kode obat wajib diisi.',
            'kode_obat.unique' => 'Kode obat sudah digunakan.',
            'satuan.required' => 'Satuan wajib diisi.',
        ];
    }
}

