<?php

/** Help texts in the "Session Setup" popup: topology explanations & persona details on hover. */
return [
    'topology' => [
        'intro' => 'A topology is the way the persona agent builds its answers. There are three options, from relying only on the persona profile to having a moderator check every answer against knowledge documents.',
        'best_label' => 'Best for:',
        'hint' => 'Hover an option to see what it does.',
        'items' => [
            't1' => [
                'name' => 'Single Persona Agent',
                'desc' => 'The persona answers only from its own profile and character (background, way of speaking, needs). It does not read knowledge documents, so answers are quick and flexible but not grounded in sources.',
                'best' => 'Exploratory interviews, opening the conversation, and general questions.',
            ],
            't2' => [
                'name' => 'RAG-Grounded Persona Agent',
                'desc' => 'Before answering, the system retrieves the relevant parts of the knowledge documents (the project knowledge, or global knowledge if the project has none), and the persona answers based on that evidence. Sources are shown as evidence.',
                'best' => 'Factual questions that need a document basis.',
            ],
            't3' => [
                'name' => 'RAG-Moderated Persona Agent',
                'desc' => 'Like T2, plus an AI moderator that checks the answer against the evidence. Answers that drift are revised, and if the knowledge does not contain the answer, the persona declines to answer.',
                'best' => 'Formal interviews with the most controlled answers.',
            ],
        ],
    ],

    'persona' => [
        'description' => 'Description',
        'identity' => 'Identity',
        'loading' => 'Loading persona details…',
        'no_description' => 'No description yet.',
        'no_identity' => 'No identity data yet.',
        'translating' => 'The translation is being prepared; the original language is shown for now.',
        'keys' => [
            'age' => 'Age',
            'gender' => 'Gender',
            'occupation' => 'Occupation',
            'location' => 'Location',
            'education' => 'Education',
            'experience' => 'Experience',
            'years_of_experience' => 'Years of experience',
            'marital_status' => 'Marital status',
            'role' => 'Role',
            'ethnicity' => 'Ethnicity',
            'language' => 'Language',
            'income' => 'Income',
        ],
    ],
];