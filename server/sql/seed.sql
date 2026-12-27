INSERT IGNORE INTO users(name,email,password,role) VALUES('Clinic Admin','admin@group3clinic.test','$2y$12$/..FuDYjMk3w2ou7gcUZI.ZbqEq9ISV7X4o3AoljfOeC2k3l5AyKu','admin');
INSERT IGNORE INTO team_members(full_name,index_number,team_role,photo) VALUES
('Kwasi Adjei','CD/ITE/GA/09/26/0021','Member, BEd IT','kwasi-adjei.jpg'),
('Tamara Hagan','BSCIT/GA/14/24/0008','Member, BSc IT',NULL),
('Addo Bright Annor','CD/ITE/GA/14/24/0054','Member, BEd IT',NULL),
('Partey Padikuor Janet','CD/ITE/GA/14/24/0018','Member, BEd IT',NULL),
('Bismark Oman','CD/ITE/GA/14/24/0011','Member, BEd IT','bismark-oman.jpg');
UPDATE team_members SET photo='kwasi-adjei.jpg' WHERE index_number='CD/ITE/GA/09/26/0021';
-- Adds the photo if the members were imported earlier
UPDATE team_members SET photo='kwasi-adjei.jpg' WHERE index_number='CD/ITE/GA/09/26/0021' AND photo IS NULL;
INSERT INTO doctors(name,speciality) SELECT 'Dr. Ama Mensah','General Practice'
WHERE NOT EXISTS (SELECT 1 FROM doctors WHERE name='Dr. Ama Mensah' AND speciality='General Practice');
INSERT INTO doctors(name,speciality) SELECT 'Dr. Kwame Boateng','Paediatrics'
WHERE NOT EXISTS (SELECT 1 FROM doctors WHERE name='Dr. Kwame Boateng' AND speciality='Paediatrics');
INSERT INTO doctors(name,speciality) SELECT 'Dr. Efua Nyarko','Dermatology'
WHERE NOT EXISTS (SELECT 1 FROM doctors WHERE name='Dr. Efua Nyarko' AND speciality='Dermatology');
INSERT IGNORE INTO users(name,email,password,role) VALUES
('Dr. Ama Mensah','ama.mensah@group3clinic.test','$2y$10$s1yuuLfpOt.F25hMVyop5u5QHhkQuw6kYMhYzrAesjD5PXU97wgoS','doctor'),
('Dr. Kwame Boateng','kwame.boateng@group3clinic.test','$2y$10$s1yuuLfpOt.F25hMVyop5u5QHhkQuw6kYMhYzrAesjD5PXU97wgoS','doctor'),
('Dr. Efua Nyarko','efua.nyarko@group3clinic.test','$2y$10$s1yuuLfpOt.F25hMVyop5u5QHhkQuw6kYMhYzrAesjD5PXU97wgoS','doctor');
UPDATE doctors SET user_id=(SELECT user_id FROM users WHERE email='ama.mensah@group3clinic.test')
WHERE name='Dr. Ama Mensah' AND user_id IS NULL ORDER BY doctor_id LIMIT 1;
UPDATE doctors SET user_id=(SELECT user_id FROM users WHERE email='kwame.boateng@group3clinic.test')
WHERE name='Dr. Kwame Boateng' AND user_id IS NULL ORDER BY doctor_id LIMIT 1;
UPDATE doctors SET user_id=(SELECT user_id FROM users WHERE email='efua.nyarko@group3clinic.test')
WHERE name='Dr. Efua Nyarko' AND user_id IS NULL ORDER BY doctor_id LIMIT 1;
