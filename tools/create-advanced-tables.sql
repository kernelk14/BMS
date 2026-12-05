-- Advanced features: predictive risk snapshots, care-path cases, data quality issues
-- Run after tools/create-tables.sql and tools/create-feature-tables.sql

USE BMS;

CREATE TABLE IF NOT EXISTS risk_snapshots (
    snapshot_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    household_id INT UNSIGNED NOT NULL,
    risk_score INT NOT NULL DEFAULT 0,
    risk_level VARCHAR(20) NOT NULL DEFAULT 'Low',
    alert_count INT NOT NULL DEFAULT 0,
    reason_summary TEXT NULL,
    snapshot_date DATE NOT NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (snapshot_id),
    KEY idx_risk_household_date (household_id, snapshot_date),
    KEY idx_risk_level (risk_level),
    CONSTRAINT fk_risk_household
        FOREIGN KEY (household_id) REFERENCES households(household_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS care_cases (
    case_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    household_id INT UNSIGNED NOT NULL,
    member_id INT UNSIGNED NULL,
    case_type VARCHAR(60) NOT NULL,
    severity VARCHAR(20) NOT NULL DEFAULT 'Medium',
    status VARCHAR(20) NOT NULL DEFAULT 'Open',
    source_alert VARCHAR(60) NULL,
    title VARCHAR(255) NOT NULL,
    recommended_action TEXT NULL,
    due_date DATE NULL,
    outcome VARCHAR(255) NULL,
    notes TEXT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    closed_at DATETIME NULL,
    PRIMARY KEY (case_id),
    KEY idx_cases_household (household_id),
    KEY idx_cases_status (status),
    KEY idx_cases_due (due_date),
    KEY idx_cases_type (case_type),
    CONSTRAINT fk_cases_household
        FOREIGN KEY (household_id) REFERENCES households(household_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_cases_member
        FOREIGN KEY (member_id) REFERENCES family_members(member_id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS data_quality_issues (
    issue_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    entity_type VARCHAR(40) NOT NULL,
    entity_id INT UNSIGNED NULL,
    household_id INT UNSIGNED NULL,
    severity VARCHAR(20) NOT NULL DEFAULT 'Medium',
    status VARCHAR(20) NOT NULL DEFAULT 'Open',
    issue_key VARCHAR(120) NOT NULL,
    title VARCHAR(255) NOT NULL,
    details TEXT NULL,
    detected_at DATETIME NOT NULL,
    resolved_at DATETIME NULL,
    PRIMARY KEY (issue_id),
    UNIQUE KEY uq_quality_issue_key (issue_key),
    KEY idx_quality_status (status),
    KEY idx_quality_household (household_id),
    KEY idx_quality_severity (severity)
) ENGINE=InnoDB;
