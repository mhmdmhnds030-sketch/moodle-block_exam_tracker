# Ofoq Exam Tracker (Moodle Block Plugin)

A lightweight, secure custom block plugin for **Moodle 5.3+** that displays available quizzes and courses directly on the user's Dashboard with quick-access links.

## Features
- **Real-time Database Integration:** Fetches published quizzes and associated courses securely using Moodle's native `$DB` API (`get_records_sql`).
- **Separation of Concerns:** Cleanly separates PHP business logic from HTML presentation using **Mustache** templates.
- **Bilingual Support (i18n):** Full support for both **English (`en`)** and **Arabic (`ar` / RTL)**.
- **Security Hardened:**
  - Protected against direct file access (`MOODLE_INTERNAL`).
  - SQL Injection safe via parameterized Moodle DB API.
  - XSS protected using `format_string()` and Mustache auto-escaping.
  - Role-Based Access Control (RBAC) configured in `db/access.php`.

## Installation
1. Copy the `exam_tracker` folder into your Moodle installation under `public/blocks/exam_tracker` (or `blocks/exam_tracker` for Moodle 4.x).
2. Log in as an Administrator and navigate to **Site administration > Notifications** to complete the database upgrade.
3. Turn on **Edit mode** on your Dashboard, click **Add a block**, and select **Ofoq Exam Tracker**.

## Tech Stack
- **Backend:** PHP 8.3+
- **Database:** MySQL 8.4 / MariaDB
- **Templating & UI:** Mustache, Bootstrap 5
