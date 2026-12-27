# Group 3 Residential Clinic

## Project report

**Course tutor:** Mr. Cosmos  
**Project team:** Group 3  
**Application:** PHP 8, MySQL, HTML, CSS and JavaScript  
**Local launch URL:** `http://localhost/group3clinic/`

## Abstract

The Group 3 Residential Clinic application is a web-based clinic scheduling and
patient-record system. Patients can register, book appointments and review completed
visits. Administrators manage doctors and appointment status. Doctors sign in to view
their own schedules and record diagnoses and procedures for confirmed visits they
have attended. The application stores its data in MySQL and uses PHP/PDO for server
logic.

## 1. Introduction and problem statement

Small clinics often coordinate visits through phone calls, paper diaries or in-person
requests. These methods make it difficult to see a doctor's schedule, can lead to
double-booked time slots, and make appointment information harder to find later.
Patients may also have no convenient view of upcoming appointments or the care notes
recorded after a visit.

This project provides a shared online workflow for patients, doctors and clinic
administrators. It centralizes appointment scheduling, status management and visit
notes in one application.

## 2. Aim and objectives

**Aim:** Build a secure, role-aware clinic application for appointment scheduling and
basic visit-history management.

**Objectives**

1. Allow patients to create accounts and sign in.
2. Let patients choose a doctor, date and available appointment time.
3. Prevent a doctor from receiving two active appointments for the same date and time.
4. Give administrators tools to manage doctor records and appointment status.
5. Give doctors a sign-in profile for their schedule and attended-visit notes.
6. Give patients a profile with an optional photo, appointments and completed-visit
   diagnosis/procedure notes.
7. Protect account and form actions using server-side validation and access checks.

## 3. Scope

### Included

- Patient registration, sign-in, profile details and password changes.
- Patient profile-photo upload (JPG, PNG or WebP, up to 5 MB).
- Doctor records and administrator-created doctor sign-in accounts.
- Appointment creation, pending/confirmed/cancelled/completed states and schedule
  conflict protection.
- Patient and doctor profile timelines with completed-visit diagnosis and procedure
  notes.
- Administrator doctor and appointment management.
- Team-member information and administrator photo uploads on the About page.
- Responsive page styling and role-based navigation.

### Not included

- Online payments, insurance claims, prescribing, pharmacy inventory or laboratory
  workflows.
- Automated email/SMS reminders, password reset, multi-factor authentication or
  integration with external electronic health-record systems.
- Clinical decision support. The application stores notes entered by clinic staff; it
  does not diagnose patients.

## 4. Requirements

| Category | Requirement |
|---|---|
| Functional | Patients can register, sign in, book appointments and review their own records. |
| Functional | Administrators can manage doctors and review/confirm/cancel appointments. |
| Functional | Doctors can sign in, view appointments assigned to them and complete past confirmed visits with notes. |
| Functional | Users can update profile details and passwords; users can upload a profile photo. |
| Data integrity | A doctor/date/time combination cannot have more than one active appointment. Cancelled slots can be booked again. |
| Security | Passwords are hashed; forms use CSRF tokens; database access uses prepared PDO statements. |
| Security | Server-side role checks restrict protected pages and records. |
| Usability | Pages use responsive layouts, clear status labels and consistent navigation. |
| Maintainability | Views, backend route handlers, shared helpers, styles and SQL are separated by project folders. |

## 5. System design and architecture

The application is a PHP web application served by Apache. The browser renders the
views in `frontend/views/`; `frontend/css/style.css` provides the responsive styling,
and `frontend/js/app.js` handles small client-side interactions such as confirmation
dialogs and password visibility. Route handlers in `backend/` validate requests,
check roles and call shared helpers in `server/includes/app.php`. The shared helpers
start sessions, connect to MySQL through PDO, check CSRF tokens, escape output and
render views.

The architecture is a lightweight, route-per-page design rather than a framework
router. SQL schema and seed data are stored in `server/sql/`.

### Main role workflows

- **Patient:** register → sign in → choose a doctor/date/time → view or manage
  appointments → review completed-visit notes on the profile.
- **Administrator:** sign in → add/edit doctors and their sign-in accounts → review
  appointments → confirm or cancel requests.
- **Doctor:** receive an account from the administrator → sign in → view assigned
  appointments → record diagnosis/procedure notes and mark a past confirmed visit
  completed.

### Entity-relationship diagram

![Clinic database ER diagram](screenshots/er-diagram.svg)

The `users` table stores patient, doctor and administrator accounts. A doctor record
may be linked to one doctor login account. Patients and doctors are connected through
appointments. `team_members` and `login_attempts` support the About page and
authentication protection, respectively.

### Database tables

| Table | Purpose and key relationships |
|---|---|
| `users` | Account name, unique email, password hash, role, active/disabled status and optional profile-photo filename. |
| `doctors` | Doctor name and speciality; optional unique link to a doctor `users` account. |
| `appointments` | Patient, doctor, date, time, status, diagnosis and procedure notes. Foreign keys reference `users` and `doctors`. |
| `team_members` | About-page team details and optional team photo. |
| `login_attempts` | Email/IP/time records used to throttle repeated failed sign-in attempts. |

