# Film Review – COMP1842

Nguyen Ba Tan (GCS230446)

## Setup (XAMPP)

1. Copy the `reviewfilm` folder into `C:\xampp\htdocs\`.
2. Import `database/comp1842_films.sql` in phpMyAdmin.
3. Open http://localhost/reviewfilm/

Database settings are in `includes/DatabaseConnection.php` (user `root`, no password).
Confirmation and password-reset emails are saved as text files in `storage/mail`.

## Test accounts

| Role | Email | Password |
|---|---|---|
| Administrator | admin@filmreview.test | Admin2026! |
| Reviewer | alice@filmreview.test | Films2026! |
| Reviewer | bob@filmreview.test | Films2026! |
