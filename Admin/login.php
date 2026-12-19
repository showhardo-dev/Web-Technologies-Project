<?php
require_once __DIR__.'/Controller/auth.php';
require_once __DIR__.'/Model/AdminModel.php';
if (adminLoggedIn()) {
    header('Location: animal_records.php');
    exit;
}
$error = ''; $name = ''; $email = adminInput('admin_email', $_COOKIE); $setup = false; $ready = false;
$remember = $email !== '';
try {
    $model = new AdminModel();
    $setup = !$model->hasAdmin();
    $ready = !$setup || adminLocalSetup();
    if (!$ready) $error = 'First admin setup must be completed on localhost.';
    if ($ready && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = adminInput('fullname'); $email = adminInput('email'); $remember = isset($_POST['remember']);
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        if (!adminValidCsrf()) $error = 'Session expired. Please try again.';
        elseif (strlen($email)>100 || !filter_var($email,FILTER_VALIDATE_EMAIL)) $error = 'Enter a valid email.';
        elseif ($password === '' || strlen($password)>72 || strpos($password,"\0") !== false) $error = 'Enter a valid password (up to 72 bytes).';
        elseif ($setup && ($name === '' || strlen($name)>100 || strlen($password)<8 || !preg_match('/[A-Z]/',$password) || !preg_match('/[0-9]/',$password))) $error = 'Enter your name and a password of at least 8 characters including an uppercase letter and a number.';
        else {
            if ($setup) $model->createFirstAdmin($name,$email,$password);
            $admin = $model->findAdmin($email);
            if ($admin && password_verify($password,$admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $admin['admin_id'];
                $_SESSION['admin_name'] = $admin['full_name'];
                unset($_SESSION['admin_csrf'], $_SESSION['admin_reports']);
                adminCookie('admin_email',$remember ? $email : '',$remember ? 30 : -1);
                header('Location: animal_records.php');
                exit;
            }
            $error = 'Invalid email or password.';
        }
    }
} catch (Throwable $e) {
    $error = 'Database unavailable. Start MySQL and import public_user/animal_shelter.sql, then Admin/sql/admin.sql.';
    $ready = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login</title>
<link rel="stylesheet" href="css/admin.css">
</head>
<body>
<div class="page-container">
<header class="page-header">
<div class="logo"><img src="logo.png" alt="Animal Shelter Logo"></div>
<div class="header-text"><h1>Animal Shelter Management System</h1><p>Care • Protect • Give Them a Better Tomorrow</p></div>
</header>
<nav class="main-nav"><a href="../commonui/home.html">Home</a><a href="login.php" class="active">Admin</a></nav>
<main class="content-container login-box">
<h2><?= $setup ? 'Create Admin Account' : 'Admin Login' ?></h2>
<?php if ($error): ?><p class="error-msg"><?= adminEscape($error) ?></p><?php endif; ?>
<?php if ($ready): ?>
<?php if ($setup): ?><p>First-time setup on this computer. Create the administrator account.</p><?php endif; ?>
<form method="post" id="login-form">
<input type="hidden" name="csrf" value="<?= adminEscape(adminCsrf()) ?>">
<?php if ($setup): ?><div class="form-group"><label for="fullname">Full Name</label><input type="text" id="fullname" name="fullname" maxlength="100" required value="<?= adminEscape($name) ?>"></div><?php endif; ?>
<div class="form-group"><label for="email">Email</label><input type="email" name="email" id="email" maxlength="100" required value="<?= adminEscape($email) ?>"></div>
<div class="form-group"><label for="password">Password</label><input type="password" name="password" id="password" maxlength="72" autocomplete="<?= $setup ? 'new-password' : 'current-password' ?>" required></div>
<label class="remember-label"><input type="checkbox" name="remember" <?= $remember ? 'checked' : '' ?>> Remember email</label>
<div class="form-buttons"><button class="primary-btn" type="submit"><?= $setup ? 'Create & Log In' : 'Login' ?></button></div>
</form>
<?php endif; ?>
</main>
<footer class="page-footer">Animal Shelter Management System — Admin Panel</footer>
</div>
</body>
</html>
