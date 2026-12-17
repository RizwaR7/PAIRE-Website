<?php

return [

    'labels' => [
        'agriculture' => 'Agriculture',
        'health'      => 'Health',
        'education'   => 'Education',
        'finance'     => 'Finance',
        'business'    => 'Business / E-commerce',
        'government'  => 'Government',
        'logistics'   => 'Logistics',
        'other'       => 'Other (general)',
    ],

    'languages' => [
        'id' => 'Bahasa Indonesia',
        'en' => 'English',
    ],

    // Project form
    'create_page_title' => 'Create New Project',
    'edit_page_title'   => 'Edit Project',
    'field_name'        => 'Project title',
    'field_domain'      => 'Domain',
    'field_domain_hint' => 'The domain decides which personas you can pick and which global knowledge is used.',
    'choose_domain'     => 'Choose a domain…',
    'field_description' => 'Description',
    'field_goal'        => 'Project goal',
    'field_goal_hint'   => 'What do you want to achieve? (optional)',
    'field_language'    => 'Knowledge language',
    'field_language_hint' => 'The language of the documents you upload for this project.',
    'create_submit'     => 'Create Project',
    'save_submit'       => 'Save Changes',
    'cancel'            => 'Cancel',
    'after_create_hint' => 'After the project is created, you can upload knowledge documents specific to it.',

    // Knowledge panel
    'k_title'         => 'Project Knowledge',
    'k_intro'         => 'Upload documents for this project. If the project has its own ready documents, personas (T2/T3) use only those. If it has none, the project uses the global knowledge that matches its domain.',
    'k_mode_project'  => 'Active source: this project\'s documents',
    'k_mode_global'   => 'Active source: global knowledge (domain :domain)',
    'k_file'          => 'File (PDF, DOCX, TXT, MD · max :mb MB)',
    'k_title_field'   => 'Document title (optional)',
    'k_share'         => 'Share with other projects',
    'k_share_hint'    => 'When on, this document joins the global knowledge and may be used by other projects with the same domain. When off, it is only for this project.',
    'k_upload'        => 'Upload',
    'k_uploading'     => 'Uploading…',
    'k_empty'         => 'This project has no documents yet.',
    'k_col_title'     => 'Document',
    'k_col_status'    => 'Status',
    'k_col_visibility'=> 'Access',
    'k_shared'        => 'Shared',
    'k_private'       => 'Private',
    'k_status_processing' => 'Processing…',
    'k_status_ready'  => 'Ready',
    'k_status_failed' => 'Failed',
    'k_delete'        => 'Delete',
    'k_delete_confirm'=> 'Delete document ":title"? Personas will no longer use it.',
    'k_deleted'       => 'Document deleted.',
    'k_uploaded'      => 'Document received and is being processed.',
    'k_upload_failed' => 'Failed to upload the document.',
    'k_delete_failed' => 'Failed to delete the document.',
    'k_choose_file'   => 'Please choose a file first.',
    'k_too_large'     => 'The file is larger than :mb MB.',
    'k_bad_type'      => 'The file must be PDF, DOCX, TXT, or MD.',
    'k_ai_down'       => 'The AI server cannot be reached. Please try again later.',

    // Deleting a project
    'delete_note_both'    => 'This project\'s private documents (:private files) will be deleted too. Shared documents (:shared files) stay in the global knowledge.',
    'delete_note_private' => 'This project\'s private documents (:private files) will be deleted too.',
    'delete_note_shared'  => 'Shared documents (:shared files) stay in the global knowledge.',

    // Persona
    'persona_field_domain'    => 'Domain',
    'persona_domain_select'   => 'Select a domain…',
    'persona_domain_none'     => 'No domain yet',
    'persona_domain_hint'     => 'The persona only appears in chats of projects with the same domain (a project with the "Other" domain shows all personas).',
    'persona_domain_required' => 'Please choose a persona domain.',
    'persona_domain_changed'  => 'Persona domain updated.',
    'persona_domain_failed'   => 'Failed to update the persona domain.',
    'persona_filtered_hint'   => 'Only personas for the domain',
    'persona_domain_mismatch' => 'This persona does not match the selected project domain.',

    // Admin knowledge
    'adm_col_domain'   => 'Domain / Language',
    'adm_col_scope'    => 'Scope',
    'adm_col_status'   => 'Status',
    'adm_scope_global' => 'Global',
    'adm_scope_shared' => 'Shared',
    'adm_scope_private'=> 'Private',
    'adm_owner_admin'  => 'Admin',
    'adm_field_domain' => 'Document domain',
    'adm_domain_none'  => 'General (all domains)',
    'adm_domain_hint'  => 'Global documents are used by projects without their own documents when the domain matches or is General.',
    'adm_field_language' => 'Document language',

    // Badge
    'open_detail' => 'Details & Knowledge',
    'docs_count' => ':n documents',

];