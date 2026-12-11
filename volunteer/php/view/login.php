<?php
$errors = [];
$loginid = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get submitted data
    $loginid = trim($_POST["loginid"] ?? "");
    $password = $_POST["password"] ?? "";

    // Volunteer ID
    if (empty($loginid)) {
        $errors["loginid"] = "Volunteer ID cannot be empty";
    }

    // Password
    if (empty($password)) {
        $errors["password"] = "Password cannot be empty";
    }
    else if (strlen($password) < 6) {
        $errors["password"] = "Password must contain at least 6 characters";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>

    <h1 align="center">Volunteer Login</h1>
    <h3 align="center">Sign in to view your assigned tasks</h3>

    <form id="loginForm" method="POST" action="login.php" novalidate>
        <fieldset>
            <legend align="center">Account</legend>

            <center>
                <table>
                    <tr>
                        <td><label for="loginid">Volunteer ID:</label></td>
                        <td>
                            <input type="text" id="loginid" name="loginid"
                            value="<?php echo htmlspecialchars($loginid); ?>">
                            <span class="error-msg" id="loginid_error"><?php echo $errors["loginid"] ?? ""; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="password">Password:</label></td>
                        <td>
                            <input type="password" id="password" name="password">
                            <span class="error-msg" id="password_error"><?php echo $errors["password"] ?? ""; ?></span>
                        </td>
                    </tr>
                </table>
            </center>
        </fieldset>

        <br>

        <center>
            <button type="submit">Login</button>

            <div id="form_message">
                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($errors)) {
                    echo "<p class='success-msg'>Login Successful! (checked by PHP on the server)</p>";
                }
                else if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    echo "<p class='form-error'>PHP validation (server-side): please correct the errors above and try again.</p>";
                }
                ?>
            </div>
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
