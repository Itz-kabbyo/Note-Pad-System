<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}
require_once 'db.php';

$db = getDB();
$user_id = $_SESSION['user_id'];
$action = $_GET['action'] ?? 'new';
$id = $_GET['id'] ?? null;
$error = '';
$note = ['title' => '', 'content' => '', 'is_public' => 0];

if ($action === 'delete' && $id) {
    $stmt = $db->prepare("DELETE FROM notes WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    header('Location: index.php');
    exit;
}

if ($action === 'edit' && $id) {
    $stmt = $db->prepare("SELECT * FROM notes WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    $note = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$note) { header('Location: index.php'); exit; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $is_public = isset($_POST['is_public']) ? 1 : 0;

    if (!$title || !$content) {
        $error = 'Title এবং content দিতে হবে।';
    } else {
        $share_token = $is_public ? bin2hex(random_bytes(16)) : null;

        if ($id) {
            $stmt = $db->prepare("UPDATE notes SET title=?, content=?, is_public=?, share_token=?, updated_at=CURRENT_TIMESTAMP WHERE id=? AND user_id=?");
            $stmt->execute([$title, $content, $is_public, $share_token, $id, $user_id]);
        } else {
            $stmt = $db->prepare("INSERT INTO notes (user_id, title, content, is_public, share_token) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $title, $content, $is_public, $share_token]);
        }
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $id ? 'Edit' : 'New' ?> Note</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar">
    <a href="index.php" class="nav-brand">← ফিরে যাও</a>
    <span style="color:white"><?= $id ? 'Note Edit করো' : 'নতুন Note লিখো' ?></span>
</nav>

<div class="container">
    <?php if ($error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="note-form">
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" value="<?= htmlspecialchars($note['title']) ?>"
                   placeholder="Note এর title" required autofocus>
        </div>
        <div class="form-group">
            <label>Content</label>
            <textarea name="content" rows="15" placeholder="Note লিখো এখানে..." required><?= htmlspecialchars($note['content']) ?></textarea>
        </div>
        <div class="form-group checkbox-group">
            <label>
                <input type="checkbox" name="is_public" <?= $note['is_public'] ? 'checked' : '' ?>>
                Public করো (Share link তৈরি হবে)
            </label>
        </div>
        <div class="form-actions">
            <a href="index.php" class="btn">Cancel</a>
            <button type="submit" class="btn btn-primary">💾 Save করো</button>
        </div>
    </form>
</div>
<script src="js/app.js"></script>
</body>
</html>
