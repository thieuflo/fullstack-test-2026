# Checklist for reviewers

Quick list of what was built: features, APIs, and database tables.

**Note:** This is a **demo**. It does not include authentication, authorization, or other production-ready features (e.g. rate limiting, audit logs, backup). APIs and UI are open for demo purposes.

---

## Features

- Create ad (image + text, optional URL) → backend returns index.html + scripts.js
- Dashboard: total ads, impressions, clicks; recent ads table
- List ads: table with View, Download code, Delete
- Ad detail: preview (iframe), embed code, choice to load scripts.js from host or download file
- Delete ad (from list or detail; removes record, events, image file)
- Embed: index.html + scripts.js; impression/click tracking via POST /api/ads/{id}/track
- CORS and /storage/ serving for cross-origin and file-based embed

---

## APIs

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/ads | List ads (with impressions_count, clicks_count) |
| POST | /api/ads | Create ad (multipart: image, text, url?) |
| GET | /api/ads/{id} | Get one ad |
| GET | /api/ads/{id}/code | Get index_html + scripts_js |
| GET | /api/ads/{id}/scripts.js | Serve scripts.js (load from host) |
| DELETE | /api/ads/{id} | Delete ad |
| POST | /api/ads/{id}/track | Track event (body: `{ "event": "click" \| "impression" }`) |

---

## Database tables

| Table | Columns |
|-------|---------|
| **ads** | id, image_path, text, url (nullable), created_at, updated_at. Index: created_at |
| **ad_events** | id, ad_id (FK → ads, cascade delete), event_type ('click' \| 'impression'), created_at. Index: (ad_id, event_type) |
