<?php $pageTitle = !empty($valid) ? 'Unsubscribed' : 'Invalid Link'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?= !empty($valid) ? 'Unsubscribed' : 'Invalid Unsubscribe Link' ?> · Tektrend Softwares</title>
  <link rel="icon" type="image/svg+xml" href="<?= eurl('/favicon.svg') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="<?= eurl('/assets/css/main.css') ?>">
  <style>
    body { background: #0e0e0e; color: #ffffff; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem; }
    .unsub-card {
      max-width: 62rem; width: 100%; background: #161616; border: 1px solid rgba(255,255,255,0.12);
      border-radius: 2.4rem; padding: 4rem 3.5rem; text-align: center; box-shadow: 0 30px 80px rgba(0,0,0,0.55);
    }
    .unsub-icon {
      width: 7rem; height: 7rem; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;
      font-size: 3rem; margin-bottom: 2rem;
      <?= !empty($valid) ? 'background: rgba(34,197,94,0.14); color: #86efac; border: 1px solid rgba(34,197,94,0.4);' : 'background: rgba(239,68,68,0.14); color: #fca5a5; border: 1px solid rgba(239,68,68,0.4);' ?>
    }
    .unsub-card h1 { font-family: 'Syne', sans-serif; font-size: clamp(2.6rem, 4vw, 3.6rem); font-weight: 900; margin: 0 0 1.2rem; color: #ffffff; }
    .unsub-card p { font-size: 1.5rem; line-height: 1.7; color: rgba(255,255,255,0.72); margin: 0 0 1rem; }
    .unsub-card strong { color: #ffffff; }
    .unsub-actions { margin-top: 2.5rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
    .unsub-btn {
      display: inline-flex; align-items: center; gap: 0.6rem; text-decoration: none; font-size: 1.35rem; font-weight: 700;
      padding: 1.1rem 2rem; border-radius: 10rem; background: var(--terra, #e49366); color: #0e0e0e;
    }
    .unsub-btn.secondary { background: transparent; color: #ffffff; border: 1px solid rgba(255,255,255,0.25); }
  </style>
</head>
<body>
  <main class="unsub-card" role="main">
    <?php if (!empty($valid)): ?>
      <div class="unsub-icon"><i class="fas fa-envelope-circle-check"></i></div>
      <h1><?= !empty($already) ? 'Already Unsubscribed' : 'You Are Unsubscribed' ?></h1>
      <?php if (!empty($already)): ?>
        <p><strong><?= sanitize($email) ?></strong> is already removed from our mailing list. You will not get campaign emails again.</p>
      <?php else: ?>
        <p><strong><?= sanitize($email) ?></strong> has been removed from our mailing list. You will not receive campaign emails again.</p>
      <?php endif; ?>
      <p>Changed your mind later? You can subscribe again at any time.</p>
    <?php else: ?>
      <div class="unsub-icon"><i class="fas fa-triangle-exclamation"></i></div>
      <h1>Invalid Unsubscribe Link</h1>
      <p>This link is not valid or is incomplete. Please use the unsubscribe link from the email you received.</p>
      <p>If you still get unwanted emails, contact <a href="mailto:tektrend.softwares@gmail.com" style="color: #e49366;">tektrend.softwares@gmail.com</a>.</p>
    <?php endif; ?>
    <div class="unsub-actions">
      <a href="<?= eurl('/') ?>" class="unsub-btn"><i class="fas fa-house"></i> Go to Homepage</a>
      <a href="mailto:tektrend.softwares@gmail.com" class="unsub-btn secondary"><i class="fas fa-envelope"></i> Contact Support</a>
    </div>
  </main>
</body>
</html>
