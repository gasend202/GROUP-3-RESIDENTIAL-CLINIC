# Group 3 Residential Clinic
1. Install XAMPP and start Apache and MySQL.
2. Put this folder in htdocs as `group3clinic`.
3. In phpMyAdmin create `group3_clinic`, then import server/sql/schema.sql and seed.sql.
4. Check server/config/db.php (copy db.sample.php if missing).
5. Open http://localhost/group3clinic/
Admin: admin@group3clinic.test / Admin@12345 (change before going live).

Seeded doctor test accounts (all use `Doctor@12345`):
- ama.mensah@group3clinic.test
- kwame.boateng@group3clinic.test
- efua.nyarko@group3clinic.test

These are development-only credentials. Change or remove them before going live.

The admin can create doctor sign-in accounts from Doctors → Add doctor. Patients and
doctors can update their profile details and photo; doctors can record diagnoses and
procedures when completing confirmed appointments. Patient profiles show upcoming
appointments and attended visits with their care notes.

For an existing database, run `server/sql/migrate_profiles.sql` once, then run
`server/sql/seed.sql` to add the doctor test accounts. Other doctor records can be
connected to sign-in accounts by editing each doctor in the admin Doctors page and
setting an email and password.

Folders: frontend (HTML views, CSS, JS), backend (page logic), server (config, helpers, SQL).

## Project submission materials

- `docs/REPORT.pdf` — full project report with design, database, screenshots, test
  results, deployment notes and team contributions.
- `docs/USER_MANUAL.pdf` and `docs/USER_MANUAL.md` — instructions for patients,
  doctors and administrators.
- `docs/PRESENTATION.pptx` and `docs/PRESENTATION.md` — slide deck, timed demo plan
  and question preparation.

## Put it online (InfinityFree)
1. Create an account, a subdomain and a MySQL database.
2. In phpMyAdmin import server/sql/schema.sql, then seed.sql.
3. Put the live database details in server/config/db.php.
4. Upload the contents of this folder to htdocs, including the .htaccess files.
5. Enable the free SSL certificate, then test both roles on a computer and a phone.
6. Change the admin password on the Profile page.
