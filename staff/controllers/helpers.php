<?php

date_default_timezone_set('Asia/Dhaka');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function isLoggedIn()
{
    return isset($_SESSION['staff_id']);
}

function requireStaff()
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function requireStaffJson()
{
    if (!isLoggedIn()) {
        jsonResponse(['success' => false, 'message' => 'Please login first'], 401);
    }
}

function setFlash($data)
{
    $_SESSION['flash'] = $data;
}

function pullFlash()
{
    $flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : [];
    unset($_SESSION['flash']);
    return array_merge(['errors' => [], 'old' => [], 'success' => ''], $flash);
}

function err($errors, $key)
{
    return isset($errors[$key]) ? e($errors[$key]) : '';
}

function old($old, $key)
{
    return isset($old[$key]) ? e($old[$key]) : '';
}

function isSelected($old, $key, $value)
{
    return (isset($old[$key]) && $old[$key] === $value) ? 'selected' : '';
}

function isChecked($old, $key, $value)
{
    return (isset($old[$key]) && $old[$key] === $value) ? 'checked' : '';
}

function areaChecked($old, $value)
{
    return (isset($old['workArea']) && is_array($old['workArea']) && in_array($value, $old['workArea'])) ? 'checked' : '';
}

function getInput()
{
    $input = $_GET;
    $body = json_decode(file_get_contents('php://input'), true);

    if (is_array($body)) {
        $input = array_merge($input, $body);
    }

    return $input;
}

function inputValue($input, $key)
{
    return isset($input[$key]) ? trim((string)$input[$key]) : '';
}

function jsonResponse($data, $code = 200)
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function guestNav()
{
    return [
        ['key' => 'home', 'label' => 'Home', 'href' => '../../commonui/home.html'],
        ['key' => 'login', 'label' => 'Login', 'href' => 'login.php'],
        ['key' => 'register', 'label' => 'Staff Registration', 'href' => 'staffregister.php']
    ];
}

function staffNav()
{
    return [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => 'dashboard.php'],
        ['key' => 'animal-care', 'label' => 'Animal Care', 'href' => 'animal-care.php'],
        ['key' => 'animals', 'label' => 'Animals', 'href' => 'animals.php'],
        ['key' => 'adoption-requests', 'label' => 'Adoption Requests', 'href' => 'adoption-requests.php'],
        ['key' => 'inventory', 'label' => 'Inventory', 'href' => 'inventory.php'],
        ['key' => 'profile', 'label' => 'Profile', 'href' => 'profile.php'],
        ['key' => 'home', 'label' => 'Home', 'href' => '../../commonui/home.html'],
        ['key' => 'logout', 'label' => 'Logout', 'href' => '../controllers/AuthController.php?action=logout']
    ];
}

function renderHeader($title, $tagline, $nav, $active)
{
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title); ?> - Animal Shelter Management System</title>
    <link rel="stylesheet" href="../css/staff-panel-style.css">
</head>
<body id="top">

    <header class="site-header">
        <h1 id="logo"><?php echo e($title); ?></h1>
        <p class="tagline"><?php echo e($tagline); ?></p>
    </header>

    <nav class="navbar">
        <ul>
            <?php foreach ($nav as $item) { ?>
            <li><a href="<?php echo e($item['href']); ?>"<?php echo ($active === $item['key']) ? ' class="active"' : ''; ?>><?php echo e($item['label']); ?></a></li>
            <?php } ?>
        </ul>
    </nav>

    <main class="container">
    <?php
}

function renderFooter($scripts = [])
{
    ?>
    </main>

    <footer class="site-footer">
        <p>Animal Shelter Management System</p>
        <p>Caring for Animals, Building Hope</p>
    </footer>

    <a href="#top" class="back-to-top">&uarr; Top</a>

    <?php foreach ($scripts as $script) { ?>
    <script src="<?php echo e($script); ?>"></script>
    <?php } ?>
</body>
</html>
    <?php
}
