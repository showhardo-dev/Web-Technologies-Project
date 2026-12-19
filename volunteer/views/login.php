<?php require_once __DIR__ . "/../controllers/login_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="../css/login.css">
    <link rel="stylesheet" href="../css/common.css">
</head>
<body>

    <h1 align="center">Volunteer Login</h1>
    <h3 align="center">Sign in to view your assigned tasks</h3>

    <?php require __DIR__ . "/navbar.php"; ?>

    <form id="loginForm" method="POST" action="login.php" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">

        <fieldset>
            <legend align="center">Account</legend>

            <center>
                <table>
                    <tr>
                        <td><label for="loginid">Volunteer ID:</label></td>
                        <td>
                            <input type="text" id="loginid" name="loginid" placeholder="V001"
                            value="<?= e($loginid) ?>">
                            <span class="error-msg" id="loginid_error"><?php showError("loginid", $errors); ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="password">Password:</label></td>
                        <td>
                            <input type="password" id="password" name="password">
                            <span class="error-msg" id="password_error"><?php showError("password", $errors); ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td></td>
                        <td>
                            <input type="checkbox" id="remember" name="remember" value="1" <?= $remembered !== "" ? "checked" : "" ?>>
                            <label for="remember">Remember my Volunteer ID</label>
                        </td>
                    </tr>
                </table>
            </center>
        </fieldset>

        <br>

        <center>
            <button type="submit">Login</button>

            <div id="form_message"><?php showMessage($errors); ?></div>
        </center>
    </form>

    <br>

    <p align="center">
        New here?
        <a href="volunteer_registration.php">Register as a volunteer</a>
    </p>

<script src="../js/login.js"></script>
</body>
</html>
