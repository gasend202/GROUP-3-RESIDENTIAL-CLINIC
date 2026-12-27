# Group 3 Residential Clinic — Presentation and Demo Plan

## Target duration

**12–15 minutes total:** approximately 10–11 minutes for the presentation and live
demo, followed by 2–4 minutes of questions. Every team member should answer at least
one question.

## Suggested slide sequence

| Slide | Content | Time |
|---|---|---:|
| 1. Title and team | Project name, team members, course tutor | 0:30 |
| 2. Problem and motivation | Manual booking, scheduling conflicts and scattered visit information | 1:00 |
| 3. Aim and requirements | Patient, doctor and administrator needs; project scope | 1:00 |
| 4. Solution and architecture | Browser → PHP route handlers/shared helpers → MySQL; project folders | 1:15 |
| 5. ER model and data integrity | Users, doctors and appointments; active-slot uniqueness | 1:15 |
| 6. Security | Roles, prepared PDO statements, password hashing, CSRF, sessions and throttling | 1:00 |
| 7. Live demonstration | Patient booking, admin confirmation, doctor schedule/visit notes, patient history | 4:00 |
| 8. Test results and limitations | Verified flows, remaining tests and future improvements | 1:00 |
| 9. Conclusion and questions | Summary; invite questions to all members | 0:30 + Q&A |

Timing leaves flexibility to reach the 15-minute limit. Keep the demo focused; do not
try to click through every page.

## Live-demo run sheet

### Before the presentation

- Start XAMPP Apache and MySQL and verify `http://localhost/group3clinic/`.
- Confirm the database schema and seed data are loaded.
- Prepare an administrator account, a seeded doctor account and a patient account.
- Prepare a **local-only** past confirmed appointment if demonstrating the
  completion/diagnosis flow. Do not modify real patient records for a presentation.
- Confirm browser zoom is normal and the profile pages load the current styles.

### During the demonstration (about four minutes)

1. **Patient (60 sec):** sign in, open **Book appointment**, select a doctor/date/time,
   submit, then show the pending booking.
2. **Administrator (45 sec):** open **All appointments** and confirm the request.
3. **Doctor (75 sec):** open **My schedule**; show the appointment and, when a
   prepared past confirmed test visit is available, enter diagnosis/procedure notes
   and complete it.
4. **Patient (45 sec):** show upcoming appointments and the completed-visit history
   on the profile.
5. **Account feature (15 sec):** briefly show the profile-photo upload and
   show/hide-password control.

If there is no prepared past visit, explain the completion rule and show the
doctor's attended-visit area rather than changing the date of real appointment data.

## Suggested speaking roles

These are presentation handoffs, not a claim that work was performed individually;
the team reports that everyone collaborated on all parts.

- **Kwasi Adjei:** opening, problem and objectives; can explain the application
  programming focus shared with Bismark.
- **Bismark Oman:** architecture, core code and live technical demonstration.
- **Tamara Hagan:** role workflows and requirements; invite Tamara into the technical
  Q&A as a member of the shared project team.
- **Addo Bright Annor:** user manual and patient/administrator workflow.
- **Partey Padikuor Janet:** report, test results, limitations and conclusion.

## Question-and-answer preparation

Each member should be ready to answer at least one question. Rehearse concise answers
to:

1. How does the database prevent a double booking?
2. Why are passwords hashed instead of stored as plain text?
3. How does a doctor see only their own appointments?
4. Why can a patient edit only a pending appointment?
5. What happens after a visit is marked completed?
6. What testing remains before a real clinic deployment?
7. Which table connects patients, doctors and visit notes?

## Closing statement

The application brings patient booking, clinic scheduling and doctor-entered
visit-history notes into one role-aware web system. The live demo should finish by
showing how a confirmed appointment can become an attended visit visible to both the
doctor and patient.
