<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UploadHotelImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $maxKb = (int) (config('roomlyz.max_upload_mb', 5)) * 1024;

        return [
            // Imagen única ('file') o múltiples ('files'); aceptamos ambas formas.
            'file' => ['required_without:files', 'file', 'image',
                       'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp',
                       'max:'.$maxKb],
            'files' => ['required_without:file', 'array', 'max:20'],
            'files.*' => ['file', 'image',
                          'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp',
                          'max:'.$maxKb],
        ];
    }

    public function messages(): array
    {
        return [
            'file.max' => 'La imagen supera el tamaño máximo permitido.',
            'files.*.max' => 'Alguna imagen supera el tamaño máximo permitido.',
            'file.mimes' => 'Solo se permiten JPG, PNG o WebP.',
            'files.*.mimes' => 'Solo se permiten JPG, PNG o WebP.',
        ];
    }
}
