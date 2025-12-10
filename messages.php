<?php
require __DIR__ . '/db.php';

// CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name !== '' && $email !== '' && $message !== '') {
        $stmt = $pdo->prepare('INSERT INTO messages(name,email,message) VALUES(?,?,?)');
        $stmt->execute([$name, $email, $message]);
        header('Location: messages.php');
        exit;
    }
}

// READ (only when explicitly requested, to avoid exposing all feedback publicly)
$rows = [];
if (isset($_GET['manage']) && $_GET['manage'] === '1') {
  $rows = $pdo->query('SELECT * FROM messages ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Contact / Feedback</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="navbar/navbar.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="CSS/style.css">
  <style>
    /* Layout + contrast helpers */
    body { margin: 0; background: #000; }
    #feedback { position: relative; overflow: visible; min-height: 100vh; padding-bottom: 4.5rem; background-repeat: no-repeat; background-size: cover; background-position: center; }
    #feedback::before { content: ""; position: absolute; inset: 0; background: rgba(0,0,0,0.35); pointer-events: none; }
    .feedback-container { position: relative; z-index: 1; max-width: 1000px; margin: 5.5rem auto 3rem; padding: 1rem 2rem; }
    /* Ensure content clears the fixed navbar */
    header[style] + .feedback-container, #feedback .feedback-container { padding-top: 1rem; }
    .title-article { color: #fff; text-shadow: 0 2px 10px rgba(0,0,0,0.4); margin-top: .25rem; }
    .feedback-title { font-size: 2rem; font-weight: 700; color: #fff; letter-spacing: .5px; margin: 0 0 .5rem; text-shadow: 0 1px 8px rgba(0,0,0,0.35); }
    .subtitle { color: #e9e9e9; margin-bottom: 1.25rem; text-shadow: 0 1px 6px rgba(0,0,0,0.3); }
    .card-box { background: rgba(255,255,255,0.9); border-radius: 10px; box-shadow: 0 6px 18px rgba(0,0,0,0.08); padding: 1.25rem; }
    .feedback-form { display: grid; gap: .85rem; margin-bottom: 1.5rem; }
    .feedback-form input, .feedback-form textarea { font-family: 'Poppins', sans-serif; font-size: 1rem; color: #222; padding: .65rem .8rem; border: 1px solid #ddd; border-radius: 8px; background: #fff; }
    .feedback-form textarea { resize: vertical; }
    .feedback-form button { align-self: start; padding: .7rem 1.2rem; border: none; border-radius: 8px; background: #ef8c24; color: #fff; font-weight: 600; letter-spacing: .3px; cursor: pointer; transition: transform .08s ease, background .2s ease; }
    .feedback-form button:hover { background: #ff9a3a; }
    .feedback-form button:active { transform: scale(0.98); }
    .table-title { font-size: 1.25rem; font-weight: 600; color: #fff; margin: 1rem 0 .5rem; text-shadow: 0 1px 6px rgba(0,0,0,0.3); }
    table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.06); }
    th, td { border-bottom: 1px solid #eee; padding: .75rem .9rem; text-align: left; color: #222; }
    th { background: #f7f7f7; color: #333; font-weight: 600; }
    tr:last-child td { border-bottom: none; }
    a.edit-link { color: #ef8c24; font-weight: 600; text-decoration: none; }
    a.edit-link:hover { text-decoration: underline; }
    .notice { color: #666; }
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
      <h1 class="feedback-title">We'd love to hear from you</h1>
      <p class="subtitle">Share your thoughts, suggestions, or questions. Your feedback helps us improve.</p>
      <form class="feedback-form card-box" method="post">
      <input name="name" placeholder="Your name" required>
      <input name="email" type="email" placeholder="Your email" required>
      <textarea name="message" placeholder="Your message" rows="4" required></textarea>
        <button type="submit">Submit Feedback</button>
    </form>

      <?php if (!empty($rows)): ?>
        <div class="table-title">Messages</div>
        <table>
        <tr>
          <th>ID</th><th>Name</th><th>Email</th><th>Message</th><th>Status</th><th>Created</th><th>Actions</th>
        </tr>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['id']) ?></td>
            <td><?= htmlspecialchars($r['name']) ?></td>
            <td><?= htmlspecialchars($r['email']) ?></td>
            <td><?= htmlspecialchars($r['message']) ?></td>
            <td><?= htmlspecialchars($r['status']) ?></td>
            <td><?= htmlspecialchars($r['created_at']) ?></td>
              <td><a class="edit-link" href="message_edit.php?id=<?= urlencode($r['id']) ?>">Edit</a></td>
          </tr>
        <?php endforeach; ?>
      </table>
      <?php else: ?>
        <p class="notice">We received your feedback. Thank you!</p>
    <?php endif; ?>
    </div>
  </section>
  <script src="navbar/navbar.js"></script>
</body>
</html>
