<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/events.php');
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
$title = trim($_POST['title'] ?? '');
$category = trim($_POST['category'] ?? '');
$description = trim($_POST['description'] ?? '');
$venue = trim($_POST['venue'] ?? '');
$organizer = trim($_POST['organizer'] ?? '');
$start = trim($_POST['event_date'] ?? '');
$end = trim($_POST['end_date'] ?? '');
$capacity = filter_input(INPUT_POST, 'capacity', FILTER_VALIDATE_INT);
$status = trim($_POST['status'] ?? 'published');
$categories = ['Technology', 'Career', 'Culture', 'Sports', 'Workshop', 'Community'];
$errors = [];
if ($title === '' || text_length($title) > 150) $errors[] = 'Enter an event title (up to 150 characters).';
if (!in_array($category, $categories, true)) $errors[] = 'Choose a valid category.';
if ($description === '' || text_length($description) > 3000) $errors[] = 'Enter a description (up to 3,000 characters).';
if ($venue === '' || text_length($venue) > 180) $errors[] = 'Enter a venue (up to 180 characters).';
if ($organizer === '' || text_length($organizer) > 120) $errors[] = 'Enter an organiser (up to 120 characters).';
$startDate = DateTime::createFromFormat('Y-m-d\TH:i', $start);
$endDate = $end !== '' ? DateTime::createFromFormat('Y-m-d\TH:i', $end) : null;
if (!$startDate) $errors[] = 'Choose a valid start date and time.';
if ($end !== '' && !$endDate) $errors[] = 'Choose a valid end date and time.';
if ($startDate && $endDate && $endDate <= $startDate) $errors[] = 'The end time must be later than the start time.';
if (!$capacity || $capacity < 1 || $capacity > 100000) $errors[] = 'Capacity must be between 1 and 100,000.';
if (!in_array($status, ['published', 'draft'], true)) $errors[] = 'Choose a valid publication status.';
if ($id && $capacity && $capacity > 0) {
    $activeStmt = db()->prepare("SELECT COUNT(*) FROM registrations WHERE event_id = ? AND status = 'active'");
    $activeStmt->execute([$id]);
    $activeCount = (int) $activeStmt->fetchColumn();
    if ($capacity < $activeCount) $errors[] = 'Capacity cannot be lower than the current ' . $activeCount . ' active registrations.';
}
if ($errors) {
    flash('error', implode(' ', $errors));
    redirect($id ? 'admin/event-form.php?id=' . $id : 'admin/event-form.php');
}
try {
    if ($id) {
        $stmt = db()->prepare('UPDATE events SET title=?, category=?, description=?, venue=?, organizer=?, event_date=?, end_date=?, capacity=?, status=?, updated_at=NOW() WHERE id=?');
        $stmt->execute([$title, $category, $description, $venue, $organizer, $startDate->format('Y-m-d H:i:s'), $endDate?->format('Y-m-d H:i:s'), $capacity, $status, $id]);
        flash('success', 'Event details updated.');
    } else {
        $stmt = db()->prepare('INSERT INTO events (title,category,description,venue,organizer,event_date,end_date,capacity,status) VALUES (?,?,?,?,?,?,?,?,?)');
        $stmt->execute([$title, $category, $description, $venue, $organizer, $startDate->format('Y-m-d H:i:s'), $endDate?->format('Y-m-d H:i:s'), $capacity, $status]);
        flash('success', 'Your event is now in the calendar.');
    }
} catch (PDOException $exception) {
    error_log('CampusPulse event save error: ' . $exception->getMessage());
    flash('error', 'The event could not be saved. Please try again.');
}
redirect('admin/events.php');
