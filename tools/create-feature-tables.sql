-- Feature tables for Alerts/Scorecard (computed), Certificates, Follow-ups
-- Run after tools/create-tables.sql

USE BMS;

CREATE TABLE IF NOT EXISTS household_followups (
    followup_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    household_id INT UNSIGNED NOT NULL,
    member_id INT UNSIGNED NULL,
    visit_date DATE NOT NULL,
    findings TEXT NULL,
    next_visit_date DATE NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Pending',
    created_by VARCHAR(100) NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (followup_id),
    KEY idx_followups_household (household_id),
    KEY idx_followups_next_visit (next_visit_date),
    KEY idx_followups_status (status),
    CONSTRAINT fk_followups_household
        FOREIGN KEY (household_id) REFERENCES households(household_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_followups_member
        FOREIGN KEY (member_id) REFERENCES family_members(member_id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS certificates (
    certificate_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    household_id INT UNSIGNED NOT NULL,
    member_id INT UNSIGNED NULL,
    certificate_type VARCHAR(60) NOT NULL,
    purpose VARCHAR(255) NOT NULL,
    control_no VARCHAR(60) NOT NULL,
    issued_by VARCHAR(150) NULL,
    issued_at DATETIME NOT NULL,
    remarks TEXT NULL,
    PRIMARY KEY (certificate_id),
    UNIQUE KEY uq_certificates_control_no (control_no),
    KEY idx_certificates_household (household_id),
    KEY idx_certificates_issued_at (issued_at),
    CONSTRAINT fk_certificates_household
        FOREIGN KEY (household_id) REFERENCES households(household_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_certificates_member
        FOREIGN KEY (member_id) REFERENCES family_members(member_id)
        ON DELETE SET NULL
) ENGINE=InnoDB;
