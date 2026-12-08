<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('my-events.php');
verify_csrf();

$eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
if (!$eventId) {
    flash('error', 'Invalid event selection.');
    redirect('my-events.php');
}
$stmt = db()->prepare("UPDATE registrations SET status = 'cancelled', updated_at = NOW() WHERE user_id = ? AND event_id = ? AND status = 'active'");
$stmt->execute([current_user()['id'], $eventId]);
flash($stmt->rowCount() ? 'success' : 'info', $stmt->rowCount() ? 'Your registration has been cancelled.' : 'No active registration was found.');
redirect('my-events.php');
