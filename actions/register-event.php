<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
verify_csrf();
$eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
if (!$eventId) {
    flash('error', 'Invalid event selection.');
    redirect('index.php');
}
$pdo = db();
try {
    $pdo->beginTransaction();
    // Lock the event row so two simultaneous requests cannot exceed its capacity.
    $eventStmt = $pdo->prepare("SELECT id, title, event_date, capacity, status FROM events WHERE id = ? FOR UPDATE");
    $eventStmt->execute([$eventId]);
    $event = $eventStmt->fetch();
    if (!$event || $event['status'] !== 'published' || strtotime($event['event_date']) <= time()) {
        $pdo->rollBack();
        flash('error', 'This event is no longer open for registration.');
        redirect('event.php?id=' . $eventId);
    }
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE event_id = ? AND status = 'active'");
    $countStmt->execute([$eventId]);
    $count = (int) $countStmt->fetchColumn();
    $existingStmt = $pdo->prepare('SELECT id, status FROM registrations WHERE user_id = ? AND event_id = ?');
    $existingStmt->execute([current_user()['id'], $eventId]);
    $existing = $existingStmt->fetch();
    if ($existing && $existing['status'] === 'active') {
        $pdo->commit();
        flash('info', 'You are already registered for this event.');
        redirect('event.php?id=' . $eventId);
    }
    if ($count >= (int) $event['capacity']) {
        $pdo->rollBack();
        flash('error', 'Sorry, this event has reached capacity.');
        redirect('event.php?id=' . $eventId);
    }
    if ($existing) {
        $update = $pdo->prepare("UPDATE registrations SET status = 'active', updated_at = NOW() WHERE id = ?");
        $update->execute([$existing['id']]);
    } else {
        $insert = $pdo->prepare("INSERT INTO registrations (user_id, event_id, status) VALUES (?, ?, 'active')");
        $insert->execute([current_user()['id'], $eventId]);
    }
    $pdo->commit();
    flash('success', 'You are registered! Your place is saved.');
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('CampusPulse registration error: ' . $exception->getMessage());
    flash('error', 'We could not complete your registration. Please try again.');
}
redirect('event.php?id=' . $eventId);
