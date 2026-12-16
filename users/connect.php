<?php
// Start the session if it isn't already running
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection (settings live in db_config.php in the project root)
require_once __DIR__ . '/../db_config.php';
