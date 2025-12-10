<?php
require __DIR__ . '/db.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM messages WHERE id=?');
$stmt->execute([$id]);
$msg = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$msg) { http_response_code(404); exit('Not found'); }

// UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);
    $status = trim($_POST['status']);
    $u = $pdo->prepare('UPDATE messages SET name=?, email=?, message=?, status=? WHERE id=?');
    $u->execute([$name, $email, $message, $status, $id]);
    header('Location: messages.php');
    exit;
}

// DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $d = $pdo->prepare('DELETE FROM messages WHERE id=?');
    $d->execute([$id]);
    header('Location: messages.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Message</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="navbar/navbar.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="CSS/style.css">
  <style>
    /* Match the contact/feedback page aesthetics */
    html, body { height: 100%; }
    body { margin: 0; background: #000; }
    #feedback { position: relative; overflow: visible; min-height: 100vh; padding-bottom: 4rem; background-repeat: no-repeat; background-size: cover; background-position: center; }
    #feedback::before { content: ""; position: absolute; inset: 0; background: rgba(0,0,0,0.35); pointer-events: none; }
    .feedback-container { position: relative; z-index: 1; max-width: 900px; margin: 5.5rem auto 3rem; padding: 1rem 2rem; }
    .title-article { color: #fff; text-shadow: 0 2px 10px rgba(0,0,0,0.4); margin-top: .25rem; }
    .feedback-title { font-size: 2rem; font-weight: 700; color: #fff; letter-spacing: .5px; margin: 0 0 .75rem; text-shadow: 0 1px 8px rgba(0,0,0,0.35); }
    .card-box { background: rgba(255,255,255,0.9); border-radius: 10px; box-shadow: 0 6px 18px rgba(0,0,0,0.08); padding: 1.25rem; }
    form { display: grid; gap: .85rem; }
    input, textarea, select { font-family: 'Poppins', sans-serif; font-size: 1rem; color: #222; padding: .65rem .8rem; border: 1px solid #ddd; border-radius: 8px; background: #fff; }
    textarea { resize: vertical; }
    .actions { display: flex; gap: .5rem; }
    .actions button { padding: .6rem 1rem; border: none; border-radius: 8px; background: #ef8c24; color: #fff; font-weight: 600; cursor: pointer; }
    .actions button:hover { background: #ff9a3a; }
    .actions a { align-self: center; color: #ef8c24; font-weight: 600; text-decoration: none; }
    .actions a:hover { text-decoration: underline; }
    .spacer { height: 0; }
  </style>
  
</head>
<body>
  <header style="z-index: 1000;">
    <div id="navbar-placeholder"></div>
  </header>
  <section id="feedback" class="article-section">
    <header style="height: 3.375rem;"></header>
    <div class="feedback-container">
      <div class="title-article">CONTACT / FEEDBACK</div>
      <h1 class="feedback-title">Edit Message #<?= htmlspecialchars($msg['id']) ?></h1>
      <form class="card-box" method="post">
        <input name="name" value="<?= htmlspecialchars($msg['name']) ?>" required>
        <input name="email" type="email" value="<?= htmlspecialchars($msg['email']) ?>" required>
        <textarea name="message" rows="4" required><?= htmlspecialchars($msg['message']) ?></textarea>
        <select name="status">
          <?php $statuses = ['new','reviewed','closed']; foreach ($statuses as $s): ?>
            <option value="<?= $s ?>" <?= $msg['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
          <?php endforeach; ?>
        </select>
        <div class="actions">
          <button type="submit" name="update">Update</button>
          <button type="submit" name="delete" onclick="return confirm('Delete this message?')">Delete</button>
          <a href="messages.php">Back</a>
        </div>
      </form>
      <div class="spacer"></div>
    </div>
  </section>
  <script src="navbar/navbar.js"></script>
</body>
</html>
