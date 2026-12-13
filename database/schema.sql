-- Esquema de referencia para MariaDB 10.11 / InnoDB (incluido en XAMPP).
-- Compatible con MySQL 8.0.19+; en Laravel usar las migraciones de database/migrations.

CREATE TABLE patients (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  document_type VARCHAR(12) NOT NULL,
  document_number VARCHAR(30) NOT NULL,
  first_name VARCHAR(80) NOT NULL,
  last_name VARCHAR(80) NOT NULL,
  patient_type VARCHAR(20) NOT NULL,
  gender VARCHAR(20) NULL,
  birth_date DATE NULL,
  email VARCHAR(150) NULL,
  phone VARCHAR(30) NULL,
  address VARCHAR(180) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY patients_document_unique (document_type, document_number),
  KEY patients_name_index (last_name, first_name)
) ENGINE=InnoDB;

CREATE TABLE specialties (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  description VARCHAR(255) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE dentists (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(80) NOT NULL,
  last_name VARCHAR(80) NOT NULL,
  professional_license VARCHAR(60) NOT NULL UNIQUE,
  phone VARCHAR(30) NULL,
  email VARCHAR(150) NULL,
  hire_date DATE NULL,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE dentist_specialty (
  dentist_id BIGINT UNSIGNED NOT NULL,
  specialty_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (dentist_id, specialty_id),
  CONSTRAINT fk_dentist_specialty_dentist FOREIGN KEY (dentist_id) REFERENCES dentists(id) ON DELETE CASCADE,
  CONSTRAINT fk_dentist_specialty_specialty FOREIGN KEY (specialty_id) REFERENCES specialties(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE offices (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  number VARCHAR(20) NOT NULL UNIQUE,
  location VARCHAR(120) NULL,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE treatments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  description TEXT NULL,
  base_price DECIMAL(12,2) NOT NULL DEFAULT 0,
  estimated_duration_minutes SMALLINT UNSIGNED NULL,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE appointment_statuses (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(30) NOT NULL UNIQUE,
  name VARCHAR(60) NOT NULL UNIQUE,
  releases_slot BOOLEAN NOT NULL DEFAULT FALSE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE supplies (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  quantity_on_hand DECIMAL(12,3) NOT NULL DEFAULT 0,
  unit_of_measure VARCHAR(30) NOT NULL,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE appointments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  patient_id BIGINT UNSIGNED NOT NULL,
  dentist_id BIGINT UNSIGNED NOT NULL,
  office_id BIGINT UNSIGNED NOT NULL,
  status_id BIGINT UNSIGNED NOT NULL,
  starts_at DATETIME NOT NULL,
  ends_at DATETIME NOT NULL,
  reason VARCHAR(255) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_appointments_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE RESTRICT,
  CONSTRAINT fk_appointments_dentist FOREIGN KEY (dentist_id) REFERENCES dentists(id) ON DELETE RESTRICT,
  CONSTRAINT fk_appointments_office FOREIGN KEY (office_id) REFERENCES offices(id) ON DELETE RESTRICT,
  CONSTRAINT fk_appointments_status FOREIGN KEY (status_id) REFERENCES appointment_statuses(id) ON DELETE RESTRICT,
  CONSTRAINT chk_appointments_valid_interval CHECK (ends_at > starts_at),
  KEY appointments_patient_range_index (patient_id, starts_at, ends_at),
  KEY appointments_dentist_range_index (dentist_id, starts_at, ends_at),
  KEY appointments_office_range_index (office_id, starts_at, ends_at),
  KEY appointments_status_start_index (status_id, starts_at)
) ENGINE=InnoDB;

CREATE TABLE clinical_records (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  appointment_id BIGINT UNSIGNED NOT NULL UNIQUE,
  diagnosis TEXT NULL,
  clinical_notes LONGTEXT NULL,
  recorded_at DATETIME NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_clinical_records_appointment FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE appointment_treatments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  appointment_id BIGINT UNSIGNED NOT NULL,
  treatment_id BIGINT UNSIGNED NOT NULL,
  quantity DECIMAL(8,2) NOT NULL DEFAULT 1,
  unit_price_charged DECIMAL(12,2) NOT NULL,
  observations TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_appointment_treatments_appointment FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE RESTRICT,
  CONSTRAINT fk_appointment_treatments_treatment FOREIGN KEY (treatment_id) REFERENCES treatments(id) ON DELETE RESTRICT,
  KEY appointment_treatments_lookup_index (appointment_id, treatment_id)
) ENGINE=InnoDB;

CREATE TABLE appointment_treatment_supplies (
  appointment_treatment_id BIGINT UNSIGNED NOT NULL,
  supply_id BIGINT UNSIGNED NOT NULL,
  quantity_used DECIMAL(12,3) NOT NULL,
  PRIMARY KEY (appointment_treatment_id, supply_id),
  CONSTRAINT fk_appointment_treatment_supplies_detail FOREIGN KEY (appointment_treatment_id) REFERENCES appointment_treatments(id) ON DELETE CASCADE,
  CONSTRAINT fk_appointment_treatment_supplies_supply FOREIGN KEY (supply_id) REFERENCES supplies(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO appointment_statuses (code, name, releases_slot, created_at, updated_at) VALUES
('scheduled', 'Programada', FALSE, NOW(), NOW()),
('completed', 'Realizada', FALSE, NOW(), NOW()),
('cancelled', 'Cancelada', TRUE, NOW(), NOW()),
('no_show', 'No asistió', FALSE, NOW(), NOW());