An InnoDB generated column evaluates to `NULL` for cancelled appointments and `1` for
other statuses. A unique index across doctor, date, time and this column prevents
duplicate active slots while allowing a cancelled slot to be reused.

## 6. Security and privacy

- Passwords are stored with PHP's `password_hash()` and checked with
  `password_verify()`. Login can rehash a password when PHP's default algorithm
  changes.
- SQL uses prepared statements through PDO; user-provided text is escaped when
  rendered in HTML.
- State-changing forms include a session CSRF token.
- Protected routes check the signed-in role and patient/doctor record ownership.
- Sessions regenerate their ID after sign-in and expire after 30 minutes of inactivity.
  Cookies use `HttpOnly` and `SameSite=Lax`; the `Secure` flag is enabled on HTTPS.
- Sign-in attempts are counted by email and IP over a 15-minute window. After five
  failures, the next attempt is temporarily blocked.
- Profile photos are restricted by file size and detected image type, saved under
  random filenames, and PHP-like files are denied in the profile-image directory.

This is a student project, not a certified medical-record platform. A real deployment
needs a security review, production secrets and backups, HTTPS, privacy/legal review,
and operational controls appropriate to the clinic.

## 7. Screenshots

The following captures were made from the running local application. The patient
capture uses a temporary visual-check account with no appointments; that account was
removed after the capture.

### Patient profile

![Patient profile page](screenshots/patient-profile-summary.jpg)

<div class="page-break"></div>

### Doctor profile and schedule

![Doctor profile page](screenshots/doctor-profile-summary.jpg)

## 8. Test plan and results

| Test | Expected result | Result |
|---|---|---|
| PHP syntax check of changed application files | No syntax errors | **Passed** |
| Seeded doctor sign-in | Account signs in and reaches doctor dashboard/profile | **Passed** in local XAMPP |
| Patient registration and sign-in | New patient account can sign in | **Passed**; temporary visual-check account removed afterward |
| Patient and doctor profile rendering | Correct role-specific schedule/profile content is shown | **Passed** in browser |
| Profile icon/CSS refresh | Updated stylesheet loads; avatar and badge stay bounded | **Passed**; live dimensions checked |
| Password visibility button | Toggles password between masked and visible | **Passed** in browser |
| Duplicate active appointment slot | Database rejects a second appointment for the same doctor/date/time | **Passed** inside a rolled-back transaction |
| Existing database migration and seed | Profile/doctor/visit fields are added and doctor test accounts are linked | **Passed** in local XAMPP |
| Profile-photo file upload edge cases | Oversized, unsupported and valid images are handled correctly | **Not yet executed** |
| Sign-in throttling and all role-denial paths | Lockout/access-denial behavior is verified end to end | **Not yet executed** |

The last two rows should be completed during a formal acceptance test before any
production use.

## 9. Deployment notes

### Local XAMPP installation

1. Start Apache and MySQL in XAMPP.
2. Place the project folder at `htdocs/group3clinic`.
3. Create a MySQL database named `group3_clinic`.
4. Import `server/sql/schema.sql`, followed by `server/sql/seed.sql`.
5. Configure `server/config/db.php` using the local database settings. Do not commit
   real production credentials.
6. Open `http://localhost/group3clinic/`.

For an existing database, run `server/sql/migrate_profiles.sql` **once**, then run
`server/sql/seed.sql` to add/link the seeded doctor test accounts. The migration is
not intended to be run repeatedly.

### Hosting

The project README includes the InfinityFree deployment outline. Any hosted
deployment must use HTTPS, private database credentials, changed development
passwords, and an environment-specific database configuration.

## 10. Limitations and future work

Recommended future work includes automated email/SMS reminders, password recovery,
appointment search/filter improvements for doctors, a formal audit trail for clinical
note changes, stronger image/attachment handling, backups and a broader automated
test suite.

## 11. Conclusion

The project delivers a working clinic workflow that connects patient booking,
administrator scheduling and doctor visit records. It uses a relational database to
protect appointment availability and role checks to separate patient, doctor and
administrator tasks. Browser and database checks confirm the principal profile,
sign-in and scheduling paths; broader acceptance and security testing remain before
real-world deployment.

## 12. Individual contributions

All five members collaborated across the project. The following focus areas reflect
the team's account of its work; they are not exclusive task boundaries.

| Member | Index number | Contribution |
|---|---|---|
| Kwasi Adjei | CD/ITE/GA/09/26/0021 | Worked across the project with the team; focused with Bismark on application programming. |
| Tamara Hagan | BSCIT/GA/14/24/0008 | Participated in the team's shared work across the project; no separate focus area was specified. |
| Addo Bright Annor | CD/ITE/GA/14/24/0054 | Worked across the project with the team; focused with Janet on the user manual and report. |
| Partey Padikuor Janet | CD/ITE/GA/14/24/0018 | Worked across the project with the team; focused with Bright on the user manual and report. |
| Bismark Oman | CD/ITE/GA/14/24/0011 | Worked across the project with the team; focused with Kwasi on application programming. |
