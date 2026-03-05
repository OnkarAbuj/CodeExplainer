<?php
// download.php
require_once __DIR__ . '/includes/config.php';

if (!isset($_GET['id']) || !isset($_GET['type'])) {
    die("Invalid request.");
}

$id   = intval($_GET['id']);
$type = $_GET['type']; // txt or doc

// fetch from DB
$stmt = $mysqli->prepare("SELECT filename, language, level, focus, tone, display_language, code, explanation, created_at 
                          FROM code_contents WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    die("Record not found.");
}

$filename    = $data['filename'] ?: "pasted_code";
$language    = $data['language'];
$level       = $data['level'];
$focus       = $data['focus'];
$tone        = $data['tone'];
$disp_lang   = $data['display_language'];
$code        = $data['code'];
$explanation = $data['explanation'];
$created_at  = $data['created_at'];

// Prepare export content
$content = "Code Explainer Export\n";
$content .= "======================\n\n";
$content .= "Filename: " . $filename . "\n";
$content .= "Language Detected: " . $language . "\n";
$content .= "Level: " . $level . "\n";
$content .= "Focus: " . ($focus ?: "—") . "\n";
$content .= "Tone: " . $tone . "\n";
$content .= "Output Language: " . $disp_lang . "\n";
$content .= "Created At: " . $created_at . "\n\n";
$content .= "=== Explanation ===\n";
$content .= $explanation . "\n\n";
$content .= "=== Original Code ===\n";
$content .= $code . "\n";

// Handle download type
if ($type === "txt") {
    header("Content-Type: text/plain");
    header("Content-Disposition: attachment; filename=\"explanation_$id.txt\"");
    echo $content;
} elseif ($type === "doc") {
    header("Content-Type: application/msword");
    header("Content-Disposition: attachment; filename=\"explanation_$id.doc\"");
    echo "<html><body><pre>" . htmlspecialchars($content) . "</pre></body></html>";
} else {
    die("Invalid download type.");
}
