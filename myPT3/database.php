<?php

/**
 * Database Configuration
 *
 * Copy this file's settings into your environment.
 * NEVER put real credentials here — use environment variables or a local .env file.
 *
 * For local development, create a file called `.env.local` (git-ignored) and
 * set the variables below, or simply hard-code them ONLY on your own machine.
 */

$servername = getenv('DB_HOST') ?: "localhost";
$username   = getenv('DB_USER') ?: "your_db_username";
$password   = getenv('DB_PASS') ?: "your_db_password";
$dbname     = getenv('DB_NAME') ?: "your_db_name";

?>
