-- Optional sample employees (run after schema.sql)
USE ems_db;

INSERT IGNORE INTO employees (first_name,last_name,email,phone,job_title,salary,hire_date,department_id) VALUES
    ('Ali','Raza','ali.raza0@example.com','03001810111','Recruiter',80000.00,'2019-06-19',2),
    ('Ayesha','Khan','ayesha.khan1@example.com','03001629072','Sales Executive',85000.00,'2024-07-03',5),
    ('Bilal','Ahmed','bilal.ahmed2@example.com','03008122250','DevOps Engineer',75000.00,'2019-04-21',1),
    ('Fatima','Javed','fatima.javed3@example.com','03007655194','DevOps Engineer',75000.00,'2021-01-18',1),
    ('Hamza','Sheikh','hamza.sheikh4@example.com','03003420198','Finance Analyst',230000.00,'2019-10-10',3),
    ('Hira','Hussain','hira.hussain5@example.com','03004151952','HR Officer',175000.00,'2019-09-23',2),
    ('Imran','Malik','imran.malik6@example.com','03004455413','Sales Executive',215000.00,'2024-06-15',5),
    ('Khadija','Javed','khadija.javed7@example.com','03006029255','Content Writer',135000.00,'2020-12-25',4),
    ('Omar','Ahmed','omar.ahmed8@example.com','03006037344','DevOps Engineer',225000.00,'2025-06-24',1),
    ('Sana','Siddiqui','sana.siddiqui9@example.com','03002980815','Accountant',220000.00,'2024-03-25',3),
    ('Usman','Raza','usman.raza10@example.com','03008074924','Recruiter',70000.00,'2019-09-19',2),
    ('Zainab','Raza','zainab.raza11@example.com','03009332820','Finance Analyst',245000.00,'2025-02-27',3),
    ('Ahmed','Malik','ahmed.malik12@example.com','03002090518','Finance Analyst',75000.00,'2022-11-19',3),
    ('Maryam','Siddiqui','maryam.siddiqui13@example.com','03006821782','Finance Analyst',65000.00,'2025-06-06',3),
    ('Saad','Javed','saad.javed14@example.com','03001989091','QA Engineer',125000.00,'2022-03-24',1),
    ('Noor','Ahmed','noor.ahmed15@example.com','03009330000','Content Writer',85000.00,'2020-08-13',4),
    ('Talha','Hussain','talha.hussain16@example.com','03008222954','Accountant',235000.00,'2022-12-14',3),
    ('Iqra','Raza','iqra.raza17@example.com','03003532032','Social Media Manager',85000.00,'2020-03-08',4),
    ('Danish','Ahmed','danish.ahmed18@example.com','03004059205','QA Engineer',140000.00,'2022-01-05',1),
    ('Laiba','Qureshi','laiba.qureshi19@example.com','03006345416','Account Manager',100000.00,'2018-08-28',5),
    ('Faizan','Hussain','faizan.hussain20@example.com','03007693754','Content Writer',185000.00,'2019-08-21',4),
    ('Mehwish','Qureshi','mehwish.qureshi21@example.com','03002129905','Software Engineer',125000.00,'2025-03-04',1),
    ('Rizwan','Raza','rizwan.raza22@example.com','03002717644','Sales Executive',60000.00,'2020-09-04',5),
    ('Amna','Raza','amna.raza23@example.com','03002179699','Sales Executive',125000.00,'2024-03-21',5),
    ('Shahid','Butt','shahid.butt24@example.com','03008954941','Finance Analyst',95000.00,'2019-08-15',3);
