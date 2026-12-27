CREATE TABLE users(user_id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100)
NOT NULL,email VARCHAR(150) NOT NULL UNIQUE,password VARCHAR(255)
NOT NULL,role ENUM('admin','patient','doctor') 
NOT NULL DEFAULT 'patient',status ENUM('active','disabled')
NOT NULL DEFAULT 'active',profile_photo VARCHAR(255) NULL) ENGINE=InnoDB;
CREATE TABLE team_members(member_id INT AUTO_INCREMENT PRIMARY KEY,full_name VARCHAR(100)
 NOT NULL,index_number VARCHAR(30) NOT NULL UNIQUE,team_role VARCHAR(60),photo VARCHAR(100)) ENGINE=InnoDB;
CREATE TABLE doctors(doctor_id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100)
NOT NULL,speciality VARCHAR(100) NOT NULL,user_id INT NULL UNIQUE,FOREIGN KEY(user_id) REFERENCES users(user_id) ON DELETE SET NULL) ENGINE=InnoDB;
CREATE TABLE appointments(appt_id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,doctor_id INT NOT NULL,appt_date DATE NOT NULL,appt_time TIME NOT NULL,status ENUM('Pending','Confirmed','Cancelled','Completed') NOT NULL DEFAULT 'Pending',diagnosis TEXT NULL,procedure_notes TEXT NULL,active TINYINT AS (IF(status='Cancelled',NULL,1)) STORED,UNIQUE(doctor_id,appt_date,appt_time,active),FOREIGN KEY(user_id) REFERENCES users(user_id),FOREIGN KEY(doctor_id) REFERENCES doctors(doctor_id)) ENGINE=InnoDB;
CREATE TABLE login_attempts(attempt_id INT AUTO_INCREMENT PRIMARY KEY,email VARCHAR(150) NOT NULL,ip VARCHAR(45) NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(email,ip)) ENGINE=InnoDB;
