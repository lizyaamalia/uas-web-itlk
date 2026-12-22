<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PublicationIndexRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'year' => ['nullable', 'integer', 'between:1900,2100'],
            'type' => ['nullable', 'string', 'in:jurnal,prosiding,buku,tesis'],
            'prodi' => ['nullable', 'string', 'exists:study_programs,slug'],
        ];
    }
}
