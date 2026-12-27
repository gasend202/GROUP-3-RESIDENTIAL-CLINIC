# Group 3 Residential Clinic — User Manual

## 1. Purpose

This manual explains how to use the clinic website as a patient, doctor or
administrator. The local development address is `http://localhost/group3clinic/`.
Use an account issued or registered for the clinic. Do not use development test
credentials in a public deployment.

## 2. Sign in and account basics

1. Open the clinic website and choose **Log in**.
2. Enter the email address and password for your account. The eye button can reveal
   the password while you check it.
3. Choose **Log in**. If the details are incorrect, check spelling and try again.
   Repeated failures are temporarily throttled.
4. Choose **Profile** to update your name, email, photo or password.
5. Choose **Log out** when you finish, especially on a shared device.

Patients can register from **Register**. Doctor accounts are created by an
administrator. The system does not provide a self-service password reset; contact
the clinic administrator if you cannot sign in.

## 3. Patient guide

### Book an appointment

1. Sign in with a patient account.
2. Choose **Book appointment**.
3. Select a doctor, date and one of the offered time slots.
4. Submit the booking. It appears in **My appointments** with **Pending** status
   until the clinic reviews it.
5. A slot already held by another active appointment cannot be booked.

### View, edit or cancel

- Choose **My appointments** to see your bookings and their statuses.
- A **Pending** appointment can be edited. Check the doctor, date and time before
  saving.
- Use **Cancel** when you can no longer attend. A cancelled slot becomes available
  for booking again.
- Contact the clinic if an appointment is confirmed and you need to change it.

### Patient profile and visit history

1. Choose **Profile**.
2. Under **Profile photo**, select a JPG, PNG or WebP image up to 5 MB and upload it.
3. Update your name or email under **Personal details**, then save.
4. To change your password, enter the current password and the new password under
   **Security**.
5. The profile timeline lists upcoming appointments and attended visits. Completed
   visits show the doctor, date/time, diagnosis and procedure/care notes recorded by
   the doctor.

![Patient profile](screenshots/patient-profile-summary.jpg)

## 4. Doctor guide

### Sign in

The clinic administrator creates a doctor account and gives the doctor its sign-in
email and initial password. Sign in through the standard **Log in** page.

### Use the doctor profile

- The **My schedule** link opens the doctor profile schedule.
- **Upcoming appointments** lists patients, appointment date/time and status.
- A past, confirmed visit appears under **Past visits to complete**.
- Enter the diagnosis and any procedures/care provided, then choose **Complete
  visit**. The visit becomes **Completed** and its notes appear in the patient's
  attended-visit history.
- Completed visits cannot be changed through this profile workflow.

### Update doctor details

Use **Profile** to update the doctor's name, email, profile photo or password. A
doctor's profile name is also reflected in the clinic's doctor record.

![Doctor profile](screenshots/doctor-profile-summary.jpg)

## 5. Administrator guide

### Manage doctor accounts

1. Sign in with an administrator account.
2. Open **Doctors** and choose **Add doctor**.
3. Enter the doctor's name, speciality, sign-in email and an initial password.
4. Give the sign-in details to the doctor securely. The doctor can change the
   password from their profile.
5. Use **Edit** to update the doctor or link an account to an existing doctor record.
   Leave the optional new-password field empty to keep the current password.
6. A doctor with appointment records cannot be deleted while those records still
   reference the doctor.

### Review appointments

1. Open **All appointments**.
2. Search by doctor, patient or status as needed.
3. Confirm or cancel pending appointments. Patients can see the updated status in
   their appointment list/profile.
4. Doctors record visit notes after a confirmed appointment has passed.

### About-page team photos

On the About page, administrators can upload a JPG or PNG team photo under 2 MB.

## 6. Troubleshooting

| Problem | Suggested action |
|---|---|
| Sign-in details rejected | Check the email/password spelling and account status. After repeated failures, wait 15 minutes before trying again. |
| A time slot is unavailable | Select a different offered time; another active booking already holds that doctor/time. |
| Doctor does not see appointments | Confirm the appointment is assigned to that doctor's linked account and refresh the profile. |
| Profile photo upload fails | Use JPG, PNG or WebP, keep it under 5 MB, and check that the browser allows file uploads. |
| Profile changes seem stale | Reload the page. The stylesheet is versioned to reduce stale browser-cache issues. |
| Doctor cannot sign in | Ask an administrator to confirm the doctor account is linked and active. |

## 7. Privacy and safe use

Use only your own account. Do not share passwords or patient records. Use HTTPS for
any hosted installation, log out on shared devices, and contact the clinic
administrator if account access or patient data appears incorrect.
