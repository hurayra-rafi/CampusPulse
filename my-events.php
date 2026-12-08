<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$pdo = db();
$stmt = $pdo->prepare("SELECT r.status, r.created_at AS registered_at, e.* FROM registrations r JOIN events e ON e.id = r.event_id WHERE r.user_id = ? ORDER BY (r.status = 'active') DESC, e.event_date ASC");
$stmt->execute([current_user()['id']]);
$registrations = $stmt->fetchAll();
$page_title = 'My events';
require __DIR__ . '/includes/header.php';
?>
<section class="page-intro"><div class="eyebrow dark-eyebrow"><span class="eyebrow-line"></span> YOUR CAMPUS CALENDAR</div><h1>Your plans,<br><em>all in one place.</em></h1><p>Every event you have saved a seat for, right here.</p></section>
<section class="my-events-section">
<?php if (!$registrations): ?><div class="empty-state"><span>✳</span><h3>Your calendar is wide open.</h3><p>Find something that excites you and make a plan to be there.</p><a class="button button-dark" href="<?= e(url('index.php')) ?>">Explore events ↗</a></div>
<?php else: ?><div class="my-events-list"><?php foreach ($registrations as $event): ?><article class="my-event-row"><div class="my-event-date"><strong><?= e(date('d', strtotime($event['event_date']))) ?></strong><span><?= e(strtoupper(date('M', strtotime($event['event_date'])))) ?></span></div><div class="my-event-details"><span class="category-label"><?= e($event['category']) ?> · <?= e(format_date($event['event_date'], 'D, M j')) ?></span><h3><?= e($event['title']) ?></h3><p><?= e($event['venue']) ?> · <?= e(format_time($event['event_date'])) ?></p></div><div class="my-event-status"><span class="status-pill <?= $event['status'] === 'active' ? 'status-active' : 'status-cancelled' ?>"><?= $event['status'] === 'active' ? '✓ Registered' : 'Cancelled' ?></span><?php if ($event['status'] === 'active' && strtotime($event['event_date']) > time()): ?><form method="post" action="<?= e(url('actions/cancel-registration.php')) ?>" onsubmit="return confirm('Cancel your registration for this event?')"><input type="hidden" name="_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="event_id" value="<?= (int) $event['id'] ?>"><button class="plain-action" type="submit">Cancel registration</button></form><?php else: ?><a class="plain-action" href="<?= e(url('event.php?id=' . (int)$event['id'])) ?>">View event</a><?php endif; ?></div></article><?php endforeach; ?></div><?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
