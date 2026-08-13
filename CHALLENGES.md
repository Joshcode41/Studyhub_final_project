# Challenges & Solutions (draft notes for the video)

Use these as a starting point — say them in your own words on camera, and add anything you personally ran into.

1. **The original site had no back end at all.**
   The register form only ran client-side JavaScript that faked a "success" message and never sent data anywhere.
   *Solution:* Kept the existing JS validation (fast feedback, no page reload for errors), but on a valid submission let the form POST for real to `register.php`, which re-validates on the server and inserts the row with MySQLi.

2. **Passwords shouldn't be stored as typed.**
   *Solution:* `register.php` runs the password through PHP's `password_hash()` before saving, so the database never holds a plain-text password.

3. **SQL injection risk when inserting user input.**
   *Solution:* Used a MySQLi **prepared statement** (`bind_param`) instead of concatenating form values into the SQL string.

4. **Needed to prove both insertion and retrieval, not just one.**
   *Solution:* `register.php` shows the just-submitted data and then re-queries the full `students` table so the same page demonstrates insert + select. `students.php` is a second, independent page that does only the retrieval/display part, so it can be shown on its own too.

5. **PHP can't be demonstrated by opening the HTML file directly.**
   *Solution:* Documented in `SETUP_INSTRUCTIONS.md` — the whole project has to be served through Apache/XAMPP (`http://localhost/...`) rather than opened as a local file, or the `.php` files just download instead of running.
