<?php

/*
| Pesan validasi Laravel dalam Bahasa Indonesia.
| Aktif karena APP_LOCALE=id di file .env.
*/

return [
    'accepted' => ':attribute harus diterima.',
    'after' => ':attribute harus berisi tanggal setelah :date.',
    'after_or_equal' => ':attribute harus berisi tanggal setelah atau sama dengan :date.',
    'alpha' => ':attribute hanya boleh berisi huruf.',
    'alpha_num' => ':attribute hanya boleh berisi huruf dan angka.',
    'before' => ':attribute harus berisi tanggal sebelum :date.',
    'before_or_equal' => ':attribute tidak boleh melebihi :date.',
    'boolean' => ':attribute harus bernilai benar atau salah.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'date' => ':attribute bukan tanggal yang valid.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'file' => ':attribute harus berupa file.',
    'image' => ':attribute harus berupa gambar.',
    'in' => ':attribute yang dipilih tidak valid.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'max' => [
        'array' => ':attribute maksimal berisi :max item.',
        'file' => 'Ukuran :attribute maksimal :max kilobyte.',
        'numeric' => ':attribute maksimal bernilai :max.',
        'string' => ':attribute maksimal :max karakter.',
    ],
    'mimes' => ':attribute harus berupa file bertipe: :values.',
    'mimetypes' => ':attribute harus berupa file bertipe: :values.',
    'min' => [
        'array' => ':attribute minimal berisi :min item.',
        'file' => 'Ukuran :attribute minimal :min kilobyte.',
        'numeric' => ':attribute minimal bernilai :min.',
        'string' => ':attribute minimal :min karakter.',
    ],
    'numeric' => ':attribute harus berupa angka.',
    'regex' => 'Format :attribute tidak valid.',
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'unique' => ':attribute sudah digunakan.',
    'uploaded' => ':attribute gagal diunggah. Pastikan ukuran file tidak melebihi batas.',

    'custom' => [
        'image' => [
            'required' => 'Gambar wajib diunggah.',
        ],
    ],

    // Nama field yang lebih ramah dibaca
    'attributes' => [
        'email' => 'Email',
        'password' => 'Password',
        'title' => 'Judul',
        'name' => 'Nama layanan',
        'category' => 'Kategori',
        'sector' => 'Sektor',
        'excerpt' => 'Ringkasan',
        'content' => 'Isi berita',
        'image' => 'Gambar',
        'logo' => 'Logo',
        'published_at' => 'Tanggal terbit',
        'taken_at' => 'Tanggal foto',
        'short_description' => 'Deskripsi singkat',
        'description' => 'Deskripsi',
        'location' => 'Area layanan',
        'company_name' => 'Nama perusahaan',
        'tagline' => 'Tagline',
        'vision' => 'Visi',
        'mission' => 'Misi',
        'address' => 'Alamat',
        'phone' => 'Telepon',
        'founded_year' => 'Tahun berdiri',
        'status' => 'Status',
        'from' => 'Tanggal awal',
        'to' => 'Tanggal akhir',
    ],
];
