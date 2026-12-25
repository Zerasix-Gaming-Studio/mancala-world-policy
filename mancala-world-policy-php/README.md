# Mancala World — Privacy Policy PHP Project

Complete PHP + SQLite project for the **Mancala World** privacy policy (`zerasix.in`) with an optional 6-digit email verification form for data requests.

## Files
- `index.php` — Publicly accessible Privacy Policy page (Sections 1–8 readable without any code) plus Section 9 request form wired to `api.php`.
- `api.php` — Handles `POST api.php?action=request-code` and `POST api.php?action=verify-code`.
- `db.php` — Initializes the SQLite PDO connection and creates `user_requests` and `otp_challenges` tables automatically.
- `config.php` — App, email, SQLite path, and OTP settings (reads from environment variables when set).
- `data/.htaccess` — Blocks direct HTTP access to the SQLite database file on Apache.

## Run Locally
```bash
DEV_LOG_OTP=1 php -S 127.0.0.1:8000
```
Open `http://127.0.0.1:8000/index.php`. When `DEV_LOG_OTP=1`, the 6-digit code prints to your terminal error log instead of sending email.

## Production Environment Variables
- `OTP_SECRET` — Long random string used to hash OTP codes.
- `SQLITE_DB_PATH` — Optional path outside the web root (defaults to `./data/data_requests.db`).
- `SMTP_FROM` — Sender address (defaults to `support@zerasix.in`).
