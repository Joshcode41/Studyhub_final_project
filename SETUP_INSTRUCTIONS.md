# Running the Full Stack Locally (before you record)

This project now has two layers:

- **Front end** (works with no server): `index.html`, `resources.html`, `gallery.html`, `register.html`, `style.css`, `script.js`
- **Back end** (needs PHP + MySQL): `register.php`, `students.php`, `includes/db_connect.php`, `database/schema.sql`

You cannot demonstrate sections 5 and 6 of the rubric (PHP + MySQLi) by double-clicking the HTML files — PHP only runs through a web server. Use XAMPP (Windows/Mac) or MAMP/WAMP/LAMP — whichever you already have.

## 1. Install a local server stack
Install **XAMPP** (recommended, free): https://www.apachefriends.org
It bundles Apache, PHP, and MySQL together.

## 2. Copy the project into htdocs
Copy this whole folder into:
- Windows: `C:\xampp\htdocs\studyhub`
- Mac: `/Applications/XAMPP/htdocs/studyhub`

## 3. Start Apache and MySQL
Open the XAMPP Control Panel and click **Start** next to both *Apache* and *MySQL*.

## 4. Create the database
Open **phpMyAdmin** at `http://localhost/phpmyadmin`, click **Import**, choose `database/schema.sql`, and click **Go**.
(Or from a terminal: `mysql -u root -p < database/schema.sql`)

`username` and `email` are both set as `UNIQUE` in this schema, so the database itself rejects duplicates too (on top of the check `register.php` already does). If you imported an earlier version of `schema.sql` before this was added, drop the `students` table (or the whole `studyhub_db` database) and re-import so the constraints apply.

## 5. Check the database credentials
Open `includes/db_connect.php`. The defaults (`root` user, empty password, `studyhub_db`) match a fresh XAMPP install. If your MySQL uses a different username/password, edit those two lines.

## 6. Open the site through the server (not by double-clicking files)
Go to: `http://localhost/studyhub2/index.html`
Every internal link already points to relative filenames, so navigation, the register form, and the PHP pages will all work from here.

## 7. What to actually demo for each rubric section
- **PHP form processing (5):** Fill in `register.html` and submit. You land on `register.php`, which shows the exact `$_POST` values it received — that's your POST + processing evidence.
- **MySQLi & database (6):** After submitting, `register.php` also lists every row currently in the `students` table (a fresh `SELECT` on every load). You can also open `students.php` directly at any time to show retrieval without re-submitting the form. Open phpMyAdmin alongside it to show the raw table if you want extra proof.
- **Login (bonus, not in the rubric but nice to show):** From the success page, click "Log in to your new account" (or go to `login.php` directly). Enter the username/password you just registered with — it's checked against the hashed password in MySQL with `password_verify()`, and a PHP session is started. You land on `welcome.php`, which pulls your own record back out of the database. `logout.php` ends the session. Resources and Gallery stay public either way — login only unlocks the personal `welcome.php` account page.
- **Challenges & solutions (7):** See `CHALLENGES.md` for a starting point — rewrite it in your own words for the video.

## Troubleshooting
- "Database connection failed" → MySQL isn't running, or `database/schema.sql` hasn't been imported yet, or the credentials in `includes/db_connect.php` don't match your MySQL setup.
- Blank white page on a `.php` file → check the Apache error log (XAMPP Control Panel → Apache → Logs) for the exact PHP error.
- Form submits but nothing appears in the table → confirm you're browsing via `http://localhost/...` and not opening `register.html` directly as a `file://` path (PHP won't run at all in that case).
