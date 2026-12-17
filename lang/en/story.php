<?php

return [
    'title' => 'User Story Generator',
    'page_title' => 'User Story Generator',
    'subtitle' => 'Extract requirements from interview transcripts into measurable user stories.',

    'upload_title' => 'Upload New Conversation Transcript',
    'upload_label' => 'Select Transcript PDF File',
    'upload_button' => 'Extract User Story',
    'upload_button_loading' => 'Extracting...',
    'upload_hint' => 'Upload the PDF transcript you exported from the chat page. The system will automatically detect the Session ID from the PDF.',

    'search_label' => 'Search',
    'search_placeholder' => 'Search session title...',
    'filter_project' => 'Project',
    'filter_all' => 'All projects',
    'filter_none' => 'No project',
    'project_prefix' => 'Project:',
    'reset' => 'Reset',

    'table_no' => 'No',
    'table_file' => 'Extracted Conversation Transcript',
    'table_count' => 'User Story Count',
    'table_action' => 'Action',
    'loading' => 'Loading data...',
    'empty' => 'No transcript extracted yet.',
    'extracted_at' => 'Extracted at:',
    'us_count_suffix' => 'US',

    'page_info' => 'Showing page :current of :last',
    'prev' => 'Previous',
    'next' => 'Next',

    'detail' => 'View Detail',
    'export_pdf' => 'Export PDF',
    'delete' => 'Delete',

    'modal_loading' => 'Loading user stories...',
    'modal_sebagai' => 'As',
    'modal_saya_ingin' => 'I want',
    'modal_agar' => 'so that',
    'modal_concern' => 'Concerns:',
    'modal_ac' => 'Acceptance Criteria:',
    'modal_source' => 'Source Q&A:',
    'modal_evidence' => 'Evidence Used:',
    'modal_given' => 'Given',
    'modal_when' => 'When',
    'modal_then' => 'Then',

    'error_server' => 'Server Error',
    'error_check_log' => 'Check the Laravel log or make sure FastAPI is running on port 5000.',
    'error_extract' => 'Failed to extract',
    'delete_confirm' => 'Are you sure you want to delete all user stories from this transcript?',
    'delete_failed' => 'Failed to delete data.',
];