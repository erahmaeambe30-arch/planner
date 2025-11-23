<?php
// Database connection settings
// Use environment variables when available (production),
// fall back to XAMPP defaults for local development.

$servername = getenv('DB_HOST') ?: 'localhost';
$username   = getenv('DB_USER') ?: 'root';
$password   = getenv('DB_PASS') ?: '';
$database   = getenv('DB_NAME') ?: 'wedding_planner';

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
	// In production, avoid exposing details to the browser, but
	// still log them to the PHP error log for debugging.
	 error_log('Database connection failed: ' . mysqli_connect_error());
	 die('Database connection error. Please try again later.');
}

// Optional: uncomment for debugging connection success locally
// echo "Database connected successfully!";
?>
