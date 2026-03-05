<?php
// index.php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$notice = '';
$explanation = '';
$stored_id = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // user_id from your login system; if none, default 0.
    $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

    // form inputs
    $level = $_POST['level'] ?? 'beginner';
    $focus = trim($_POST['focus'] ?? '');
    $tone = $_POST['tone'] ?? 'formal';
    $display_language = $_POST['language'] ?? 'english';

    $code = '';
    $filename = '';

    // If file uploaded -> read it
    if (!empty($_FILES['code_file']['name']) && $_FILES['code_file']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['py','php','js','java','c','cpp','cc','txt','h'];
        $filename = basename($_FILES['code_file']['name']);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $notice = "File type not allowed. Allowed: " . implode(", ", $allowed);
        } else {
            $tmp = $_FILES['code_file']['tmp_name'];
            $code = file_get_contents($tmp);
        }
    }

    // Or if user pasted code in textarea
    if (empty($code) && !empty($_POST['code_textarea'])) {
        $code = $_POST['code_textarea'];
        $filename = ''; // none
    }

    if (empty($code)) {
        $notice = $notice ?: "No code provided. Upload a supported file or paste code in textarea.";
    } else {
        // detect language
        $language = detect_language($filename, $code);

        // create explanation (AI if key set, else fallback)
        // 🔥 FIX: now passing $display_language as 6th argument
        $explanation = generate_explanation($code, $language, $level, $focus, $tone, $display_language);

        // store into DB
        $stmt = $mysqli->prepare("INSERT INTO code_contents (user_id, filename, language, level, focus, tone, display_language, code, explanation) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            $notice = "Prepare failed: " . $mysqli->error;
        } else {
            $stmt->bind_param('issssssss', $user_id, $filename, $language, $level, $focus, $tone, $display_language, $code, $explanation);
            $stmt->execute();
            if ($stmt->errno) {
                $notice = "Insert failed: " . $stmt->error;
            } else {
                $stored_id = $stmt->insert_id;
                $notice = "Saved & explained (ID: $stored_id).";
            }
            $stmt->close();
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Code Explainer — GravityWrite</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.8.0/styles/default.min.css">
<style>
  /* minimal styles (kept similar to your design) */
  body{font-family: "Segoe UI", Tahoma, sans-serif;background:#f8fafc;color:#333}
  header{display:flex;align-items:center;justify-content:space-between;padding:18px 40px;background:#fff;border-bottom:1px solid #e5e7eb}
  .logo{display:flex;align-items:center;color:#4a73f3;font-weight:700}
  .container{max-width:1000px;margin:30px auto;padding:0 18px}
  .card{background:#fff;border-radius:12px;padding:24px;box-shadow:0 6px 18px rgba(0,0,0,0.06)}
  label{font-weight:600;margin-bottom:6px;display:block}
  input[type=file], textarea, select, input[type=text]{width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;margin-bottom:14px}
  .btn{background:#4a73f3;color:#fff;padding:12px;border-radius:8px;border:none;font-weight:700;width:100%;cursor:pointer}
  pre.codebox{background:#0b1020;color:#e6edf3;padding:14px;border-radius:8px;overflow:auto;max-height:420px}
  .meta{font-size:14px;color:#666;margin-bottom:10px}
  .notice{padding:10px;border-radius:8px;background:#fff9c4;margin-bottom:12px}
  .actions{display:flex;gap:8px}
  @media(max-width:600px){header{padding:12px} .container{margin:16px}}
</style>
</head>
<body>
<header>
  <div class="logo">
    <img src="https://img.icons8.com/ios-filled/40/4a73f3/source-code.png" alt="" style="height:26px;margin-right:8px"/>
    <div>Code Explainer <small style="color:#333;margin-left:8px;font-weight:600">Code Explainer</small></div>
  </div>
</header>

<div class="container">
  <div class="card">
    <h2 style="text-align:center">Code Explainer</h2>
    <p style="text-align:center;color:#555">Upload a code file or paste code below. Choose the explanation level and optional settings.</p>

    <?php if ($notice): ?>
      <div class="notice"><?= htmlspecialchars($notice) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <label>💻 Upload code file (or leave empty to paste below)</label>
      <input type="file" name="code_file" accept=".py,.php,.js,.java,.c,.cpp,.cc,.h,.txt">

      <label>Or paste code here</label>
      <textarea name="code_textarea" rows="8" placeholder="Paste code here (optional)"></textarea>

      <label>🤔 Explanation level</label>
      <select name="level" required>
        <option value="beginner">Beginner</option>
        <option value="intermediate">Intermediate</option>
        <option value="advanced">Advanced</option>
      </select>

      <label>🔍 Focus (optional)</label>
      <input type="text" name="focus" placeholder="What should explanation focus on (e.g. recursion, memory, algorithm)">

      <div style="display:flex;gap:12px;margin-bottom:12px">
        <div style="flex:1;">
          <label>Tone</label>
          <select name="tone">
            <option value="formal">Formal</option>
            <option value="casual">Casual</option>
            <option value="detailed">Detailed</option>
            <option value="short">Short</option>
          </select>
        </div>
        <div style="flex:1;">
          <label>Explanation Language</label>
          <select name="language">
            <option value="english">English</option>
            <option value="hindi">Hindi</option>
            <option value="marathi">Marathi</option>
          </select>
        </div>
      </div>

      <button class="btn" type="submit">Create Content ➝</button>
    </form>
  </div>

  <?php if (!empty($explanation)): ?>
    <div class="card" style="margin-top:18px">
      <div class="meta">
        <strong>Detected language:</strong> <?= htmlspecialchars($language) ?> |
        <strong>Level:</strong> <?= htmlspecialchars($level) ?> |
        <strong>Focus:</strong> <?= htmlspecialchars($focus ?: '—') ?>
      </div>

      <h3>Explanation</h3>
      <div style="white-space:pre-wrap;line-height:1.6;padding:8px;border-radius:8px;background:#fbfdff;border:1px solid #eef2ff">
        <?= nl2br(htmlspecialchars($explanation)) ?>
      </div>

      <h3 style="margin-top:16px">Code</h3>
      <pre class="codebox"><code><?php echo htmlspecialchars($code); ?></code></pre>

      <div style="margin-top:12px" class="actions">
        <?php if ($stored_id): ?>
          <a href="download.php?id=<?= $stored_id ?>&type=doc" class="btn" style="width:auto;padding:10px 14px;text-decoration:none;display:inline-block">Download .doc</a>
          <a href="download.php?id=<?= $stored_id ?>&type=txt" class="btn" style="width:auto;padding:10px 14px;text-decoration:none;display:inline-block">Download .txt</a>
        <?php else: ?>
          <small style="color:#777">Save & explanation must be successful to enable downloads.</small>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>

  <!-- List recent submissions (optional) -->
  <div class="card" style="margin-top:18px">
    <h3>Recent explanations</h3>
    <?php
      $res = $mysqli->query("SELECT id, filename, language, level, created_at FROM code_contents ORDER BY created_at DESC LIMIT 6");
      if ($res && $res->num_rows) {
        echo "<ul>";
        while ($r = $res->fetch_assoc()) {
          $display = $r['filename'] ?: '[pasted code]';
          echo "<li style='margin:6px 0'><a href='download.php?id={$r['id']}&type=txt' style='color:#4a73f3;text-decoration:none'>#" . $r['id'] . " — " . htmlspecialchars($display) . "</a> — " . htmlspecialchars($r['language']) . " — " . htmlspecialchars($r['level']) . " — <small style='color:#666'>" . $r['created_at'] . "</small></li>";
        }
        echo "</ul>";
      } else {
        echo "<p style='color:#666'>No submissions yet.</p>";
      }
    ?>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.8.0/highlight.min.js"></script>
<script>hljs.highlightAll();</script>
</body>
</html>
