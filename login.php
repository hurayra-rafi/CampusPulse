<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('index.php');
$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = db()->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        unset($user['password']);
        $_SESSION['user'] = $user;
        flash('success', 'Welcome back, ' . explode(' ', $user['name'])[0] . '.');
        redirect('index.php');
    }
    $error = 'The email or password does not match our records.';
}
$page_title = 'Sign in';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-layout"><div class="auth-aside"><div class="eyebrow"><span class="pulse-dot"></span> THE GOOD STUFF IS HAPPENING</div><h1>Your next<br><em>chapter awaits.</em></h1><p>Your campus community is full of ideas, new faces, and experiences. Pick up where you left off.</p><div class="auth-aside-art"><span>↗</span><b>BE THERE.<br>BE PART OF IT.</b><small>YOUR CAMPUS, IN SYNC</small></div></div>
<div class="auth-card"><span class="auth-step">WELCOME BACK</span><h2>Good to have<br><em>you back.</em></h2><p class="auth-subtitle">Sign in to manage your event life.</p>
<?php if ($error): ?><div class="form-errors"><p><?= e($error) ?></p></div><?php endif; ?>
<form method="post" class="form-stack"><input type="hidden" name="_token" value="<?= e(csrf_token()) ?>"><label>Email address<input type="email" name="email" value="<?= e($email) ?>" placeholder="you@university.edu" required></label><label>Password<input type="password" name="password" placeholder="Your password" required></label><button class="button button-primary full-width" type="submit">Sign in <span>↗</span></button></form><p class="auth-switch">New around here? <a href="<?= e(url('signup.php')) ?>">Create an account</a></p><div class="demo-credentials"><strong>DEMO ACCESS</strong><span>Student: student@campuspulse.test / Student@123</span><span>Admin: admin@campuspulse.test / Admin@123</span></div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
