<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_barang' => 'required|string|max:255',
            'kode_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'rak_simpan' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
        ];
    }
}
