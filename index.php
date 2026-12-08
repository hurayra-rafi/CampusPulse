<?php
require_once __DIR__ . '/includes/functions.php';
$pdo = db();


// Handle event registration if the form is submitted GET Method is used for search and filter, so registration is handled in a separate POST request to register-event.php
$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$categories = ['Technology', 'Career', 'Culture', 'Sports', 'Workshop', 'Community'];
$sql = "SELECT e.*,
        (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id AND r.status = 'active') AS registered_count
        FROM events e WHERE e.event_date >= NOW() AND e.status = 'published'";
$params = [];
if ($q !== '') {
    $sql .= ' AND (e.title LIKE ? OR e.description LIKE ? OR e.venue LIKE ? OR e.organizer LIKE ?)';
    $term = '%' . $q . '%';
    array_push($params, $term, $term, $term, $term);
}
if (in_array($category, $categories, true)) {
    $sql .= ' AND e.category = ?';
    $params[] = $category;
}
$sql .= ' ORDER BY e.event_date ASC LIMIT 30';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$events = $stmt->fetchAll();
$totalUpcoming = (int) $pdo->query("SELECT COUNT(*) FROM events WHERE event_date >= NOW() AND status = 'published'")->fetchColumn();
$totalRegistrations = (int) $pdo->query("SELECT COUNT(*) FROM registrations WHERE status = 'active'")->fetchColumn();
$myRegistrations = [];
if (is_logged_in()) {
    $myStmt = $pdo->prepare("SELECT event_id FROM registrations WHERE user_id = ? AND status = 'active'");
    $myStmt->execute([current_user()['id']]);
    $myRegistrations = array_map('intval', $myStmt->fetchAll(PDO::FETCH_COLUMN));
}
$page_title = 'Discover campus events';
require __DIR__ . '/includes/header.php';
?>
<section class="hero-section">
    <div class="hero-orbit orbit-one"></div>
    <div class="hero-orbit orbit-two"></div>
    <div class="hero-grid"></div>
    <div class="hero-copy">
        <div class="eyebrow"><span class="pulse-dot"></span> THE CAMPUS IS ALWAYS ON</div>
        <h1>Make room for<br><em>something</em> <span class="gradient-word">happening.</span></h1>
        <p class="hero-lede">One place for the talks, workshops, competitions and little moments that make campus life unforgettable.</p>
        <div class="hero-actions"><a class="button button-primary" href="#events">Explore what's on <span>↘</span></a><a class="text-link" href="<?= e(url(is_logged_in() ? 'my-events.php' : 'signup.php')) ?>"><?= is_logged_in() ? 'See my registrations' : 'Join the community' ?> <span>↗</span></a></div>
        <div class="hero-proof">
            <div class="proof-avatars"><span>R</span><span>A</span><span>M</span><span>+</span></div><span>Made for the curious, the creative<br>and everyone in between.</span>
        </div>
    </div>
    <div class="hero-visual" aria-label="Abstract event poster illustration">
        <div class="visual-label label-top">CAMPUS LIFE </div>
        <div class="poster-card poster-back"><span class="poster-kicker">IDEAS IN MOTION</span><span class="poster-shape"></span><span class="poster-foot">MEET · MAKE · MOVE</span></div>
        <div class="poster-card poster-front"><span class="poster-kicker">YOUR NEXT<br>CHAPTER</span>
            <div class="poster-spark">✳</div><span class="poster-big">GO<br>BEYOND<span>.</span></span><span class="poster-foot">DISCOVER WHAT'S NEXT ↗</span>
        </div>
        <div class="floating-chip chip-one"><span class="chip-icon">✦</span><span><b>New experiences</b><small>Just around the corner</small></span></div>
        <div class="floating-chip chip-two"><span class="chip-icon purple">↗</span><span><b>Meet your people</b><small>Find your next community</small></span></div>
        <div class="visual-label label-bottom">DHAKA · BANGLADESH</div>
    </div>
    <div class="hero-bottom-line"><span>SCROLL TO DISCOVER</span><span class="line"></span><span></span></div>
</section>
<section class="metrics-strip" aria-label="CampusPulse activity">
    <div><strong><?= $totalUpcoming ?> <span>+</span></strong><small>UPCOMING EXPERIENCES</small></div>
    <div><strong><?= $totalRegistrations ?> <span>+</span></strong><small>ACTIVE REGISTRATIONS</small></div>
    <div class="metrics-note"><span class="metric-star">✳</span>
        <p>There's more to university<br>than what's on your timetable.</p>
    </div>
