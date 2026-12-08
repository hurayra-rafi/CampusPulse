<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$event = ['title'=>'','category'=>'Technology','description'=>'','venue'=>'','organizer'=>'','event_date'=>'','end_date'=>'','capacity'=>'80','status'=>'published'];
if ($id) {
    $stmt = db()->prepare('SELECT * FROM events WHERE id = ?'); $stmt->execute([$id]); $found = $stmt->fetch();
    if (!$found) { flash('error', 'Event not found.'); redirect('admin/events.php'); }
    $event = $found;
    $event['event_date'] = date('Y-m-d\TH:i', strtotime($event['event_date']));
    $event['end_date'] = $event['end_date'] ? date('Y-m-d\TH:i', strtotime($event['end_date'])) : '';
}
$page_title = $id ? 'Edit event' : 'Create event';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-intro admin-page-intro"><div class="eyebrow dark-eyebrow"><span class="eyebrow-line"></span> ADMIN STUDIO / <?= $id ? 'EDIT' : 'CREATE' ?></div><h1><?= $id ? 'Refine the ' : 'Make it ' ?><em><?= $id ? 'details.' : 'happen.' ?></em></h1><p>Clear, accurate event information helps students decide to show up.</p></section>
<section class="admin-form-section"><form class="admin-form" method="post" action="<?= e(url('admin/save-event.php')) ?>"><input type="hidden" name="_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)($id ?? 0) ?>"><div class="form-section-label">01 / THE BASICS</div><label>Event title<input type="text" name="title" maxlength="150" value="<?= e($event['title']) ?>" placeholder="Give it a name people remember" required></label><div class="form-two-col"><label>Category<select name="category" required><?php foreach (['Technology','Career','Culture','Sports','Workshop','Community'] as $cat): ?><option value="<?= e($cat) ?>" <?= $event['category'] === $cat ? 'selected' : '' ?>><?= e($cat) ?></option><?php endforeach; ?></select></label><label>Organiser<input type="text" name="organizer" maxlength="120" value="<?= e($event['organizer']) ?>" placeholder="Club, department, or team" required></label></div><label>Description<textarea name="description" rows="5" maxlength="3000" placeholder="What will students experience?" required><?= e($event['description']) ?></textarea></label><div class="form-section-label">02 / WHEN & WHERE</div><div class="form-two-col"><label>Start date & time<input type="datetime-local" name="event_date" value="<?= e($event['event_date']) ?>" required></label><label>End date & time <span class="optional">(optional)</span><input type="datetime-local" name="end_date" value="<?= e($event['end_date']) ?>"></label></div><label>Venue<input type="text" name="venue" maxlength="180" value="<?= e($event['venue']) ?>" placeholder="Building, room, or online platform" required></label><div class="form-section-label">03 / CAPACITY & VISIBILITY</div><div class="form-two-col"><label>Maximum capacity<input type="number" name="capacity" min="1" max="100000" value="<?= e($event['capacity']) ?>" required></label><label>Publication status<select name="status"><option value="published" <?= $event['status']==='published'?'selected':'' ?>>Published</option><option value="draft" <?= $event['status']==='draft'?'selected':'' ?>>Draft</option></select></label></div><div class="admin-form-actions"><a class="text-link dark-link" href="<?= e(url('admin/events.php')) ?>">← Cancel</a><button class="button button-primary" type="submit"><?= $id ? 'Save changes' : 'Publish event' ?> <span>↗</span></button></div></form></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
