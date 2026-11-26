<?php

return [
    'title' => 'User Guide',
    'page_title' => 'Guide',
    'subtitle' => 'Learn how to use PAIRE to elicit system requirements through interviews with persona agents.',

    'overview_title' => 'What is PAIRE?',
    'overview_desc' => 'PAIRE (Persona Agent for Inclusive Requirements Engineering) is a platform that helps you elicit system requirements through simulated interviews with AI. Persona agents simulate real stakeholders with unique backgrounds, professions, and personalities. All answers are grounded on real data (RAG) and moderated to ensure quality.',

    'steps_title' => 'Getting Started',
    'steps_desc' => 'Follow these four simple steps to start an interview and generate user stories.',
    'step1_title' => '1. Choose a Persona Agent',
    'step1_desc' => 'Open the "Persona Agent" menu in the sidebar. Explore the available personas, read their characteristics, and choose the one that best matches the target users of the system you want to build.',
    'step2_title' => '2. Conduct the Interview',
    'step2_desc' => 'Open the "Chat Session" menu, then send your first message. You will be asked to fill in a session name, select a persona, and choose a topology (T1/T2/T3). Once saved, the interview begins. Ask questions to explore user needs, problems, and expectations.',
    'step3_title' => '3. Generate User Story',
    'step3_desc' => 'After the interview, export the conversation transcript as PDF from the chat page. Then open the "User Story Generator" menu, upload the PDF, and the system will automatically extract structured user stories complete with acceptance criteria.',
    'step4_title' => '4. Download the Result',
    'step4_desc' => 'View user story details in the table, then download as PDF. You can also download the original conversation transcript for documentation.',

    'topology_title' => 'Understanding Topology',
    'topology_desc' => 'PAIRE provides three topologies you can choose when creating a new session:',
    'topology_t1_title' => 'T1 — Gemini Only',
    'topology_t1_desc' => 'Answers come purely from the Gemini model based on the persona. Suitable for exploratory interviews and general questions.',
    'topology_t2_title' => 'T2 — RAG',
    'topology_t2_desc' => 'Answers are based on relevant knowledge base documents. Suitable for factual questions that require trusted sources.',
    'topology_t3_title' => 'T3 — RAG + Moderator',
    'topology_t3_desc' => 'Combines RAG with an AI moderator that filters irrelevant or off-topic answers. Most strict, suitable for formal interviews.',

    'tips_title' => 'Effective Interview Tips',
    'tips_1' => 'Start with open-ended questions ("How does your work process look today?") to open the conversation.',
    'tips_2' => 'Dig deeper with follow-up questions ("Why is that a problem?").',
    'tips_3' => 'Focus on problems and needs, not technical solutions.',
    'tips_4' => 'Listen carefully and confirm your understanding ("So you mean...").',
    'tips_5' => 'End with questions about expectations ("What would make your work easier?").',

    'faq_title' => 'Frequently Asked Questions',
    'faq_1_q' => 'How long is one interview session?',
    'faq_1_a' => 'There is no time limit. You can interview for as long as needed. However, for best results, focus on 5–10 core questions per session.',
    'faq_2_q' => 'Is my conversation saved?',
    'faq_2_a' => 'Yes. All conversations are saved to your account and can be accessed anytime via the "Chat Session" menu.',
    'faq_3_q' => 'Can I change the persona mid-session?',
    'faq_3_a' => 'No. The persona is chosen when the session is created and cannot be changed. If you want a different persona, create a new session.',
    'faq_4_q' => 'What if the persona answer is not satisfactory?',
    'faq_4_a' => 'Try changing the topology to T2 or T3 for document-based answers. If it is still lacking, ask questions with more specific context.',
    'faq_5_q' => 'Can user stories be edited manually?',
    'faq_5_a' => 'Not yet. User stories are generated automatically from the transcript. You can re-extract if you want different results.',

    'cta_title' => 'Ready to Start?',
    'cta_desc' => 'Choose a persona agent and start your first interview now.',
    'cta_button' => 'Start Interview',
    'cta_back' => 'Back to Dashboard',
];