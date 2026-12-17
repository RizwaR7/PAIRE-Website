<?php

/**
 * Daftar domain PAIRE. Dipakai oleh project, persona, dan dokumen knowledge.
 * Kunci = slug yang disimpan di database. Label tampil ada di lang/{id,en}/domains.php
 * (kunci "labels"). Slug "other" berarti domain tidak ditentukan.
 */
return [

    'list' => [
        'agriculture',
        'health',
        'education',
        'finance',
        'business',
        'government',
        'logistics',
        'other',
    ],

    // Slug untuk "tidak ditentukan". Project dengan domain ini cocok dengan semua persona.
    'unspecified' => 'other',

    // Bahasa dokumen knowledge yang didukung.
    'languages' => ['id', 'en'],

    // Batas unggahan user biasa (admin memakai batas FastAPI/KNOWLEDGE_CONFIG).
    'user_upload_max_kb' => 10240,
    'upload_extensions'  => ['pdf', 'docx', 'txt', 'md'],

];