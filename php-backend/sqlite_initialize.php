<?php
require_once __DIR__ . '/config.php';

if (!defined('USE_SQLITE') || !USE_SQLITE) {
    return;
}

if (!file_exists(SQLITE_DB_FILE)) {
    $db = new SQLite3(SQLITE_DB_FILE);
    $db->exec('CREATE TABLE IF NOT EXISTS admin (id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT NOT NULL UNIQUE, password TEXT NOT NULL, full_name TEXT NOT NULL)');
    $db->exec('CREATE TABLE IF NOT EXISTS students (id INTEGER PRIMARY KEY AUTOINCREMENT, full_name TEXT NOT NULL, email TEXT NOT NULL UNIQUE, phone TEXT, password TEXT NOT NULL, course TEXT, department TEXT, address TEXT, gender TEXT, created_at TEXT DEFAULT CURRENT_TIMESTAMP)');
    $db->exec('CREATE TABLE IF NOT EXISTS rooms (id INTEGER PRIMARY KEY AUTOINCREMENT, room_number TEXT NOT NULL UNIQUE, room_type TEXT NOT NULL, capacity INTEGER NOT NULL, occupied INTEGER DEFAULT 0, rent REAL DEFAULT 0.0, status TEXT DEFAULT "Available")');
    $db->exec('CREATE TABLE IF NOT EXISTS room_allocations (id INTEGER PRIMARY KEY AUTOINCREMENT, student_id INTEGER NOT NULL, room_id INTEGER NOT NULL, allocated_at TEXT DEFAULT CURRENT_TIMESTAMP)');
    $db->exec('CREATE TABLE IF NOT EXISTS complaints (id INTEGER PRIMARY KEY AUTOINCREMENT, student_id INTEGER NOT NULL, title TEXT NOT NULL, description TEXT NOT NULL, status TEXT DEFAULT "Pending", created_at TEXT DEFAULT CURRENT_TIMESTAMP)');
    $db->exec('CREATE TABLE IF NOT EXISTS visitors (id INTEGER PRIMARY KEY AUTOINCREMENT, student_id INTEGER NOT NULL, visitor_name TEXT NOT NULL, phone TEXT, purpose TEXT, visit_date TEXT NOT NULL, created_at TEXT DEFAULT CURRENT_TIMESTAMP)');
    $db->exec('CREATE TABLE IF NOT EXISTS fees (id INTEGER PRIMARY KEY AUTOINCREMENT, student_id INTEGER NOT NULL, amount REAL NOT NULL, due_date TEXT, status TEXT DEFAULT "Pending", created_at TEXT DEFAULT CURRENT_TIMESTAMP)');
    $db->exec('CREATE TABLE IF NOT EXISTS notices (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT NOT NULL, message TEXT NOT NULL, created_at TEXT DEFAULT CURRENT_TIMESTAMP)');
    $db->exec('INSERT OR IGNORE INTO admin (username, password, full_name) VALUES ("admin", "admin123", "System Admin")');
    $db->exec('INSERT OR IGNORE INTO students (full_name, email, phone, password, course, department, address, gender) VALUES ("John Customer", "customer@example.com", "9876543210", "customer123", "BCA", "Computer Science", "Main Street", "Male")');
    $db->exec('INSERT OR IGNORE INTO rooms (room_number, room_type, capacity, occupied, rent, status) VALUES ("A101", "Single", 1, 0, 1500.0, "Available")');
    $db->exec('INSERT OR IGNORE INTO rooms (room_number, room_type, capacity, occupied, rent, status) VALUES ("A102", "Double", 2, 1, 2500.0, "Occupied")');
    $db->exec('INSERT OR IGNORE INTO rooms (room_number, room_type, capacity, occupied, rent, status) VALUES ("B201", "Single", 1, 0, 1800.0, "Available")');
    $db->exec('INSERT OR IGNORE INTO notices (title, message) VALUES ("Welcome", "The hostel portal is now live.")');
    $db->close();
}
