CREATE DATABASE IF NOT EXISTS BMS
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE BMS;

CREATE TABLE users (
    user_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    uname VARCHAR(100) NOT NULL UNIQUE,
    passwd VARCHAR(255) NOT NULL,
    PRIMARY KEY (user_id)
) ENGINE=InnoDB;

CREATE TABLE households (
    household_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    household_no VARCHAR(100) NOT NULL,
    house_status VARCHAR(100) NULL,
    drainage VARCHAR(100) NULL,
    fence VARCHAR(100) NULL,
    dwelling_type VARCHAR(100) NULL,
    meralco TINYINT(1) NOT NULL DEFAULT 0,
    telephone TINYINT(1) NOT NOT NULL DEFAULT 0,
    toilet_type VARCHAR(100) NULL,
    salt_type VARCHAR(100) NULL,
    PRIMARY KEY (household_id),
    UNIQUE KEY uq_household_no (household_no)
) ENGINE=InnoDB;

CREATE TABLE families (
    family_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    household_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (family_id),
    CONSTRAINT fk_families_household
        FOREIGN KEY (household_id) REFERENCES households(household_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE family_members (
    member_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    family_id INT UNSIGNED NOT NULL,
    relationship VARCHAR(100) NULL,
    full_name VARCHAR(255) NOT NULL,
    date_of_birth DATE NULL,
    occupation VARCHAR(255) NULL,
    income VARCHAR(100) NULL,
    immunization VARCHAR(100) NULL,
    feeding_method VARCHAR(100) NULL,
    PRIMARY KEY (member_id),
    CONSTRAINT fk_family_members_family
        FOREIGN KEY (family_id) REFERENCES families(family_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE maternal_health (
    maternal_health_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    member_id INT UNSIGNED NOT NULL,
    is_pregnant TINYINT(1) NOT NULL DEFAULT 0,
    lmp DATE NULL,
    edd DATE NULL,
    PRIMARY KEY (maternal_health_id),
    CONSTRAINT fk_maternal_health_member
        FOREIGN KEY (member_id) REFERENCES family_members(member_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE household_water_sources (
    household_water_source_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    household_id INT UNSIGNED NOT NULL,
    water_source VARCHAR(255) NOT NULL,
    PRIMARY KEY (household_water_source_id),
    CONSTRAINT fk_water_household
        FOREIGN KEY (household_id) REFERENCES households(household_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE household_food_production (
    household_food_production_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    household_id INT UNSIGNED NOT NULL,
    production_type VARCHAR(255) NOT NULL,
    PRIMARY KEY (household_food_production_id),
    CONSTRAINT fk_food_household
        FOREIGN KEY (household_id) REFERENCES households(household_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE hospitalizations (
    hospitalization_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    household_id INT UNSIGNED NOT NULL,
    hospitalization_date DATE NULL,
    reason TEXT NOT NULL,
    PRIMARY KEY (hospitalization_id),
    CONSTRAINT fk_hospitalizations_household
        FOREIGN KEY (household_id) REFERENCES households(household_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE family_deaths (
    death_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    household_id INT UNSIGNED NOT NULL,
    member_name VARCHAR(255) NOT NULL,
    death_date DATE NULL,
    details TEXT NULL,
    PRIMARY KEY (death_id),
    CONSTRAINT fk_deaths_household
        FOREIGN KEY (household_id) REFERENCES households(household_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE family_planning (
    family_planning_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    family_id INT UNSIGNED NOT NULL,
    method VARCHAR(255) NOT NULL,
    date_started DATE NULL,
    date_of_ligation DATE NULL,
    PRIMARY KEY (family_planning_id),
    CONSTRAINT fk_family_planning_family
        FOREIGN KEY (family_id) REFERENCES families(family_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE DATABASE IF NOT EXISTS BMS
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE BMS;

CREATE TABLE users (
    user_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    uname VARCHAR(100) NOT NULL UNIQUE,
    passwd VARCHAR(255) NOT NULL,
    PRIMARY KEY (user_id)
) ENGINE=InnoDB;

CREATE TABLE households (
    household_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    household_no VARCHAR(100) NOT NULL,
    house_status VARCHAR(100) NULL,
    drainage VARCHAR(100) NULL,
    fence VARCHAR(100) NULL,
    dwelling_type VARCHAR(100) NULL,
    meralco TINYINT(1) NOT NULL DEFAULT 0,
    telephone TINYINT(1) NOT NOT NULL DEFAULT 0,
    toilet_type VARCHAR(100) NULL,
    salt_type VARCHAR(100) NULL,
    PRIMARY KEY (household_id),
    UNIQUE KEY uq_household_no (household_no)
) ENGINE=InnoDB;

CREATE TABLE families (
    family_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    household_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (family_id),
    CONSTRAINT fk_families_household
        FOREIGN KEY (household_id) REFERENCES households(household_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE family_members (
    member_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    family_id INT UNSIGNED NOT NULL,
    relationship VARCHAR(100) NULL,
    full_name VARCHAR(255) NOT NULL,
    date_of_birth DATE NULL,
    occupation VARCHAR(255) NULL,
    income VARCHAR(100) NULL,
    immunization VARCHAR(100) NULL,
    feeding_method VARCHAR(100) NULL,
    PRIMARY KEY (member_id),
    CONSTRAINT fk_family_members_family
        FOREIGN KEY (family_id) REFERENCES families(family_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE maternal_health (
    maternal_health_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    member_id INT UNSIGNED NOT NULL,
    is_pregnant TINYINT(1) NOT NULL DEFAULT 0,
    lmp DATE NULL,
    edd DATE NULL,
    PRIMARY KEY (maternal_health_id),
    CONSTRAINT fk_maternal_health_member
        FOREIGN KEY (member_id) REFERENCES family_members(member_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE household_water_sources (
    household_water_source_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    household_id INT UNSIGNED NOT NULL,
    water_source VARCHAR(255) NOT NULL,
    PRIMARY KEY (household_water_source_id),
    CONSTRAINT fk_water_household
        FOREIGN KEY (household_id) REFERENCES households(household_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE household_food_production (
    household_food_production_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    household_id INT UNSIGNED NOT NULL,
    production_type VARCHAR(255) NOT NULL,
    PRIMARY KEY (household_food_production_id),
    CONSTRAINT fk_food_household
        FOREIGN KEY (household_id) REFERENCES households(household_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE hospitalizations (
    hospitalization_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    household_id INT UNSIGNED NOT NULL,
    hospitalization_date DATE NULL,
    reason TEXT NOT NULL,
    PRIMARY KEY (hospitalization_id),
    CONSTRAINT fk_hospitalizations_household
        FOREIGN KEY (household_id) REFERENCES households(household_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE family_deaths (
    death_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    household_id INT UNSIGNED NOT NULL,
    member_name VARCHAR(255) NOT NULL,
    death_date DATE NULL,
    details TEXT NULL,
    PRIMARY KEY (death_id),
    CONSTRAINT fk_deaths_household
        FOREIGN KEY (household_id) REFERENCES households(household_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE family_planning (
    family_planning_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    family_id INT UNSIGNED NOT NULL,
    method VARCHAR(255) NOT NULL,
    date_started DATE NULL,
    date_of_ligation DATE NULL,
    PRIMARY KEY (family_planning_id),
    CONSTRAINT fk_family_planning_family
        FOREIGN KEY (family_id) REFERENCES families(family_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;