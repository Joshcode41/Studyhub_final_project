<?php
/* ============================================================
   Student Study Hub — Database Connection (MySQLi)
   Edit the four values below to match your local MySQL/XAMPP
   setup, then make sure database/schema.sql has been imported.
   ============================================================ */

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "studyhub_db";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error .
        " — make sure MySQL is running and database/schema.sql has been imported.");
}

$conn->set_charset("utf8mb4");
