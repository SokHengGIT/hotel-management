# Grand Horizon — Hotel Management System (Laravel 13)

A full-stack Hotel Management System built with **Laravel 13**, **MySQL**, and **Tailwind CSS** for the SETEC Web Programming Final Exam.

## Core Features
- **Staff Authentication:** Custom Login, Register, Logout, password hashing, session regeneration, and `PreventBackHistory` middleware.
- **Relational Database:** Normalized `room_types` (parent) → `rooms` (child) MySQL schema with foreign key `RESTRICT` protection, Eloquent `hasMany`/`belongsTo` relationships, and database seeders.
- **Full CRUD & Filtering:** Complete Create, Read, Update, Delete, cross-table search, category/status dropdown filters, whitelisted sorting, and query-preserving pagination for both Room Types and Rooms.
- **Live Operations Dashboard:** Real-time room counts, availability, occupancy percentage, average nightly rate, and category breakdown.

## Local Setup
1. Clone the repository and enter the folder:
   ```bash
   git clone <YOUR_GITHUB_REPO_URL>
   cd hotel-management