<?php
session_start();

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'personal_homepage');

function getDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $conn->set_charset("utf8");
    return $conn;
}

// Auto-create database and tables
function initDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    if ($conn->connect_error) return;
    
    $conn->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
    $conn->select_db(DB_NAME);
    
    $conn->query("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(20) DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $conn->query("CREATE TABLE IF NOT EXISTS level (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL
    )");

    $conn->query("CREATE TABLE IF NOT EXISTS studies (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(200) NOT NULL,
        ilevel INT,
        keterangan TEXT,
        tahun_lulus YEAR,
        foto_sekolah VARCHAR(255),
        FOREIGN KEY (ilevel) REFERENCES level(id) ON DELETE SET NULL
    )");

    // Insert default admin user (password: admin123)
    $hashedPass = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT IGNORE INTO users (username, password, role) VALUES ('admin', '$hashedPass', 'admin')");

    // Insert default level data
    $conn->query("INSERT IGNORE INTO level (id, nama) VALUES (1,'TK'),(2,'SD'),(3,'SMP'),(4,'SMA'),(5,'Perguruan Tinggi')");

    $conn->close();
}

initDB();
?>
