<?php
require_once __DIR__ . '/includes/functions.php';
$pdo = db();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id AND r.status = 'active') AS registered_count FROM events e WHERE e.id = ? AND e.status = 'published' LIMIT 1");
$stmt->execute([$id ?: 0]);
$event = $stmt->fetch();
if (!$event) {
    http_response_code(404);
    $page_title = 'Event not found';
    require __DIR__ . '/includes/header.php';
    echo '<section class="simple-state"><h1>That event has moved.</h1><p>It may have ended or been removed.</p><a class="button button-dark" href="' . e(url('index.php')) . '">Back to events</a></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}
$isRegistered = false;
if (is_logged_in()) {
    $r = $pdo->prepare("SELECT id FROM registrations WHERE user_id = ? AND event_id = ? AND status = 'active'");
    $r->execute([current_user()['id'], $event['id']]);
    $isRegistered = (bool) $r->fetchColumn();
}
$remaining = max(0, (int) $event['capacity'] - (int) $event['registered_count']);
$isPast = strtotime($event['event_date']) <= time();
$page_title = $event['title'];
require __DIR__ . '/includes/header.php';
?>
<section class="detail-hero art-<?= e(strtolower($event['category'])) ?>">
    <a class="back-link" href="<?= e(url('index.php')) ?>">← All events</a>
    <div class="detail-kicker"><span><?= e(strtoupper($event['category'])) ?></span><span>·</span><span>CURATED FOR CAMPUS</span></div>
    <div class="detail-heading">
        <div>
            <h1><?= e($event['title']) ?></h1>
            <p><?= e($event['organizer']) ?> presents an experience worth showing up for.</p>
        </div>
        <div class="detail-symbol"><?= e(category_icon($event['category'])) ?></div>
    </div>
    <div class="detail-art-meta"><span>✳ CAMPUSPULSE EVENT / <?= str_pad((string) $event['id'], 2, '0', STR_PAD_LEFT) ?></span><span>MAKE IT COUNT ↗</span></div>
</section>
<section class="detail-layout">
    <div class="detail-main">
        <div class="eyebrow dark-eyebrow"><span class="eyebrow-line"></span> THE STORY</div>
        <h2>Come for the <em>experience.</em></h2>
        <p class="detail-description"><?= nl2br(e($event['description'])) ?></p>
        <div class="detail-organizer"><span class="organizer-avatar">✦</span><span><small>ORGANISED BY</small><strong><?= e($event['organizer']) ?></strong></span></div>
    </div>
    <aside class="registration-panel">
        <div class="panel-topline"><span>YOUR EVENT PASS</span><span class="live-dot"></span></div>
        <div class="pass-date"><strong><?= e(date('d', strtotime($event['event_date']))) ?></strong><span><?= e(strtoupper(date('M Y', strtotime($event['event_date'])))) ?></span></div>
        <div class="pass-info"><small>DATE & TIME</small><strong><?= e(format_date($event['event_date'], 'l, F j, Y')) ?></strong><span><?= e(format_time($event['event_date'])) ?><?= !empty($event['end_date']) ? ' – ' . e(format_time($event['end_date'])) : '' ?></span></div>
        <div class="pass-info"><small>LOCATION</small><strong><?= e($event['venue']) ?></strong></div>
        <div class="pass-capacity">
            <div><small>AVAILABLE SEATS</small><strong><?= $remaining ?> <span>/ <?= (int) $event['capacity'] ?></span></strong></div>
            <div class="capacity-track"><span style="width: <?= min(100, (int) round(((int)$event['registered_count'] / max(1, (int)$event['capacity'])) * 100)) ?>%"></span></div>
        </div>
        <?php if ($isPast): ?><div class="notice-box">Registration for this event has closed.</div>
        <?php elseif ($isRegistered): ?><div class="success-box">✓ You're on the list. See you there!</div>
            <form method="post" action="<?= e(url('actions/cancel-registration.php')) ?>"><input type="hidden" name="_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="event_id" value="<?= (int) $event['id'] ?>"><button class="button button-outline full-width" type="submit">Cancel my registration</button></form>
        <?php elseif ($remaining <= 0): ?><div class="notice-box">This event is fully booked.</div>
        <?php elseif (!is_logged_in()): ?><a class="button button-primary full-width" href="<?= e(url('login.php')) ?>">Sign in to register <span>↗</span></a>
            <p class="panel-footnote">New to CampusPulse? <a href="<?= e(url('signup.php')) ?>">Create an account</a></p>
        <?php else: ?><form method="post" action="<?= e(url('actions/register-event.php')) ?>"><input type="hidden" name="_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="event_id" value="<?= (int) $event['id'] ?>"><button class="button button-primary full-width" type="submit">Reserve my place <span>↗</span></button></form>
            <p class="panel-footnote">Free registration · One place per student</p><?php endif; ?>
    </aside>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>