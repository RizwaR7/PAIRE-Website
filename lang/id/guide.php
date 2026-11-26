<?php

return [
    'title' => 'Panduan Penggunaan',
    'page_title' => 'Panduan',
    'subtitle' => 'Pelajari cara menggunakan PAIRE untuk menggali kebutuhan sistem melalui wawancara dengan persona agent.',

    // Overview
    'overview_title' => 'Apa itu PAIRE?',
    'overview_desc' => 'PAIRE (Persona Agent for Inclusive Requirements Engineering) adalah platform yang membantu Anda menggali kebutuhan sistem melalui simulasi wawancara dengan AI. Persona agent mensimulasikan stakeholder nyata dengan latar belakang, profesi, dan kepribadian unik. Semua jawaban didasarkan pada data riil (RAG) dan dimoderasi untuk memastikan kualitas.',

    // Steps
    'steps_title' => 'Cara Memulai',
    'steps_desc' => 'Ikuti empat langkah sederhana berikut untuk memulai wawancara dan menghasilkan user story.',
    'step1_title' => '1. Pilih Persona Agent',
    'step1_desc' => 'Buka menu "Persona Agent" di sidebar. Jelajahi daftar persona yang tersedia, baca detail karakteristiknya, lalu pilih persona yang paling sesuai dengan target pengguna sistem yang ingin Anda bangun.',
    'step2_title' => '2. Lakukan Wawancara',
    'step2_desc' => 'Buka menu "Chat Session", lalu kirim pesan pertama. Anda akan diminta mengisi nama sesi, memilih persona, dan menentukan topologi (T1/T2/T3). Setelah disimpan, wawancara dimulai. Ajukan pertanyaan untuk menggali kebutuhan, masalah, dan harapan pengguna.',
    'step3_title' => '3. Generate User Story',
    'step3_desc' => 'Setelah wawancara selesai, ekspor transkrip percakapan sebagai PDF dari halaman chat. Lalu buka menu "User Story Generator", unggah file PDF tersebut, dan sistem akan otomatis mengekstrak user story terstruktur lengkap dengan acceptance criteria.',
    'step4_title' => '4. Unduh Hasil',
    'step4_desc' => 'Lihat detail user story di tabel, lalu unduh sebagai PDF. Anda juga bisa mengunduh transkrip percakapan asli untuk dokumentasi.',

    // Topology
    'topology_title' => 'Memahami Topologi',
    'topology_desc' => 'PAIRE menyediakan tiga topologi yang bisa Anda pilih saat membuat sesi baru:',
    'topology_t1_title' => 'T1 — Gemini Only',
    'topology_t1_desc' => 'Jawaban murni dari model Gemini berdasarkan persona. Cocok untuk wawancara eksploratif dan pertanyaan umum.',
    'topology_t2_title' => 'T2 — RAG',
    'topology_t2_desc' => 'Jawaban didasarkan pada dokumen pengetahuan (knowledge base) yang relevan. Cocok untuk pertanyaan faktual yang membutuhkan sumber terpercaya.',
    'topology_t3_title' => 'T3 — RAG + Moderator',
    'topology_t3_desc' => 'Kombinasi RAG dengan moderator AI yang memfilter jawaban tidak relevan atau menyimpang. Paling ketat, cocok untuk wawancara formal.',

    // Tips
    'tips_title' => 'Tips Wawancara Efektif',
    'tips_1' => 'Mulai dengan pertanyaan terbuka ("Bagaimana proses kerja Anda saat ini?") untuk membuka percakapan.',
    'tips_2' => 'Gali lebih dalam dengan pertanyaan lanjutan ("Mengapa hal itu menjadi masalah?").',
    'tips_3' => 'Fokus pada masalah dan kebutuhan, bukan solusi teknis.',
    'tips_4' => 'Dengarkan baik-baik dan konfirmasi pemahaman Anda ("Jadi maksudnya...").',
    'tips_5' => 'Akhiri dengan pertanyaan tentang harapan ("Apa yang akan membuat pekerjaan Anda lebih mudah?").',

    // FAQ
    'faq_title' => 'Pertanyaan Umum',
    'faq_1_q' => 'Berapa lama satu sesi wawancara?',
    'faq_1_a' => 'Tidak ada batasan waktu. Anda bisa melakukan wawancara selama yang diperlukan. Namun, untuk hasil terbaik, fokuskan pada 5–10 pertanyaan inti per sesi.',
    'faq_2_q' => 'Apakah percakapan saya disimpan?',
    'faq_2_a' => 'Ya. Semua percakapan disimpan di akun Anda dan bisa diakses kembali kapan saja melalui menu "Chat Session".',
    'faq_3_q' => 'Bisakah saya mengubah persona di tengah sesi?',
    'faq_3_a' => 'Tidak. Persona dipilih saat sesi dibuat dan tidak bisa diubah. Jika ingin persona berbeda, buat sesi baru.',
    'faq_4_q' => 'Bagaimana jika jawaban persona tidak memuaskan?',
    'faq_4_a' => 'Coba ubah topologi ke T2 atau T3 untuk jawaban berbasis dokumen. Jika masih kurang, ajukan pertanyaan dengan konteks yang lebih spesifik.',
    'faq_5_q' => 'Apakah user story bisa diedit manual?',
    'faq_5_a' => 'Saat ini belum. User story di-generate otomatis dari transkrip. Anda bisa mengekstrak ulang jika ingin hasil berbeda.',

    // CTA
    'cta_title' => 'Siap Memulai?',
    'cta_desc' => 'Pilih persona agent dan mulai wawancara pertama Anda sekarang.',
    'cta_button' => 'Mulai Wawancara',
    'cta_back' => 'Kembali ke Dashboard',
];