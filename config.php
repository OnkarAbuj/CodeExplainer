<?php
// includes/config.php
// Adjust DB credentials if needed
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');      // default XAMPP root has empty password
define('DB_NAME', 'codeexplainer');

// Optional: Add your OpenAI API key if you want AI-generated explanations.
// If empty, the fallback explainer will be used.
define('OPENAI_API_KEY', ''); // <-- PUT YOUR KEY HERE (or leave empty)
define('OPENAI_MODEL', 'gpt-4o-mini'); // change if you use a different model name

// Start session (so it works with your login system if you already have one)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Create mysqli connection
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_errno) {
    die("MySQL connection failed: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error);
}
