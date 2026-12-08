<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('index.php');
$errors = [];
$name = $email = $studentId = '';

// Handle form submission using POST method for user signup
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $studentId = trim($_POST['student_id'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name === '' || text_length($name) < 2 || text_length($name) > 100) $errors[] = 'Enter your name (2–100 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if ($studentId === '' || text_length($studentId) > 40) $errors[] = 'Enter your student ID.';
    if (strlen($password) < 8) $errors[] = 'Your password must contain at least 8 characters.';
    if (!$errors) {
        try {
            $stmt = db()->prepare("INSERT INTO users (name, email, student_id, password, role) VALUES (?, ?, ?, ?, 'student')");
            $stmt->execute([$name, $email, $studentId, password_hash($password, PASSWORD_DEFAULT)]);
            $userId = (int) db()->lastInsertId();
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => $userId, 'name' => $name, 'email' => $email, 'role' => 'student'];
            flash('success', 'Welcome to CampusPulse. Your account is ready!');
            redirect('index.php');
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') $errors[] = 'That email address or student ID is already registered.';
            else $errors[] = 'We could not create your account. Please try again.';
        }
    }
}
$page_title = 'Create your account';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-layout"><div class="auth-aside"><div class="eyebrow"><span class="pulse-dot"></span> YOUR CAMPUS, IN SYNC</div><h1>Show up for<br><em>what's next.</em></h1><p>Find events that spark your curiosity, meet people who share it, and make your campus years count.</p><div class="auth-aside-art"><span>✳</span><b>MORE THAN<br>A TIMETABLE.</b><small>DISCOVER · CONNECT · GROW</small></div></div>
<div class="auth-card"><span class="auth-step">01 / JOIN THE COMMUNITY</span><h2>Create your <em>account.</em></h2><p class="auth-subtitle">A few details and you're in.</p>
<?php if ($errors): ?><div class="form-errors"><?php foreach ($errors as $error): ?><p>• <?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<form method="post" class="form-stack"><input type="hidden" name="_token" value="<?= e(csrf_token()) ?>"><label>Full name<input type="text" name="name" value="<?= e($name) ?>" placeholder="e.g. Samira Rahman" maxlength="100" required></label><label>Student ID<input type="text" name="student_id" value="<?= e($studentId) ?>" placeholder="Your university ID" maxlength="40" required></label><label>University email<input type="email" name="email" value="<?= e($email) ?>" placeholder="you@university.edu" required></label><label>Password<input type="password" name="password" placeholder="At least 8 characters" minlength="8" required></label><button class="button button-primary full-width" type="submit">Create my account <span>↗</span></button></form><p class="auth-switch">Already part of the community? <a href="<?= e(url('login.php')) ?>">Sign in</a></p><p class="privacy-note">By joining, you agree to use CampusPulse respectfully. Your details are used only for event access and account management.</p></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
