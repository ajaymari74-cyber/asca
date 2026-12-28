# ASTRA 2026 — Complete Architecture & Deployment Guide

## Project Structure
- `catalyst_backend/` — Fast **Node.js + Express + mysql2** common REST API backend (deployable to **Zoho Catalyst AppSail**, connected to Hostinger MySQL `srv1002.hstgr.io:3306 / u671259361_Astra2k26`).
- `database/schema_complete.sql` — Complete idempotent MySQL schema & migration (adds `partners`, `question_papers`, `social_links`, `app_settings`, and enhances `activities`, `committee_members`, `awards`, `contact_submissions`).
- `crm_website/` — Modern 2026 HTML/CSS/JS/PHP CRM Portal & Admin Console (now includes **Question Bank Manager**, **App Settings & Social Links**, upgraded **Partners**, fixed **Contact API**, and live Catalyst cache sync).
- `association_app/` — Modern 2026 Flutter Mobile App (100% wired to live DB via Catalyst API + **BCA-ONLY Question Bank** inside **Your Options**).
- `questionbank/` — Secured PHP Question Bank endpoints (PDO prepared statements, unified DB).

---

## Step 1: Allow Remote MySQL & Apply Database Schema (Hostinger)
1. Log into **Hostinger hPanel → Databases → Remote MySQL**.
2. Add Host **`%`** (Any Host) so Zoho Catalyst AppSail (and local tools) can connect to `u671259361_Astra2k26`.
   - Host: `srv1002.hstgr.io`
   - Port: `3306`
   - Database: `u671259361_Astra2k26`
   - Username: `u671259361_AstraDev`
3. Either:
   - **Option A (Recommended — phpMyAdmin)**: Import `database/schema_complete.sql` into `u671259361_Astra2k26` (safe & preserves existing data), **OR**
   - **Option B (CLI)**: Once Remote MySQL `%` is enabled, run:
     ```powershell
     cd "d:\college_project\asca_mobile application\catalyst_backend"
     npm run migrate
     ```

---

## Step 2: Deploy Common Backend to Zoho Catalyst AppSail
You already have Catalyst project **`ascamobileapp2k`** (`114198000000066001`) under org **`60099727853`**.

```powershell
cd "d:\college_project\asca_mobile application\catalyst_backend"
catalyst init --org 60099727853 -p 114198000000066001 -ni
catalyst appsail:add
# Choose: Managed Runtime -> Node.js (node20)
# Build path: .
# Startup command: node app.js
```

Set these Environment Variables in **Catalyst Console → AppSail → Settings → Environment Variables** (and mirror in `app-config.json`):
- `DB_HOST` = `srv1002.hstgr.io`
- `DB_PORT` = `3306`
- `DB_NAME` = `u671259361_Astra2k26`
- `DB_USER` = `u671259361_AstraDev`
- `DB_PASS` = *(your Hostinger DB password — rotate after deployment!)*
- `JWT_SECRET` = *(copy generated secret from `.env` or create a new 64-char random secret)*
- `CACHE_WEBHOOK_SECRET` = *(shared secret matching `crm_website/includes/config.php`)*
- `MEDIA_BASE_URL` = `https://asca.gasckk.org.in`
- `ALLOWED_ORIGINS` = `*`

Deploy:
```powershell
catalyst deploy --only appsail
```
Note the live AppSail URL (e.g., `https://ascamobileapp2k-xxxx.catalystappsail.in`) and verify:
- `GET https://<your-url>/health` → returns `{ "status": "ok", "db": "connected" }`
- `GET https://<your-url>/api/home` → returns live aggregated home payload
- `GET https://<your-url>/api/questionbank/bca` → returns ONLY UG B.C.A. question papers

---

## Step 3: Connect CRM Website to Catalyst Cache Sync
Upload `crm_website/` to Hostinger `public_html/`.
Set environment variables (or update `crm_website/includes/config.php`):
- `CATALYST_API_URL` = `https://<your-appsail-url>`
- `CACHE_WEBHOOK_SECRET` = *(same secret as AppSail)*

Every save/update/delete in CRM (Question Bank, Announcements, Partners, Settings, Social Links) automatically invalidates the Catalyst micro-cache so changes reflect immediately in the mobile app!

---

## Step 4: Build / Run the Flutter Mobile App
```powershell
cd "d:\college_project\asca_mobile application\association_app"
flutter pub get
flutter run --dart-define=ASTRA_API_URL=https://<your-appsail-url>/api
```
For release APK:
```powershell
flutter build apk --release --dart-define=ASTRA_API_URL=https://<your-appsail-url>/api
```

---

## Security Reminder
- **Rotate your database password** (`u671259361_AstraDev`) in Hostinger hPanel and update it in Catalyst env vars and `crm_website/includes/config.php` since it was shared in chat.
- Never commit `catalyst_backend/.env` to Git (it is already in `.gitignore`).
- Update/remove the default fallback admin password in `crm_website/includes/admin_credentials.php` after changing your admin password in **CRM → Admin Users**.
