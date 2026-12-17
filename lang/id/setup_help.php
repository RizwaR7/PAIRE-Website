<?php

/** Teks bantuan di popup "Atur Session": penjelasan topologi & detail persona saat kursor di atas pilihan. */
return [
    'topology' => [
        'intro' => 'Topologi adalah cara persona agent menyusun jawabannya. Ada tiga pilihan, dari yang hanya mengandalkan profil persona sampai yang jawabannya diperiksa moderator berdasarkan dokumen knowledge.',
        'best_label' => 'Cocok untuk:',
        'hint' => 'Arahkan kursor ke pilihan untuk melihat penjelasannya.',
        'items' => [
            't1' => [
                'name' => 'Single Persona Agent',
                'desc' => 'Persona menjawab hanya dari profil dan karakternya sendiri (latar belakang, gaya bicara, kebutuhan). Tidak membaca dokumen knowledge, sehingga jawaban cepat dan luwes, tetapi tidak berlandaskan sumber.',
                'best' => 'Wawancara eksploratif, membuka percakapan, dan pertanyaan umum.',
            ],
            't2' => [
                'name' => 'RAG-Grounded Persona Agent',
                'desc' => 'Sebelum menjawab, sistem mencari bagian dokumen knowledge yang relevan (knowledge project, atau knowledge global bila project belum punya), lalu persona menjawab berdasarkan bukti itu. Sumbernya ditampilkan sebagai evidence.',
                'best' => 'Pertanyaan faktual yang membutuhkan dasar dokumen.',
            ],
            't3' => [
                'name' => 'RAG-Moderated Persona Agent',
                'desc' => 'Seperti T2, ditambah moderator AI yang memeriksa jawaban terhadap evidence. Jawaban yang menyimpang direvisi, dan bila knowledge tidak memuat jawabannya, persona menolak menjawab.',
                'best' => 'Wawancara formal dengan jawaban yang paling terkendali.',
            ],
        ],
    ],

    'persona' => [
        'description' => 'Deskripsi',
        'identity' => 'Identitas',
        'loading' => 'Memuat detail persona…',
        'no_description' => 'Belum ada deskripsi.',
        'no_identity' => 'Belum ada data identitas.',
        'translating' => 'Terjemahan sedang disiapkan; sementara ditampilkan dalam bahasa aslinya.',
        'keys' => [
            'age' => 'Usia',
            'gender' => 'Jenis kelamin',
            'occupation' => 'Pekerjaan',
            'location' => 'Lokasi',
            'education' => 'Pendidikan',
            'experience' => 'Pengalaman',
            'years_of_experience' => 'Lama pengalaman',
            'marital_status' => 'Status pernikahan',
            'role' => 'Peran',
            'ethnicity' => 'Suku',
            'language' => 'Bahasa',
            'income' => 'Penghasilan',
        ],
    ],
];