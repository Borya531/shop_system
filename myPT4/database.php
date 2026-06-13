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

$servername = getenv('DB_HOST') ?: "lrgs.ftsm.ukm.my";
$username   = getenv('DB_USER') ?: "a199589";
$password   = getenv('DB_PASS') ?: "tinypurplebird";
$dbname     = getenv('DB_NAME') ?: "a199589";

?>
