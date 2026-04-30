<?php
require_once 'db.php';

$token = $_GET['token'] ?? '';
if (!$token) { die('Invalid link'); }

$db = getDB();
$stmt = $db->prepare("SELECT notes.*, users.username FROM notes JOIN users ON notes.user_id = users.id WHERE share_token = ? AND is_public = 1");
$stmt->execute([$token]);
$note = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$note) { die('Note পাওয়া যায়নি বা public করা হয়নি।'); }
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($note['title']) ?> - Note Sharing</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar">
    <div class="nav-brand">📝 Note Sharing</div>
    <a href="auth.php" class="btn btn-sm" style="color:white;border-color:rgba(255,255,255,0.4)">Login করো</a>
</nav>

<div class="container">
    <div class="shared-note">
        <div class="shared-meta">
            <span>👤 <?= htmlspecialchars($note['username']) ?> লিখেছেন</span>
            <span>📅 <?= date('d M Y', strtotime($note['created_at'])) ?></span>
        </div>
        <h1><?= htmlspecialchars($note['title']) ?></h1>
        <div class="shared-content">
            <?= nl2br(htmlspecialchars($note['content'])) ?>
        </div>
    </div>
</div>
</body>
</html>
