<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pdo = db();
$stats = [
    'events' => (int) $pdo->query("SELECT COUNT(*) FROM events WHERE status = 'published'")->fetchColumn(),
    'students' => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn(),
    'registrations' => (int) $pdo->query("SELECT COUNT(*) FROM registrations WHERE status = 'active'")->fetchColumn(),
];
$recent = $pdo->query("SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id AND r.status = 'active') AS registered_count FROM events e ORDER BY e.event_date DESC LIMIT 6")->fetchAll();
$page_title = 'Admin studio';
require __DIR__ . '/../includes/header.php';
?>
<section class="admin-welcome"><div><div class="eyebrow dark-eyebrow"><span class="eyebrow-line"></span> CAMPUSPULSE CONTROL ROOM</div><h1>Good afternoon,<br><em>event curator.</em></h1><p>Keep the campus calendar fresh and the community in the loop.</p></div><a class="button button-primary" href="<?= e(url('admin/event-form.php')) ?>">＋ Create an event</a></section>
<section class="admin-stats"><div><span>LIVE EVENTS</span><strong><?= $stats['events'] ?></strong><small>Published in the calendar</small></div><div><span>STUDENT ACCOUNTS</span><strong><?= $stats['students'] ?></strong><small>Community members</small></div><div><span>ACTIVE SIGN-UPS</span><strong><?= $stats['registrations'] ?></strong><small>Seats currently reserved</small></div></section>
<section class="admin-content"><div class="admin-section-heading"><div><div class="eyebrow dark-eyebrow"><span class="eyebrow-line"></span> CONTENT MANAGEMENT</div><h2>Event <em>overview.</em></h2></div><a class="text-link dark-link" href="<?= e(url('admin/events.php')) ?>">Manage all events ↗</a></div><div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>EVENT</th><th>DATE</th><th>REGISTRATIONS</th><th>STATUS</th><th></th></tr></thead><tbody><?php foreach ($recent as $event): ?><tr><td><strong><?= e($event['title']) ?></strong><small><?= e($event['category']) ?> · <?= e($event['venue']) ?></small></td><td><?= e(format_date($event['event_date'], 'M j, Y')) ?></td><td><?= (int)$event['registered_count'] ?> / <?= (int)$event['capacity'] ?></td><td><span class="status-pill <?= $event['status'] === 'published' ? 'status-active' : 'status-cancelled' ?>"><?= e(ucfirst($event['status'])) ?></span></td><td><a class="table-action" href="<?= e(url('admin/event-form.php?id=' . (int)$event['id'])) ?>">Edit ↗</a></td></tr><?php endforeach; ?></tbody></table></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
