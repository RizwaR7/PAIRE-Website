<?php

return [
    'title' => 'User Story Generator',
    'page_title' => 'User Story Generator',
    'subtitle' => 'Ekstrak kebutuhan dari transkrip wawancara menjadi user story yang terukur.',

    // Upload section
    'upload_title' => 'Upload Transkrip Percakapan Baru',
    'upload_label' => 'Pilih File PDF Transkrip',
    'upload_button' => 'Ekstrak User Story',
    'upload_button_loading' => 'Mengekstrak...',
    'upload_hint' => 'Upload file transkrip PDF yang sudah Anda ekspor dari halaman chat. Sistem akan otomatis mendeteksi Session ID dari PDF.',

    // Filter & pencarian
    'search_label' => 'Cari',
    'search_placeholder' => 'Cari judul sesi...',
    'filter_project' => 'Project',
    'filter_all' => 'Semua project',
    'filter_none' => 'Tanpa project',
    'project_prefix' => 'Project:',
    'reset' => 'Reset',

    // Table
    'table_no' => 'No',
    'table_file' => 'File Ekstrak Transkrip Percakapan',
    'table_count' => 'Jumlah User Story',
    'table_action' => 'Aksi',
    'loading' => 'Memuat data...',
    'empty' => 'Belum ada transkrip yang diekstrak.',
    'extracted_at' => 'Diekstrak pada:',
    'us_count_suffix' => 'US',

    // Pagination
    'page_info' => 'Menampilkan halaman :current dari :last',
    'prev' => 'Sebelumnya',
    'next' => 'Selanjutnya',

    // Actions
    'detail' => 'Lihat Detail',
    'export_pdf' => 'Export PDF',
    'delete' => 'Hapus',

    // Modal detail
    'modal_loading' => 'Memuat user story...',
    'modal_sebagai' => 'Sebagai',
    'modal_saya_ingin' => 'saya ingin',
    'modal_agar' => 'agar',
    'modal_concern' => 'Concern:',
    'modal_ac' => 'Kriteria Penerimaan:',
    'modal_source' => 'Sumber Q&A Asal:',
    'modal_evidence' => 'Evidence Digunakan:',
    'modal_given' => 'Given',
    'modal_when' => 'When',
    'modal_then' => 'Then',

    // Alerts / error
    'error_server' => 'Server Error',
    'error_check_log' => 'Cek log Laravel atau pastikan FastAPI berjalan di port 5000.',
    'error_extract' => 'Gagal mengekstrak',
    'delete_confirm' => 'Yakin ingin menghapus semua user story dari transkrip ini?',
    'delete_failed' => 'Gagal menghapus data.',
];