<?php require_once __DIR__."/../controllers/common.php"; requireSuccess("submit.php"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="../css/public_user.css">
</head>

<body>

    <div class="page-container">

        <header class="page-header">
            <h1>Animal Shelter Management System</h1>
            <h2>Registration Successful</h2>
        </header>

        <main class="registration-container">

            <h2>Your registration has been submitted successfully.</h2>

            <p>
                Thank you for registering as a Public User.
            </p>

            <div class="form-buttons">

                <a href="login.php" class="action-btn">
                    Login
                </a>

                <a href="registration.php" class="action-btn">
                    Back to Registration
                </a>

            </div>

        </main>

        <footer class="page-footer">
            <p>Animal Shelter Management System</p>
        </footer>

    </div>

</body>

</html>
