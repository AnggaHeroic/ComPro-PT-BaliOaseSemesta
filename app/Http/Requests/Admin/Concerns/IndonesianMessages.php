<?php

namespace App\Http\Requests\Admin\Concerns;

/** Pesan validasi berbahasa Indonesia yang seragam untuk form CMS (nama kolom dari attributes() masing-masing request). */
trait IndonesianMessages
{
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            // Aturan berukuran memakai pesan per tipe: teks (karakter) dan berkas (KB).
            'max' => ['string' => ':attribute maksimal :max karakter.', 'file' => ':attribute maksimal :max KB.'],
            'in' => ':attribute yang dipilih tidak valid.',
            'exists' => ':attribute yang dipilih tidak ditemukan.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat JPG, PNG, atau WebP.',
            'uploaded' => ':attribute gagal diunggah. Periksa ukuran file.',
            'integer' => ':attribute tidak valid.',
        ];
    }
}
