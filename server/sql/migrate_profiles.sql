-- Run once on an existing clinic database before deploying profile pages.
ALTER TABLE users
  MODIFY role ENUM('admin','patient','doctor') NOT NULL DEFAULT 'patient',
  ADD profile_photo VARCHAR(255) NULL;

ALTER TABLE doctors
  ADD user_id INT NULL UNIQUE,
  ADD CONSTRAINT fk_doctors_user FOREIGN KEY(user_id) REFERENCES users(user_id) ON DELETE SET NULL;

ALTER TABLE appointments
  MODIFY status ENUM('Pending','Confirmed','Cancelled','Completed') NOT NULL DEFAULT 'Pending',
  ADD diagnosis TEXT NULL,
  ADD procedure_notes TEXT NULL;
