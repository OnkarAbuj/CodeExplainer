<?php
// download.php
require_once __DIR__ . '/includes/config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$type = isset($_GET['type']) ? $_GET['type'] : 'doc';

if ($id <= 0) {
    die("Invalid id");
}

$stmt = $mysqli->prepare("SELECT id, filename, language, level, focus, tone, display_language, code, explanation, created_at FROM code_contents WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if (!$row) die("Not found");

$base_name = ($row['filename'] ?: "code_{$row['id']}");

if ($type === 'txt') {
    header('Content-Type: text/plain; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $base_name . '.txt"');
    echo "File: " . $row['filename'] . PHP_EOL;
    echo "Language: " . $row['language'] . PHP_EOL;
    echo "Level: " . $row['level'] . PHP_EOL;
    echo "Focus: " . $row['focus'] . PHP_EOL;
    echo "Created: " . $row['created_at'] . PHP_EOL . PHP_EOL;
    echo "=== EXPLANATION ===" . PHP_EOL . PHP_EOL;
    echo $row['explanation'] . PHP_EOL . PHP_EOL;
    echo "=== CODE ===" . PHP_EOL . PHP_EOL;
    echo $row['code'];
    exit;
}

// default: doc (HTML file that opens in Word)
$filename = $base_name . '.doc';
header("Content-Type: application/msword; charset=UTF-8");
header('Content-Disposition: attachment; filename="' . $filename . '"');

$html = "<html><head><meta charset='UTF-8'></head><body>";
$html .= "<h2>Code Explanation — " . htmlspecialchars($row['filename']) . "</h2>";
$html .= "<p><strong>Language:</strong> " . htmlspecialchars($row['language']) . " &nbsp; | &nbsp; <strong>Level:</strong> " . htmlspecialchars($row['level']) . " &nbsp; | &nbsp; <strong>Focus:</strong> " . htmlspecialchars($row['focus']) . "</p>";
$html .= "<h3>Explanation</h3><pre style='white-space:pre-wrap;font-family:Arial'>" . htmlspecialchars($row['explanation']) . "</pre>";
$html .= "<h3>Code</h3><pre style='background:#f4f4f4;padding:8px;border-radius:6px'>" . htmlspecialchars($row['code']) . "</pre>";
$html .= "<p style='font-size:12px;color:#666'>Exported from Code Explainer</p>";
$html .= "</body></html>";

echo $html;
exit;
