<?php

return [
    'required' => ':attribute wajib diisi.',
    'max' => ['string' => ':attribute maksimal :max karakter.', 'file' => ':attribute maksimal :max KB.', 'numeric' => ':attribute maksimal :max.'],
    'min' => ['numeric' => ':attribute minimal :min.'],
    'between' => ['numeric' => ':attribute harus antara :min dan :max.'],
    'unique' => ':attribute sudah dipakai.',
    'exists' => ':attribute tidak valid.',
    'in' => ':attribute tidak valid.',
    'image' => ':attribute harus berupa gambar.',
    'file' => ':attribute harus berupa file.',
    'mimes' => ':attribute harus berjenis :values.',
    'date' => ':attribute bukan tanggal yang benar.',
    'digits' => ':attribute harus :digits digit.',
    'integer' => ':attribute harus berupa angka bulat.',
    'after_or_equal' => ':attribute tidak boleh sebelum :date.',
    'uploaded' => ':attribute gagal diunggah (maksimal 2 MB).',
];