</section>
<section class="events-section" id="events">
    <div class="section-heading">
        <div>
            <div class="eyebrow dark-eyebrow"><span class="eyebrow-line"></span> FIND YOUR NEXT THING</div>
            <h2>Happening <em>soon.</em></h2>
            <p class="section-subtitle">Good things happen when you show up.</p>
        </div>
        <div class="section-side-note">A LITTLE CURIOSITY<br>GOES A LONG WAY <span>↘</span></div>
    </div>
    <form class="event-toolbar" method="get" action="<?= e(url('index.php')) ?>#events">
        <label class="search-box"><span>⌕</span><input type="search" name="q" value="<?= e($q) ?>" placeholder="Search events, venues, topics..."><button type="submit">Search</button></label>
        <div class="filter-pills"><a class="filter-pill <?= $category === '' ? 'selected' : '' ?>" href="<?= e(url('index.php')) ?>#events">All events</a><?php foreach ($categories as $item): ?><a class="filter-pill <?= $category === $item ? 'selected' : '' ?>" href="<?= e(url('index.php?category=' . rawurlencode($item))) ?>#events"><?= e($item) ?></a><?php endforeach; ?></div>
        <?php if ($q !== '' || $category !== ''): ?><a class="clear-filters" href="<?= e(url('index.php')) ?>#events">Clear filters ×</a><?php endif; ?>
    </form>
    <?php if (!$events): ?>
        <div class="empty-state"><span>✳</span>
            <h3>No events found just yet.</h3>
            <p>Try another search or category. There's always something around the corner.</p><a class="button button-dark" href="<?= e(url('index.php')) ?>#events">See all events</a>
        </div>
    <?php else: ?>
        <div class="event-grid">
            <?php foreach ($events as $event):
                $isRegistered = in_array((int) $event['id'], $myRegistrations, true);
                $remaining = max(0, (int) $event['capacity'] - (int) $event['registered_count']);
                $fill = min(100, (int) round(((int) $event['registered_count'] / max(1, (int) $event['capacity'])) * 100));
            ?>
                <article class="event-card">
                    <a class="event-art art-<?= e(strtolower($event['category'])) ?>" href="<?= e(url('event.php?id=' . (int) $event['id'])) ?>">
                        <span class="art-top"><span><?= e(strtoupper($event['category'])) ?></span><span class="art-arrow">↗</span></span>
                        <span class="art-symbol"><?= e(category_icon($event['category'])) ?></span>
                        <span class="art-title"><?= e(strtoupper($event['title'])) ?></span>
                        <span class="art-bottom">CAMPUSPULSE / <?= str_pad((string) $event['id'], 2, '0', STR_PAD_LEFT) ?></span>
                    </a>
                    <div class="event-card-body">
                        <div class="event-date-line"><span class="date-square"><b><?= e(date('d', strtotime($event['event_date']))) ?></b><small><?= e(strtoupper(date('M', strtotime($event['event_date'])))) ?></small></span><span class="date-meta"><?= e(format_date($event['event_date'], 'l, F j')) ?><small><?= e(format_time($event['event_date'])) ?> · <?= e($event['venue']) ?></small></span></div>
                        <h3><a href="<?= e(url('event.php?id=' . (int) $event['id'])) ?>"><?= e($event['title']) ?></a></h3>
                        <p><?= e(text_excerpt($event['description'], 112)) ?></p>
                        <div class="event-card-bottom"><span class="seats-note"><i></i><?= $remaining ?> seats left</span><?php if ($isRegistered): ?><span class="registered-tag">✓ You're in</span><?php else: ?><a class="card-link" href="<?= e(url('event.php?id=' . (int) $event['id'])) ?>">Explore event <span>→</span></a><?php endif; ?></div>
                        <div class="capacity-track"><span style="width: <?= $fill ?>%"></span></div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<section class="closing-banner">
    <div class="closing-mark">✳</div>
    <div><span class="eyebrow">DON'T JUST HEAR ABOUT IT LATER</span>
        <h2>Be part of the<br><em> every ULAB Events.</em></h2>
    </div><a class="button button-light" href="<?= e(url(is_logged_in() ? 'my-events.php' : 'signup.php')) ?>"><?= is_logged_in() ? 'View my events' : 'Create your account' ?> <span>↗</span></a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>