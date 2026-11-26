# PAIRE Web UI (Laravel)

**Version:** `v1.0.0`  
**Status:** Authentication & Core UI Completed
**Wajib:** FastAPI backend ([LLM-AI-Agent](https://github.com/RizwaR7/LLM-AI-Agent)) harus berjalan untuk fitur chat, user story, knowledge, persona, dan export PDF.

## Overview

This repository contains the **Web User Interface (Frontend & BFF)** for **PAIRE** (Persona Agent & Interview Requirements Engine). 

Built with **Laravel 12** and **Tailwind CSS**, this application serves as the primary interface for users to interact with the AI backend (FastAPI). It handles user authentication, session management, chat interface, and proxying requests to the AI core using secure **JWT (JSON Web Token)** authentication.


## Features

### Authentication & User Management
- ✅ Registration & Login (Laravel Breeze)
- ✅ Google OAuth Login
- ✅ Role-based Access Control (User & Admin)
- ✅ Profile Management (User & Admin)
- ✅ Session Guard (Protected Routes)


### Chat & Session Management
- ✅ Dashboard Navigation
- ✅ Create, Read, Update, Delete (CRUD) Chat Sessions
- ✅ Chat Interface (Proxy to FastAPI)
- ✅ Persistent Chat History
- ✅ Persona Selection (T1, T2, T3 Topology)
- ✅ Real-time AJAX Chat UI
- ✅ Export Transkrip PDF
- ✅ Pin / Rename / Delete Session

### Fitur Project (Multi-Session)
- ✅ **Project** = "ruang rapat" multi-session — 1 project bisa berisi beberapa session dengan persona berbeda
- ✅ Sidebar grouping: **Project → Session** (expandable)
- ✅ Popup "Atur Session" — pilih: tanpa project / project existing / project baru
- ✅ Konfirmasi "Chat tanpa project?" kalau standalone
- ✅ **Cross-session memory** — session lain di project yang sama di-summarize tiap 5 turn, di-inject ke prompt LLM

### User Story Generator
- ✅ Upload PDF transkrip → deteksi Session ID otomatis
- ✅ Tabel AJAX (pagination 10/hal)
- ✅ Modal Detail
- ✅ Export PDF
- ✅ Hapus

### Admin Panel
- ✅ **Dashboard** — 6 statistik (users, sessions, US, tokens, cost, personas) + aktivitas terbaru + top users
- ✅ **Chat Session** — list semua session semua user (read-only detail, download PDF, delete)
- ✅ **User Story** — list semua US (detail, download, delete)
- ✅ **Persona** — card grid, detail, create (via FastAPI), soft delete
- ✅ **Knowledge Base** — upload, preview PDF, delete (via FastAPI)
- ✅ **Users** — reset password, delete (dengan guard: tidak bisa hapus diri sendiri / admin terakhir)
- ✅ **Log Metrik** — list per session, search, filter tanggal, download PDF log metrics
- ✅ **Profile Admin** — halaman terpisah dengan sidebar admin

### Landing Page (Revamp)
- ✅ Hero (badge + CTA, tanpa judul/subtitle)
- ✅ About (60:40 sejajar vertikal)
- ✅ **Persona Carousel** — stacked card, animasi tarik-keluar-masuk, auto-rotate 12 detik
- ✅ How We Work (alur vertikal)
- ✅ Contact (data riil + peta UPR)

### Multi-Bahasa (ID/EN)
- ✅ Language switcher di semua halaman (landing, dashboard, admin, chat)
- ✅ Semua teks admin & user pakai `__('key')`
- ✅ Session-based locale (`session('locale')`)
- ✅ File: `lang/id/*`, `lang/en/*`
- ✅ Middleware `SetLocale` (auto-detect dari session)

### Dark Mode
- ✅ Toggle di semua halaman
- ✅ `localStorage` key `paire-theme`
- ✅ Variabel CSS `pa-*` (`pa-bg`, `pa-surface`, `pa-text`, `pa-muted`, `pa-accent`)

## Requirements

- **PHP** 8.3+
- **Composer** 2.x
- **Node.js** 20+ & **npm**
- **MySQL** 8.x (shared database `llm_persona_agent`)
- **FastAPI backend** ([LLM-AI-Agent](https://github.com/RizwaR7/LLM-AI-Agent)) — wajib jalan untuk fitur AI
---

## Setup & Installation

1. Clone Repository

```bash
git clone https://github.com/RizwaR7/PAIRE-Website.git
cd PAIRE-Website

2. Install Dependencies
    copy : composer install
            npm install

3. Generate App Key
    copy : php artisan key:generate

4. Konfigurasi .env :
    copy : cp .env.example .env

    APP_NAME=PAIRE
    APP_URL=http://llm-web.test

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=llm_persona_agent
    DB_USERNAME=root
    DB_PASSWORD=

    # FastAPI Integration
    FASTAPI_URL=http://127.0.0.1:5000
    FASTAPI_JWT_SECRET=your-super-secret-jwt-key-min-32-chars
    FASTAPI_JWT_ALGORITHM=HS256
    FASTAPI_PERSISTS_MESSAGES=true
    FASTAPI_EXPORT_PATH=/api/export/transcript/{session_id}

    # Google OAuth (opsional, kalau mau login via Google)
    GOOGLE_CLIENT_ID=
    GOOGLE_CLIENT_SECRET=
    GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"

5. Siapkan Database
    (BUILD YOUR Database : CREATE DATABASE llm_persona_agent CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; or download my database in here : ) dan jalankan : php artisan migrate

6. Build Assets
    copy : npm run dev
    copy : npm run build

7. Jalankan Server
    copy : php artisan serve --port=8000 (for testing)

8. Menjalankan Bersama FastAPI
    Urutan wajib (3 terminal):
    a. Terminal 1 — FastAPI Backend
        copy : cd C:\laragon\www\LLM-AI-Agent (menyesuaikan path)
                .venv\Scripts\Activate.ps1
                uvicorn api.main:app --reload --port 5000
    
    b. Terminal 2 — Laravel 
        copy : cd C:\laragon\www\PAIRE-Website (menyesuaikan path)
                php artisan serve --port=8000
    
    c. Terminal 3 — Vite
        copy : cd C:\laragon\www\PAIRE-Website (menyesuaikan path)
        copy : npm run dev

Architecture Integration 

This Laravel app communicates with the Python FastAPI backend using a **Shared JWT Secret** architecture.

```text
Browser (User)
   │
   ▼
Laravel Web (llm-web)
   │ 1. User logs in
   │ 2. Laravel generates JWT (Shared Secret)
   │ 3. JWT stored in Laravel Session
   │
   ▼ (HTTP POST + Bearer Token)
FastAPI Backend (LLM-AI-Agent)
   │ 1. Validates JWT
   │ 2. Runs T1/T2/T3 Agent
   │ 3. Returns AI Response
   │
   ▼
Laravel Web (llm-web)
   │ Displays response to User

## Struktur Folder ##
PAIRE-Website/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/           # Google OAuth
│   │   │   ├── Admin/          # Admin controllers
│   │   │   ├── ChatSessionController.php
│   │   │   ├── ProjectController.php
│   │   │   ├── UserStoryController.php
│   │   │   └── ...
│   │   └── Middleware/
│   │       ├── IsAdmin.php
│   │       └── SetLocale.php
│   └── Models/
│       ├── ChatSession.php
│       ├── Project.php
│       └── ProjectSessionSummary.php
├── database/migrations/
├── lang/
│   ├── id/
│   └── en/
├── resources/views/
│   ├── admin/               # Admin panel
│   ├── chat/                # Chat interface
│   ├── landing/             # Landing page
│   ├── projects/            # Project pages
│   ├── userstory/           # User Story Generator
│   └── layouts/
├── routes/web.php
├── config/services.php
├── .env.example
└── README.md
