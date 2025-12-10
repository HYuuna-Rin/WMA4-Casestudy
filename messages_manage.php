<?php
require __DIR__ . '/db.php';
$rows = $pdo->query('SELECT * FROM messages ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Feedback Management</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="navbar/navbar.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="CSS/style.css">
  <style>
    /* Match contact/feedback page aesthetics */
    html, body { height: 100%; }
    body { margin: 0; background: #000; }
    #feedback { position: relative; min-height: 100vh; padding-bottom: 4rem; background-repeat: no-repeat; background-size: cover; background-position: center; }
    #feedback::before { content: ""; position: absolute; inset: 0; background: rgba(0,0,0,0.35); pointer-events: none; }
    .feedback-container { position: relative; z-index: 1; max-width: 1000px; margin: 5.5rem auto 3rem; padding: 1rem 2rem; }
    .title-article { color: #fff; text-shadow: 0 2px 10px rgba(0,0,0,0.4); margin-top: .25rem; }
    .feedback-title { font-size: 2rem; font-weight: 700; color: #fff; letter-spacing: .5px; margin: 0 0 .5rem; text-shadow: 0 1px 8px rgba(0,0,0,0.35); }
    .subtitle { color: #e9e9e9; margin-bottom: 1.25rem; text-shadow: 0 1px 6px rgba(0,0,0,0.3); }
    .card-box { background: rgba(255,255,255,0.9); border-radius: 10px; box-shadow: 0 6px 18px rgba(0,0,0,0.08); padding: 1.25rem; }
    /* Table styling aligned with messages.php */
    table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.06); }
    th, td { border-bottom: 1px solid #eee; padding: .75rem .9rem; text-align: left; color: #222; }
    th { background: #f7f7f7; color: #333; font-weight: 600; }
    tr:last-child td { border-bottom: none; }
    a.edit-link { color: #ef8c24; font-weight: 600; text-decoration: none; }
    a.edit-link:hover { text-decoration: underline; }
    .notice { color: #e9e9e9; }
    /* Remove stray white gap below by ensuring footer spacing isn't added */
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
      <h1 class="feedback-title">Feedback Management</h1>
      <p class="subtitle">Admin view of submitted messages. This page is not linked in the navbar.</p>
      <div class="card-box">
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
      </div>
      <div class="spacer"></div>
    </div>
  </section>
  <script src="navbar/navbar.js"></script>
</body>
</html>
