<?php require_once __DIR__."/../controllers/common.php"; requireSuccess("adoption_submit.php"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Adoption Request Submitted</title>
    <link rel="stylesheet" href="../css/public_user.css">
</head>

<body>

    <div class="page-container">

        <header class="page-header">
            <h1>Animal Shelter Management System</h1>
            <h2>Adoption Request Submitted</h2>
        </header>

        <main class="registration-container">

            <h2>Your adoption request has been submitted successfully.</h2>

            <p>
                Thank you for your interest in adopting an animal.
            </p>

            <div class="form-buttons">

                <a href="available_animals.php" class="action-btn">
                    View Available Animals
                </a>

                <a href="adoption_request.php" class="action-btn">
                    Back to Adoption Request
                </a>

            </div>

        </main>

        <footer class="page-footer">
            <p>Animal Shelter Management System</p>
        </footer>

    </div>

</body>

</html>
