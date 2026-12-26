# VoxPress Studio — Audiobook Production & Narration Workflow (Laravel 11)

A clean, editorial web application for managing audiobook narration assignments, verification reviews, revision cycles, and narrator payouts.

## Core Workflow

1. **Admin adds books** with title, optional author, cover image, page count, rate per page (auto-calculating total payout), and optional pronunciation/production notes.
2. **Narrators browse the open catalog** (`available` books only) and claim a book (`in_progress`). By default, each narrator holds **1 active book at a time** (configurable via `AUDIOBOOK_MAX_ACTIVE_CLAIMS` in `.env`).
3. **Narrator submits finished audio** (upload MP3/WAV/M4A or paste a cloud link + delivery notes). Status moves to `pending_review` and **all admins receive a notification**.
4. **Admin verifies the submission** from the Review Queue:
   - **Approve**: Status becomes `completed`, the book is permanently removed from the active catalog, earnings are credited to the narrator, and the narrator is notified so they can claim their next book.
   - **Request Revision**: Admin enters specific feedback; status becomes `revision_requested` (the book stays assigned to the same narrator so they can rework and re-submit without losing their claim), and the narrator is notified.

## Quick Setup (SQLite — Zero Database Config)

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan storage:link
php artisan migrate --seed
php artisan serve
```

Visit `http://127.0.0.1:8000` in your browser.

## Demo Accounts (Seeded)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@voxpress.test` | `password` |
| **Narrator (Idle)** | `narrator@voxpress.test` | `password` |
| **Narrator (Has Active Book)** | `sara@voxpress.test` | `password` |

## Book Lifecycle States

```
available ──(claim)──▶ in_progress ──(submit)──▶ pending_review
                            ▲                          │
                            │                 ┌────────┴────────┐
                       (re-submit)            ▼                 ▼
                       revision_requested ◀─(reject)        (approve)
                                                                │
                                                                ▼
                                                            completed
```
