<?php

return [

    'labels' => [
        'agriculture' => 'Pertanian',
        'health'      => 'Kesehatan',
        'education'   => 'Pendidikan',
        'finance'     => 'Keuangan',
        'business'    => 'Bisnis / E-commerce',
        'government'  => 'Pemerintahan',
        'logistics'   => 'Logistik',
        'other'       => 'Lainnya (umum)',
    ],

    'languages' => [
        'id' => 'Bahasa Indonesia',
        'en' => 'English',
    ],

    // Form project
    'create_page_title' => 'Buat Project Baru',
    'edit_page_title'   => 'Ubah Project',
    'field_name'        => 'Judul project',
    'field_domain'      => 'Domain',
    'field_domain_hint' => 'Domain menentukan persona yang bisa dipilih dan knowledge global yang dipakai.',
    'choose_domain'     => 'Pilih domain…',
    'field_description' => 'Deskripsi',
    'field_goal'        => 'Tujuan project',
    'field_goal_hint'   => 'Apa yang ingin dicapai? (opsional)',
    'field_language'    => 'Bahasa knowledge',
    'field_language_hint' => 'Bahasa dokumen yang Anda unggah untuk project ini.',
    'create_submit'     => 'Buat Project',
    'save_submit'       => 'Simpan Perubahan',
    'cancel'            => 'Batal',
    'after_create_hint' => 'Setelah project dibuat, Anda bisa mengunggah dokumen knowledge khusus project ini.',

    // Panel knowledge
    'k_title'         => 'Knowledge Project',
    'k_intro'         => 'Unggah dokumen untuk project ini. Jika project memiliki dokumen sendiri yang siap, hanya dokumen itu yang dipakai persona (T2/T3). Jika belum ada, project memakai knowledge global yang sesuai domainnya.',
    'k_mode_project'  => 'Sumber aktif: dokumen project ini',
    'k_mode_global'   => 'Sumber aktif: knowledge global (domain :domain)',
    'k_file'          => 'Berkas (PDF, DOCX, TXT, MD · maks. :mb MB)',
    'k_title_field'   => 'Judul dokumen (opsional)',
    'k_share'         => 'Bagikan ke project lain',
    'k_share_hint'    => 'Jika aktif, dokumen ini masuk ke knowledge global dan boleh dipakai project lain yang domainnya sama. Jika dimatikan, dokumen hanya untuk project ini.',
    'k_upload'        => 'Unggah',
    'k_uploading'     => 'Mengunggah…',
    'k_empty'         => 'Belum ada dokumen untuk project ini.',
    'k_col_title'     => 'Dokumen',
    'k_col_status'    => 'Status',
    'k_col_visibility'=> 'Akses',
    'k_shared'        => 'Dibagikan',
    'k_private'       => 'Privat',
    'k_status_processing' => 'Diproses…',
    'k_status_ready'  => 'Siap',
    'k_status_failed' => 'Gagal',
    'k_delete'        => 'Hapus',
    'k_delete_confirm'=> 'Hapus dokumen ":title"? Dokumen tidak akan dipakai lagi oleh persona.',
    'k_deleted'       => 'Dokumen dihapus.',
    'k_uploaded'      => 'Dokumen diterima dan sedang diproses.',
    'k_upload_failed' => 'Gagal mengunggah dokumen.',
    'k_delete_failed' => 'Gagal menghapus dokumen.',
    'k_choose_file'   => 'Pilih berkas terlebih dahulu.',
    'k_too_large'     => 'Ukuran berkas melebihi :mb MB.',
    'k_bad_type'      => 'Jenis berkas harus PDF, DOCX, TXT, atau MD.',
    'k_ai_down'       => 'Server AI tidak dapat dihubungi. Coba lagi nanti.',

    // Hapus project
    'delete_note_both'    => 'Dokumen privat project ini (:private berkas) ikut terhapus. Dokumen yang dibagikan (:shared berkas) tetap ada di knowledge global.',
    'delete_note_private' => 'Dokumen privat project ini (:private berkas) ikut terhapus.',
    'delete_note_shared'  => 'Dokumen yang dibagikan (:shared berkas) tetap ada di knowledge global.',

    // Persona
    'persona_field_domain'    => 'Domain',
    'persona_domain_select'   => 'Pilih domain…',
    'persona_domain_none'     => 'Belum ada domain',
    'persona_domain_hint'     => 'Persona hanya muncul di chat pada project dengan domain yang sama (project berdomain "Lainnya" menampilkan semua persona).',
    'persona_domain_required' => 'Domain persona wajib dipilih.',
    'persona_domain_changed'  => 'Domain persona diperbarui.',
    'persona_domain_failed'   => 'Gagal memperbarui domain persona.',
    'persona_filtered_hint'   => 'Hanya persona untuk domain',
    'persona_domain_mismatch' => 'Persona ini tidak cocok dengan domain project yang dipilih.',

    // Admin knowledge
    'adm_col_domain'   => 'Domain / Bahasa',
    'adm_col_scope'    => 'Cakupan',
    'adm_col_status'   => 'Status',
    'adm_scope_global' => 'Global',
    'adm_scope_shared' => 'Dibagikan',
    'adm_scope_private'=> 'Privat',
    'adm_owner_admin'  => 'Admin',
    'adm_field_domain' => 'Domain dokumen',
    'adm_domain_none'  => 'Umum (semua domain)',
    'adm_domain_hint'  => 'Dokumen global dipakai project yang belum punya dokumen sendiri, bila domainnya sama atau Umum.',
    'adm_field_language' => 'Bahasa dokumen',

    // Badge
    'open_detail' => 'Detail & Knowledge',
    'docs_count' => ':n dokumen',

];