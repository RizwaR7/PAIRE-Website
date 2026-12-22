<?php

return [
    'title' => 'Panduan Penggunaan',
    'page_title' => 'Panduan',
    'subtitle' => 'Pelajari alur PAIRE: dari membuat project dan mengunggah knowledge, memilih atau membuat persona, mewawancarai persona agent, sampai menghasilkan user story.',

    // Overview
    'overview_title' => 'Apa itu PAIRE?',
    'overview_desc' => 'PAIRE (Persona Agent for Inclusive Requirements Engineering) adalah platform yang membantu Anda menggali kebutuhan sistem melalui simulasi wawancara dengan AI. Persona agent mensimulasikan stakeholder nyata dengan latar belakang, profesi, dan kepribadian unik. Anda dapat memakai persona yang tersedia atau membuat persona sendiri dari kriteria demografi dan knowledge project. Jawabannya dapat didasarkan pada dokumen knowledge milik project Anda (RAG) dan dimoderasi untuk menjaga kualitas.',

    // Alur ringkas
    'flow_title' => 'Alur Singkat',
    'flow_1' => 'Project',
    'flow_2' => 'Knowledge',
    'flow_3' => 'Persona',
    'flow_4' => 'Chat Session',
    'flow_5' => 'Transkrip',
    'flow_6' => 'User Story',
    'flow_7' => 'Unduh PDF',

    // Steps
    'steps_title' => 'Cara Memulai',
    'steps_desc' => 'Ikuti tujuh langkah berikut, dari menyiapkan project sampai mengunduh hasilnya.',
    'step1_title' => '1. Buat Project',
    'step1_desc' => 'Buka menu "Project" lalu pilih "Buat Project". Isi nama, domain (misalnya pertanian, kesehatan, atau pendidikan), tujuan, dan bahasa knowledge. Project mengelompokkan semua session wawancara untuk satu sistem yang sedang Anda gali kebutuhannya. Project bersifat opsional untuk memakai persona yang tersedia, tetapi diperlukan bila Anda ingin membuat persona sendiri.',
    'step2_title' => '2. Unggah Knowledge',
    'step2_desc' => 'Di halaman project, unggah dokumen pendukung (PDF, DOCX, TXT, atau MD). Anda bisa memilih banyak berkas sekaligus atau menariknya langsung ke area unggah; judul diambil otomatis dari nama berkas bila lebih dari satu. Batas ukuran dan jumlah berkas tertera di area unggah. Dokumen diproses di latar belakang dengan status "memproses", "siap", atau "gagal". Persona pada topologi T2 dan T3 menjawab berdasarkan dokumen ini, dan dokumen ini juga menjadi dasar pembuatan persona sendiri. Anda bisa mencentang opsi untuk membagikan berkas ke knowledge global.',
    'step3_title' => '3. Pilih atau Buat Persona',
    'step3_desc' => 'Buka menu "Chat Session" lalu kirim pesan pertama. Pada popup, pilih project, lalu pilih "Pilih persona yang ada" atau "Buat persona baru". Untuk persona baru, isi demografi serta gaya komunikasi dan kepribadian; persona dibentuk dari knowledge project yang berstatus "siap" dan memakan waktu sekitar 1-2 menit. Jika project punya domain, daftar persona otomatis disaring sesuai domain itu.',
    'step4_title' => '4. Atur Topologi dan Bahasa',
    'step4_desc' => 'Masih di popup yang sama, pilih topologi (T1, T2, atau T3) dan bahasa percakapan, lalu mulai chat. Arahkan kursor ke nama persona atau ke pilihan topologi untuk melihat penjelasannya. Persona, topologi, dan bahasa tidak bisa diubah setelah session dibuat.',
    'step5_title' => '5. Lakukan Wawancara',
    'step5_desc' => 'Ajukan pertanyaan untuk menggali kebutuhan, masalah, dan harapan pengguna. Persona selalu menjawab dalam bahasa percakapan yang Anda pilih, apa pun bahasa pertanyaan Anda. Untuk hal yang tidak didukung profil atau knowledge-nya, persona akan mengatakan belum bisa memastikan, bukan mengarang.',
    'step6_title' => '6. Generate User Story',
    'step6_desc' => 'Setelah wawancara, ekspor transkrip sebagai PDF dari halaman chat. Buka menu "User Story", unggah PDF tersebut, dan sistem menyusun user story berisi kebutuhan, manfaat, kekhawatiran (concern), dan acceptance criteria. Setiap story disertai kutipan bukti dari jawaban persona yang diverifikasi sistem. Prosesnya sekitar satu sampai dua menit; user story mengikuti bahasa session.',
    'step7_title' => '7. Unduh Hasil',
    'step7_desc' => 'Lihat detail user story, lalu unduh sebagai PDF. PDF user story memuat bagian "Bukti dari transkrip" untuk setiap story. Transkrip dan PDF lainnya tersedia dalam bahasa yang sama dengan session, dan nama project tercantum di bagian metadata.',

    // Persona buatan sendiri
    'persona_title' => 'Persona Buatan Sendiri',
    'persona_desc' => 'Selain persona yang tersedia, Anda dapat membuat persona yang cocok dengan target pengguna sistem Anda. Persona dibentuk dari kriteria yang Anda pilih dan bukti dari knowledge project.',
    'persona_1_title' => 'Demografi',
    'persona_1_desc' => 'Jenis kelamin, rentang usia, tempat tinggal (perkotaan, pinggiran kota, atau perdesaan), pendidikan, pekerjaan, susunan rumah tangga, dan bahasa sehari-hari. Semua kolom wajib diisi.',
    'persona_2_title' => 'Gaya komunikasi dan kepribadian',
    'persona_2_desc' => 'Atur nada bicara, tingkat formalitas, dan panjang jawaban, lalu pilih beberapa sifat kepribadian. Gaya ini dipertahankan sepanjang wawancara.',
    'persona_3_title' => 'Dibentuk dari knowledge',
    'persona_3_desc' => 'Latar belakang, tujuan, dan kendala persona disusun dari dokumen knowledge project. Project harus punya minimal satu dokumen berstatus "siap"; nama persona dibuat otomatis.',
    'persona_4_title' => 'Privat',
    'persona_4_desc' => 'Persona buatan Anda hanya bisa dipakai oleh Anda dan admin. Pratinjau di formulir hanya meringkas kriteria yang Anda pilih.',

    // Project & knowledge
    'knowledge_title' => 'Project dan Knowledge',
    'knowledge_desc' => 'Knowledge menentukan dari mana persona mengambil fakta pada topologi T2 dan T3, dan menjadi bahan pembuatan persona sendiri.',
    'knowledge_1_title' => 'Knowledge project',
    'knowledge_1_desc' => 'Dokumen yang Anda unggah di project. Begitu project punya knowledge sendiri, pencarian fokus ke dokumen itu saja. Jika jawabannya tidak ada di sana, persona T3 mengatakan belum bisa memastikan, bukan mengarang.',
    'knowledge_2_title' => 'Knowledge global',
    'knowledge_2_desc' => 'Kumpulan dokumen bersama, disaring sesuai domain project. Dipakai ketika project belum punya knowledge sendiri, atau ketika chat dimulai tanpa project.',
    'knowledge_3_title' => 'Unggah banyak berkas',
    'knowledge_3_desc' => 'Pilih beberapa berkas sekaligus atau tarik ke area unggah. Tiap berkas diproses sendiri-sendiri, jadi berkas yang gagal bisa dicoba lagi tanpa mengulang yang lain.',
    'knowledge_4_title' => 'Satu bahasa per project',
    'knowledge_4_desc' => 'Knowledge sebuah project sebaiknya satu bahasa. Ajukan pertanyaan yang sesuai dengan bahasa dokumen agar bukti ditemukan; bila bahasanya berbeda, persona bisa belum menemukan bukti.',
    'knowledge_5_title' => 'Mutu dokumen memengaruhi persona',
    'knowledge_5_desc' => 'Persona buatan sendiri dibentuk dari knowledge project. Bukti yang terlalu sedikit, misalnya hanya satu dokumen, bisa menghasilkan persona yang kurang kaya.',
    'knowledge_6_title' => 'Menghapus project',
    'knowledge_6_desc' => 'Berkas privat milik project ikut terhapus. Berkas yang dibagikan ke knowledge global tetap tersimpan di global.',

    // Topology
    'topology_title' => 'Memahami Topologi',
    'topology_desc' => 'Topologi adalah cara persona agent menyusun jawabannya. Pilih saat membuat session baru:',
    'topology_t1_title' => 'T1 — Single Persona Agent',
    'topology_t1_desc' => 'Persona menjawab hanya dari profil dan karakternya, tanpa membaca dokumen knowledge. Cepat dan luwes, cocok untuk wawancara eksploratif dan pertanyaan umum.',
    'topology_t2_title' => 'T2 — RAG-Grounded Persona Agent',
    'topology_t2_desc' => 'Jawaban didasarkan pada bagian dokumen knowledge yang relevan, dan sumbernya ditampilkan sebagai evidence. Fakta dasar profil persona, misalnya usianya, tetap dijawab dari profilnya. Cocok untuk pertanyaan faktual.',
    'topology_t3_title' => 'T3 — RAG-Moderated Persona Agent',
    'topology_t3_desc' => 'Seperti T2, ditambah moderator AI yang memeriksa jawaban terhadap evidence: jawaban diterima, direvisi, atau dinyatakan belum didukung bukti. Paling ketat dan cocok untuk wawancara formal; bila bukti belum cukup, persona mengatakan belum bisa memastikan.',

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
    'tips_6' => 'Bila persona berkata belum bisa memastikan, itu disengaja: persona tidak mengarang di luar profil dan knowledge-nya. Catat sebagai hal yang perlu ditanyakan ke narasumber nyata.',

    // FAQ
    'faq_title' => 'Pertanyaan Umum',
    'faq_1_q' => 'Berapa lama satu sesi wawancara?',
    'faq_1_a' => 'Tidak ada batasan waktu. Namun, untuk hasil terbaik, fokuskan pada 5–10 pertanyaan inti per sesi.',
    'faq_2_q' => 'Apakah percakapan saya disimpan?',
    'faq_2_a' => 'Ya. Semua percakapan disimpan di akun Anda dan bisa diakses kembali kapan saja melalui menu "Chat Session", dikelompokkan per project.',
    'faq_3_q' => 'Bisakah saya mengubah persona, topologi, atau bahasa di tengah sesi?',
    'faq_3_a' => 'Tidak. Ketiganya dipilih saat sesi dibuat. Jika ingin pengaturan berbeda, buat sesi baru.',
    'faq_4_q' => 'Mengapa persona berkata "belum bisa memastikan"?',
    'faq_4_a' => 'Pada T2 dan T3, persona hanya menjawab hal yang didukung profil dan knowledge project. Bila bukti belum cukup, persona mengatakan belum bisa memastikan. Periksa apakah dokumen sudah berstatus "siap", dan ajukan pertanyaan dalam bahasa yang sama dengan dokumen. Untuk jawaban yang lebih bebas, gunakan T1.',
    'faq_5_q' => 'Dokumen knowledge saya berstatus "gagal". Apa yang harus dilakukan?',
    'faq_5_a' => 'Pastikan berkas berformat PDF, DOCX, TXT, atau MD, berukuran maksimal 10 MB, dan berisi teks yang bisa dibaca (bukan hasil pindai berupa gambar). Hapus berkas itu lalu unggah kembali.',
    'faq_6_q' => 'Apakah user story bisa diedit manual?',
    'faq_6_a' => 'Saat ini belum. User story dihasilkan otomatis dari transkrip. Anda bisa mengekstrak ulang jika ingin hasil berbeda.',
    'faq_7_q' => 'Apakah persona buatan saya bisa dilihat pengguna lain?',
    'faq_7_a' => 'Tidak. Persona buatan Anda hanya bisa dipakai oleh Anda dan admin.',
    'faq_8_q' => 'Mengapa saya belum bisa membuat persona baru?',
    'faq_8_a' => 'Pembuatan persona membutuhkan project yang punya minimal satu dokumen knowledge berstatus "siap". Pilih project yang sudah punya knowledge, atau unggah dokumen dan tunggu hingga statusnya siap. Semua kolom demografi dan gaya juga wajib diisi.',

    // CTA
    'cta_title' => 'Siap Memulai?',
    'cta_desc' => 'Buat project untuk topik Anda, atau langsung mulai wawancara pertama.',
    'cta_project' => 'Buat Project',
    'cta_button' => 'Mulai Wawancara',
    'cta_back' => 'Kembali ke Dashboard',
];