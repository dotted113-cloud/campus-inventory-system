<?php

return [
    'required' => 'Kolom :attribute wajib diisi.',
    'email' => 'Kolom :attribute harus berupa alamat email yang valid.',
    'unique' => ':attribute sudah terdaftar.',
    'integer' => 'Kolom :attribute harus berupa angka bulat.',
    'min' => [
        'numeric' => 'Kolom :attribute minimal bernilai :min.',
        'string' => 'Kolom :attribute minimal terdiri dari :min karakter.',
    ],
    'max' => [
        'numeric' => 'Kolom :attribute maksimal bernilai :max.',
        'string' => 'Kolom :attribute maksimal terdiri dari :max karakter.',
        'file' => 'Ukuran berkas :attribute maksimal :max KB.',
    ],
    'date' => 'Kolom :attribute bukan tanggal yang valid.',
    'after_or_equal' => 'Kolom :attribute harus tanggal setelah atau sama dengan :date.',
    'gte' => [
        'numeric' => 'Kolom :attribute harus lebih besar atau sama dengan :value.',
    ],
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'image' => 'Kolom :attribute harus berupa gambar.',
    'mimes' => 'Kolom :attribute harus berformat: :values.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'attributes' => [
        'name' => 'nama',
        'nim' => 'NIM',
        'email' => 'email',
        'password' => 'kata sandi',
        'category_id' => 'kategori',
        'stock' => 'stok tersedia',
        'total_stock' => 'total stok',
        'condition' => 'kondisi',
        'photo' => 'foto',
        'item_id' => 'peralatan',
        'quantity' => 'jumlah',
        'borrow_date' => 'tanggal pinjam',
        'return_date' => 'tanggal kembali',
        'title' => 'judul',
        'content' => 'isi',
    ],
];