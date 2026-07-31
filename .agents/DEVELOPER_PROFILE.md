# Developer Environment Profile

This document captures the developer's local environment, tools, and workflow preferences. **All AI agents must read this before suggesting commands or workflows.**

---

## Local Server Stack

| Component | Detail |
|-----------|--------|
| **Server Suite** | **Laragon** (Windows, default Apache config) |
| **Web Server** | Apache (Laragon default) |
| **PHP** | 8.3.30 (ZTS, Visual C++ 2019 x64) |
| **MySQL** | 127.0.0.1:3306 |
| **Database Name** | `MSWDO_Database` |
| **DB Username** | `root` |
| **DB Password** | *(empty)* |

## Installed Tools

| Tool | Version |
|------|---------|
| Node.js | v24.15.0 |
| npm | 11.12.1 |
| Git | 2.53.0 |
| Composer | 2.9.5 |

## How to Start the Project

1. Open **Laragon** → click **Start All** (this starts **MySQL only** — needed for database)
2. Open terminal in project root → run `php artisan serve`
3. Open browser to: **`http://127.0.0.1:8000`**

> **Important:** Laragon is used **only for MySQL**. The web server is `php artisan serve`, NOT Apache.
> If you get a MySQL connection error, it means Laragon isn't running. Tell the user to open Laragon and click "Start All".

## Browser

- Primary: **Google Chrome**
- All testing and browser automation should target Chrome

## Project Structure

- **Workspace root**: `c:\Users\Rhette Lendle Caliso\.antigravity\Full_Mswdo`
- **Framework**: Laravel (PHP)
- **Frontend**: Vanilla JS + CSS (no build step, no Vite/Mix)
- **Map Engine**: MapLibre GL JS v4.7.1 (local file, offline-ready)
- **Fonts**: Self-hosted Sora + DM Sans in `public/fonts/` (no CDN)
- **FontAwesome**: Local (already self-hosted)
- **CSS Architecture**: Modular — see `.agents/AGENTS.md` §1
- **JS Architecture**: Modular scripts loaded via `@push('scripts')` in Blade

## Rules for Agents

1. **Use `php artisan serve`** to start the web server (access at `http://127.0.0.1:8000`)
2. **Laragon is for MySQL only** — do NOT suggest Apache/Nginx config changes
3. **Never use CDN links** for fonts, JS libraries, or CSS — everything must be locally hosted for offline support
4. **No npm build step** — JS/CSS files are served directly from `public/`
5. **MySQL must be running via Laragon** before any database operation
