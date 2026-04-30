<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}
require_once 'db.php';

$db = getDB();
$user_id = $_SESSION['user_id'];

$search = trim($_GET['search'] ?? '');
if ($search) {
    $stmt = $db->prepare("SELECT * FROM notes WHERE user_id = ? AND (title LIKE ? OR content LIKE ?) ORDER BY updated_at DESC");
    $stmt->execute([$user_id, "%$search%", "%$search%"]);
} else {
    $stmt = $db->prepare("SELECT * FROM notes WHERE user_id = ? ORDER BY updated_at DESC");
    $stmt->execute([$user_id]);
}
$notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Notes</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar">
    <div class="nav-brand">📝 Note Sharing</div>
    <div class="nav-user">
        <span>👋 <?= htmlspecialchars($_SESSION['username']) ?></span>
        <a href="auth.php?action=logout" class="btn btn-sm">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="toolbar">
        <form method="GET" class="search-form">
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="note খুঁজো...">
            <button type="submit" class="btn">🔍</button>
        </form>
        <a href="notes.php?action=new" class="btn btn-primary">+ নতুন Note</a>
    </div>

    <?php if (empty($notes)): ?>
        <div class="empty-state">
            <p>📭 কোনো note নেই। প্রথম note লিখো!</p>
            <a href="notes.php?action=new" class="btn btn-primary">Note লিখো</a>
        </div>
    <?php else: ?>
        <div class="notes-grid">
            <?php foreach ($notes as $note): ?>
            <div class="note-card">
                <div class="note-header">
                    <h3><?= htmlspecialchars($note['title']) ?></h3>
                    <?php if ($note['is_public']): ?>
                        <span class="badge public">🔗 Public</span>
                    <?php endif; ?>
                </div>
                <p class="note-preview"><?= htmlspecialchars(substr($note['content'], 0, 150)) ?>...</p>
                <div class="note-footer">
                    <small><?= date('d M Y', strtotime($note['updated_at'])) ?></small>
                    <div class="note-actions">
                        <a href="notes.php?action=edit&id=<?= $note['id'] ?>">✏️ Edit</a>
                        <?php if ($note['is_public'] && $note['share_token']): ?>
                            <a href="share.php?token=<?= $note['share_token'] ?>" target="_blank">🔗 Share</a>
                        <?php endif; ?>
                        <a href="notes.php?action=delete&id=<?= $note['id'] ?>"
                           onclick="return confirm('Delete করবে?')" class="text-danger">🗑️ Delete</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<script src="js/app.js"></script>
</body>
</html>
