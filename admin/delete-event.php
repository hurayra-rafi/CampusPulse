<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/events.php');
verify_csrf();
$id = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
if ($id) {
    $stmt = db()->prepare('DELETE FROM events WHERE id = ?');
    $stmt->execute([$id]);
    flash($stmt->rowCount() ? 'success' : 'info', $stmt->rowCount() ? 'Event and its registration records were deleted.' : 'Event not found.');
} else flash('error', 'Invalid event selection.');
redirect('admin/events.php');
