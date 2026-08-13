-- ============================================================
-- Student Study Hub — Database Schema
-- Run this once in phpMyAdmin (or `mysql -u root -p < schema.sql`)
-- before submitting the registration form.
-- ============================================================

CREATE DATABASE IF NOT EXISTS studyhub_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE studyhub_db;

CREATE TABLE IF NOT EXISTS students (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  firstname     VARCHAR(60)  NOT NULL,
  lastname      VARCHAR(60)  NOT NULL,
  dob           DATE         NOT NULL,
  gender        VARCHAR(10)  NOT NULL,
  email         VARCHAR(120) NOT NULL,
  phone         VARCHAR(30)  NOT NULL,
  address       VARCHAR(200) NOT NULL,
  studentid     VARCHAR(40)  NOT NULL,
  level         VARCHAR(40)  NOT NULL,
  subjects      VARCHAR(150) NULL,
  username      VARCHAR(40)  NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  reason        TEXT         NULL,
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_email (email)
) ENGINE=InnoDB;
