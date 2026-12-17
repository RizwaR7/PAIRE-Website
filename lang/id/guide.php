<?php

return [
    'title' => 'Panduan Penggunaan',
    'page_title' => 'Panduan',
    'subtitle' => 'Pelajari alur PAIRE: dari membuat project dan mengunggah knowledge, mewawancarai persona agent, sampai menghasilkan user story.',

    // Overview
    'overview_title' => 'Apa itu PAIRE?',
    'overview_desc' => 'PAIRE (Persona Agent for Inclusive Requirements Engineering) adalah platform yang membantu Anda menggali kebutuhan sistem melalui simulasi wawancara dengan AI. Persona agent mensimulasikan stakeholder nyata dengan latar belakang, profesi, dan kepribadian unik. Jawabannya dapat didasarkan pada dokumen knowledge milik project Anda (RAG) dan dimoderasi untuk menjaga kualitas.',

    // Alur ringkas
    'flow_title' => 'Alur Singkat',
    'flow_1' => 'Project',
    'flow_2' => 'Knowledge',
    'flow_3' => 'Chat Session',
    'flow_4' => 'Transkrip',
    'flow_5' => 'User Story',
    'flow_6' => 'Unduh PDF',

    // Steps
    'steps_title' => 'Cara Memulai',
    'steps_desc' => 'Ikuti enam langkah berikut, dari menyiapkan project sampai mengunduh hasilnya.',
    'step1_title' => '1. Buat Project',
    'step1_desc' => 'Buka menu "Project" lalu pilih "Buat Project". Isi nama, domain (misalnya pertanian, kesehatan, atau pendidikan), tujuan, dan bahasa knowledge. Project mengelompokkan semua session wawancara untuk satu sistem yang sedang Anda gali kebutuhannya. Project bersifat opsional: Anda juga bisa memulai chat tanpa project.',
    'step2_title' => '2. Unggah Knowledge (Opsional)',
    'step2_desc' => 'Di halaman project, unggah dokumen pendukung (PDF, DOCX, TXT, atau MD, maksimal 10 MB per berkas). Dokumen diproses di latar belakang dengan status "memproses", "siap", atau "gagal". Persona pada topologi T2 dan T3 menjawab berdasarkan dokumen ini. Anda bisa mencentang opsi untuk membagikan berkas ke knowledge global.',
    'step3_title' => '3. Mulai Chat Session',
    'step3_desc' => 'Buka menu "Chat Session" lalu kirim pesan pertama. Pada popup, pilih project (atau tanpa project), persona agent, topologi, dan bahasa percakapan. Jika project punya domain, daftar persona otomatis disaring sesuai domain itu. Arahkan kursor ke nama persona atau ke pilihan topologi untuk melihat penjelasannya.',
    'step4_title' => '4. Lakukan Wawancara',
    'step4_desc' => 'Ajukan pertanyaan untuk menggali kebutuhan, masalah, dan harapan pengguna. Persona selalu menjawab dalam bahasa percakapan yang Anda pilih, apa pun bahasa pertanyaan Anda. Bahasa ini tidak bisa diubah setelah session dibuat.',
    'step5_title' => '5. Generate User Story',
    'step5_desc' => 'Setelah wawancara, ekspor transkrip sebagai PDF dari halaman chat. Buka menu "User Story", unggah PDF tersebut, dan sistem mengekstrak user story lengkap dengan acceptance criteria. Prosesnya bisa memakan waktu beberapa menit; user story mengikuti bahasa session.',
    'step6_title' => '6. Unduh Hasil',
    'step6_desc' => 'Lihat detail user story, lalu unduh sebagai PDF. Transkrip dan PDF lainnya tersedia dalam bahasa yang sama dengan session, dan nama project tercantum di bagian metadata.',

    // Project & knowledge
    'knowledge_title' => 'Project dan Knowledge',
    'knowledge_desc' => 'Knowledge menentukan dari mana persona mengambil fakta pada topologi T2 dan T3.',
    'knowledge_1_title' => 'Knowledge project',
    'knowledge_1_desc' => 'Dokumen yang Anda unggah di project. Begitu project punya knowledge sendiri, pencarian fokus ke dokumen itu saja. Jika jawabannya tidak ada di sana, persona T3 menolak menjawab, bukan mengarang.',
    'knowledge_2_title' => 'Knowledge global',
    'knowledge_2_desc' => 'Kumpulan dokumen bersama, disaring sesuai domain project. Dipakai ketika project belum punya knowledge sendiri, atau ketika chat dimulai tanpa project.',
    'knowledge_3_title' => 'Satu bahasa per project',
    'knowledge_3_desc' => 'Knowledge sebuah project sebaiknya satu bahasa. Ajukan pertanyaan yang sesuai dengan bahasa dokumen agar bukti ditemukan; bila bahasanya berbeda, persona bisa menolak karena tidak menemukan bukti.',
    'knowledge_4_title' => 'Menghapus project',
    'knowledge_4_desc' => 'Berkas privat milik project ikut terhapus. Berkas yang dibagikan ke knowledge global tetap tersimpan di global.',

    // Topology
    'topology_title' => 'Memahami Topologi',
    'topology_desc' => 'Topologi adalah cara persona agent menyusun jawabannya. Pilih saat membuat session baru:',
    'topology_t1_title' => 'T1 — Single Persona Agent',
    'topology_t1_desc' => 'Persona menjawab hanya dari profil dan karakternya, tanpa membaca dokumen knowledge. Cepat dan luwes, cocok untuk wawancara eksploratif dan pertanyaan umum.',
    'topology_t2_title' => 'T2 — RAG-Grounded Persona Agent',
    'topology_t2_desc' => 'Jawaban didasarkan pada bagian dokumen knowledge yang relevan, dan sumbernya ditampilkan sebagai evidence. Cocok untuk pertanyaan faktual.',
    'topology_t3_title' => 'T3 — RAG-Moderated Persona Agent',
    'topology_t3_desc' => 'Seperti T2, ditambah moderator AI yang memeriksa jawaban terhadap evidence. Paling ketat dan cocok untuk wawancara formal; bila knowledge tidak memuat jawabannya, persona menolak.',

    // Language
    'language_title' => 'Bahasa',
    'language_desc' => 'Bahasa percakapan dipilih saat session dibuat dan menentukan bahasa jawaban persona. Deskripsi persona, user story, dan PDF (transkrip, user story, log metrik) otomatis mengikuti bahasa itu. Isi percakapan di PDF tidak diterjemahkan karena merupakan rekaman asli.',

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
    'faq_1_a' => 'Tidak ada batasan waktu. Namun, untuk hasil terbaik, fokuskan pada 5–10 pertanyaan inti per sesi.',
    'faq_2_q' => 'Apakah percakapan saya disimpan?',
    'faq_2_a' => 'Ya. Semua percakapan disimpan di akun Anda dan bisa diakses kembali kapan saja melalui menu "Chat Session", dikelompokkan per project.',
    'faq_3_q' => 'Bisakah saya mengubah persona, topologi, atau bahasa di tengah sesi?',
    'faq_3_a' => 'Tidak. Ketiganya dipilih saat sesi dibuat. Jika ingin pengaturan berbeda, buat sesi baru.',
    'faq_4_q' => 'Mengapa persona menolak menjawab?',
    'faq_4_a' => 'Pada T3, persona menolak bila knowledge project tidak memuat jawabannya. Periksa apakah dokumen sudah berstatus "siap", dan ajukan pertanyaan dalam bahasa yang sama dengan dokumen. Untuk jawaban yang lebih bebas, gunakan T1.',
    'faq_5_q' => 'Dokumen knowledge saya berstatus "gagal". Apa yang harus dilakukan?',
    'faq_5_a' => 'Pastikan berkas berformat PDF, DOCX, TXT, atau MD, berukuran maksimal 10 MB, dan berisi teks yang bisa dibaca (bukan hasil pindai berupa gambar). Hapus berkas itu lalu unggah kembali.',
    'faq_6_q' => 'Apakah user story bisa diedit manual?',
    'faq_6_a' => 'Saat ini belum. User story dihasilkan otomatis dari transkrip. Anda bisa mengekstrak ulang jika ingin hasil berbeda.',

    // CTA
    'cta_title' => 'Siap Memulai?',
    'cta_desc' => 'Buat project untuk topik Anda, atau langsung mulai wawancara pertama.',
    'cta_project' => 'Buat Project',
    'cta_button' => 'Mulai Wawancara',
    'cta_back' => 'Kembali ke Dashboard',
];