<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/whatsapp.php';

$error = '';
if (isset($_GET['logout'])) { unset($_SESSION['is_admin']); header('Location: admin.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals(csrf_token(), $_POST['csrf'] ?? '')) { http_response_code(419); exit('Invalid token'); }

    if (isset($_POST['password'])) {                                   // admin login
        if (hash_equals(ADMIN_PASSWORD, (string)$_POST['password'])) { session_regenerate_id(true); $_SESSION['is_admin'] = true; header('Location: admin.php'); exit; }
        $error = 'Wrong password.'; usleep(600000);
    } elseif (!empty($_SESSION['is_admin']) && isset($_POST['resend'])) { // resend an enquiry to WhatsApp
        $st = db()->prepare('SELECT * FROM enquiries WHERE id = ?'); $st->execute([(int)$_POST['resend']]);
        if ($q = $st->fetch()) {
            $text = "🌴 *Enquiry (resent)* – " . SITE_NAME . "\nRef: {$q['reference']}\nName: {$q['name']}\nMobile: " . pretty_phone($q['phone'])
                  . "\nStay: {$q['checkin']} → {$q['checkout']}\nGuests: {$q['guests']}\nRoom: {$q['room']}\nMeals: {$q['meal_plan']}"
                  . ($q['message'] ? "\nRequests: {$q['message']}" : '');
            $r = notify_owner('enquiry', $text);
            db()->prepare('UPDATE enquiries SET wa_status = ? WHERE id = ?')->execute([$r['sent'] ? 'sent' : 'not_sent', $q['id']]);
            $_SESSION['admin_msg'] = $r['sent'] ? 'Sent to WhatsApp.' : 'Not sent automatically (' . $r['status'] . '). Check CALLMEBOT_APIKEY in config.php.';
        }
        header('Location: admin.php'); exit;
    }
}

$isAdmin = !empty($_SESSION['is_admin']);
$tab = $_GET['tab'] ?? 'enquiries';
$msg = $_SESSION['admin_msg'] ?? ''; unset($_SESSION['admin_msg']);
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Staff · <?= e(SITE_NAME) ?></title><link rel="stylesheet" href="css/admin.css"></head><body>
<?php if (!$isAdmin): ?>
  <form method="post" class="login-box">
    <h1>Staff login</h1><p>Blue Horizon Beach Resort</p>
    <?php if ($error): ?><div class="err"><?= e($error) ?></div><?php endif; ?>
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="password" name="password" placeholder="Admin password" required autofocus>
    <button>Log in</button><a href="index.php">← Back to website</a>
  </form>
<?php else:
  $counts = [
    'enquiries' => (int)db()->query('SELECT COUNT(*) FROM enquiries')->fetchColumn(),
    'guests'    => (int)db()->query('SELECT COUNT(*) FROM guests')->fetchColumn(),
    'log'       => (int)db()->query('SELECT COUNT(*) FROM notifications')->fetchColumn(),
  ]; ?>
  <header class="bar"><b>🌴 Blue Horizon · Staff</b>
    <nav>
      <a class="<?= $tab === 'enquiries' ? 'on' : '' ?>" href="?tab=enquiries">Enquiries (<?= $counts['enquiries'] ?>)</a>
      <a class="<?= $tab === 'guests' ? 'on' : '' ?>" href="?tab=guests">Guests (<?= $counts['guests'] ?>)</a>
      <a class="<?= $tab === 'log' ? 'on' : '' ?>" href="?tab=log">WhatsApp log (<?= $counts['log'] ?>)</a>
      <a href="index.php">Website</a><a href="?logout=1">Logout</a>
    </nav></header>
  <main>
    <?php if ($msg): ?><div class="ok"><?= e($msg) ?></div><?php endif; ?>
    <?php if (CALLMEBOT_APIKEY === '' && !WHATSAPP_CLOUD_ENABLED): ?>
      <div class="warn"><b>Automatic WhatsApp is not switched on yet.</b> Guests are shown a "Send on WhatsApp" button and everything is saved here. To make it fully automatic, add your CallMeBot key in <code>config.php</code> (steps are in README.md).</div>
    <?php endif; ?>

    <?php if ($tab === 'enquiries'): $rows = db()->query('SELECT * FROM enquiries ORDER BY id DESC LIMIT 300')->fetchAll(); ?>
      <h1>Enquiries</h1>
      <div class="wrap"><table><thead><tr><th>Ref</th><th>Guest</th><th>Stay</th><th>Room &amp; meals</th><th>Requests</th><th>WhatsApp</th><th></th></tr></thead><tbody>
      <?php foreach ($rows as $r): ?>
        <tr><td><b><?= e($r['reference']) ?></b><small><?= e($r['created_at']) ?></small></td>
            <td><?= e($r['name']) ?><small><?= e(pretty_phone($r['phone'])) ?><?= $r['email'] ? ' · ' . e($r['email']) : '' ?></small></td>
            <td><?= e($r['checkin']) ?> → <?= e($r['checkout']) ?><small><?= e($r['guests']) ?> guest(s)</small></td>
            <td><?= e($r['room']) ?><small><?= e($r['meal_plan']) ?></small></td>
            <td><?= e($r['message'] ?: '—') ?></td>
            <td><span class="pill <?= $r['wa_status'] === 'sent' ? 'g' : 'o' ?>"><?= $r['wa_status'] === 'sent' ? 'Sent' : 'Not sent' ?></span></td>
            <td class="act"><a target="_blank" rel="noopener" href="<?= e(wa_link("Hello {$r['name']}, thank you for your enquiry (Ref {$r['reference']}) at " . SITE_NAME . ".", $r['phone'])) ?>">Reply</a>
              <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><button name="resend" value="<?= (int)$r['id'] ?>">Resend</button></form></td></tr>
      <?php endforeach; if (!$rows) echo '<tr><td colspan="7" class="empty">No enquiries yet.</td></tr>'; ?>
      </tbody></table></div>

    <?php elseif ($tab === 'guests'): $rows = db()->query('SELECT * FROM guests ORDER BY id DESC LIMIT 500')->fetchAll(); ?>
      <h1>Registered guests</h1>
      <div class="wrap"><table><thead><tr><th>Name</th><th>Mobile</th><th>Joined</th><th>Last login</th></tr></thead><tbody>
      <?php foreach ($rows as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= e(pretty_phone($r['phone'])) ?></td><td><?= e($r['created_at']) ?></td><td><?= e($r['last_login'] ?: '—') ?></td></tr><?php endforeach;
      if (!$rows) echo '<tr><td colspan="4" class="empty">No guests yet.</td></tr>'; ?></tbody></table></div>

    <?php else: $rows = db()->query('SELECT * FROM notifications ORDER BY id DESC LIMIT 200')->fetchAll(); ?>
      <h1>WhatsApp log</h1>
      <div class="wrap"><table><thead><tr><th>Time</th><th>Type</th><th>Via</th><th>Status</th><th>Message</th></tr></thead><tbody>
      <?php foreach ($rows as $r): ?><tr><td><?= e($r['created_at']) ?></td><td><?= e($r['kind']) ?></td><td><?= e($r['via']) ?></td>
        <td><span class="pill <?= $r['status'] === 'sent' ? 'g' : 'o' ?>"><?= e($r['status']) ?></span></td><td class="pre"><?= e($r['body']) ?></td></tr><?php endforeach;
      if (!$rows) echo '<tr><td colspan="5" class="empty">Nothing logged yet.</td></tr>'; ?></tbody></table></div>
    <?php endif; ?>
  </main>
<?php endif; ?>
</body></html>
