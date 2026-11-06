# 🖥️ PAIRE Web UI (Laravel)

**Version:** `v1.0.0`  
**Status:** Authentication & Core UI Completed

## Overview

This repository contains the **Web User Interface (Frontend & BFF)** for **PAIRE** (Persona Agent & Interview Requirements Engine). 

Built with **Laravel 12** and **Tailwind CSS**, this application serves as the primary interface for users to interact with the AI backend (FastAPI). It handles user authentication, session management, chat interface, and proxying requests to the AI core using secure **JWT (JSON Web Token)** authentication.

---

## Features

### 🔐 Authentication & User Management
- ✅ Registration & Login (via Laravel Breeze)
- ✅ Role-based Access Control (User & Admin)
- ✅ Profile Management
- ✅ Session Guard (Protected Routes)

### 💬 Chat & Session Management
- ✅ Dashboard Navigation
- ✅ Create, Read, Update, Delete (CRUD) Chat Sessions
- ✅ Chat Interface (Proxy to FastAPI)
- ✅ Persistent Chat History
- ✅ Persona Selection (T1, T2, T3 Topology)
- ✅ Real-time Chat UI (AJAX/Fetch API)

### 📝 Additional Tools
- ✅ User Story Generator Interface (Triggers Python backend)
- ✅ Persona List & Details Viewer
- ⏳ Knowledge Base Management (Planned)

---

## Architecture Integration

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


Setup & Installation
1. Install Dependencies
    composer install
    npm install

2. Generate App Key
    php artisan key:generate

3. Run Migrations (Note: The Python backend also uses this database. Ensure the database llm_persona_agent exists.)
    php artisan migrate

4. Build Frontend Assets
    npm run build

5. Start the Server
    Using Laragon, you can simply visit http://llm-web.test.
    Alternatively, use the built-in server:

    php artisan serve --port=8001

